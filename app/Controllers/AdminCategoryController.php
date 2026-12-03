<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\Validator;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\SeoMetaModel;
use App\Models\SettingModel;
use Exception;

/**
 * Manages catalog categories for admins and root users.
 */
class AdminCategoryController extends Controller
{
    private CategoryModel $categoryModel;
    private ProductModel $productModel;
    private SeoMetaModel $seoMetaModel;
    private SettingModel $settingModel;

    /**
     * Inject the database connection and build the category and SEO models.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->categoryModel = new CategoryModel($pdo);
        $this->productModel = new ProductModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
        $this->settingModel = new SettingModel($pdo);
    }

    /**
     * List all categories ordered by sort order, then name.
     */
    public function index(): void
    {
        $this->requireAdmin();

        $categories = $this->categoryModel->findAllOrdered();

        $this->view('dashboard/categories/index', [
            'pageTitle' => 'Categories',
            'metaDescription' => 'Manage product categories',
            'currentPage' => 'categories',
            'categories' => $categories,
        ]);
    }

    /**
     * Show the create category form.
     */
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('dashboard/categories/create', [
            'pageTitle' => 'Create Category',
            'metaDescription' => 'Create a new product category',
            'currentPage' => 'categories',
            'loadSummernote' => true,
            'error' => '',
            'old' => $this->emptyFormData(),
        ]);
    }

    /**
     * Create a new category from the submitted form.
     */
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/categories');
            return;
        }

        CsrfProtection::requireValidToken();

        $newFile = '';
        try {
            $data = $this->collectInput(0);

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleImageUpload($_FILES['image']);
                $data['image'] = $newFile;
            }

            $id = $this->categoryModel->insert($data);
            $this->seoMetaModel->saveMeta('category', $id, $seoData);
            $_SESSION['success'] = 'Category created successfully.';
            $this->redirect('/dashboard/categories');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteImageFile($newFile);
            }
            $this->view('dashboard/categories/create', [
                'pageTitle' => 'Create Category',
                'metaDescription' => 'Create a new product category',
                'currentPage' => 'categories',
                'loadSummernote' => true,
                'error' => $e->getMessage(),
                'old' => $this->collectOldInput($this->emptyFormData()),
            ]);
        }
    }

    /**
     * Show the edit category form.
     */
    public function edit(string $id): void
    {
        $this->requireAdmin();

        $id = (int) $id;
        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            $this->redirect('/dashboard/categories');
            return;
        }

        $seo = $this->seoMetaModel->findByMeta('category', $id);
        $seo = $this->normaliseSeoForForm($seo);

        $this->view('dashboard/categories/edit', [
            'pageTitle' => 'Edit Category',
            'metaDescription' => 'Edit a product category',
            'currentPage' => 'categories',
            'loadSummernote' => true,
            'category' => $category,
            'error' => '',
            'seoMeta' => $seo,
            'old' => $this->formDataForCategory($category),
        ]);
    }

    /**
     * Update an existing category from the submitted form.
     */
    public function update(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/categories');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            $this->redirect('/dashboard/categories');
            return;
        }

        $newFile = '';
        try {
            $data = $this->collectInput($id);

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleImageUpload($_FILES['image']);
                $data['image'] = $newFile;
            }

            $this->categoryModel->update($id, $data);
            if ($newFile !== '') {
                $oldImage = '';
                if (isset($category['image'])) {
                    $oldImage = (string) $category['image'];
                }
                $this->deleteImageFile($oldImage);
            }
            $this->seoMetaModel->saveMeta('category', $id, $seoData);
            $_SESSION['success'] = 'Category updated successfully.';
            $this->redirect('/dashboard/categories');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteImageFile($newFile);
            }
            $seo = $this->seoMetaModel->findByMeta('category', $id);
            $seo = $this->normaliseSeoForForm($seo);
            $this->view('dashboard/categories/edit', [
                'pageTitle' => 'Edit Category',
                'metaDescription' => 'Edit a product category',
                'currentPage' => 'categories',
                'loadSummernote' => true,
                'category' => $category,
                'error' => $e->getMessage(),
                'seoMeta' => $seo,
                'old' => $this->collectOldInput($this->formDataForCategory($category)),
            ]);
        }
    }

    /**
     * Delete a category.
     */
    public function delete(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/categories');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            $this->redirect('/dashboard/categories');
            return;
        }

        if ($this->productModel->countByCategoryId($id) > 0) {
            $_SESSION['error'] = 'Cannot delete: products still use this category.';
            $this->redirect('/dashboard/categories');
            return;
        }

        if ($this->categoryModel->countByParentId($id) > 0) {
            $_SESSION['error'] = 'Cannot delete: subcategories still use this category.';
            $this->redirect('/dashboard/categories');
            return;
        }

        $oldImage = '';
        if (isset($category['image'])) {
            $oldImage = (string) $category['image'];
        }

        try {
            $this->categoryModel->delete($id);
        } catch (Exception $e) {
            $_SESSION['error'] = 'Could not delete: ' . $e->getMessage();
            $this->redirect('/dashboard/categories');
            return;
        }

        $_SESSION['success'] = 'Category deleted successfully.';

        try {
            $seo = $this->seoMetaModel->findByMeta('category', $id);
            if ($seo) {
                $this->seoMetaModel->delete((int) $seo['id']);
            }
        } catch (Exception $e) {
            error_log('SEO meta delete failed for category ' . $id . ': ' . $e->getMessage());
            $_SESSION['warning'] = 'Record deleted, but its SEO meta could not be removed.';
        }

        $this->deleteImageFile($oldImage);
        $this->redirect('/dashboard/categories');
    }

    /**
     * Validate submitted form fields and return category data.
     */
    private function collectInput(int $ignoreId): array
    {
        $rawName = '';
        if (isset($_POST['name'])) {
            $rawName = $_POST['name'];
        }
        $name = Validator::sanitize($rawName, 100);

        if ($name === '') {
            throw new Exception('Category name is required.');
        }

        $rawSlug = '';
        if (isset($_POST['slug'])) {
            $rawSlug = $_POST['slug'];
        }
        $slug = $this->generateSlug($rawSlug);
        if ($slug === '') {
            $slug = $this->generateSlug($name);
        }
        if ($slug === '') {
            throw new Exception('Category slug is required.');
        }

        if (\App\Core\ReservedSlugs::isReserved($slug)) {
            throw new Exception('This slug is reserved. Please choose another.');
        }

        if ($this->categoryModel->slugExists($slug, $ignoreId)) {
            throw new Exception('Slug is already in use.');
        }

        $rawDescription = '';
        if (isset($_POST['description'])) {
            $rawDescription = $_POST['description'];
        }
        $description = Validator::sanitize($rawDescription, 999999999, true);

        $rawImageAlt = '';
        if (isset($_POST['image_alt'])) {
            $rawImageAlt = $_POST['image_alt'];
        }
        $imageAlt = Validator::sanitize($rawImageAlt, 255);

        $sortOrder = 0;
        if (isset($_POST['sort_order']) && $_POST['sort_order'] !== '') {
            if (!Validator::integer($_POST['sort_order'])) {
                throw new Exception('Sort order must be an integer.');
            }
            $sortOrder = (int) $_POST['sort_order'];
        }

        $status = 'draft';
        if (isset($_POST['status']) && $_POST['status'] !== '') {
            $status = $_POST['status'];
        }
        if (!Validator::inArray($status, ['draft', 'published'])) {
            throw new Exception('Invalid status.');
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image_alt' => $imageAlt,
            'sort_order' => $sortOrder,
            'status' => $status,
        ];
    }

    /**
     * Validate submitted SEO fields and return SEO meta data.
     */
    private function collectSeoInput(string $slug): array
    {
        $isRoot = isset($_SESSION['role']) && $_SESSION['role'] === 'root';

        $seoData = [];

        if (isset($_POST['seo_title'])) {
            $seoData['seo_title'] = Validator::sanitize($_POST['seo_title'], 255);
        }

        if (isset($_POST['seo_description'])) {
            $seoData['seo_description'] = Validator::sanitize($_POST['seo_description'], 5000);
        }

        if (isset($_POST['canonical_url'])) {
            $canonicalUrl = Validator::sanitize($_POST['canonical_url'], 255);
            if ($canonicalUrl !== '') {
                if (!Validator::url($canonicalUrl) || !preg_match('#^https?://#i', $canonicalUrl)) {
                    throw new Exception('Canonical URL is not valid. It must start with http:// or https://. Leave empty to use the page\'s own URL.');
                }
            }
            $seoData['canonical_url'] = $canonicalUrl;
        }

        if (isset($_POST['robots_tag'])) {
            $robotsTag = 'index, follow';
            if ($_POST['robots_tag'] !== '') {
                $robotsTag = Validator::sanitize($_POST['robots_tag'], 50);
            }
            if (!Validator::inArray($robotsTag, ['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'])) {
                throw new Exception('Invalid robots tag.');
            }
            $seoData['robots_tag'] = $robotsTag;
        }

        if (isset($_POST['og_title'])) {
            $seoData['og_title'] = Validator::sanitize($_POST['og_title'], 255);
        }

        if (isset($_POST['og_description'])) {
            $seoData['og_description'] = Validator::sanitize($_POST['og_description'], 5000);
        }

        if (isset($_POST['twitter_title'])) {
            $seoData['twitter_title'] = Validator::sanitize($_POST['twitter_title'], 255);
        }

        if (isset($_POST['twitter_description'])) {
            $seoData['twitter_description'] = Validator::sanitize($_POST['twitter_description'], 5000);
        }

        if ($isRoot) {
            if (isset($_POST['schema_markup'])) {
                $seoData['schema_markup'] = $this->cleanSchemaMarkup((string) $_POST['schema_markup']);
            }

            if (isset($_POST['custom_head_tags'])) {
                $seoData['custom_head_tags'] = Validator::sanitize($_POST['custom_head_tags'], 5000, true);
            }

            if (isset($_POST['custom_body'])) {
                $seoData['custom_body'] = Validator::sanitize($_POST['custom_body'], 5000, true);
            }

            if (isset($_POST['custom_footer'])) {
                $seoData['custom_footer'] = Validator::sanitize($_POST['custom_footer'], 5000, true);
            }
        }

        return $seoData;
    }

    /**
     * Strip an optional outer script wrapper and validate the JSON-LD payload.
     */
    private function cleanSchemaMarkup(string $raw): string
    {
        $value = trim($raw);

        if ($value === '') {
            return '';
        }

        if (preg_match('/^<script\b[^>]*>(.*)<\/script>$/is', $value, $matches) === 1) {
            $value = trim($matches[1]);
        }

        if ($value === '') {
            return '';
        }

        json_decode($value);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Schema markup must be valid JSON.');
        }

        return $value;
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
     * Return the blank form data used by the create form and as the base for old input.
     */
    private function emptyFormData(): array
    {
        return [
            'name' => '',
            'slug' => '',
            'description' => '',
            'image_alt' => '',
            'status' => 'draft',
            'seo_title' => '',
            'seo_description' => '',
            'canonical_url' => '',
            'robots_tag' => 'index, follow',
            'og_description' => '',
            'twitter_description' => '',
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

        if (isset($_POST['name'])) {
            $old['name'] = $_POST['name'];
        }
        if (isset($_POST['slug'])) {
            $old['slug'] = $_POST['slug'];
        }
        if (isset($_POST['description'])) {
            $old['description'] = $_POST['description'];
        }
        if (isset($_POST['image_alt'])) {
            $old['image_alt'] = $_POST['image_alt'];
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
     * Build the old form data for the edit view from a category.
     */
    private function formDataForCategory(array $category): array
    {
        $old = [
            'name' => '',
            'slug' => '',
            'description' => '',
            'image_alt' => '',
            'status' => 'draft',
        ];

        if (isset($category['name'])) {
            $old['name'] = $category['name'];
        }
        if (isset($category['slug'])) {
            $old['slug'] = $category['slug'];
        }
        if (isset($category['description'])) {
            $old['description'] = $category['description'];
        }
        if (isset($category['status'])) {
            $old['status'] = $category['status'];
        }
        if (isset($category['image_alt'])) {
            $old['image_alt'] = $category['image_alt'];
        }

        return $old;
    }

    /**
     * Clear legacy default descriptions so the form leaves them empty.
     */
    private function normaliseSeoForForm(?array $seo): ?array
    {
        if ($seo === null) {
            return null;
        }

        $legacyDefaults = [
            'Edit a product brand',
            'Create a new product brand',
            'Edit a product category',
            'Create a new product category',
        ];

        if (isset($seo['og_description'])) {
            if (in_array((string) $seo['og_description'], $legacyDefaults, true)) {
                $seo['og_description'] = '';
            }
        }
        if (isset($seo['twitter_description'])) {
            if (in_array((string) $seo['twitter_description'], $legacyDefaults, true)) {
                $seo['twitter_description'] = '';
            }
        }

        return $seo;
    }

    /**
     * Validate and store an uploaded category image, returning its public path.
     */
    private function handleImageUpload(array $file): string
    {
        return $this->processAndSaveImage($file, 'uploads/categories/', 'category');
    }

    /**
     * Delete a stored category image file if it exists.
     */
    private function deleteImageFile(string $image): void
    {
        if ($image === '') {
            return;
        }
        if (strpos($image, '/uploads/categories/') !== 0) {
            return;
        }

        $filename = basename($image);
        $path = __DIR__ . '/../../public/uploads/categories/' . $filename;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
