<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /** Stock list as CSV (UTF-8 with BOM so Excel opens accents correctly). */
    public function products(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [__('SKU'), __('Name'), __('Supplier'), __('Quantity'), __('Unit'), __('Reorder level'), __('Unit cost'), __('Stock value'), __('Status')]);

            Product::with('supplier')->orderBy('sku')->lazy()->each(function (Product $p) use ($out) {
                fputcsv($out, [
                    $p->sku, $p->name, $p->supplier?->name, $p->quantity, $p->unit,
                    $p->reorder_level, number_format((float) $p->unit_cost, 2, '.', ''),
                    number_format($p->stockValue(), 2, '.', ''),
                    $p->isLow() ? __('Reorder') : __('OK'),
                ]);
            });

            fclose($out);
        }, 'stock-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
