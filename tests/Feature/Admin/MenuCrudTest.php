<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class MenuCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_menus_ordered_by_latest_id_with_pagination_category_order_and_filters(): void
    {
        $admin = User::factory()->create();

        $lainnya = Category::create(['name' => 'Lainnya', 'slug' => 'lainnya']);
        $sayuran = Category::create(['name' => 'Sayuran', 'slug' => 'sayuran']);
        $telur = Category::create(['name' => 'Telur', 'slug' => 'telur']);
        $ikan = Category::create(['name' => 'Ikan', 'slug' => 'ikan']);
        $ayam = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);

        for ($i = 1; $i <= 6; $i++) {
            Menu::create([
                'category_id' => $i === 6 ? $ayam->id : $sayuran->id,
                'name' => $i === 6 ? 'Ayam Spesial' : "Sayur {$i}",
                'slug' => $i === 6 ? 'ayam-spesial' : "sayur-{$i}",
                'status' => $i === 6 ? 'habis' : 'tersedia',
            ]);
        }

        // Index default: paginasi 5 per halaman, urutan latest('id'), dan urutan kategori CASE WHEN
        $this->actingAs($admin)
            ->get(route('admin.menus.index'))
            ->assertOk()
            ->assertViewIs('admin.menus.index')
            ->assertViewHas('categories', function ($categories) {
                return $categories->pluck('slug')->all() === [
                    'ayam',
                    'ikan',
                    'telur',
                    'sayuran',
                    'lainnya',
                ];
            })
            ->assertViewHas('menus', function ($menus) {
                return $menus->count() === 5
                    && $menus->total() === 6
                    && $menus->first()->name === 'Ayam Spesial';
            });

        // Filter search
        $this->actingAs($admin)
            ->get(route('admin.menus.index', ['search' => 'Ayam Spesial']))
            ->assertOk()
            ->assertViewHas('menus', fn ($menus) => $menus->total() === 1 && $menus->first()->name === 'Ayam Spesial');

        // Filter category slug (diprioritaskan daripada category_id)
        $this->actingAs($admin)
            ->get(route('admin.menus.index', ['category' => 'ayam', 'category_id' => $sayuran->id]))
            ->assertOk()
            ->assertViewHas('menus', fn ($menus) => $menus->total() === 1 && $menus->first()->category_id === $ayam->id);

        // Filter category_id saat category slug kosong
        $this->actingAs($admin)
            ->get(route('admin.menus.index', ['category_id' => $sayuran->id]))
            ->assertOk()
            ->assertViewHas('menus', fn ($menus) => $menus->total() === 5);

        // Filter status
        $this->actingAs($admin)
            ->get(route('admin.menus.index', ['status' => 'habis']))
            ->assertOk()
            ->assertViewHas('menus', fn ($menus) => $menus->total() === 1 && $menus->first()->status === 'habis');

        // Pastikan kategori yang tidak punya menu tetap aman
        $this->assertNotNull($lainnya->id);
        $this->assertNotNull($telur->id);
        $this->assertNotNull($ikan->id);
    }

    public function test_create_and_edit_pages_are_accessible(): void
    {
        $admin = User::factory()->create();
        $category = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Goreng',
            'slug' => 'ayam-goreng',
            'status' => 'tersedia',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.menus.create'))
            ->assertOk()
            ->assertViewIs('admin.menus.form');

        $this->actingAs($admin)
            ->get(route('admin.menus.edit', $menu))
            ->assertOk()
            ->assertViewIs('admin.menus.form');
    }

    public function test_admin_can_store_menu_with_image_and_unique_slug(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);

        $firstResponse = $this->actingAs($admin)->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Ayam Goreng',
            'price' => 15000,
            'status' => 'tersedia',
            'description' => 'Ayam goreng kremes',
            'is_featured' => '1',
            'image' => UploadedFile::fake()->image('ayam.jpg', 400, 300),
        ]);

        $firstResponse->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success', 'Menu "Ayam Goreng" berhasil ditambahkan.');

        $firstMenu = Menu::where('slug', 'ayam-goreng')->firstOrFail();
        $this->assertTrue($firstMenu->is_featured);
        $this->assertSame(15000, $firstMenu->price);
        $this->assertNotNull($firstMenu->image);
        $this->assertTrue(Storage::disk('public')->exists(Str::after($firstMenu->image, 'storage/')));

        // Menu kedua dengan nama sama harus mendapat slug unik dan price kosong menjadi null
        $this->actingAs($admin)->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Ayam Goreng',
            'price' => '',
            'status' => 'menipis',
        ])->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menus', [
            'name' => 'Ayam Goreng',
            'slug' => 'ayam-goreng-2',
            'price' => null,
            'status' => 'menipis',
            'is_featured' => 0,
        ]);
    }

    public function test_store_validates_required_and_invalid_fields(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.menus.store'), [
            'price' => -100,
            'status' => 'tidak_valid',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors([
            'category_id',
            'name',
            'price',
            'status',
            'image',
        ]);
    }

    public function test_admin_can_update_menu_replace_and_remove_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);

        $oldPath = UploadedFile::fake()->image('lama.jpg')->store('menus', 'public');
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Bakar',
            'slug' => 'ayam-bakar',
            'price' => 18000,
            'status' => 'tersedia',
            'image' => 'storage/'.$oldPath,
        ]);

        // Update dengan nama tetap (slug tidak berubah) dan ganti gambar
        $this->actingAs($admin)->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Ayam Bakar',
            'price' => 20000,
            'status' => 'menipis',
            'image' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success', 'Menu "Ayam Bakar" berhasil diperbarui.');

        $menu->refresh();
        $this->assertSame('ayam-bakar', $menu->slug);
        $this->assertSame(20000, $menu->price);
        $this->assertSame('menipis', $menu->status);
        $this->assertFalse(Storage::disk('public')->exists($oldPath));
        $newPath = Str::after($menu->image, 'storage/');
        $this->assertTrue(Storage::disk('public')->exists($newPath));

        // Update ganti nama dan hapus gambar via remove_image
        $this->actingAs($admin)->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Ayam Bakar Madu',
            'price' => 22000,
            'status' => 'tersedia',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success', 'Menu "Ayam Bakar Madu" berhasil diperbarui.');

        $menu->refresh();
        $this->assertSame('ayam-bakar-madu', $menu->slug);
        $this->assertNull($menu->image);
        $this->assertFalse(Storage::disk('public')->exists($newPath));
    }

    public function test_admin_can_delete_menu_and_its_stored_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::create(['name' => 'Ayam', 'slug' => 'ayam']);

        $imagePath = UploadedFile::fake()->image('hapus.jpg')->store('menus', 'public');
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Ayam Geprek',
            'slug' => 'ayam-geprek',
            'status' => 'tersedia',
            'image' => 'storage/'.$imagePath,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.menus.destroy', $menu));

        $response->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success', 'Menu "Ayam Geprek" berhasil dihapus.');

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
        $this->assertFalse(Storage::disk('public')->exists($imagePath));
    }
}