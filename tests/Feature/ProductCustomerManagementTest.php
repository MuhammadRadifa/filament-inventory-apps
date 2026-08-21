<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Widgets\ProductStockWidget;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_persists_fillable_attributes_and_casts(): void
    {
        $product = Product::query()->create([
            'code' => 'PRD-001',
            'name' => 'Keyboard',
            'price' => '150000.50',
            'stock' => '4',
            'is_active' => 1,
        ]);

        $this->assertSame('150000.50', $product->price);
        $this->assertSame(4, $product->stock);
        $this->assertTrue($product->is_active);
    }

    public function test_product_scopes_return_only_matching_records(): void
    {
        $activeInStock = Product::factory()->create(['stock' => 3]);
        $outOfStock = Product::factory()->outOfStock()->create();
        Product::factory()->inactive()->create(['stock' => 8]);

        $this->assertEqualsCanonicalizing([$activeInStock->id, $outOfStock->id], Product::active()->pluck('id')->all());
        $this->assertSame([$outOfStock->id], Product::outOfStock()->pluck('id')->all());
    }

    public function test_category_has_products_and_product_belongs_to_category(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->forCategory($category)->create();

        $this->assertTrue($product->category->is($category));
        $this->assertTrue($category->products->sole()->is($product));
    }

    public function test_product_code_must_be_unique(): void
    {
        Product::factory()->create(['code' => 'PRD-UNIQUE']);

        $this->expectException(QueryException::class);

        Product::factory()->create(['code' => 'PRD-UNIQUE']);
    }

    public function test_customer_code_must_be_unique(): void
    {
        Customer::factory()->create(['code' => 'CUST-UNIQUE']);

        $this->expectException(QueryException::class);

        Customer::factory()->create(['code' => 'CUST-UNIQUE']);
    }

    public function test_customer_persists_nullable_contact_data_and_boolean_status(): void
    {
        $customer = Customer::query()->create([
            'code' => 'CUST-001',
            'name' => 'Jane Doe',
            'phone' => null,
            'address' => null,
            'is_active' => false,
        ]);

        $this->assertNull($customer->phone);
        $this->assertNull($customer->address);
        $this->assertFalse($customer->is_active);
    }

    public function test_product_stock_widget_uses_current_database_aggregates(): void
    {
        Product::factory()->create(['stock' => 8]);
        Product::factory()->outOfStock()->create();
        Product::factory()->inactive()->create(['stock' => 2]);

        $stats = (new TestableProductStockWidget)->stats();

        $this->assertSame('3', $stats[0]->getValue());
        $this->assertSame('10', $stats[1]->getValue());
        $this->assertSame('1', $stats[2]->getValue());
        $this->assertSame('1', $stats[3]->getValue());
    }
}

class TestableProductStockWidget extends ProductStockWidget
{
    public function stats(): array
    {
        return $this->getStats();
    }
}
