<?php

namespace App\DTOs;

use App\Models\Product;

class ProductWithPriceUsdDTO
{
    public function __construct(
        public readonly Product $product,
        public readonly float $priceUsd,
    ) {}

    public function toArray(): array
    {
        return [
            ...$this->product->toArray(),
            'price_usd' => $this->priceUsd,
        ];
    }
}