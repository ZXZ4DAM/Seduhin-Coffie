@extends('layouts.layout')

@section('content')
    <div class="container py-4">

        <h2 class="mb-4">Tunggu Pesanan</h2>

        @php
            // mapping status ke step
            $steps = [
                'pesan' => 1,
                'menunggu' => 2,
                'siap_diambil' => 3,

                // kalau masih ada status lama, bisa ikut
                'pending' => 1,
                'process' => 2,
                'done' => 3,
            ];

            $current = $steps[$order->status] ?? 1;
        @endphp

        {{-- STEP TRACKER --}}
        <div class="d-flex justify-content-between text-center mb-4" style="max-width: 500px; margin:auto;">
            <div class="flex-fill">
                <div class="step {{ $current >= 1 ? 'active' : '' }}">1</div>
                <small>Pesan</small>
            </div>
            <div class="flex-fill">
                <div class="step {{ $current >= 2 ? 'active' : '' }}">2</div>
                <small>Menunggu</small>
            </div>
            <div class="flex-fill">
                <div class="step {{ $current >= 3 ? 'active' : '' }}">3</div>
                <small>Bisa Diambil</small>
            </div>
        </div>

        <style>
            .step {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                border: 2px solid #999;
                line-height: 40px;
                background: #f8f9fa;
                margin: 0 auto 5px;
                font-weight: bold;
            }

            .step.active {
                background: #ffc107;
                border-color: #ffc107;
                color: #fff;
            }
        </style>

        {{-- ORDER DETAIL --}}
        <div class="card">
            <div class="card-header">
                Pesanan #{{ $order->id }} — Status:
                <strong>{{ strtoupper(str_replace('_', ' ', $order->status)) }}</strong>
            </div>

            <div class="card-body">

                <h5 class="mb-3">Daftar Produk</h5>

                @foreach ($order->items as $item)
                    <div class="d-flex align-items-center mb-3">
                        @if ($item->image)
                            <img src="{{ $item->image }}" width="60" class="rounded me-3">
                        @endif

                        <div class="flex-grow-1">
                            <strong>{{ $item->name }}</strong>
                            <div>Qty: {{ $item->quantity }}</div>
                            <div>Harga: Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        </div>

                        <div class="text-end">
                            <small>Subtotal:</small><br>
                            <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <hr>
                @endforeach

                <div class="text-end">
                    <h4>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
