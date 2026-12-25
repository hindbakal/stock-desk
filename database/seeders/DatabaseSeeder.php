<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Demo data: a small office-supply store in Winnipeg. */
    public function run(StockService $stock): void
    {
        $prairie = Supplier::create(['name' => 'Prairie Office Supply', 'email' => 'orders@prairie.example', 'phone' => '204-555-0142']);
        $redRiver = Supplier::create(['name' => 'Red River Paper Co.', 'email' => 'sales@redriver.example', 'phone' => '204-555-0187']);

        $items = [
            ['PAP-A4', 'Copy paper, letter (500 sheets)', 'ream', 40, 10, 7.49, $redRiver, [[StockMovement::OUT, 28, 'Monthly office order']]],
            ['PEN-BLU', 'Ballpoint pens, blue (box of 12)', 'box', 25, 8, 5.99, $prairie, [[StockMovement::OUT, 19, 'School supply drive']]],
            ['TON-HP26', 'Toner cartridge HP 26A', 'pcs', 6, 3, 89.00, $prairie, [[StockMovement::OUT, 4, 'Printer room']]],
            ['NB-SPIRAL', 'Spiral notebook, 200 pages', 'pcs', 60, 15, 3.25, $redRiver, [[StockMovement::OUT, 12, 'Front desk']]],
            ['ENV-10', 'Envelopes #10 (box of 500)', 'box', 8, 2, 24.50, $redRiver, []],
            ['STP-STD', 'Staples, standard (5000)', 'box', 30, 10, 2.99, $prairie, [[StockMovement::OUT, 22, 'Accounting team']]],
        ];

        foreach ($items as [$sku, $name, $unit, $start, $reorder, $cost, $supplier, $moves]) {
            $product = Product::create([
                'sku' => $sku, 'name' => $name, 'unit' => $unit,
                'reorder_level' => $reorder, 'unit_cost' => $cost, 'supplier_id' => $supplier->id,
            ]);
            $stock->record($product, StockMovement::IN, $start, 'Opening stock');
            foreach ($moves as [$type, $qty, $note]) {
                $stock->record($product, $type, $qty, $note);
            }
        }
    }
}
