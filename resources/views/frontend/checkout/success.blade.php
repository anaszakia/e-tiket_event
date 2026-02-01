@extends('layouts.frontend')

@section('title', 'Pemesanan Berhasil - E-Tiket Event')

@section('content')
<!-- Success Header -->
<section class="bg-gradient-to-br from-green-600 via-green-700 to-green-800 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="container mx-auto px-4 py-16 lg:py-24 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Success Icon -->
            <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-full mb-8 shadow-lg">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <h1 class="text-4xl lg:text-6xl font-bold mb-4">Pemesanan Berhasil!</h1>
            <p class="text-xl text-green-100 mb-8">Terima kasih telah memesan tiket event kami. Detail pesanan Anda telah dikirim ke email.</p>

            <!-- Order ID -->
            <div class="bg-white bg-opacity-10 rounded-lg p-6 mb-8 inline-block">
                <p class="text-green-100 text-sm mb-2">ID Pesanan</p>
                <p class="text-2xl font-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Order Details -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gray-50 rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Detail Pesanan</h2>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Event Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Event</h3>
                        <div class="space-y-3">
                            <div class="flex gap-4">
                                <div class="flex-shrink-0">
                                    @if($order->event->image)
                                        <img src="{{ asset($order->event->image) }}" alt="{{ $order->event->title }}" class="w-16 h-16 object-cover rounded-lg">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $order->event->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($order->event->date)->format('l, d F Y, H:i') }}</p>
                                    <p class="text-sm text-gray-600">{{ $order->event->location }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pesanan</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ID Pesanan:</span>
                                <span class="font-semibold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal Pesan:</span>
                                <span class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status Pesanan:</span>
                                <span>{!! $order->status_badge !!}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status Pembayaran:</span>
                                <span>{!! $order->payment_status_badge !!}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ticket Details -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Tiket</h3>
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $order->ticketType->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $order->ticketType->description }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">{{ $order->quantity }} x Rp {{ number_format($order->ticketType->price, 0, ',', '.') }}</p>
                                <p class="font-semibold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pemesan</h3>
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Nama:</p>
                                <p class="font-semibold">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email:</p>
                                <p class="font-semibold">{{ $order->customer_email }}</p>
                            </div>
                            @if($order->customer_phone)
                            <div>
                                <p class="text-sm text-gray-600">Telepon:</p>
                                <p class="font-semibold">{{ $order->customer_phone }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm text-gray-600">Metode Pembayaran:</p>
                                <p class="font-semibold">
                                    @switch($order->payment_method)
                                        @case('bank_transfer')
                                            Transfer Bank
                                            @break
                                        @case('e_wallet')
                                            E-Wallet
                                            @break
                                        @case('cod')
                                            Bayar di Tempat
                                            @break
                                        @default
                                            {{ $order->payment_method }}
                                    @endswitch
                                </p>
                            </div>
                        </div>
                        @if($order->notes)
                        <div class="mt-4">
                            <p class="text-sm text-gray-600">Catatan:</p>
                            <p class="text-gray-900">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Instructions -->
                @if($order->payment_status === \App\Models\Order::PAYMENT_PENDING)
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Instruksi Pembayaran</h3>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        @if($order->payment_method === 'bank_transfer')
                            <div class="mb-4">
                                <h4 class="font-semibold text-yellow-900 mb-2">Transfer Bank</h4>
                                <div class="text-sm text-yellow-800">
                                    <p><strong>Bank:</strong> BCA</p>
                                    <p><strong>No. Rekening:</strong> 1234567890</p>
                                    <p><strong>Atas Nama:</strong> PT E-Tiket Event</p>
                                    <p><strong>Nominal:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="text-sm text-yellow-800">
                                <p class="mb-2"><strong>Langkah Pembayaran:</strong></p>
                                <ol class="list-decimal list-inside space-y-1">
                                    <li>Lakukan transfer ke rekening di atas</li>
                                    <li>Sertakan ID pesanan <strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong> di berita transfer</li>
                                    <li>Konfirmasi pembayaran akan diproses dalam 1x24 jam</li>
                                    <li>E-tiket akan dikirim ke email Anda setelah pembayaran dikonfirmasi</li>
                                </ol>
                            </div>
                        @elseif($order->payment_method === 'e_wallet')
                            <div class="mb-4">
                                <h4 class="font-semibold text-yellow-900 mb-2">E-Wallet</h4>
                                <div class="text-sm text-yellow-800">
                                    <p><strong>Nomor:</strong> 081234567890 (GoPay/OVO/Dana)</p>
                                    <p><strong>Nominal:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="text-sm text-yellow-800">
                                <p class="mb-2"><strong>Langkah Pembayaran:</strong></p>
                                <ol class="list-decimal list-inside space-y-1">
                                    <li>Transfer ke nomor di atas sesuai nominal</li>
                                    <li>Sertakan ID pesanan <strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong> di berita transfer</li>
                                    <li>Kirim bukti transfer ke email support@e-tiket.com</li>
                                    <li>Konfirmasi pembayaran akan diproses dalam 1x24 jam</li>
                                </ol>
                            </div>
                        @else
                            <div class="text-sm text-yellow-800">
                                <p><strong>Pembayaran di Tempat:</strong></p>
                                <p>Silakan bawa ID pesanan ini ke lokasi event dan lakukan pembayaran sesuai nominal total.</p>
                                <p><strong>Nominal yang harus dibayar:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors">
                    Kembali ke Home
                </a>
                <button onclick="window.print()" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                    Cetak Detail Pesanan
                </button>
            </div>
        </div>
    </div>
</section>

<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>
@endsection