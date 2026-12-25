<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InsufficientStockException;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function store(Request $request, Product $product, StockService $stock): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in([StockMovement::IN, StockMovement::OUT])],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [], [
            'type' => __('Movement'),
            'quantity' => __('Quantity'),
            'note' => __('Note'),
        ]);

        try {
            $stock->record($product, $data['type'], (int) $data['quantity'], $data['note'] ?? null);
        } catch (InsufficientStockException) {
            return back()->withInput()->withErrors([
                'quantity' => __('Only :count in stock.', ['count' => $product->fresh()->quantity]),
            ]);
        }

        return redirect()->route('products.show', $product)->with('status', __('Stock updated.'));
    }
}
