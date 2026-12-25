<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'unitsInStock' => (int) Product::sum('quantity'),
            'stockValue' => (float) Product::query()->selectRaw('COALESCE(SUM(quantity * unit_cost), 0) AS v')->value('v'),
            'lowStock' => Product::lowStock()->with('supplier')->orderBy('quantity')->get(),
            'recent' => StockMovement::with('product')->latest('id')->limit(8)->get(),
        ]);
    }
}
