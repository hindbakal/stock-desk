<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_items_to_reorder(): void
    {
        Product::factory()->withQuantity(1)->create(['name' => 'Toner cartridge', 'reorder_level' => 3]);
        Product::factory()->withQuantity(50)->create(['name' => 'Copy paper', 'reorder_level' => 3]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['To reorder', 'Toner cartridge'])
            ->assertViewHas('lowStock', fn ($items) => $items->pluck('name')->all() === ['Toner cartridge']);
    }

    public function test_create_product(): void
    {
        $supplier = Supplier::factory()->create();

        $this->post('/products', [
            'sku' => 'PEN-RED', 'name' => 'Red pens', 'unit' => 'box',
            'reorder_level' => 4, 'unit_cost' => '5.99', 'supplier_id' => $supplier->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['sku' => 'PEN-RED', 'quantity' => 0, 'supplier_id' => $supplier->id]);
    }

    public function test_sku_must_be_unique_and_fields_are_required(): void
    {
        Product::factory()->create(['sku' => 'DUP-1']);

        $this->from('/products/create')
            ->post('/products', ['sku' => 'DUP-1'])
            ->assertRedirect('/products/create')
            ->assertSessionHasErrors(['sku', 'name', 'unit', 'reorder_level', 'unit_cost']);
    }

    public function test_quantity_cannot_be_set_through_the_form(): void
    {
        $product = Product::factory()->withQuantity(7)->create();

        $this->put("/products/{$product->id}", [
            'sku' => $product->sku, 'name' => 'Renamed', 'unit' => 'pcs',
            'reorder_level' => 1, 'unit_cost' => 2, 'quantity' => 999,
        ])->assertRedirect();

        $this->assertSame(7, $product->fresh()->quantity);
        $this->assertSame('Renamed', $product->fresh()->name);
    }

    public function test_search_and_low_stock_filter(): void
    {
        Product::factory()->withQuantity(0)->create(['sku' => 'NB-1', 'name' => 'Notebook']);
        Product::factory()->withQuantity(40)->create(['sku' => 'ST-1', 'name' => 'Stapler']);

        $this->get('/products?q=note')->assertSee('Notebook')->assertDontSee('Stapler');
        $this->get('/products?low=1')->assertSee('Notebook')->assertDontSee('Stapler');
    }

    public function test_record_movement_from_the_product_page(): void
    {
        $product = Product::factory()->withQuantity(2)->create();

        $this->post("/products/{$product->id}/movements", ['type' => 'in', 'quantity' => 8, 'note' => 'Delivery'])
            ->assertRedirect("/products/{$product->id}");
        $this->assertSame(10, $product->fresh()->quantity);

        $this->from("/products/{$product->id}")
            ->post("/products/{$product->id}/movements", ['type' => 'out', 'quantity' => 11])
            ->assertSessionHasErrors('quantity');
        $this->assertSame(10, $product->fresh()->quantity);
    }

    public function test_csv_export(): void
    {
        Product::factory()->withQuantity(3)->create(['sku' => 'CSV-1', 'name' => 'Café filters', 'unit_cost' => 4.5, 'reorder_level' => 5]);

        $csv = $this->get('/export/products.csv')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('CSV-1,"Café filters",,3,pcs,5,4.50,13.50,Reorder', $csv);
    }

    public function test_deleting_a_supplier_keeps_its_products(): void
    {
        $supplier = Supplier::factory()->create();
        $product = Product::factory()->create(['supplier_id' => $supplier->id]);

        $this->delete("/suppliers/{$supplier->id}")->assertRedirect('/suppliers');

        $this->assertNull($product->fresh()->supplier_id);
    }
}
