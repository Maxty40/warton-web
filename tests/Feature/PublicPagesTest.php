<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_successful_response(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('menu.index'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('location'))->assertOk();
    }

    public function test_menu_catalog_sorts_by_status_then_featured_then_name_and_hides_views_count(): void
    {
        $category = Category::create([
            'name' => 'Lauk',
            'slug' => 'lauk',
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Rendang',
            'slug' => 'rendang',
            'price' => 20000,
            'status' => 'habis',
            'is_featured' => true,
            'views_count' => 999,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Sayur Asem',
            'slug' => 'sayur-asem',
            'price' => null,
            'status' => 'menipis',
            'is_featured' => false,
            'views_count' => 500,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Telur Balado',
            'slug' => 'telur-balado',
            'price' => 13000,
            'status' => 'tersedia',
            'is_featured' => false,
            'views_count' => 300,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Ikan Bakar',
            'slug' => 'ikan-bakar',
            'price' => 18000,
            'status' => 'tersedia',
            'is_featured' => false,
            'views_count' => 10,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Goreng',
            'slug' => 'ayam-goreng',
            'price' => 15000,
            'status' => 'tersedia',
            'is_featured' => true,
            'views_count' => 1,
        ]);

        $response = $this->get(route('menu.index'));

        $response->assertOk()
            ->assertViewIs('pages.menu')
            ->assertDontSee('x dilihat')
            ->assertSee('Favorit')
            ->assertSee('Tersedia')
            ->assertSee('Menipis')
            ->assertSee('Habis')
            ->assertSee('Rp 15.000')
            ->assertSee('Harga Menyusul')
            ->assertSee('Pesan WA')
            ->assertSee('Tanya WA')
            ->assertViewHas('menus', function ($menus) {
                return $menus->getCollection()->pluck('name')->all() === [
                    'Ayam Goreng',
                    'Ikan Bakar',
                    'Telur Balado',
                    'Sayur Asem',
                    'Rendang',
                ];
            });
    }

    public function test_menu_catalog_can_filter_by_category_slug(): void
    {
        $ayam = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);
        $sayuran = Category::create(['name' => 'Sayuran', 'slug' => 'sayuran']);

        Menu::create([
            'category_id' => $ayam->id,
            'name' => 'Ayam Goreng',
            'slug' => 'ayam-goreng',
            'status' => 'tersedia',
        ]);

        Menu::create([
            'category_id' => $sayuran->id,
            'name' => 'Sayur Sop',
            'slug' => 'sayur-sop',
            'status' => 'tersedia',
        ]);

        $response = $this->get(route('menu.index', ['category' => 'ayam']));

        $response->assertOk()
            ->assertSee('Ayam Goreng')
            ->assertDontSee('Sayur Sop')
            ->assertViewHas('menus', function ($menus) {
                return $menus->total() === 1
                    && $menus->first()->name === 'Ayam Goreng';
            });
    }

    public function test_menu_catalog_can_search_by_name_and_description(): void
    {
        $category = Category::create(['name' => 'Lauk', 'slug' => 'lauk']);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Pedas',
            'slug' => 'ayam-pedas',
            'description' => 'Olahan rumahan gurih',
            'status' => 'tersedia',
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Telur Balado',
            'slug' => 'telur-balado',
            'description' => 'Sambal merah pedas mantap',
            'status' => 'tersedia',
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Sayur Bening',
            'slug' => 'sayur-bening',
            'description' => 'Kuah bayam segar',
            'status' => 'tersedia',
        ]);

        $response = $this->get(route('menu.index', ['search' => 'pedas']));

        $response->assertOk()
            ->assertSee('Ayam Pedas')
            ->assertSee('Telur Balado')
            ->assertDontSee('Sayur Bening');
    }

    public function test_menu_catalog_shows_empty_state_when_no_menu_matches(): void
    {
        $response = $this->get(route('menu.index', ['search' => 'menu-tidak-ada']));

        $response->assertOk()
            ->assertSee('Menu tidak ditemukan');
    }
}