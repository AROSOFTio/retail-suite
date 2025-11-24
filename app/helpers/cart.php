<?php
declare(strict_types=1);

class CartSession
{
    private const KEY = 'cart';

    public function items(): array
    {
        return $_SESSION[self::KEY]['items'] ?? [];
    }

    public function add(int $productId, string $name, float $price, int $quantity = 1): void
    {
        $cart = $_SESSION[self::KEY]['items'] ?? [];
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $productId,
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
            ];
        }

        $_SESSION[self::KEY]['items'] = $cart;
    }

    public function update(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($productId);
            return;
        }

        if (isset($_SESSION[self::KEY]['items'][$productId])) {
            $_SESSION[self::KEY]['items'][$productId]['quantity'] = $quantity;
        }
    }

    public function remove(int $productId): void
    {
        if (isset($_SESSION[self::KEY]['items'][$productId])) {
            unset($_SESSION[self::KEY]['items'][$productId]);
        }
    }

    public function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }

    public function total(): float
    {
        return array_reduce($this->items(), function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0.0);
    }
}
