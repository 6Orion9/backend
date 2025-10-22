<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Article;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    /**
     * List all items for a given order
     */
    public function index(Request $request, $orderId)
    {
        $order = Order::with('items.article')->findOrFail($orderId);

        // Simple owner check
        if ($order->user_id !== $request->user('sanctum')->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($order->items);
    }

    /**
     * Add a new item to an existing order
     */
    public function store(Request $request, $orderId)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        $order = Order::findOrFail($orderId);

        if ($order->user_id !== $request->user('sanctum')->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $article = Article::findOrFail($validated['article_id']);
        $unitPrice = $article->price;
        $subtotal = $unitPrice * $validated['quantity'];

        $item = $order->items()->create([
            'article_id' => $article->id,
            'quantity'   => $validated['quantity'],
            'unit_price' => $unitPrice,
            'subtotal'   => $subtotal
        ]);

        // Optional: reduce stock
        if ($article->stock_quantity !== null) {
            $article->decrement('stock_quantity', $validated['quantity']);
        }

        // Update order total
        $order->update([
            'total_amount' => $order->items()->sum('subtotal')
        ]);

        return response()->json($item->load('article'), 201);
    }

    /**
     * Update an existing order item
     */
    public function update(Request $request, $orderId, $itemId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $order = Order::findOrFail($orderId);
        if ($order->user_id !== $request->user('sanctum')->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $item = $order->items()->findOrFail($itemId);
        $article = $item->article;

        // Optional: adjust stock (if increasing quantity)
        $difference = $validated['quantity'] - $item->quantity;
        if ($difference > 0 && $article->stock_quantity !== null) {
            $article->decrement('stock_quantity', $difference);
        } elseif ($difference < 0 && $article->stock_quantity !== null) {
            $article->increment('stock_quantity', abs($difference));
        }

        $item->quantity = $validated['quantity'];
        $item->subtotal = $item->unit_price * $validated['quantity'];
        $item->save();

        // Update order total
        $order->update([
            'total_amount' => $order->items()->sum('subtotal')
        ]);

        return response()->json($item->load('article'));
    }

    /**
     * Remove an item from an order
     */
    public function destroy(Request $request, $orderId, $itemId)
    {
        $order = Order::findOrFail($orderId);
        if ($order->user_id !== $request->user('sanctum')->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $item = $order->items()->findOrFail($itemId);

        // Optional: restore stock
        if ($item->article->stock_quantity !== null) {
            $item->article->increment('stock_quantity', $item->quantity);
        }

        $item->delete();

        // Update order total
        $order->update([
            'total_amount' => $order->items()->sum('subtotal')
        ]);

        return response()->json(['message' => 'Order item deleted successfully']);
    }
}