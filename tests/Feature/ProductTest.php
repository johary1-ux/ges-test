<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_is_redirected_from_products(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_index_lists_products(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('products.index'))
            ->assertOk()
            ->assertInertia(
                fn ($page) => $page
                    ->component('Products/Index')
                    ->has('products.data', 1)
                    ->where('products.data.0.name', $product->name)
            );
    }

    public function test_product_can_be_created(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin())->post(route('products.store'), [
            'name' => 'Sérum Hydratant',
            'sku' => 'SER-00001',
            'category_id' => $category->id,
            'price' => 29.90,
            'stock' => 12,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => 'SER-00001',
            'name' => 'Sérum Hydratant',
            'stock' => 12,
        ]);
    }

    public function test_product_creation_requires_unique_sku(): void
    {
        Product::factory()->create(['sku' => 'DUP-00001']);

        $this->actingAs($this->admin())
            ->post(route('products.store'), [
                'name' => 'Doublon',
                'sku' => 'DUP-00001',
                'price' => 10,
                'stock' => 1,
                'low_stock_threshold' => 1,
            ])
            ->assertSessionHasErrors('sku');
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::factory()->create(['name' => 'Ancien nom']);

        $this->actingAs($this->admin())
            ->put(route('products.update', $product), [
                'name' => 'Nouveau nom',
                'sku' => $product->sku,
                'price' => 15,
                'stock' => $product->stock,
                'low_stock_threshold' => 3,
                'is_active' => true,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Nouveau nom',
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        // Soft-delete : le produit est marqué supprimé, pas effacé physiquement
        $this->assertSoftDeleted($product);
    }

    public function test_low_stock_filter_returns_only_low_stock_products(): void
    {
        Product::factory()->create(['stock' => 100, 'low_stock_threshold' => 5]);
        $low = Product::factory()->lowStock()->create();

        $this->actingAs($this->admin())
            ->get(route('products.index', ['low_stock' => 1]))
            ->assertInertia(
                fn ($page) => $page
                    ->has('products.data', 1)
                    ->where('products.data.0.id', $low->id)
            );
    }
}
