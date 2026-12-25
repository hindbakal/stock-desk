<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Records stock movements and keeps each product's quantity in sync.
 * Every change runs in a transaction with a row lock, so two people
 * shipping the same item at once can't push the stock below zero.
 */
class StockService
{
    public function record(Product $product, string $type, int $quantity, ?string $note = null): StockMovement
    {
        if (! in_array($type, [StockMovement::IN, StockMovement::OUT], true)) {
            throw new InvalidArgumentException("Unknown movement type [{$type}].");
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        return DB::transaction(function () use ($product, $type, $quantity, $note) {
            $locked = Product::query()->lockForUpdate()->findOrFail($product->id);

            if ($type === StockMovement::OUT && $quantity > $locked->quantity) {
                throw new InsufficientStockException(
                    "Only {$locked->quantity} {$locked->unit} of {$locked->sku} in stock."
                );
            }

            $locked->quantity += $type === StockMovement::IN ? $quantity : -$quantity;
            $locked->save();

            $movement = $locked->movements()->create([
                'type' => $type,
                'quantity' => $quantity,
                'balance_after' => $locked->quantity,
                'note' => $note,
            ]);

            $product->setRawAttributes($locked->getAttributes(), true);

            return $movement;
        });
    }
}
