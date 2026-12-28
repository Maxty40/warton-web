<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMenus = Menu::count();
        $availableMenus = Menu::where('status', 'tersedia')->count();

        $lowIngredientsCount = Ingredient::where('current_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->count();

        $outOfStockIngredientsCount = Ingredient::where('current_stock', '<=', 0)->count();

        $summaryMenus = Menu::with('category')
            ->orderByDesc('updated_at')
            ->orderBy('name')
            ->take(5)
            ->get();

        $summaryIngredients = Ingredient::query()
            ->orderByRaw('CASE WHEN current_stock <= 0 THEN 0 WHEN current_stock <= min_stock THEN 1 ELSE 2 END')
            ->orderBy('name')
            ->take(5)
            ->get();

        $stockAlert = Ingredient::where(function ($query) {
            $query->where('current_stock', '<=', 0)
                ->orWhereColumn('current_stock', '<=', 'min_stock');
        })
            ->orderByRaw('CASE WHEN current_stock <= 0 THEN 0 ELSE 1 END')
            ->orderBy('current_stock')
            ->orderBy('name')
            ->first();

        return view('admin.dashboard', compact(
            'totalMenus',
            'availableMenus',
            'lowIngredientsCount',
            'outOfStockIngredientsCount',
            'summaryMenus',
            'summaryIngredients',
            'stockAlert'
        ));
    }
}