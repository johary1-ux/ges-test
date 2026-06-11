<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Tableau de bord : KPIs de la gestion produits/stock/clients.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'categories' => Category::count(),
                'customers' => Customer::count(),
                'low_stock' => Product::lowStock()->count(),
                'stock_value' => round(
                    (float) Product::sum(DB::raw('price * stock')),
                    2,
                ),
            ],
            // Produits en alerte de stock (les plus critiques d'abord)
            'low_stock_products' => Product::lowStock()
                ->with('category:id,name')
                ->orderBy('stock')
                ->limit(5)
                ->get(['id', 'name', 'sku', 'stock', 'low_stock_threshold', 'category_id']),
            // Derniers mouvements de stock
            'recent_movements' => StockMovement::with(['product:id,name', 'user:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
