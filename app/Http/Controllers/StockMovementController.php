<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockAdjustmentRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    /**
     * Applique un mouvement de stock (entrée ou sortie) sur un produit.
     *
     * - Met à jour le stock du produit
     * - Trace le mouvement avec le stock résultant (stock_after)
     * - Refuse une sortie qui rendrait le stock négatif
     * Le tout dans une transaction pour rester cohérent.
     */
    public function store(StockAdjustmentRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $quantity = (int) $data['quantity'];

        // Refus d'une sortie supérieure au stock disponible
        if ($data['type'] === 'out' && $quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => "Stock insuffisant : seulement {$product->stock} unité(s) disponible(s).",
            ]);
        }

        DB::transaction(function () use ($product, $data, $quantity, $request) {
            $newStock = $data['type'] === 'in'
                ? $product->stock + $quantity
                : $product->stock - $quantity;

            $product->update(['stock' => $newStock]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'type' => $data['type'],
                'quantity' => $quantity,
                'stock_after' => $newStock,
                'reason' => $data['reason'] ?? null,
            ]);
        });

        $label = $data['type'] === 'in' ? 'Entrée' : 'Sortie';

        return back()->with('success', "{$label} de stock enregistrée. Nouveau stock : {$product->fresh()->stock}.");
    }
}
