<?php

require_once BASE_PATH . '/config/Database.php';

/**
 * Modèle Boisson — couche d'accès aux données (PDO)
 *
 * Chaque méthode publique correspond à une opération CRUD :
 *   findAll()             → READ   (liste complète)
 *   findById(int $id)     → READ   (un seul enregistrement)
 *   create(...)           → CREATE
 *   update(...)           → UPDATE
 *   delete(int $id)       → DELETE
 */
class Boisson
{
    private PDO    $db;
    private string $table = 'boissons';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------ READ

    /**
     * Retourne toutes les boissons, triées par id décroissant.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Retourne une boisson par son identifiant, ou false si introuvable.
     *
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ----------------------------------------------------------------- CREATE

    /**
     * Insère une nouvelle boisson.
     */
    public function create(string $name, float $price, int $quantity): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (name, price, quantity)
             VALUES (:name, :price, :quantity)"
        );

        return $stmt->execute([
            ':name'     => $name,
            ':price'    => $price,
            ':quantity' => $quantity,
        ]);
    }

    // ----------------------------------------------------------------- UPDATE

    /**
     * Met à jour une boisson existante.
     */
    public function update(int $id, string $name, float $price, int $quantity): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET name = :name, price = :price, quantity = :quantity
             WHERE id = :id"
        );

        return $stmt->execute([
            ':name'     => $name,
            ':price'    => $price,
            ':quantity' => $quantity,
            ':id'       => $id,
        ]);
    }

    // ----------------------------------------------------------------- DELETE

    /**
     * Supprime une boisson par son identifiant.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
