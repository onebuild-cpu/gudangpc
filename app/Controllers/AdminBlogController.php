<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\Validator;
use App\Models\ArticleModel;
use App\Models\SeoMetaModel;
use App\Models\SettingModel;
use Exception;

/**
 * Manages blog articles for admins and root users.
 */
class AdminBlogController extends Controller
{
    private ArticleModel $articleModel;
    private SeoMetaModel $seoMetaModel;
    private SettingModel $settingModel;

    /**
     * Inject the database connection and build the article and SEO models.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->articleModel = new ArticleModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
        $this->settingModel = new SettingModel($pdo);
    }

    /**
     * List all articles ordered by created_at desc.
     */
    public function index(): void
    {
        $this->requireAdmin();

        $articles = $this->articleModel->findAll('created_at DESC');

        $this->view('dashboard/articles/index', [
            'pageTitle' => 'Articles',
            'metaDescription' => 'Manage blog articles',
            'currentPage' => 'articles',
            'articles' => $articles,
        ]);
    }

    /**
     * Show the create article form.
     */
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('dashboard/articles/create', [
            'pageTitle' => 'Create Article',
            'metaDescription' => 'Create a new blog article',
            'currentPage' => 'articles',
            'loadSummernote' => true,
            'error' => '',
            'old' => $this->emptyFormData(),
        ]);
    }

    /**
     * Create a new article from the submitted form.
     */
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/articles');
            return;
        }

        CsrfProtection::requireValidToken();

        $newFile = '';
        try {
            $data = $this->collectInput(0);
            $data['created_by'] = (int) $_SESSION['user_id'];

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleThumbnailUpload($_FILES['thumbnail']);
                $data['thumbnail'] = $newFile;
            }

            $newId = $this->articleModel->insert($data);
            $this->seoMetaModel->saveMeta('article', $newId, $seoData);
            $_SESSION['success'] = 'Article created successfully.';
            $this->redirect('/dashboard/articles');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteThumbnailFile($newFile);
            }
            $this->view('dashboard/articles/create', [
                'pageTitle' => 'Create Article',
                'metaDescription' => 'Create a new blog article',
                'currentPage' => 'articles',
                'loadSummernote' => true,
                'error' => $e->getMessage(),
                'old' => $this->collectOldInput($this->emptyFormData()),
            ]);
        }
    }

    /**
     * Show the edit article form.
     */
    public function edit(string $id): void
    {
        $this->requireAdmin();

        $id = (int) $id;
        $article = $this->articleModel->findById($id);

        if (!$article) {
            $_SESSION['error'] = 'Article not found.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $seo = $this->seoMetaModel->findByMeta('article', $id);

        $this->view('dashboard/articles/edit', [
            'pageTitle' => 'Edit Article',
            'metaDescription' => 'Edit a blog article',
            'currentPage' => 'articles',
            'loadSummernote' => true,
            'article' => $article,
            'error' => '',
            'old' => $this->formDataForArticle($article, $seo),
        ]);
    }

    /**
     * Update an existing article from the submitted form.
     */
    public function update(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/articles');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $article = $this->articleModel->findById($id);

        if (!$article) {
            $_SESSION['error'] = 'Article not found.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $newFile = '';
        try {
            $data = $this->collectInput($id);
            $data['updated_by'] = (int) $_SESSION['user_id'];

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleThumbnailUpload($_FILES['thumbnail']);
                $data['thumbnail'] = $newFile;
            } else {
                $data['thumbnail'] = '';
                if (isset($article['thumbnail'])) {
                    $data['thumbnail'] = (string) $article['thumbnail'];
                }
            }

            $this->articleModel->update($id, $data);
            if ($newFile !== '') {
                $oldThumbnail = '';
                if (isset($article['thumbnail'])) {
                    $oldThumbnail = (string) $article['thumbnail'];
                }
                $this->deleteThumbnailFile($oldThumbnail);
            }
            $this->seoMetaModel->saveMeta('article', $id, $seoData);
            $_SESSION['success'] = 'Article updated successfully.';
            $this->redirect('/dashboard/articles');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteThumbnailFile($newFile);
            }
            $seo = $this->seoMetaModel->findByMeta('article', $id);
            $this->view('dashboard/articles/edit', [
                'pageTitle' => 'Edit Article',
                'metaDescription' => 'Edit a blog article',
                'currentPage' => 'articles',
                'loadSummernote' => true,
                'article' => $article,
                'error' => $e->getMessage(),
                'old' => $this->collectOldInput($this->formDataForArticle($article, $seo)),
            ]);
        }
    }

    /**
     * Delete an article and its SEO meta.
     */
    public function delete(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/articles');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $article = $this->articleModel->findById($id);

        if (!$article) {
            $_SESSION['error'] = 'Article not found.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $oldThumbnail = '';
        if (isset($article['thumbnail'])) {
            $oldThumbnail = (string) $article['thumbnail'];
        }

        try {
            $this->articleModel->delete($id);
        } catch (Exception $e) {
            $_SESSION['error'] = 'Could not delete: ' . $e->getMessage();
            $this->redirect('/dashboard/articles');
            return;
        }

        $_SESSION['success'] = 'Article deleted successfully.';

        try {
            $seo = $this->seoMetaModel->findByMeta('article', $id);
            if ($seo) {
                $this->seoMetaModel->delete((int) $seo['id']);
            }
        } catch (Exception $e) {
            error_log('SEO meta delete failed for article ' . $id . ': ' . $e->getMessage());
            $_SESSION['warning'] = 'Record deleted, but its SEO meta could not be removed.';
        }

        $this->deleteThumbnailFile($oldThumbnail);
        $this->redirect('/dashboard/articles');
    }

    /**
     * Change article status (draft <-> published).
     */
    public function toggleStatus(string $id): void
    {
        $this->requireAdmin();

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $article = $this->articleModel->findById($id);

        if (!$article) {
            $_SESSION['error'] = 'Article not found.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $newStatus = 'draft';
        if ($article['status'] === 'published') {
            $newStatus = 'published';
        }
        $this->articleModel->update($id, ['status' => $newStatus]);
        $_SESSION['success'] = 'Article status changed to ' . ucfirst($newStatus) . '.';
        $this->redirect('/dashboard/articles');
    }

    /**
     * Validate submitted form fields and return article data.
     */
    private function collectInput(int $ignoreId): array
    {
        $rawTitle = '';
        if (isset($_POST['title'])) {
            $rawTitle = $_POST['title'];
        }
        $title = Validator::sanitize($rawTitle, 255);

        if ($title === '') {
            throw new Exception('Article title is required.');
        }

        $rawSlug = '';
        if (isset($_POST['slug'])) {
            $rawSlug = $_POST['slug'];
        }
        $slug = $this->generateSlug($rawSlug);
        if ($slug === '') {
            $slug = $this->generateSlug($title);
        }
        if ($slug === '') {
            throw new Exception('Article slug is required.');
        }

        if ($this->articleModel->slugExists($slug, $ignoreId)) {
            throw new Exception('Slug is already in use.');
        }
        if (\App\Core\ReservedSlugs::isReserved($slug)) {
            throw new Exception('This slug is reserved. Please choose another.');
        }

        $rawExcerpt = '';
        if (isset($_POST['excerpt'])) {
            $rawExcerpt = $_POST['excerpt'];
        }
        $excerpt = Validator::sanitize($rawExcerpt, 500);

        $rawContent = '';
        if (isset($_POST['content'])) {
            $rawContent = $_POST['content'];
        }
        $content = $rawContent;

        $status = 'draft';
        if (isset($_POST['status']) && $_POST['status'] !== '') {
            $status = Validator::sanitize($_POST['status'], 20);
        }
        if (!Validator::inArray($status, ['draft', 'published'])) {
            throw new Exception('Invalid status.');
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'status' => $status,
        ];
    }

    /**
     * Validate submitted SEO fields and return SEO meta data.
     */
    private function collectSeoInput(string $slug): array
    {
        $isRoot = isset($_SESSION['role']) && $_SESSION['role'] === 'root';
        if (!$isRoot) {
            $rawCustomHeadTags = '';
            $rawCustomBody = '';
            $rawCustomFooter = '';
            $rawSchemaMarkup = '';
        } else {
            if (isset($_POST['custom_head_tags'])) { $rawCustomHeadTags = $_POST['custom_head_tags']; }
            else { $rawCustomHeadTags = ''; }

            if (isset($_POST['custom_body'])) { $rawCustomBody = $_POST['custom_body']; }
            else { $rawCustomBody = ''; }

            if (isset($_POST['custom_footer'])) { $rawCustomFooter = $_POST['custom_footer']; }
            else { $rawCustomFooter = ''; }
            if (isset($_POST['schema_markup'])) { $rawSchemaMarkup = $_POST['schema_markup']; }
            else { $rawSchemaMarkup = ''; }
        }

        $rawSeoTitle = '';
        if (isset($_POST['seo_title'])) {
            $rawSeoTitle = $_POST['seo_title'];
        }
        $seoTitle = Validator::sanitize($rawSeoTitle, 255);

        $rawSeoDescription = '';
        if (isset($_POST['seo_description'])) {
            $rawSeoDescription = $_POST['seo_description'];
        }
        $seoDescription = Validator::sanitize($rawSeoDescription, 5000);

        $rawCanonicalUrl = '';
        if (isset($_POST['canonical_url'])) {
            $rawCanonicalUrl = $_POST['canonical_url'];
        }
        $canonicalUrl = Validator::sanitize($rawCanonicalUrl, 255);

        if ($canonicalUrl !== '') {
            if (!Validator::url($canonicalUrl) || !preg_match('#^https?://#i', $canonicalUrl)) {
                throw new Exception('Canonical URL is not valid. It must start with http:// or https://. Leave empty to use the page\'s own URL.');
            }
        }

        $robotsTag = 'index, follow';
        if (isset($_POST['robots_tag']) && $_POST['robots_tag'] !== '') {
            $robotsTag = Validator::sanitize($_POST['robots_tag'], 50);
        }
        if (!Validator::inArray($robotsTag, ['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'])) {
            throw new Exception('Invalid robots tag.');
        }

        $rawOgDescription = '';
        if (isset($_POST['og_description'])) {
            $rawOgDescription = $_POST['og_description'];
        }
        $ogDescription = Validator::sanitize($rawOgDescription, 5000);

        $rawTwitterDescription = '';
        if (isset($_POST['twitter_description'])) {
            $rawTwitterDescription = $_POST['twitter_description'];
        }
        $twitterDescription = Validator::sanitize($rawTwitterDescription, 5000);

        // custom HTML fields are root-only; populated above.
        $schemaMarkup = Validator::sanitize($rawSchemaMarkup, 5000);

        if ($schemaMarkup !== '' && json_decode($schemaMarkup) === null) {
            throw new Exception('Schema markup must be valid JSON.');
        }

        $customHeadTags = Validator::sanitize($rawCustomHeadTags, 5000, true);

        $customBody = Validator::sanitize($rawCustomBody, 5000, true);

        $customFooter = Validator::sanitize($rawCustomFooter, 5000, true);

        return [
            'seo_title' => $seoTitle,
            'seo_description' => $seoDescription,
            'canonical_url' => $canonicalUrl,
            'robots_tag' => $robotsTag,
            'og_description' => $ogDescription,
            'twitter_description' => $twitterDescription,
            'schema_markup' => $schemaMarkup,
            'custom_head_tags' => $customHeadTags,
            'custom_body' => $customBody,
            'custom_footer' => $customFooter,
        ];
    }

    /**
     * Turn free text into a lowercase dash-separated slug.
     */
    private function generateSlug(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');

        return $slug;
    }

    /**
     * Return article data for form repopulation including SEO fields from SeoMetaModel.
     */
    private function formDataForArticle(array $article, $seo): array
    {
        if (!is_array($seo)) {
            $seo = [];
        }

        $title = $article['title'];
        if (!isset($title)) {
            $title = '';
        }
        $slug = $article['slug'];
        if (!isset($slug)) {
            $slug = '';
        }
        $excerpt = $article['excerpt'];
        if (!isset($excerpt)) {
            $excerpt = '';
        }
        $content = $article['content'];
        if (!isset($content)) {
            $content = '';
        }
        $thumbnail = $article['thumbnail'];
        if (!isset($thumbnail)) {
            $thumbnail = '';
        }
        $status = $article['status'];
        if (!isset($status)) {
            $status = 'draft';
        }
        $seoTitle = $seo['seo_title'];
        if (!isset($seoTitle)) {
            $seoTitle = '';
        }
        $seoDescription = $seo['seo_description'];
        if (!isset($seoDescription)) {
            $seoDescription = '';
        }
        $canonicalUrl = $seo['canonical_url'];
        if (!isset($canonicalUrl)) {
            $canonicalUrl = '';
        }
        $robotsTag = $seo['robots_tag'];
        if (!isset($robotsTag)) {
            $robotsTag = 'index, follow';
        }
        $ogDescription = $seo['og_description'];
        if (!isset($ogDescription)) {
            $ogDescription = '';
        }
        $twitterDescription = $seo['twitter_description'];
        if (!isset($twitterDescription)) {
            $twitterDescription = '';
        }
        $schemaMarkup = $seo['schema_markup'];
        if (!isset($schemaMarkup)) {
            $schemaMarkup = '';
        }
        $customHeadTags = $seo['custom_head_tags'];
        if (!isset($customHeadTags)) {
            $customHeadTags = '';
        }
        $customBody = $seo['custom_body'];
        if (!isset($customBody)) {
            $customBody = '';
        }
        $customFooter = $seo['custom_footer'];
        if (!isset($customFooter)) {
            $customFooter = '';
        }
        $metaTitle = $article['meta_title'];
        if (!isset($metaTitle)) {
            $metaTitle = '';
        }
        $metaDescription = $article['meta_description'];
        if (!isset($metaDescription)) {
            $metaDescription = '';
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'thumbnail' => $thumbnail,
            'status' => $status,
            'seo_title' => $seoTitle,
            'seo_description' => $seoDescription,
            'canonical_url' => $canonicalUrl,
            'robots_tag' => $robotsTag,
            'og_description' => $ogDescription,
            'twitter_description' => $twitterDescription,
            'schema_markup' => $schemaMarkup,
            'custom_head_tags' => $customHeadTags,
            'custom_body' => $customBody,
            'custom_footer' => $customFooter,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ];
    }

    /**
     * Return blank form data used by the create form and as the base for old input.
     */
    private function emptyFormData(): array
    {
        return [
            'title' => '',
            'slug' => '',
            'excerpt' => '',
            'content' => '',
            'thumbnail' => '',
            'status' => 'draft',
            'seo_title' => '',
            'seo_description' => '',
            'canonical_url' => '',
            'robots_tag' => 'index, follow',
            'og_description' => $this->settingModel->getValue('default_og_desc'),
            'twitter_description' => $this->settingModel->getValue('default_twitter_desc'),
            'schema_markup' => $this->settingModel->getValue('default_schema'),
            'custom_head_tags' => $this->settingModel->getValue('default_custom_head'),
            'custom_body' => $this->settingModel->getValue('default_custom_body'),
            'custom_footer' => $this->settingModel->getValue('default_custom_footer'),
        ];
    }

    /**
     * Copy raw submitted POST values over the base form data for repopulation.
     */
    private function collectOldInput(array $base): array
    {
        $old = $base;

        if (isset($_POST['title'])) {
            $old['title'] = $_POST['title'];
        }
        if (isset($_POST['slug'])) {
            $old['slug'] = $_POST['slug'];
        }
        if (isset($_POST['excerpt'])) {
            $old['excerpt'] = $_POST['excerpt'];
        }
        if (isset($_POST['content'])) {
            $old['content'] = $_POST['content'];
        }
        if (isset($_POST['thumbnail'])) {
            $old['thumbnail'] = $_POST['thumbnail'];
        }
        if (isset($_POST['status'])) {
            $old['status'] = $_POST['status'];
        }
        if (isset($_POST['seo_title'])) {
            $old['seo_title'] = $_POST['seo_title'];
        }
        if (isset($_POST['seo_description'])) {
            $old['seo_description'] = $_POST['seo_description'];
        }
        if (isset($_POST['canonical_url'])) {
            $old['canonical_url'] = $_POST['canonical_url'];
        }
        if (isset($_POST['robots_tag'])) {
            $old['robots_tag'] = $_POST['robots_tag'];
        }
        if (isset($_POST['og_description'])) {
            $old['og_description'] = $_POST['og_description'];
        }
        if (isset($_POST['twitter_description'])) {
            $old['twitter_description'] = $_POST['twitter_description'];
        }
        if (isset($_POST['schema_markup'])) {
            $old['schema_markup'] = $_POST['schema_markup'];
        }
        if (isset($_POST['custom_head_tags'])) {
            $old['custom_head_tags'] = $_POST['custom_head_tags'];
        }
        if (isset($_POST['custom_body'])) {
            $old['custom_body'] = $_POST['custom_body'];
        }
        if (isset($_POST['custom_footer'])) {
            $old['custom_footer'] = $_POST['custom_footer'];
        }

        return $old;
    }

    /**
     * Delete a stored article thumbnail file if it exists.
     */
    private function deleteThumbnailFile(string $thumbnail): void
    {
        if ($thumbnail === '') {
            return;
        }
        if (strpos($thumbnail, '/uploads/articles/') !== 0) {
            return;
        }

        $filename = basename($thumbnail);
        $path = __DIR__ . '/../../public/uploads/articles/' . $filename;
        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Validate and store an uploaded article thumbnail, returning its public path.
     */
    private function handleThumbnailUpload(array $file): string
    {
        return $this->processAndSaveImage($file, 'uploads/articles/', 'article');
    }
}