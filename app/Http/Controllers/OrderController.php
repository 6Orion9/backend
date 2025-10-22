<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Create a new order with items
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.article_id' => 'required|exists:articles,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'nullable|string|max:500'
        ]);

        $user = $request->user('sanctum');

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $item) {
                $article = Article::findOrFail($item['article_id']);
                $unitPrice = $article->price;
                $subtotal = $unitPrice * $item['quantity'];

                $totalAmount += $subtotal;

                $orderItemsData[] = [
                    'article_id' => $article->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal
                ];

                // Optional: reduce stock
                if ($article->stock_quantity !== null) {
                    $article->decrement('stock_quantity', $item['quantity']);
                }
            }

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'payment_status' => 'unpaid',
                'shipping_address' => $validated['shipping_address'] ?? $user->address
            ]);

            $order->items()->createMany($orderItemsData);

            DB::commit();

            return response()->json(
                $order->load('items.article'),
                201
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Order creation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all orders for the authenticated user
     */
    public function index(Request $request)
    {
        $orders = $request->user('sanctum')
            ->orders()
            ->with('items.article')
            ->latest()
            ->get();

        return response()->json($orders);
    }

    /**
     * Show a single order (only if it belongs to the logged-in user)
     */
    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user('sanctum')->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($order->load('items.article'));
    }
}