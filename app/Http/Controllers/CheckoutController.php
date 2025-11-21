<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // pastikan user login
        if (! Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $data = $request->validate([
            'payment_method' => 'required|string',
            'payment_fee' => 'required|numeric',
            'discount' => 'required|numeric',
            'total' => 'required|numeric',
            'cart' => 'required|array',
        ]);

        // status awal: 'pesan' (tahap 1)
        $order = Order::create([
            'user_id' => Auth::id(),
            'payment_method' => $data['payment_method'],
            'payment_fee' => $data['payment_fee'],
            'discount' => $data['discount'],
            'total' => $data['total'],
            'status' => 'pesan',
        ]);

        foreach ($data['cart'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'] ?? null,   // dari cart JS
                'name' => $item['name'] ?? '',   // PENTING utk halaman tunggu pesanan
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'image' => $item['image'] ?? null,
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
        ]);
    }
}
confirmPayment() {
    fetch('/checkout/store', {
        method: 'POST',
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({
            payment_method: this.paymentMethod,
            payment_fee: this.paymentFee,
            discount: this.discount,
            total: this.total,
            cart: this.cart
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            this.showModal = false;
            Alpine.store('cart').clear();

            // 🔥 alihkan ke halaman "Tunggu Pesanan" baru
            window.location.href = '/orders/' + data.order_id;
        }
    });
}
