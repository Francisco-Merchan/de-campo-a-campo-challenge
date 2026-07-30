<?php

namespace App\Services;

use App\Models\Product;
use App\DTOs\ProductWithPriceUsdDTO;
use App\Repositories\ProductRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;

class ProductService
{
    private ProductRepository $repository;
    private float $priceUsd;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;

        $priceUsd = getenv('PRECIO_USD');
        if ($priceUsd === false || !is_numeric($priceUsd)) {
            throw new \RuntimeException('The PRECIO_USD environment variable is undefined or non-numeric.');
        }
        $this->priceUsd = (float) $priceUsd;
    }

    public function getAll(): array
    {
        $products = $this->repository->findAll();
        return array_map([$this, 'toDTO'], $products);
    }

    public function getById(int $id): ProductWithPriceUsdDTO
    {
        $product = $this->repository->findById($id);

        if (!$product) {
            throw new NotFoundException("Product not found");
        }

        return $this->toDTO($product);
    }

    public function create(array $data): ProductWithPriceUsdDTO
    {
        $this->validate($data);

        $product = new Product(
            id: null,
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (float) $data['price'],
        );

        $id = $this->repository->create($product);
        return $this->getById($id);
    }

    public function update(int $id, array $data): ProductWithPriceUsdDTO
    {
        $this->getById($id);
        $this->validate($data);

        $product = new Product(
            id: $id,
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (float) $data['price'],
        );

        $this->repository->update($id, $product);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        $this->repository->delete($id);
    }

    private function toDTO(Product $product): ProductWithPriceUsdDTO
    {
        $priceUsd = round($product->price / $this->priceUsd, 2);
        return new ProductWithPriceUsdDTO($product, $priceUsd);
    }

    private function validate(array $data): void
    {
        $errors = [];

        if (empty($data['name']) || !is_string($data['name'])) {
            $errors['name'] = 'The name is required and must be text.';
        }

        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'The price is mandatory and must be a positive number.';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}