<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InsufficientStockException;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    private StockService $stock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stock = app(StockService::class);
    }

    public function test_stock_in_and_out_update_quantity_and_balance(): void
    {
        $product = Product::factory()->create();

        $this->stock->record($product, StockMovement::IN, 10, 'Delivery');
        $out = $this->stock->record($product, StockMovement::OUT, 4);

        $this->assertSame(6, $product->fresh()->quantity);
        $this->assertSame(6, $out->balance_after);
        $this->assertSame(2, $product->movements()->count());
    }

    public function test_cannot_ship_more_than_in_stock(): void
    {
        $product = Product::factory()->withQuantity(3)->create();

        $this->expectException(InsufficientStockException::class);

        try {
            $this->stock->record($product, StockMovement::OUT, 5);
        } finally {
            $this->assertSame(3, $product->fresh()->quantity);
            $this->assertSame(0, StockMovement::count());
        }
    }

    public function test_rejects_an_unknown_movement_type(): void
    {
        $product = Product::factory()->create();

        $this->expectException(InvalidArgumentException::class);
        $this->stock->record($product, 'lost', 1);
    }

    public function test_low_stock_scope_includes_items_at_their_reorder_level(): void
    {
        Product::factory()->withQuantity(5)->create(['sku' => 'AT-LEVEL', 'reorder_level' => 5]);
        Product::factory()->withQuantity(2)->create(['sku' => 'BELOW', 'reorder_level' => 5]);
        Product::factory()->withQuantity(9)->create(['sku' => 'ABOVE', 'reorder_level' => 5]);

        $this->assertEqualsCanonicalizing(['AT-LEVEL', 'BELOW'], Product::lowStock()->pluck('sku')->all());
    }
}
