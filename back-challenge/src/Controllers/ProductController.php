<?php

namespace App\Controllers;

use App\Services\ProductService;
use App\Http\Response;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;

class ProductController
{
    private ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        try {
            $products = $this->service->getAll();
            $response = array_map(fn($dto) => $dto->toArray(), $products);
            Response::json($response);
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    public function show(string $id): void
    {
        try {
            $productDto = $this->service->getById((int) $id);
            Response::json($productDto->toArray());
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    public function store(): void
    {
        try {
            $data = $this->readJsonBody();
            $productDto = $this->service->create($data);
            Response::json($productDto->toArray(), 201);
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    public function update(string $id): void
    {
        try {
            $data = $this->readJsonBody();
            $productDto = $this->service->update((int) $id, $data);
            Response::json($productDto->toArray());
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    public function destroy(string $id): void
    {
        try {
            $this->service->delete((int) $id);
            Response::json(['message' => 'Product successfully removed']);
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    private function readJsonBody(): array
    {
        $body = file_get_contents('php://input');
        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ValidationException(['body' => 'Invalid JSON in the request body']);
        }

        return $data ?? [];
    }

    private function handleError(\Throwable $e): void
    {
        if ($e instanceof NotFoundException) {
            Response::json(['error' => $e->getMessage()], 404);
        } elseif ($e instanceof ValidationException) {
            Response::json(['error' => $e->getMessage(), 'details' => $e->getErrors()], 400);
        } else {
            Response::json(['error' => 'Internal Server Error', 'detail' => $e->getMessage()], 500);
        }
    }
}