<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class CanteenOwnerController extends Controller
{
    public function loginForm()
    {
        $canteens = Canteen::orderBy('id')->get();

        return view('owner-login', compact('canteens'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'canteen_id' => 'required|exists:canteens,id',
            'password' => 'required|string',
        ]);

        $canteen = Canteen::findOrFail($validated['canteen_id']);

        if ($validated['password'] !== $canteen->owner_password) {
            return back()->withErrors([
                'password' => 'Incorrect password for ' . $canteen->name . '. Access denied.',
            ])->withInput();
        }

        session(['owner_canteen_id' => $canteen->id]);

        return redirect()->route('owner.dashboard')->with('status', 'Signed in as ' . $canteen->name . ' Owner.');
    }

    public function logout()
    {
        session()->forget('owner_canteen_id');

        return redirect()->route('owner.login')->with('status', 'Logged out from Canteen Owner dashboard.');
    }

    public function dashboard()
    {
        $canteenId = session('owner_canteen_id');

        if (!$canteenId) {
            return redirect()->route('owner.login');
        }

        $canteen = Canteen::findOrFail($canteenId);

        $orders = Order::with('items')
            ->where('canteen_id', $canteen->id)
            ->latest()
            ->get();

        $pendingOrdersCount = $orders->where('status', 'Pending')->count();

        $menus = Menu::where('canteen_id', $canteen->id)
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        return view('owner-dashboard', compact('canteen', 'orders', 'pendingOrdersCount', 'menus'));
    }

    public function updatePrice(Request $request, int $menuId)
    {
        $canteenId = session('owner_canteen_id');
        if (!$canteenId) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'price' => 'required|numeric|min:500|max:1000000',
        ]);

        $menu = Menu::where('canteen_id', $canteenId)->findOrFail($menuId);
        $menu->update([
            'price' => $validated['price'],
        ]);

        return back()->with('status', 'Price for "' . $menu->name . '" updated to Rp ' . number_format($validated['price'], 0, ',', '.') . '.');
    }

    public function updateOrderStatus(Request $request, int $orderId)
    {
        $canteenId = session('owner_canteen_id');
        if (!$canteenId) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,Preparing,Ready',
        ]);

        $order = Order::where('canteen_id', $canteenId)->findOrFail($orderId);
        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status', 'Order ' . $order->order_code . ' status updated to ' . $validated['status'] . '.');
    }
}