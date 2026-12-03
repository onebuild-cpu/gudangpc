<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\Validator;
use App\Models\BrandModel;
use App\Models\SeoMetaModel;
use App\Models\SettingModel;
use Exception;

/**
 * Manages catalog brands for admins and root users.
 */
class AdminBrandController extends Controller
{
    private BrandModel $brandModel;
    private SeoMetaModel $seoMetaModel;
    private SettingModel $settingModel;

    /**
     * Inject the database connection and build the brand and SEO models.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->brandModel = new BrandModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
        $this->settingModel = new SettingModel($pdo);
    }

    /**
     * List all brands ordered by name.
     */
    public function index(): void
    {
        $this->requireAdmin();

        $brands = $this->brandModel->findAll('name ASC');

        $this->view('dashboard/brands/index', [
            'pageTitle' => 'Brands',
            'metaDescription' => 'Manage product brands',
            'currentPage' => 'brands',
            'brands' => $brands,
        ]);
    }

    /**
     * Show the create brand form.
     */
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('dashboard/brands/create', [
            'pageTitle' => 'Create Brand',
            'metaDescription' => 'Create a new product brand',
            'currentPage' => 'brands',
            'loadSummernote' => true,
            'error' => '',
            'old' => $this->emptyFormData(),
        ]);
    }

    /**
     * Create a new brand from the submitted form.
     */
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/brands');
            return;
        }

        CsrfProtection::requireValidToken();

        $newFile = '';
        try {
            $data = $this->collectInput(0);
            $data['created_by'] = (int) $_SESSION['user_id'];

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleLogoUpload($_FILES['logo']);
                $data['logo'] = $newFile;
            }

            $newId = $this->brandModel->insert($data);
            $this->seoMetaModel->saveMeta('brand', $newId, $seoData);
            $_SESSION['success'] = 'Brand created successfully.';
            $this->redirect('/dashboard/brands');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteLogoFile($newFile);
            }
            $this->view('dashboard/brands/create', [
                'pageTitle' => 'Create Brand',
                'metaDescription' => 'Create a new product brand',
                'currentPage' => 'brands',
                'loadSummernote' => true,
                'error' => $e->getMessage(),
                'old' => $this->collectOldInput($this->emptyFormData()),
            ]);
        }
    }

    /**
     * Show the edit brand form.
     */
    public function edit(string $id): void
    {
        $this->requireAdmin();

        $id = (int) $id;
        $brand = $this->brandModel->findById($id);

        if (!$brand) {
            $_SESSION['error'] = 'Brand not found.';
            $this->redirect('/dashboard/brands');
            return;
        }

        $seo = $this->seoMetaModel->findByMeta('brand', $id);
        $seo = $this->normaliseSeoForForm($seo);

        $this->view('dashboard/brands/edit', [
            'pageTitle' => 'Edit Brand',
            'metaDescription' => 'Edit a product brand',
            'currentPage' => 'brands',
            'loadSummernote' => true,
            'brand' => $brand,
            'error' => '',
            'seoMeta' => $seo,
            'old' => $this->formDataForBrand($brand),
        ]);
    }

    /**
     * Update an existing brand from the submitted form.
     */
    public function update(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/brands');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $brand = $this->brandModel->findById($id);

        if (!$brand) {
            $_SESSION['error'] = 'Brand not found.';
            $this->redirect('/dashboard/brands');
            return;
        }

        $newFile = '';
        try {
            $data = $this->collectInput($id);
            $data['updated_by'] = (int) $_SESSION['user_id'];

            $seoData = $this->collectSeoInput($data['slug']);

            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $newFile = $this->handleLogoUpload($_FILES['logo']);
                $data['logo'] = $newFile;
            }

            $this->brandModel->update($id, $data);
            if ($newFile !== '') {
                $oldLogo = '';
                if (isset($brand['logo'])) {
                    $oldLogo = (string) $brand['logo'];
                }
                $this->deleteLogoFile($oldLogo);
            }
            $this->seoMetaModel->saveMeta('brand', $id, $seoData);
            $_SESSION['success'] = 'Brand updated successfully.';
            $this->redirect('/dashboard/brands');
        } catch (Exception $e) {
            if ($newFile !== '') {
                $this->deleteLogoFile($newFile);
            }
            $seo = $this->seoMetaModel->findByMeta('brand', $id);
            $seo = $this->normaliseSeoForForm($seo);
            $this->view('dashboard/brands/edit', [
                'pageTitle' => 'Edit Brand',
                'metaDescription' => 'Edit a product brand',
                'currentPage' => 'brands',
                'loadSummernote' => true,
                'brand' => $brand,
                'error' => $e->getMessage(),
                'seoMeta' => $seo,
                'old' => $this->collectOldInput($this->formDataForBrand($brand)),
            ]);
        }
    }

    /**
     * Delete a brand and its SEO meta.
     */
    public function delete(string $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/brands');
            return;
        }

        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $brand = $this->brandModel->findById($id);

        if (!$brand) {
            $_SESSION['error'] = 'Brand not found.';
            $this->redirect('/dashboard/brands');
            return;
        }

        $oldLogo = '';
        if (isset($brand['logo'])) {
            $oldLogo = (string) $brand['logo'];
        }

        try {
            $this->brandModel->delete($id);
        } catch (Exception $e) {
            $_SESSION['error'] = 'Could not delete: ' . $e->getMessage();
            $this->redirect('/dashboard/brands');
            return;
        }

        $_SESSION['success'] = 'Brand deleted successfully.';

        try {
            $seo = $this->seoMetaModel->findByMeta('brand', $id);
            if ($seo) {
                $this->seoMetaModel->delete((int) $seo['id']);
            }
        } catch (Exception $e) {
            error_log('SEO meta delete failed for brand ' . $id . ': ' . $e->getMessage());
            $_SESSION['warning'] = 'Record deleted, but its SEO meta could not be removed.';
        }

        $this->deleteLogoFile($oldLogo);
        $this->redirect('/dashboard/brands');
    }

    /**
     * Validate submitted form fields and return brand data.
     */
    private function collectInput(int $ignoreId): array
    {
        $rawName = '';
        if (isset($_POST['name'])) {
            $rawName = $_POST['name'];
        }
        $name = Validator::sanitize($rawName, 100);

        if ($name === '') {
            throw new Exception('Brand name is required.');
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
            throw new Exception('Brand slug is required.');
        }

        if ($this->brandModel->slugExists($slug, $ignoreId)) {
            throw new Exception('Slug is already in use.');
        }
        if (\App\Core\ReservedSlugs::isReserved($slug)) {
            throw new Exception('This slug is reserved. Please choose another.');
        }

        $rawWebsiteUrl = '';
        if (isset($_POST['website_url'])) {
            $rawWebsiteUrl = $_POST['website_url'];
        }
        $websiteUrl = Validator::sanitize($rawWebsiteUrl, 255);
        if ($websiteUrl !== '' && !Validator::url($websiteUrl)) {
            throw new Exception('Website URL is not valid.');
        }

        $rawDescription = '';
        if (isset($_POST['description'])) {
            $rawDescription = $_POST['description'];
        }
        $description = Validator::sanitize($rawDescription, 999999999, true);

        $status = 'draft';
        if (isset($_POST['status']) && $_POST['status'] !== '') {
            $status = Validator::sanitize($_POST['status'], 20);
        }
        if (!Validator::inArray($status, ['draft', 'published'])) {
            throw new Exception('Invalid status.');
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'website_url' => $websiteUrl,
            'description' => $description,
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
            'website_url' => '',
            'description' => '',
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
        if (isset($_POST['website_url'])) {
            $old['website_url'] = $_POST['website_url'];
        }
        if (isset($_POST['description'])) {
            $old['description'] = $_POST['description'];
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
     * Build the old form data for the edit view from a brand.
     */
    private function formDataForBrand(array $brand): array
    {
        $old = [
            'name' => '',
            'slug' => '',
            'website_url' => '',
            'description' => '',
            'status' => 'draft',
        ];

        if (isset($brand['name'])) {
            $old['name'] = $brand['name'];
        }
        if (isset($brand['slug'])) {
            $old['slug'] = $brand['slug'];
        }
        if (isset($brand['website_url'])) {
            $old['website_url'] = $brand['website_url'];
        }
        if (isset($brand['description'])) {
            $old['description'] = $brand['description'];
        }
        if (isset($brand['status'])) {
            $old['status'] = $brand['status'];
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
     * Delete a stored brand logo file if it exists.
     */
    private function deleteLogoFile(string $logo): void
    {
        if ($logo === '') {
            return;
        }
        if (strpos($logo, '/uploads/brands/') !== 0) {
            return;
        }

        $filename = basename($logo);
        $path = __DIR__ . '/../../public/uploads/brands/' . $filename;
        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Validate and store an uploaded brand logo, returning its public path.
     */
    private function handleLogoUpload(array $file): string
    {
        return $this->processAndSaveImage($file, 'uploads/brands/', 'brand');
    }
}
