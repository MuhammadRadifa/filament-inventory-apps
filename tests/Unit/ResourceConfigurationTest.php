<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Customer;
use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ResourceConfigurationTest extends TestCase
{
    public function test_product_resource_uses_product_model_and_declares_crud_pages(): void
    {
        $this->assertSame(Product::class, ProductResource::getModel());
        $this->assertSame(['index', 'create', 'edit'], array_keys(ProductResource::getPages()));
    }

    public function test_customer_resource_uses_customer_model_and_declares_crud_pages(): void
    {
        $this->assertSame(Customer::class, CustomerResource::getModel());
        $this->assertSame(['index', 'create', 'edit'], array_keys(CustomerResource::getPages()));
    }
}
