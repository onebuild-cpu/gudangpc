<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\Dotenv;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\ArticleModel;
use App\Models\SearchLandingPageModel;

/**
 * Outputs the public XML sitemaps.
 */
class SitemapController extends Controller
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private BrandModel $brandModel;
    private ArticleModel $articleModel;
    private SearchLandingPageModel $searchLandingPageModel;

    /**
     * Inject the database connection and build the catalog models.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->productModel = new ProductModel($pdo);
        $this->categoryModel = new CategoryModel($pdo);
        $this->brandModel = new BrandModel($pdo);
        $this->articleModel = new ArticleModel($pdo);
        $this->searchLandingPageModel = new SearchLandingPageModel($pdo);
    }

    /**
     * Print the core catalog sitemap.
     */
    public function index(): void
    {
        $base = $this->appBaseUrl();
        if ($base === '') {
            $this->renderMissingBase();
            return;
        }

        $urls = [];
        $urls[] = ['loc' => $base . '/', 'lastmod' => ''];
        $urls[] = ['loc' => $base . '/categories', 'lastmod' => ''];
        $urls[] = ['loc' => $base . '/brands', 'lastmod' => ''];

        foreach ($this->categoryModel->findAllPublished() as $category) {
            $slug = '';
            if (isset($category['slug'])) {
                $slug = (string) $category['slug'];
            }
            $lastmod = '';
            if (isset($category['updated_at']) && $category['updated_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $category['updated_at']);
            }
            $urls[] = ['loc' => $base . '/' . $slug, 'lastmod' => $lastmod];
        }

        foreach ($this->brandModel->findAllPublished() as $brand) {
            $slug = '';
            if (isset($brand['slug'])) {
                $slug = (string) $brand['slug'];
            }
            $lastmod = '';
            if (isset($brand['updated_at']) && $brand['updated_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $brand['updated_at']);
            }
            $urls[] = ['loc' => $base . '/brand/' . $slug, 'lastmod' => $lastmod];
        }

        foreach ($this->productModel->findAllPublishedWithActiveOffers() as $product) {
            $categorySlug = '';
            if (isset($product['category_slug'])) {
                $categorySlug = (string) $product['category_slug'];
            }
            $productSlug = '';
            if (isset($product['slug'])) {
                $productSlug = (string) $product['slug'];
            }
            $lastmod = '';
            if (isset($product['updated_at']) && $product['updated_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $product['updated_at']);
            }
            $urls[] = ['loc' => $base . '/' . $categorySlug . '/' . $productSlug, 'lastmod' => $lastmod];
        }

        $this->renderSitemap($urls);
    }

    /**
     * Print the published article sitemap.
     */
    public function articles(): void
    {
        $base = $this->appBaseUrl();
        if ($base === '') {
            $this->renderMissingBase();
            return;
        }

        $urls = [];
        $urls[] = ['loc' => $base . '/artikel', 'lastmod' => ''];

        foreach ($this->articleModel->findAllPublished('updated_at DESC') as $article) {
            $slug = '';
            if (isset($article['slug'])) {
                $slug = (string) $article['slug'];
            }
            if ($slug === '') {
                continue;
            }

            $lastmod = '';
            if (isset($article['updated_at']) && $article['updated_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $article['updated_at']);
            } elseif (isset($article['created_at']) && $article['created_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $article['created_at']);
            }

            $urls[] = ['loc' => $base . '/artikel/' . $slug, 'lastmod' => $lastmod];
        }

        $this->renderSitemap($urls);
    }

    /**
     * Print the promoted search landing page sitemap.
     */
    public function search(): void
    {
        $base = $this->appBaseUrl();
        if ($base === '') {
            $this->renderMissingBase();
            return;
        }

        $urls = [];
        foreach ($this->searchLandingPageModel->getPromotedForSitemap() as $landing) {
            $slug = '';
            if (isset($landing['slug'])) {
                $slug = (string) $landing['slug'];
            }
            if ($slug === '') {
                continue;
            }

            $lastmod = '';
            if (isset($landing['updated_at']) && $landing['updated_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $landing['updated_at']);
            } elseif (isset($landing['promoted_at']) && $landing['promoted_at'] !== null) {
                $lastmod = $this->formatLastmod((string) $landing['promoted_at']);
            }

            $urls[] = ['loc' => $base . '/search/' . $slug, 'lastmod' => $lastmod];
        }

        $this->renderSitemap($urls);
    }

    /**
     * Format a database datetime string as valid W3C ISO 8601 with timezone offset.
     */
    private function formatLastmod(string $datetime): string
    {
        $trimmed = trim($datetime);
        if ($trimmed === '') {
            return '';
        }

        $timestamp = strtotime($trimmed);
        if ($timestamp === false) {
            return '';
        }

        return date('c', $timestamp);
    }

    /**
     * Return the configured absolute site URL without a trailing slash.
     */
    private function appBaseUrl(): string
    {
        $base = Dotenv::get('APP_URL', '');
        $base = rtrim((string) $base, '/');

        return $base;
    }

    /**
     * Return a plain-text error when APP_URL is missing.
     */
    private function renderMissingBase(): void
    {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'APP_URL is not set';
    }

    /**
     * Print a valid XML urlset for the given URL rows.
     */
    private function renderSitemap(array $urls): void
    {
        header('Content-Type: application/xml; charset=utf-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            echo '    <url>' . "\n";
            echo '        <loc>' . htmlspecialchars($url['loc'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</loc>' . "\n";
            if ($url['lastmod'] !== '') {
                echo '        <lastmod>' . htmlspecialchars($url['lastmod'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</lastmod>' . "\n";
            }
            echo '    </url>' . "\n";
        }

        echo '</urlset>';
    }
}