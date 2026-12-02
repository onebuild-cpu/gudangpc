<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Models\ArticleModel;

class PublicArticleController extends Controller
{
    private ArticleModel $articleModel;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->articleModel = new ArticleModel($pdo);
    }

    /**
     * List published articles for the blog page.
     */
    public function index(): void
    {
        $this->requireLogin();

        $articles = $this->articleModel->findAll('created_at DESC');

        // Filter only published articles
        $publishedArticles = [];
        foreach ($articles as $article) {
            if ($article['status'] === 'published') {
                $publishedArticles[] = $article;
            }
        }

        $this->view('public/articles/index', [
            'pageTitle' => 'Artikel',
            'metaDescription' => 'Artikel dan beritah Gudang PC',
            'currentPage' => 'articles',
            'articles' => array_values($publishedArticles),
        ]);
    }

    /**
     * Show a single article by slug.
     */
    public function show(string $slug): void
    {
        $this->requireLogin();

        // Use findById with slug - query by slug directly
        $article = $this->articleModel->findBySlug($slug);

        if (!$article || $article['status'] !== 'published') {
            // Redirect to 404 or home
            $this->redirect('/artikel');
            return;
        }

        // Prepare breadcrumbs
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => '/'],
            ['label' => 'Artikel', 'url' => '/artikel'],
            ['label' => htmlspecialchars($article['title']), 'url' => ''],
        ];

        // Prepare JSON-LD Schema Markup Article
        // Use custom schema_markup if available, otherwise fallback to standard
        $schemaMarkup = $article['schema_markup'];
        if (empty($schemaMarkup)) {
            // Fallback: standard JSON-LD Article schema
            $image = '';
            if ($article['thumbnail']) {
                $image = $base . $article['thumbnail'];
            }
            $schemaMarkup = json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => htmlspecialchars($article['title']),
                'image' => $image,
                'author' => ['@type' => 'Organization', 'name' => 'Gudang PC'],
                'publisher' => ['@type' => 'Organization', 'name' => 'Gudang PC', 'logo' => ['@type' => 'ImageObject', 'url' => $base . 'assets/img/logo.png']],
                'datePublished' => $article['created_at'],
                'dateModified' => $article['updated_at'],
                'excerpt' => htmlspecialchars($article['excerpt']),
                'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => '/artikel/' . $article['slug']],
            ], JSON_UNESCAPED_JSON);
        }

        // Determine meta description
        $metaDescription = $article['seo_description'];
        if (empty($metaDescription)) {
            $metaDescription = $article['meta_description'];
        }
        if (empty($metaDescription)) {
            $metaDescription = htmlspecialchars(substr($article['excerpt'], 0, 160));
        }

        // Determine og_description
        $ogDescription = $article['og_description'];
        if (empty($ogDescription)) {
            $ogDescription = $metaDescription;
        }

        // Determine twitter_description
        $twitterDescription = $article['twitter_description'];
        if (empty($twitterDescription)) {
            $twitterDescription = $metaDescription;
        }

        // Determine canonical URL
        $canonicalUrl = $article['canonical_url'];
        if (empty($canonicalUrl)) {
            $canonicalUrl = $base . '/artikel/' . $article['slug'];
        }

        // Determine robots tag
        $robotsTag = $article['robots_tag'];
        if (empty($robotsTag)) {
            $robotsTag = 'index';
        }

        $this->view('public/articles/show', [
            'pageTitle' => htmlspecialchars($article['title']),
            'metaDescription' => $metaDescription,
            'currentPage' => 'articles',
            'article' => $article,
            'breadcrumbs' => $breadcrumbs,
            'schema' => $schemaMarkup,
            'ogDescription' => $ogDescription,
            'twitterDescription' => $twitterDescription,
            'canonicalUrl' => $canonicalUrl,
            'robotsTag' => $robotsTag,
        ]);
    }
}