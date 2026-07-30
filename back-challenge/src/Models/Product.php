<?php

namespace App\Models;

class Product
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly ?string $createdAt = null,
        public readonly ?string $updatedAt = null,
    ) {
        if ($this->price < 0) {
            throw new \InvalidArgumentException('The price cannot be negative.');
        }
    }

    public static function fromArray(array $fila): self
    {
        return new self(
            id: (int) $fila['id'],
            name: $fila['nombre'],
            description: $fila['descripcion'],
            price: (float) $fila['precio'],
            createdAt: $fila['created_at'] ?? null,
            updatedAt: $fila['updated_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'name'      => $this->name,
            'description' => $this->description,
            'price'      => $this->price,
            'created_at'  => $this->createdAt,
            'updated_at'  => $this->updatedAt,
        ];
    }
}
