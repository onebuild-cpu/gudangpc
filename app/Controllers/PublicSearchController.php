<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\AiSearchService;
use App\Core\Seo;
use App\Core\Validator;
use App\Models\ProductModel;
use App\Models\SearchCacheModel;
use App\Models\SearchLandingPageModel;
use App\Models\SeoMetaModel;

/**
 * Serves the public product search page.
 *
 * Existing /search is handled by index(); /search/{slug} serves promoted
 * landing pages and returns 404 for unknown or unpublished slugs.
 */
class PublicSearchController extends Controller
{
    private ProductModel $productModel;
    private SearchCacheModel $searchCacheModel;
    private SearchLandingPageModel $searchLandingPageModel;
    private SeoMetaModel $seoMetaModel;
    private ?AiSearchService $aiSearchService;

    /**
     * Inject the database connection and build the product and cache models.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->productModel = new ProductModel($pdo);
        $this->searchCacheModel = new SearchCacheModel($pdo);
        $this->searchLandingPageModel = new SearchLandingPageModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
        $this->aiSearchService = null;

        $apiKey = '';
        if (isset($_ENV['GEMINI_API_KEY'])) {
            $apiKey = (string) $_ENV['GEMINI_API_KEY'];
        }
        try {
            $this->aiSearchService = new AiSearchService($apiKey);
        } catch (\Exception $e) {
            $this->aiSearchService = null;
        }
    }

    /**
     * Parse the query with the configured AI provider and render noindex results.
     */
    public function index(): void
    {
        $query = '';
        if (isset($_GET['q'])) {
            $query = Validator::sanitize($_GET['q'], 255);
        }

        if ($query === '') {
            $this->renderSearchPage('', [], 0, 1, 1, 'newest', '/search', [], '');
            return;
        }

        if ($this->aiSearchService === null) {
            $this->renderFallback($query);
            return;
        }

        $normalized = $this->aiSearchService->normalizeQuery($query);
        if ($normalized === '') {
            $this->renderFallback($query);
            return;
        }

        $landing = $this->searchLandingPageModel->findByQueryText($normalized);
        if ($landing !== null) {
            $isPromoted = false;
            if (isset($landing['is_promoted'])) {
                if ((int) $landing['is_promoted'] === 1) {
                    $isPromoted = true;
                }
            }

            $landingSlug = '';
            if (isset($landing['slug'])) {
                $landingSlug = (string) $landing['slug'];
            }

            if ($isPromoted && $landingSlug !== '') {
                $this->redirect('/search/' . $landingSlug);
                return;
            }
        }

        $cache = $this->searchCacheModel->findByQueryText($normalized);
        if ($cache !== null) {
            $state = $this->buildSearchState($cache, $this->requestedPage());
            $this->renderSearchPage(
                $normalized,
                $state['products'],
                $state['total'],
                $state['page'],
                $state['totalPages'],
                $state['sort'],
                '/search',
                ['q' => $normalized],
                '',
                $state['aiParams']
            );
            return;
        }

        try {
            $limiter = new \App\Core\RateLimiter($this->pdo);
            $limiter->consume('ai_search', 'ai_search');
        } catch (\App\Core\RateLimitException $e) {
            $_SESSION['error'] = 'Too many searches. Please wait '
                . \App\Core\RateLimiter::formatRetryAfter($e->getRetryAfter())
                . ' and try again.';
            $this->redirect('/search');
            return;
        }

        $parsed = $this->aiSearchService->parseQuery($normalized);
        if ($parsed === null) {
            error_log('AI search parse returned no result for query: ' . $normalized);
            $this->renderFallback($normalized);
            return;
        }

        $slug = $this->aiSearchService->generateSlug($normalized);
        if ($slug === '') {
            $this->renderFallback($normalized);
            return;
        }

        $aiJson = json_encode($parsed);
        if (!is_string($aiJson)) {
            $this->renderFallback($normalized);
            return;
        }

        $cacheId = 0;
        try {
            $cacheId = $this->searchCacheModel->insert([
                'query_text' => $normalized,
                'query_slug' => $slug,
                'ai_response_json' => $aiJson,
                'result_count' => 0,
            ]);
        } catch (\Exception $e) {
            error_log('Search cache insert failed for "' . $normalized . '": ' . $e->getMessage());
            $this->renderFallback($normalized);
            return;
        }

        $cache = [
            'id' => $cacheId,
            'query_text' => $normalized,
            'query_slug' => $slug,
            'ai_response_json' => $aiJson,
            'result_count' => 0,
        ];

        $state = $this->buildSearchState($cache, $this->requestedPage());
        $this->renderSearchPage(
            $normalized,
            $state['products'],
            $state['total'],
            $state['page'],
            $state['totalPages'],
            $state['sort'],
            '/search',
            ['q' => $normalized],
            '',
            $state['aiParams']
        );
    }

    /**
     * Show a promoted search landing page by slug.
     */
    public function show(string $slug): void
    {
        $slug = Validator::sanitize($slug, 255);

        $landing = $this->searchLandingPageModel->findBySlug($slug);
        if ($landing === null) {
            $this->showNotFound();
            return;
        }

        $isPromoted = false;
        if (isset($landing['is_promoted'])) {
            if ((int) $landing['is_promoted'] === 1) {
                $isPromoted = true;
            }
        }
        if (!$isPromoted) {
            $this->showNotFound();
            return;
        }

        $queryText = '';
        if (isset($landing['query_text'])) {
            $queryText = (string) $landing['query_text'];
        }

        $cache = $this->searchCacheModel->findByQueryText($queryText);
        if ($cache === null) {
            $this->showNotFound();
            return;
        }

        $this->renderLandingPage($landing, $cache, $slug);
    }

    /**
     * Build the product search state from a cached AI response.
     */
    private function buildSearchState(array $cache, int $page): array
    {
        $aiParams = [];
        if (isset($cache['ai_response_json'])) {
            $decoded = json_decode((string) $cache['ai_response_json'], true);
            if (is_array($decoded)) {
                $aiParams = $decoded;
            }
        }

        if (isset($aiParams['category_slug'])) {
            $categoryMap = [
                'processor' => 'cpu',
                'graphics-card' => 'gpu',
                'memory' => 'ram',
                'power-supply' => 'psu',
                'storage' => 'ssd',
                'casing' => 'case',
                'keyboard' => 'peripherals',
                'mouse' => 'peripherals',
                'monitor' => 'monitor',
                'motherboard' => 'motherboard',
            ];

            $categorySlug = (string) $aiParams['category_slug'];
            $mappedSlug = $categorySlug;
            if (isset($categoryMap[$categorySlug])) {
                $mappedSlug = $categoryMap[$categorySlug];
            }

            if ($mappedSlug === '') {
                unset($aiParams['category_slug']);
            } else {
                $aiParams['category_slug'] = $mappedSlug;
            }
        }

        $perPage = 20;
        $searchParams = $aiParams;
        $total = $this->productModel->countWithAiParams($searchParams);

        if ($total === 0) {
            $hasKeywords = false;
            if (isset($searchParams['keywords']) && is_array($searchParams['keywords'])) {
                if (count($searchParams['keywords']) > 0) {
                    $hasKeywords = true;
                }
            }

            $hasCategory = false;
            if (isset($searchParams['category_slug']) && (string) $searchParams['category_slug'] !== '') {
                $hasCategory = true;
            }

            if ($hasKeywords && $hasCategory) {
                $categoryOnlyParams = $searchParams;
                unset($categoryOnlyParams['keywords']);
                $categoryOnlyTotal = $this->productModel->countWithAiParams($categoryOnlyParams);
                if ($categoryOnlyTotal > 0) {
                    $searchParams = $categoryOnlyParams;
                    $total = $categoryOnlyTotal;
                }
            }
        }

        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages < 1) {
            $totalPages = 1;
        }
        if ($page > $totalPages && $page > 1) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $perPage;
        $products = $this->productModel->searchWithAiParams($searchParams, $perPage, $offset);

        $cacheId = 0;
        if (isset($cache['id'])) {
            $cacheId = (int) $cache['id'];
        }
        if ($cacheId > 0) {
            $this->searchCacheModel->updateResultCount($cacheId, $total);
        }

        $sort = 'popular';
        if (isset($aiParams['sort'])) {
            $sort = (string) $aiParams['sort'];
        }

        return [
            'aiParams' => $aiParams,
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'sort' => $sort,
        ];
    }

    /**
     * Read the requested page number from the query string.
     */
    private function requestedPage(): int
    {
        $page = 1;
        if (isset($_GET['page'])) {
            if (Validator::integer($_GET['page'], 1)) {
                $page = (int) $_GET['page'];
            }
        }

        return $page;
    }

    /**
     * Parse a query with the configured AI provider, cache it, and return JSON.
     */
    public function aiSearch(): void
    {
        $query = '';
        if (isset($_GET['q'])) {
            $query = Validator::sanitize($_GET['q'], 255);
        }

        if ($query === '') {
            $this->json([
                'error' => 'Query is required.',
            ]);
            return;
        }

        if ($this->aiSearchService === null) {
            $this->json([
                'cached' => false,
                'query' => $query,
                'error' => 'Unable to parse the search query.',
            ]);
            return;
        }

        $cache = $this->searchCacheModel->findByQueryText($query);
        if ($cache !== null) {
            $cachedResponse = null;
            if (isset($cache['ai_response_json'])) {
                $decoded = json_decode((string) $cache['ai_response_json'], true);
                if (is_array($decoded)) {
                    $cachedResponse = $decoded;
                }
            }

            $resultCount = 0;
            if (isset($cache['result_count'])) {
                $resultCount = (int) $cache['result_count'];
            }

            $cachedSlug = '';
            if (isset($cache['query_slug'])) {
                $cachedSlug = (string) $cache['query_slug'];
            }

            $this->json([
                'cached' => true,
                'query' => $query,
                'query_slug' => $cachedSlug,
                'result_count' => $resultCount,
                'ai_response' => $cachedResponse,
            ]);
            return;
        }

        try {
            $limiter = new \App\Core\RateLimiter($this->pdo);
            $limiter->consume('ai_search', 'ai_search');
        } catch (\App\Core\RateLimitException $e) {
            $_SESSION['error'] = 'Too many searches. Please wait '
                . \App\Core\RateLimiter::formatRetryAfter($e->getRetryAfter())
                . ' and try again.';
            $this->redirect('/search');
            return;
        }

        $aiResponse = $this->aiSearchService->parseQuery($query);
        if ($aiResponse === null) {
            $this->json([
                'cached' => false,
                'query' => $query,
                'error' => 'Unable to parse the search query.',
            ]);
            return;
        }

        $querySlug = $this->aiSearchService->generateSlug($query);

        $aiJson = json_encode($aiResponse);
        if (!is_string($aiJson)) {
            $aiJson = '{}';
        }

        $cacheId = 0;
        try {
            $cacheId = $this->searchCacheModel->insert([
                'query_text' => $query,
                'query_slug' => $querySlug,
                'ai_response_json' => $aiJson,
                'result_count' => 0,
            ]);
        } catch (\Exception $e) {
            $this->json([
                'cached' => false,
                'query' => $query,
                'query_slug' => $querySlug,
                'error' => 'Unable to save the search cache.',
                'ai_response' => $aiResponse,
            ]);
            return;
        }

        $this->json([
            'cached' => false,
            'cache_id' => $cacheId,
            'query' => $query,
            'query_slug' => $querySlug,
            'result_count' => 0,
            'ai_response' => $aiResponse,
        ]);
    }

    /**
     * Run a plain LIKE search without touching the cache.
     */
    private function fallbackSearch(string $query): array
    {
        return $this->productModel->search($query, 20, 0, 'newest');
    }

    /**
     * Render the shared 404 page for missing or unpublished search landing pages.
     */
    private function showNotFound(): void
    {
        http_response_code(404);
        $this->view('errors/404', [
            'pageTitle' => '404 Tidak Ditemukan',
            'metaDescription' => 'Halaman yang diminta tidak ditemukan.',
        ]);
    }

    /**
     * Render plain LIKE search results when AI parsing is unavailable.
     */
    private function renderFallback(string $query): void
    {
        $perPage = 20;
        $total = $this->productModel->countSearch($query);
        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        $products = [];
        if ($query !== '') {
            $products = $this->fallbackSearch($query);
        }

        $this->logSearchQuery($query, $total);

        $this->renderSearchPage($query, $products, $total, 1, $totalPages, 'newest', '/search', ['q' => $query], '');
    }

    /**
     * Record a search query in search_cache so it appears in Search Analytics.
     *
     * Used when AI parsing is unavailable or failed. Creates a keyword-only row
     * when none exists, or refreshes the stored result count when one does.
     * Failures go to the error log and never break the search page.
     */
    private function logSearchQuery(string $query, int $total): void
    {
        $normalized = strtolower(trim($query));
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        if (!is_string($normalized)) {
            return;
        }
        $normalized = trim($normalized);

        if (mb_strlen($normalized) < 2) {
            return;
        }
        if ($this->isBotRequest()) {
            return;
        }

        try {
            $existing = $this->searchCacheModel->findByQueryText($normalized);
            if ($existing !== null) {
                $existingId = 0;
                if (isset($existing['id'])) {
                    $existingId = (int) $existing['id'];
                }
                if ($existingId > 0) {
                    $this->searchCacheModel->updateResultCount($existingId, $total);
                }
                return;
            }

            $slug = strtolower($normalized);
            $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
            if (!is_string($slug)) {
                return;
            }
            $slug = trim($slug, '-');
            if ($slug === '') {
                return;
            }

            $keywords = explode(' ', $normalized);
            $keywords = array_slice($keywords, 0, 5);

            $aiJson = json_encode([
                'category_slug' => null,
                'keywords' => $keywords,
                'sort' => 'newest',
                'max_price' => null,
                'min_price' => null,
            ]);
            if (!is_string($aiJson)) {
                return;
            }

            $this->searchCacheModel->insert([
                'query_text' => $normalized,
                'query_slug' => $slug,
                'ai_response_json' => $aiJson,
                'result_count' => $total,
            ]);
        } catch (\Throwable $e) {
            error_log('Search query logging failed for "' . $normalized . '": ' . $e->getMessage());
        }
    }

    /**
     * Detect crawlers and scripted clients so they do not fill Search Analytics.
     */
    private function isBotRequest(): bool
    {
        $agent = '';
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $agent = (string) $_SERVER['HTTP_USER_AGENT'];
        }
        if ($agent === '') {
            return true;
        }
        if (preg_match('/bot|crawl|spider|slurp|curl|wget|python-requests|headless/i', $agent) === 1) {
            return true;
        }

        return false;
    }

    /**
     * Render a promoted search landing page with SEO and collection schema.
     */
    private function renderLandingPage(array $landing, array $cache, string $slug): void
    {
        $queryText = '';
        if (isset($landing['query_text'])) {
            $queryText = (string) $landing['query_text'];
        }

        $page = $this->requestedPage();
        $state = $this->buildSearchState($cache, $page);

        $landingId = 0;
        if (isset($landing['id'])) {
            $landingId = (int) $landing['id'];
        }

        $seo = $this->seoMetaModel->findByMeta('search', $landingId);
        if ($seo === null) {
            $seo = [];
        }

        $pageTitle = '';
        if (isset($seo['seo_title']) && $seo['seo_title'] !== '') {
            $pageTitle = (string) $seo['seo_title'];
        } elseif (isset($landing['title'])) {
            $pageTitle = (string) $landing['title'];
        }
        if ($pageTitle === '') {
            $pageTitle = 'Harga ' . ucwords($queryText) . ' Terbaru & Termurah - Gudang PC';
        }

        $metaDescription = '';
        if (isset($seo['seo_description']) && $seo['seo_description'] !== '') {
            $metaDescription = (string) $seo['seo_description'];
        } elseif (isset($landing['meta_description'])) {
            $metaDescription = (string) $landing['meta_description'];
        }
        if ($metaDescription === '') {
            $metaDescription = 'Bandingkan harga ' . $queryText . ' terbaru dan termurah dari berbagai marketplace di GudangPC.';
        }

        $heading = 'Harga ' . ucwords($queryText) . ' Terbaru & Termurah';

        $canonicalUrl = Seo::absoluteUrl('/search/' . $slug);
        if ($state['page'] > 1) {
            $canonicalUrl = Seo::absoluteUrl('/search/' . $slug . '?page=' . $state['page']);
        }
        if (isset($seo['canonical_url']) && $seo['canonical_url'] !== '') {
            if (strpos((string) $seo['canonical_url'], 'http') === 0) {
                $canonicalUrl = (string) $seo['canonical_url'];
            }
        }

        $items = [];
        $position = 1;
        foreach ($state['products'] as $product) {
            $item = [
                '@type' => 'ListItem',
                'position' => $position,
            ];

            $productName = '';
            if (isset($product['name'])) {
                $productName = (string) $product['name'];
            }
            if ($productName !== '') {
                $item['name'] = $productName;
            }

            $categorySlug = '';
            if (isset($product['category_slug'])) {
                $categorySlug = (string) $product['category_slug'];
            }
            $productSlug = '';
            if (isset($product['slug'])) {
                $productSlug = (string) $product['slug'];
            }
            if ($categorySlug !== '' && $productSlug !== '') {
                $item['url'] = Seo::absoluteUrl('/' . $categorySlug . '/' . $productSlug);
            }

            $items[] = $item;
            $position++;
        }

        $collectionData = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $heading,
            'description' => $metaDescription,
            'url' => $canonicalUrl,
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => $state['total'],
                'itemListElement' => $items,
            ],
        ];

        $jsonLd = [];
        $encoded = json_encode($collectionData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (is_string($encoded)) {
            $jsonLd[] = $encoded;
        }

        $this->view('public/search/index', [
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
            'query' => $queryText,
            'heading' => $heading,
            'products' => $state['products'],
            'results' => $state['products'],
            'page' => $state['page'],
            'totalPages' => $state['totalPages'],
            'sort' => $state['sort'],
            'total' => $state['total'],
            'pagePath' => '/search/' . $slug,
            'pageParams' => [],
            'robotsOverride' => 'index, follow',
            'canonicalUrl' => $canonicalUrl,
            'aiParams' => $state['aiParams'],
            'seo' => $seo,
            'jsonLd' => $jsonLd,
            'showSortForm' => false,
        ]);
    }

    /**
     * Render the shared public search view with the given page state.
     */
    private function renderSearchPage(
        string $query,
        array $products,
        int $total,
        int $page,
        int $totalPages,
        string $sort,
        string $pagePath,
        array $pageParams,
        string $canonicalUrl,
        array $aiParams = []
    ): void {
        $pageTitle = 'Cari';
        if ($query !== '') {
            $pageTitle = 'Hasil pencarian: ' . $query . ' | GudangPC';
        }

        $this->view('public/search/index', [
            'pageTitle' => $pageTitle,
            'metaDescription' => 'Cari produk',
            'query' => $query,
            'products' => $products,
            'results' => $products,
            'page' => $page,
            'totalPages' => $totalPages,
            'sort' => $sort,
            'total' => $total,
            'pagePath' => $pagePath,
            'pageParams' => $pageParams,
            'robotsOverride' => 'noindex, follow',
            'canonicalUrl' => $canonicalUrl,
            'aiParams' => $aiParams,
        ]);
    }
}