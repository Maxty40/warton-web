<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_logged_in_user_name_and_summary_counts(): void
    {
        $admin = User::factory()->create(['name' => 'Bu Yuniko']);
        $category = Category::create(['name' => 'Lauk', 'slug' => 'lauk']);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Goreng',
            'slug' => 'ayam-goreng',
            'price' => 15000,
            'status' => 'tersedia',
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Mie Goreng',
            'slug' => 'mie-goreng',
            'price' => 10000,
            'status' => 'menipis',
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Rendang',
            'slug' => 'rendang',
            'price' => 20000,
            'status' => 'habis',
        ]);

        Ingredient::create([
            'name' => 'Ayam Segar',
            'category' => 'Protein',
            'current_stock' => 10,
            'unit' => 'kg',
            'min_stock' => 3,
        ]);

        Ingredient::create([
            'name' => 'Cabai Merah',
            'category' => 'Bumbu',
            'current_stock' => 2,
            'unit' => 'kg',
            'min_stock' => 2,
        ]);

        Ingredient::create([
            'name' => 'Beras',
            'category' => 'Bahan Pokok',
            'current_stock' => 0,
            'unit' => 'kg',
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Selamat Datang, Bu Yuniko!')
            ->assertSee('Ringkasan Menu')
            ->assertDontSee('Menu Populer')
            ->assertDontSee('x dilihat')
            ->assertSee('Tersedia')
            ->assertSee('Menipis')
            ->assertSee('Habis')
            ->assertViewHas('totalMenus', 3)
            ->assertViewHas('availableMenus', 1)
            ->assertViewHas('lowIngredientsCount', 1)
            ->assertViewHas('outOfStockIngredientsCount', 1)
            ->assertViewHas('summaryMenus')
            ->assertViewHas('summaryIngredients')
            ->assertViewHas('stockAlert');
    }

    public function test_dashboard_orders_summary_menus_by_latest_updated_at_and_limits_to_five(): void
    {
        $admin = User::factory()->create();
        $category = Category::create(['name' => 'Lauk', 'slug' => 'lauk']);

        for ($i = 1; $i <= 6; $i++) {
            $menu = Menu::create([
                'category_id' => $category->id,
                'name' => "Menu {$i}",
                'slug' => "menu-{$i}",
                'status' => 'tersedia',
            ]);

            DB::table('menus')
                ->where('id', $menu->id)
                ->update(['updated_at' => now()->subDays(7 - $i)->toDateTimeString()]);
        }

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('summaryMenus', function ($menus) {
                return $menus->count() === 5
                    && $menus->pluck('name')->all() === [
                        'Menu 6',
                        'Menu 5',
                        'Menu 4',
                        'Menu 3',
                        'Menu 2',
                    ];
            });
    }

    public function test_dashboard_prioritizes_out_of_stock_ingredient_for_stock_alert(): void
    {
        $admin = User::factory()->create();

        Ingredient::create([
            'name' => 'Minyak Goreng',
            'category' => 'Bumbu',
            'current_stock' => 2,
            'unit' => 'liter',
            'min_stock' => 5,
        ]);

        Ingredient::create([
            'name' => 'Beras',
            'category' => 'Bahan Pokok',
            'current_stock' => 0,
            'unit' => 'kg',
            'min_stock' => 10,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('stockAlert', fn ($alert) => $alert?->name === 'Beras')
            ->assertSee('Stok Beras sudah habis!');
    }

    public function test_dashboard_shows_low_stock_alert_when_no_ingredient_is_out_of_stock(): void
    {
        $admin = User::factory()->create();

        Ingredient::create([
            'name' => 'Garam',
            'category' => 'Bumbu',
            'current_stock' => 1,
            'unit' => 'kg',
            'min_stock' => 3,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('stockAlert', fn ($alert) => $alert?->name === 'Garam')
            ->assertSee('Stok Garam mulai menipis!');
    }

    public function test_dashboard_shows_safe_message_when_all_ingredients_are_sufficient(): void
    {
        $admin = User::factory()->create();

        Ingredient::create([
            'name' => 'Gula Pasir',
            'category' => 'Bumbu',
            'current_stock' => 10,
            'unit' => 'kg',
            'min_stock' => 2,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('stockAlert', null)
            ->assertSee('Semua stok bahan aman!');
    }
}