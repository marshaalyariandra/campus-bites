<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function studentLoginForm()
    {
        return view('student-login');
    }

    public function studentLogin(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:100',
            'student_id_number' => 'nullable|string|max:40',
        ]);

        session([
            'student_user' => [
                'name' => $validated['student_name'],
                'nim' => $validated['student_id_number'] ?? '-',
            ],
        ]);

        return redirect()->route('home')->with('status', 'Welcome, ' . $validated['student_name'] . '! You can order directly now.');
    }

    public function studentLogout()
    {
        session()->forget('student_user');

        return redirect()->route('home')->with('status', 'Logged out from Student session.');
    }

    public function checkoutForm()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('status', 'Your cart is empty. Please pick a canteen and menu first.');
        }

        $orderType = session('order_type', 'dine_in');
        $student = session('student_user', ['name' => '', 'nim' => '']);
        $totalAmount = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('checkout', compact('cart', 'orderType', 'student', 'totalAmount'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('status', 'Cart is empty.');
        }

        $validated = $request->validate([
            'student_name' => 'required|string|max:100',
            'student_id_number' => 'nullable|string|max:40',
            'order_type' => 'required|in:dine_in,take_away,delivery',
            'pickup_time' => 'required|string|max:30',
            'delivery_location' => 'nullable|string|max:150',
            'payment_method' => 'required|in:qris,e_wallet,cash_counter',
            'notes' => 'nullable|string|max:255',
        ]);

        $deliveryLoc = $validated['delivery_location'] ?? null;
        if ($validated['order_type'] === 'delivery' && empty($deliveryLoc)) {
            $deliveryLoc = 'Campus Area (Specify Building/Room)';
        }

        session([
            'student_user' => [
                'name' => $validated['student_name'],
                'nim' => $validated['student_id_number'] ?? '-',
            ],
            'order_type' => $validated['order_type'],
        ]);

        $itemsByCanteen = [];
        foreach ($cart as $item) {
            $menu = Menu::find($item['menu_id']);
            if ($menu) {
                $itemsByCanteen[$menu->canteen_id][] = [
                    'menu' => $menu,
                    'qty' => $item['qty'],
                ];
            }
        }

        $createdOrderIds = [];

        DB::transaction(function () use ($itemsByCanteen, $validated, $deliveryLoc, &$createdOrderIds) {
            foreach ($itemsByCanteen as $canteenId => $rows) {
                $total = collect($rows)->sum(fn ($r) => (float) $r['menu']->price * $r['qty']);

                $order = Order::create([
                    'order_code' => 'ORD-' . strtoupper(Str::random(6)),
                    'canteen_id' => $canteenId,
                    'student_name' => $validated['student_name'],
                    'student_id_number' => $validated['student_id_number'] ?? null,
                    'order_type' => $validated['order_type'],
                    'pickup_time' => $validated['pickup_time'],
                    'delivery_location' => $deliveryLoc,
                    'payment_method' => $validated['payment_method'],
                    'total_price' => $total,
                    'status' => 'Pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                $createdOrderIds[] = $order->id;

                foreach ($rows as $row) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $row['menu']->id,
                        'menu_name' => $row['menu']->name,
                        'unit_price' => $row['menu']->price,
                        'qty' => $row['qty'],
                        'subtotal' => (float) $row['menu']->price * $row['qty'],
                    ]);
                }
            }
        });

        $myOrderIds = array_unique(array_merge(session('my_order_ids', []), $createdOrderIds));
        session([
            'my_order_ids' => $myOrderIds,
            'last_notification' => 'Order placed under ' . $validated['student_name'] . ' for ' . $validated['pickup_time'] . '.',
        ]);
        session()->forget('cart');

        return redirect()->route('orders.history')->with('status', 'Order placed! Canteen owner has received your order notification.');
    }

    public function orderHistory()
    {
        $myOrderIds = session('my_order_ids', []);
        $student = session('student_user');

        $orders = Order::with(['canteen', 'items'])
            ->where(function ($query) use ($myOrderIds, $student) {
                if (!empty($myOrderIds)) {
                    $query->whereIn('id', $myOrderIds);
                } elseif ($student && !empty($student['name'])) {
                    $query->where('student_name', $student['name']);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->latest()
            ->get();

        $notifications = $orders->map(function ($order) {
            $locText = $order->delivery_location ? " • Location: {$order->delivery_location}" : '';
            $statusMessage = match ($order->status) {
                'Preparing' => "Canteen {$order->canteen->name} is preparing order {$order->order_code} for {$order->student_name}{$locText}.",
                'Ready' => "Order {$order->order_code} for {$order->student_name} at {$order->canteen->name} is READY ({$order->pickup_time}){$locText}!",
                default => "Order {$order->order_code} under {$order->student_name} sent to {$order->canteen->name} • Time: {$order->pickup_time}{$locText}.",
            };

            return [
                'code' => $order->order_code,
                'canteen' => $order->canteen->name,
                'status' => $order->status,
                'message' => $statusMessage,
            ];
        });

        return view('orders-history', compact('orders', 'notifications', 'student'));
    }
}