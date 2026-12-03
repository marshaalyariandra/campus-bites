<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $canteens = Canteen::all();

        $selectedSlug = $request->query('canteen');
        $selectedCanteen = $canteens->firstWhere('slug', $selectedSlug) ?? $canteens->first();

        $selectedCategory = $request->query('category', 'All');

        $menusQuery = $selectedCanteen ? $selectedCanteen->menus() : Menu::query();

        if ($selectedCategory !== 'All') {
            $menusQuery->where('category', $selectedCategory);
        }

        $menus = $menusQuery->get();

        $orderType = session('order_type', 'dine_in');
        $cart = session('cart', []);

        $totalAmount = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $totalItems = collect($cart)->sum('qty');

        return view('home', compact(
            'canteens',
            'selectedCanteen',
            'selectedCategory',
            'menus',
            'orderType',
            'cart',
            'totalAmount',
            'totalItems'
        ));
    }

    public function setOrderType(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
        ]);

        session(['order_type' => $validated['order_type']]);

        return back();
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $menu = Menu::with('canteen')->findOrFail($validated['menu_id']);
        $cart = session('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['qty'] += 1;
        } else {
            $cart[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'canteen_name' => $menu->canteen->name,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('status', 'Added "' . $menu->name . '" from ' . $menu->canteen->name . ' to cart!');
    }

    public function updateCartQty(Request $request, int $menuId)
    {
        $cart = session('cart', []);

        if (isset($cart[$menuId])) {
            if ($request->input('action') === 'increase') {
                $cart[$menuId]['qty'] += 1;
            } elseif ($request->input('action') === 'decrease') {
                $cart[$menuId]['qty'] -= 1;
                if ($cart[$menuId]['qty'] <= 0) {
                    unset($cart[$menuId]);
                }
            }
        }

        session(['cart' => $cart]);

        return back();
    }

    public function clearCart()
    {
        session()->forget('cart');

        return back()->with('status', 'Cart cleared.');
    }
}