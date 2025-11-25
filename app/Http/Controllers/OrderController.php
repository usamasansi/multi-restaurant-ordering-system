<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderStatusNotification;
use App\Notifications\PaymentReceivedNotification;
use App\Models\Menu;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * 🟢 Customer places order — supports multiple restaurants
     */
    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

        $user = Auth::guard('customer')->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Group items by restaurant_id
        $grouped = collect($validated['items'])->groupBy('restaurant_id');
        $orders = [];

        foreach ($grouped as $restaurantId => $items) {
            $total = collect($items)->sum(fn($i) => $i['price'] * $i['quantity']);

            $order = Order::create([
                'user_id' => $user->id,
                'restaurant_id' => $restaurantId,
                'status' => 'pending',
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'menu_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // 📨 Notify the restaurant
            $restaurant = Restaurant::find($restaurantId);
            if ($restaurant) {
                $restaurant->notify(new NewOrderNotification($order));
            }

            $orders[] = $order->load('items.menu');
        }

        return response()->json([
            'message' => 'Order(s) placed successfully',
            'data' => OrderResource::collection($orders)
        ], 201);
    }

    /**
     * 🟢 Fetch orders based on user type
     * - Customer sees own orders
     * - Restaurant sees their restaurant orders
     */
    public function index()
    {
        // Check both guards
        $customer = Auth::guard('customer')->user();
        $restaurant = Auth::guard('restaurant')->user();

        if ($customer) {
            // Customer: show only their own orders
            $orders = Order::with(['items.menu', 'restaurant'])
                ->where('user_id', $customer->id)
                ->latest()
                ->get();
        } elseif ($restaurant) {
            // Restaurant: show only orders for this restaurant
            $orders = Order::with(['items.menu', 'user'])
                ->where('restaurant_id', $restaurant->id)
                ->latest()
                ->get();
        } else {
            // No auth: show nothing
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json(OrderResource::collection($orders));
    }

    /**
     * 🟢 Restaurant updates order status
     */
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = Order::findOrFail($id);
        $status = $request->input('status');

        $order->update(['status' => $status]);

        // 📨 Notify customer
        if ($order->user) {
            $order->user->notify(new OrderStatusNotification($order));
        }

        return response()->json([
            'message' => "Order status updated to {$status}",
            'order' => OrderResource::make($order),
        ]);
    }

    /**
     * 🟢 Customer marks payment done
     */
    public function paymentDone($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'paid']);

        // 📨 Notify restaurant
        if ($order->restaurant) {
            $order->restaurant->notify(new PaymentReceivedNotification($order));
        }

        return response()->json([
            'message' => 'Payment marked as done successfully',
            'order' => OrderResource::make($order)
        ]);
    }

    // 🧾 Customer – See only their own orders
    public function userOrders()
    {
        $user = Auth::guard('customer')->user();

        $orders = Order::with(['items.menu:id,name,price'])
            ->where('user_id', $user->id)
            ->latest()
            ->get(['id', 'user_id', 'status', 'total', 'created_at']);

        return response()->json($orders);
    }

    public function restaurantOrders()
    {
        // THIS is correct
        $restaurant = Auth::user();
        if (!$restaurant) {
            return redirect('/login');
        }

        $orders = Order::with(['items.menu', 'user'])
            ->whereHas('items.menu', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id);
            })
            ->distinct()
            ->latest()
            ->get();

        return Inertia::render('Restaurant/Orders', [
            'orders' => $orders,
        ]);
    }


    /**
     * 🟢 Fetch notifications for current logged-in user
     */
    public function notifications()
    {
        $user = Auth::guard('customer')->user() ?? Auth::guard('restaurant')->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json($user->notifications);
    }
}
