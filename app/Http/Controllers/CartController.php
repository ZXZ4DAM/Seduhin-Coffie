<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request)
    {
        // Pastikan user login
        if (! Auth::check()) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Silakan login terlebih dahulu sebelum menambah ke keranjang.',
            ], 401);
        }

        // Validasi data
        $validated = $request->validate([
            'id' => 'required|integer',
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'image' => 'nullable|string',
        ]);

        // Simpan data ke session (bisa nanti ubah ke database)
        $cart = session()->get('cart', []);
        $id = $validated['id'];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $validated['quantity'];
        } else {
            $cart[$id] = [
                'name' => $validated['name'],
                'price' => $validated['price'],
                'quantity' => $validated['quantity'],
                'image' => $validated['image'],
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'cart' => $cart,
        ]);
    }

    // =========================
    // CHECKOUT (BUTTON Checkout)
    // =========================
    public function checkout()
    {
        // wajib login
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        DB::beginTransaction();

        try {
            // hitung total
            $total = collect($cart)->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            // buat order
            $order = Order::create([
                'user_id' => Auth::id(),
                'payment_method' => 'cash',   // sementara, bisa kamu ganti nanti
                'payment_fee' => 0,
                'discount' => 0,
                'total' => $total,
                'status' => 'pesan',  // tahap pertama
            ]);

            // buat order_items
            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'image' => $item['image'] ?? null,
                ]);
            }

            // kosongkan cart
            session()->forget('cart');

            DB::commit();

            // arahkan ke halaman "Tunggu Pesanan"
            return redirect()->route('orders.show', $order->id);

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat checkout.');
        }
    }
}
