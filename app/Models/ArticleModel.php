<?php
namespace App\Models;

use PDO;
use App\Core\Model;

class ArticleModel extends Model
{
    protected string $table = 'articles';
    protected bool $timestamps = true;

    /**
     * Get all articles ordered by created_at desc.
     */
    public function findAll(string $order = 'created_at DESC'): array
    {
        $stmt = $this->pdo->prepare("SELECT id, title, slug, excerpt, content, thumbnail, status, created_at, updated_at FROM {$this->table} {$order}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get article by ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, title, slug, excerpt, content, thumbnail, status, created_at, updated_at FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return $row;
        }
        return null;
    }

    /**
     * Get article by slug.
     */
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, title, slug, excerpt, content, thumbnail, status, created_at, updated_at FROM {$this->table} WHERE slug = ?");
        $stmt->execute([$slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return $row;
        }
        return null;
    }

    /**
     * Insert new article.
     */
    public function insert(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (title, slug, excerpt, content, thumbnail, status, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = $this->pdo->prepare($sql);
        $thumbnail = '';
        if (isset($data['thumbnail'])) {
            $thumbnail = $data['thumbnail'];
        }
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['excerpt'],
            $data['content'],
            $thumbnail,
            $data['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update article by ID.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET title = ?, slug = ?, excerpt = ?, content = ?, thumbnail = ?, status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $thumbnail = '';
        if (isset($data['thumbnail'])) {
            $thumbnail = $data['thumbnail'];
        }
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['excerpt'],
            $data['content'],
            $thumbnail,
            $data['status'],
            $id,
        ]);
        return $stmt->execute([$id]);
    }

    /**
     * Delete article by ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}