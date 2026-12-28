<?php

namespace Tests\Unit;

use App\Models\Ingredient;
use App\Models\Menu;
use PHPUnit\Framework\TestCase;

class ModelAccessorTest extends TestCase
{
    public function test_menu_formatted_price_formats_rupiah_and_handles_null(): void
    {
        $nullPrice = new Menu(['price' => null]);
        $zeroPrice = new Menu(['price' => 0]);
        $normalPrice = new Menu(['price' => 15000]);

        $this->assertSame('Harga Menyusul', $nullPrice->formatted_price);
        $this->assertSame('Rp 0', $zeroPrice->formatted_price);
        $this->assertSame('Rp 15.000', $normalPrice->formatted_price);
    }

    public function test_ingredient_status_returns_habis_menipis_or_aman(): void
    {
        $this->assertSame('habis', (new Ingredient(['current_stock' => 0, 'min_stock' => 5]))->status);
        $this->assertSame('habis', (new Ingredient(['current_stock' => 0, 'min_stock' => 0]))->status);
        $this->assertSame('habis', (new Ingredient(['current_stock' => -1, 'min_stock' => 5]))->status);
        $this->assertSame('menipis', (new Ingredient(['current_stock' => 5, 'min_stock' => 5]))->status);
        $this->assertSame('menipis', (new Ingredient(['current_stock' => 2.5, 'min_stock' => 5]))->status);
        $this->assertSame('aman', (new Ingredient(['current_stock' => 5.01, 'min_stock' => 5]))->status);
    }
}