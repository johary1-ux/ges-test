<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Compte admin de démo
        $admin = User::factory()->create([
            'name' => 'Admin Biloki',
            'email' => 'admin@biloki.fr',
        ]);

        // Catégories
        $categories = Category::factory(6)->create();

        // Produits répartis dans les catégories
        $products = Product::factory(40)
            ->recycle($categories)
            ->create();

        // Quelques produits sous le seuil d'alerte
        Product::factory(8)
            ->recycle($categories)
            ->lowStock()
            ->create();

        // Clients
        Customer::factory(25)->create();

        // Mouvements de stock cohérents : pour chaque produit, on rejoue
        // quelques mouvements en partant de 0 jusqu'au stock actuel.
        $products->take(20)->each(function (Product $product) use ($admin) {
            $running = 0;
            $target = $product->stock;

            // Réception initiale
            $initial = max($target, 1);
            $running += $initial;
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $admin->id,
                'type' => 'in',
                'quantity' => $initial,
                'stock_after' => $running,
                'reason' => 'Réception initiale',
            ]);

            // Une sortie (vente/perte) pour retomber sur le stock cible
            if ($running > $target) {
                $out = $running - $target;
                $running -= $out;
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type' => 'out',
                    'quantity' => $out,
                    'stock_after' => $running,
                    'reason' => 'Sortie de stock',
                ]);
            }
        });
    }
}
