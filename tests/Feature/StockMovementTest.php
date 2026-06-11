<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_stock_in_increases_stock_and_records_movement(): void
    {
        $user = $this->admin();
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($user)
            ->post(route('products.stock.store', $product), [
                'type' => 'in',
                'quantity' => 5,
                'reason' => 'Réapprovisionnement',
            ])
            ->assertRedirect();

        $this->assertEquals(15, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'in',
            'quantity' => 5,
            'stock_after' => 15,
            'reason' => 'Réapprovisionnement',
        ]);
    }

    public function test_stock_out_decreases_stock_and_records_movement(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($this->admin())
            ->post(route('products.stock.store', $product), [
                'type' => 'out',
                'quantity' => 4,
            ])
            ->assertRedirect();

        $this->assertEquals(6, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 4,
            'stock_after' => 6,
        ]);
    }

    public function test_stock_out_cannot_exceed_available_stock(): void
    {
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($this->admin())
            ->post(route('products.stock.store', $product), [
                'type' => 'out',
                'quantity' => 10,
            ])
            ->assertSessionHasErrors('quantity');

        // Le stock n'a pas changé et aucun mouvement n'a été créé
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_movement_requires_valid_type_and_positive_quantity(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($this->admin())
            ->post(route('products.stock.store', $product), [
                'type' => 'invalid',
                'quantity' => 0,
            ])
            ->assertSessionHasErrors(['type', 'quantity']);
    }
}
