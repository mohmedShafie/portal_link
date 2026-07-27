<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->is_published, 404);
        $requested = collect($request->validated('items'))->keyBy('product_id');
        $products = Product::whereBelongsTo($user)->where('is_active', true)->whereIn('id', $requested->keys())->get();
        abort_unless($products->count() === $requested->count(), 422);
        $order = DB::transaction(function () use ($request, $user, $products, $requested) {
            $total = $products->sum(fn (Product $product) => (float) $product->price * $requested[$product->id]['quantity']);
            $order = $user->orders()->create($request->safe()->only(['customer_name', 'phone', 'address']) + ['reference' => 'PW-'.Str::upper(Str::random(8)), 'total' => $total]);
            foreach ($products as $product) {
                $quantity = $requested[$product->id]['quantity'];
                $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'unit_price' => $product->price, 'quantity' => $quantity, 'subtotal' => (float) $product->price * $quantity]);
            }

            return $order;
        });

        return back()->with('order_success', ['reference' => $order->reference, 'message' => 'Your order was sent to '.$user->name.'.']);
    }
}
