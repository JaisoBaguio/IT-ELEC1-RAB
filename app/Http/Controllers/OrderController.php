<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function create()
    {
        $menuItems = MenuItem::with('category')
            ->where('is_available', true)
            ->where('servings_left', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('menuItems'));
    }

    public function store(Request $request)
    {
        // Validate customer information.
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|regex:/^[0-9+() -]{7,20}$/',
            'pickup_time' => 'required|date_format:Y-m-d\TH:i',
            'items' => 'required|array',
            'items.*' => 'nullable|integer|min:0|max:100',
        ]);

        // Validate pickup date and time.
        $pickupTime = Carbon::parse(
            $validated['pickup_time'],
            'Asia/Manila'
        );

        if (
            $pickupTime->isPast() ||
            !$pickupTime->isSameDay(now('Asia/Manila'))
        ) {
            throw ValidationException::withMessages([
                'pickup_time' =>
                    'Please select a future pickup time for today.',
            ]);
        }

        // Remove items with zero quantity.
        $selectedItems = collect($validated['items'])
            ->filter(fn ($quantity) => (int) $quantity > 0)
            ->sortKeys();

        if ($selectedItems->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Please select at least one food item.',
            ]);
        }

        // Start database transaction.
        $order = DB::transaction(function () use (
            $validated,
            $selectedItems,
            $pickupTime
        ) {
            $total = 0;

            // Create the customer order.
            $order = Order::create([
                'reference_number' =>
                    'CL-' . strtoupper(Str::random(24)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'pickup_time' => $pickupTime->format('Y-m-d H:i:s'),
                'total_amount' => 0,
                'status' => 'Pending',
            ]);

            foreach ($selectedItems as $id => $quantity) {

                // Lock the menu item to prevent overselling.
                $menuItem = MenuItem::query()
                    ->lockForUpdate()
                    ->find($id);

                // Check available servings.
                if (
                    !$menuItem ||
                    !$menuItem->is_available ||
                    $menuItem->servings_left < $quantity
                ) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'An item is unavailable or has insufficient servings.',
                    ]);
                }

                // Calculate subtotal.
                $subtotal = round(
                    $menuItem->price * $quantity,
                    2
                );

                // Save the order item.
                $order->orderItems()->create([
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $quantity,
                    'unit_price' => $menuItem->price,
                    'subtotal' => $subtotal,
                ]);

                // Deduct available servings.
                $menuItem->decrement(
                    'servings_left',
                    $quantity
                );

                $total += $subtotal;
            }

            // Update the order total.
            $order->update([
                'total_amount' => round($total, 2),
            ]);

            return $order;
        }, 3);

        // Remember the latest order reference.
        $request->session()->put(
            'last_order_reference',
            $order->reference_number
        );

        // Redirect with a success flash message.
        return redirect()
            ->route('orders.status')
            ->with(
                'success',
                'Your order has been placed successfully!'
            );
    }

    public function status(Request $request)
    {
        $request->validate([
            'reference' => 'nullable|string|max:100',
        ]);

        // Retrieve reference from input or session.
        $reference = $request->filled('reference')
            ? trim($request->input('reference'))
            : $request->session()->get('last_order_reference');

        $order = null;

        if ($reference) {
            $order = Order::with('orderItems.menuItem')
                ->where('reference_number', $reference)
                ->first();
        }

        return view('orders.status', compact(
            'order',
            'reference'
        ));
    }
}
