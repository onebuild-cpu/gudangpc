<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\Validator;
use App\Models\ArticleModel;

class AdminBlogController extends Controller
{
    private ArticleModel $articleModel;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->articleModel = new ArticleModel($pdo);
    }

    /**
     * List all articles ordered by created_at desc.
     */
    public function index(): void
    {
        $this->requireAdmin();

        $articles = $this->articleModel->findAll('created_at DESC');

        $this->view('dashboard/articles/index', [
            'pageTitle' => 'Artikel',
            'metaDescription' => 'Kelola artikel blog',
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
            'pageTitle' => 'Buat Artikel',
            'metaDescription' => 'Buat artikel blog baru',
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

        $data = $this->collectInput(0);
        $data['created_by'] = (int) $_SESSION['user_id'];

        // Validate status
        if (isset($data['status'])) {
            $status = $this->sanitizeStatus($data['status']);
        } else {
            $status = 'draft';
        }
        $data['status'] = $status;

        // Handle thumbnail upload
        $thumbnail = '';
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $thumbnail = $this->handleImageUpload($_FILES['thumbnail'], 'articles');
            $data['thumbnail'] = $thumbnail;
        }

        try {
            $newId = $this->articleModel->insert($data);
            $_SESSION['success'] = 'Artikel berhasil dibuat.';
            $this->redirect('/dashboard/articles');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal menyimpan artikel: ' . $e->getMessage();
            $this->redirect('/dashboard/articles/create');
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
            $_SESSION['error'] = 'Artikel tidak ditemukan.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $this->view('dashboard/articles/edit', [
            'pageTitle' => 'Edit Artikel',
            'metaDescription' => 'Edit artikel blog',
            'currentPage' => 'articles',
            'loadSummernote' => true,
            'article' => $article,
            'error' => '',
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
        $data = $this->collectInput(0);
        $data['updated_at'] = date('Y-m-d H:i:s');

        // Validate and set status
        if (isset($data['status'])) {
            $status = $this->sanitizeStatus($data['status']);
        } else {
            $status = 'draft';
        }
        $data['status'] = $status;

        // Handle thumbnail upload (replace if new file uploaded)
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $thumbnail = $this->handleImageUpload($_FILES['thumbnail'], 'articles');
            $data['thumbnail'] = $thumbnail;
        }

        try {
            $this->articleModel->update($id, $data);
            $_SESSION['success'] = 'Artikel berhasil diperbarui.';
            $this->redirect('/dashboard/articles');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal memperbarui artikel: ' . $e->getMessage();
            $this->redirect("/dashboard/articles/edit/$id");
        }
    }

    /**
     * Delete an article.
     */
    public function delete(string $id): void
    {
        $this->requireAdmin();

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        try {
            $this->articleModel->delete($id);
            $_SESSION['success'] = 'Artikel berhasil dihapus.';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal menghapus artikel: ' . $e->getMessage();
        }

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
            $_SESSION['error'] = 'Artikel tidak ditemukan.';
            $this->redirect('/dashboard/articles');
            return;
        }

        $newStatus = 'draft';
if ($article['status'] === 'published') {
    $newStatus = 'published';
}
        $this->articleModel->update($id, ['status' => $newStatus]);
        $_SESSION['success'] = 'Status artikel diubah menjadi ' . ucfirst($newStatus) . '.';
        $this->redirect('/dashboard/articles');
    }

    private function sanitizeStatus(string $status): string
    {
        $allowed = ['draft', 'published'];
        if (in_array($status, $allowed)) {
            return $status;
        }
        return 'draft';
    }

private function collectInput(int $maxLength = 0): array
    {
        $data = [
            'title' => $this->sanitize($_POST['title']),
            'slug' => $this->sanitize($_POST['slug']),
            'excerpt' => $this->sanitize($_POST['excerpt']),
            'content' => $_POST['content'],
            'thumbnail' => '',
            'status' => $_POST['status'],
            'seo_title' => $_POST['seo_title'],
            'seo_description' => $_POST['seo_description'],
            'canonical_url' => $_POST['canonical_url'],
            'robots_tag' => $_POST['robots_tag'],
            'og_description' => $_POST['og_description'],
            'twitter_description' => $_POST['twitter_description'],
            'schema_markup' => $_POST['schema_markup'],
            'meta_title' => $_POST['meta_title'],
            'meta_description' => $_POST['meta_description'],
        ];

        // Auto-generate slug from title if empty
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['title']);
        }

        return $data;
    }

    private function generateSlug(string $title): string
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }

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
            'robots_tag' => 'index',
            'og_description' => '',
            'twitter_description' => '',
            'schema_markup' => '',
            'meta_title' => '',
            'meta_description' => '',
        ];
    }
}