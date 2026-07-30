<?php

namespace App\Repositories;

use PDO;
use App\Models\Product;

class ProductRepository
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function findAll(): array
  {
    $stmt = $this->pdo->query('SELECT * FROM productos ORDER BY id DESC');
    $rows = $stmt->fetchAll();
    return array_map([Product::class, 'fromArray'], $rows);
  }

  public function findById(int $id): ?Product
  {
    $stmt = $this->pdo->prepare('SELECT * FROM productos WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ? Product::fromArray($row) : null;
  }

  public function create(Product $product): int
  {
    $stmt = $this->pdo->prepare(
      'INSERT INTO productos (nombre, descripcion, precio) VALUES (:name, :description, :price)'
    );
    $stmt->execute([
      'name'      => $product->name,
      'description' => $product->description,
      'price'      => $product->price,
    ]);

    return (int) $this->pdo->lastInsertId();
  }

  public function update(int $id, Product $product): bool
  {
    $stmt = $this->pdo->prepare(
      'UPDATE productos 
          SET nombre = :name, descripcion = :description, precio = :price, updated_at = CURRENT_TIMESTAMP 
          WHERE id = :id'
    );

    return $stmt->execute([
      'name'      => $product->name,
      'description' => $product->description,
      'price'      => $product->price,
      'id'          => $id,
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare('DELETE FROM productos WHERE id = :id');
    return $stmt->execute(['id' => $id]);
  }
}
