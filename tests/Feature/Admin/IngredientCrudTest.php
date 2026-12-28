<?php

namespace Tests\Feature\Admin;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class IngredientCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_summary_counts_pagination_and_filters(): void
    {
        $admin = User::factory()->create();

        Ingredient::create(['name' => 'Beras', 'category' => 'Pokok', 'current_stock' => 20, 'unit' => 'kg', 'min_stock' => 5]);
        Ingredient::create(['name' => 'Minyak', 'category' => 'Pokok', 'current_stock' => 10, 'unit' => 'liter', 'min_stock' => 3]);
        Ingredient::create(['name' => 'Cabai', 'category' => 'Bumbu', 'current_stock' => 2, 'unit' => 'kg', 'min_stock' => 2]);
        Ingredient::create(['name' => 'Bawang Merah', 'category' => 'Bumbu', 'current_stock' => 1, 'unit' => 'kg', 'min_stock' => 3]);
        Ingredient::create(['name' => 'Garam', 'category' => 'Bumbu', 'current_stock' => 0, 'unit' => 'kg', 'min_stock' => 1]);
        Ingredient::create(['name' => 'Gula', 'category' => 'Bumbu', 'current_stock' => 0, 'unit' => 'kg', 'min_stock' => 2]);
        Ingredient::create(['name' => 'Kecap', 'category' => 'Pelengkap', 'current_stock' => 8, 'unit' => 'botol', 'min_stock' => 2]);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index'))
            ->assertOk()
            ->assertViewIs('admin.ingredients.index')
            ->assertViewHas('summary', [
                'total' => 7,
                'aman' => 3,
                'menipis' => 2,
                'habis' => 2,
            ])
            ->assertViewHas('ingredients', fn ($items) => $items->count() === 6 && $items->total() === 7);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index', ['search' => 'Bawang']))
            ->assertOk()
            ->assertViewHas('ingredients', fn ($items) => $items->total() === 1 && $items->first()->name === 'Bawang Merah');

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index', ['category' => 'Pokok']))
            ->assertOk()
            ->assertViewHas('ingredients', fn ($items) => $items->total() === 2);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index', ['status' => 'habis']))
            ->assertOk()
            ->assertViewHas('ingredients', fn ($items) => $items->total() === 2);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index', ['status' => 'menipis']))
            ->assertOk()
            ->assertViewHas('ingredients', fn ($items) => $items->total() === 2);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.index', ['status' => 'aman']))
            ->assertOk()
            ->assertViewHas('ingredients', fn ($items) => $items->total() === 3);
    }

    public function test_create_and_edit_pages_are_accessible(): void
    {
        $admin = User::factory()->create();
        $ingredient = Ingredient::create([
            'name' => 'Beras',
            'category' => 'Pokok',
            'current_stock' => 15,
            'unit' => 'kg',
            'min_stock' => 5,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.ingredients.create'))
            ->assertOk()
            ->assertViewIs('admin.ingredients.form');

        $this->actingAs($admin)
            ->get(route('admin.ingredients.edit', $ingredient))
            ->assertOk()
            ->assertViewIs('admin.ingredients.form');
    }

    public function test_admin_can_store_ingredient_with_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.ingredients.store'), [
            'name' => 'Beras Pandan Wangi',
            'category' => 'Bahan Pokok',
            'current_stock' => 12.5,
            'unit' => 'kg',
            'min_stock' => 3,
            'image' => UploadedFile::fake()->image('beras.jpg'),
        ]);

        $response->assertRedirect(route('admin.ingredients.index'))
            ->assertSessionHas('success', 'Bahan baku "Beras Pandan Wangi" berhasil ditambahkan.');

        $ingredient = Ingredient::where('name', 'Beras Pandan Wangi')->firstOrFail();
        $this->assertEquals(12.5, (float) $ingredient->current_stock);
        $this->assertEquals(3.0, (float) $ingredient->min_stock);
        $this->assertNotNull($ingredient->image);
        $this->assertTrue(Storage::disk('public')->exists(Str::after($ingredient->image, 'storage/')));
    }

    public function test_store_validates_required_and_invalid_fields(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.ingredients.store'), [
            'current_stock' => -5,
            'min_stock' => -1,
            'image' => UploadedFile::fake()->create('lampiran.pdf', 10, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors([
            'name',
            'category',
            'current_stock',
            'unit',
            'min_stock',
            'image',
        ]);
    }

    public function test_admin_can_update_ingredient_replace_and_remove_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $oldPath = UploadedFile::fake()->image('lama.jpg')->store('ingredients', 'public');
        $ingredient = Ingredient::create([
            'name' => 'Minyak Goreng',
            'category' => 'Bahan Pokok',
            'current_stock' => 5,
            'unit' => 'liter',
            'min_stock' => 2,
            'image' => 'storage/'.$oldPath,
        ]);

        $this->actingAs($admin)->put(route('admin.ingredients.update', $ingredient), [
            'name' => 'Minyak Goreng',
            'category' => 'Bahan Pokok',
            'current_stock' => 8.25,
            'unit' => 'liter',
            'min_stock' => 3,
            'image' => UploadedFile::fake()->image('baru.webp'),
        ])->assertRedirect(route('admin.ingredients.index'))
            ->assertSessionHas('success', 'Bahan baku "Minyak Goreng" berhasil diperbarui.');

        $ingredient->refresh();
        $this->assertEquals(8.25, (float) $ingredient->current_stock);
        $this->assertFalse(Storage::disk('public')->exists($oldPath));
        $newPath = Str::after($ingredient->image, 'storage/');
        $this->assertTrue(Storage::disk('public')->exists($newPath));

        $this->actingAs($admin)->put(route('admin.ingredients.update', $ingredient), [
            'name' => 'Minyak Goreng Kita',
            'category' => 'Bahan Pokok',
            'current_stock' => 8.25,
            'unit' => 'liter',
            'min_stock' => 3,
            'remove_image' => '1',
        ])->assertRedirect(route('admin.ingredients.index'))
            ->assertSessionHas('success', 'Bahan baku "Minyak Goreng Kita" berhasil diperbarui.');

        $ingredient->refresh();
        $this->assertNull($ingredient->image);
        $this->assertFalse(Storage::disk('public')->exists($newPath));
    }

    public function test_admin_can_delete_ingredient_and_its_stored_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $imagePath = UploadedFile::fake()->image('cabai.jpg')->store('ingredients', 'public');
        $ingredient = Ingredient::create([
            'name' => 'Cabai Rawit',
            'category' => 'Bumbu',
            'current_stock' => 4,
            'unit' => 'kg',
            'min_stock' => 1,
            'image' => 'storage/'.$imagePath,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.ingredients.destroy', $ingredient));

        $response->assertRedirect(route('admin.ingredients.index'))
            ->assertSessionHas('success', 'Bahan baku "Cabai Rawit" berhasil dihapus.');

        $this->assertDatabaseMissing('ingredients', ['id' => $ingredient->id]);
        $this->assertFalse(Storage::disk('public')->exists($imagePath));
    }
}