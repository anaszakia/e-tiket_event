@extends('layouts.frontend')

@section('title', 'Checkout - ' . $event->title)

@section('content')
<!-- Checkout Header -->
<section class="bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 011.414 1.414L2 12.414V19a1 1 0 001 1h3a1 1 0 001-1v-3a1 1 0 011-1h2a1 1 0 011 1v3a1 1 0 001 1h3a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-9-9z"/>
                            </svg>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <a href="{{ route('events.show', $event->id) }}" class="ml-1 text-gray-700 hover:text-indigo-600 md:ml-2 font-medium transition-colors">{{ $event->title }}</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="ml-1 text-gray-500 md:ml-2 font-medium">Checkout</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-3xl font-bold text-gray-900">Checkout Tiket</h1>
            <p class="text-gray-600 mt-2">Lengkapi informasi pemesanan Anda</p>
        </div>
    </div>
</section>

<!-- Checkout Form -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <form method="POST" action="{{ route('checkout.store') }}" class="grid lg:grid-cols-3 gap-8">
                @csrf

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h3>

                        <!-- Event Info -->
                        <div class="flex gap-4 mb-6">
                            <div class="flex-shrink-0">
                                @if($event->image)
                                    <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $event->title }}</h4>
                                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }}</p>
                                <p class="text-sm text-gray-600">{{ $event->location }}</p>
                            </div>
                        </div>

                        <!-- Ticket Details -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h5 class="font-semibold text-gray-900">{{ $ticketType->name }}</h5>
                                    <p class="text-sm text-gray-600">{{ $ticketType->description }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">Rp {{ number_format($ticketType->price, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Quantity Selector -->
                            <div class="flex items-center justify-between mb-4">
                                <label for="quantity" class="text-sm font-medium text-gray-700">Jumlah Tiket</label>
                                <select id="quantity" name="quantity" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Total -->
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center text-lg font-bold text-gray-900">
                                    <span>Total</span>
                                    <span id="total-price">Rp {{ number_format($ticketType->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Fields -->
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="ticket_type_id" value="{{ $ticketType->id }}">
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Informasi Pemesan</h3>

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Customer Name -->
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap *
                                </label>
                                <input
                                    type="text"
                                    id="customer_name"
                                    name="customer_name"
                                    value="{{ old('customer_name', Auth::user()->name) }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('customer_name') border-red-300 @enderror"
                                    placeholder="Masukkan nama lengkap"
                                >
                                @error('customer_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Customer Email -->
                            <div>
                                <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email *
                                </label>
                                <input
                                    type="email"
                                    id="customer_email"
                                    name="customer_email"
                                    value="{{ old('customer_email', Auth::user()->email) }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('customer_email') border-red-300 @enderror"
                                    placeholder="Masukkan email"
                                >
                                @error('customer_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Customer Phone -->
                            <div>
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Telepon
                                </label>
                                <input
                                    type="tel"
                                    id="customer_phone"
                                    name="customer_phone"
                                    value="{{ old('customer_phone') }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('customer_phone') border-red-300 @enderror"
                                    placeholder="Masukkan nomor telepon"
                                >
                                @error('customer_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                                    Metode Pembayaran *
                                </label>
                                <select
                                    id="payment_method"
                                    name="payment_method"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('payment_method') border-red-300 @enderror"
                                >
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                    <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet (GoPay, OVO, Dana)</option>
                                    <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>Bayar di Tempat</option>
                                </select>
                                @error('payment_method')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method Details -->
                        <div id="payment-details" class="mt-6 hidden">
                            <div id="bank-transfer-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
                                <h4 class="font-semibold text-blue-900 mb-2">Informasi Transfer Bank</h4>
                                <div class="text-sm text-blue-800">
                                    <p><strong>Bank:</strong> BCA</p>
                                    <p><strong>No. Rekening:</strong> 1234567890</p>
                                    <p><strong>Atas Nama:</strong> PT E-Tiket Event</p>
                                    <p class="mt-2 text-xs">* Transfer sesuai nominal total dan sertakan ID pesanan di berita transfer</p>
                                </div>
                            </div>

                            <div id="e-wallet-info" class="bg-green-50 border border-green-200 rounded-lg p-4 hidden">
                                <h4 class="font-semibold text-green-900 mb-2">Informasi E-Wallet</h4>
                                <div class="text-sm text-green-800">
                                    <p>Scan QR code atau transfer ke rekening berikut:</p>
                                    <p><strong>GoPay/OVO/Dana:</strong> 081234567890</p>
                                    <p class="mt-2 text-xs">* Pastikan nominal sesuai dan sertakan ID pesanan</p>
                                </div>
                            </div>

                            <div id="cod-info" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 hidden">
                                <h4 class="font-semibold text-yellow-900 mb-2">Informasi Bayar di Tempat</h4>
                                <div class="text-sm text-yellow-800">
                                    <p>Pembayaran dilakukan langsung di lokasi event.</p>
                                    <p class="mt-2 text-xs">* Siapkan uang tunai sesuai nominal total</p>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mt-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan Tambahan
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('notes') border-red-300 @enderror"
                                placeholder="Catatan khusus untuk pesanan ini (opsional)"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mt-6">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input
                                        id="terms"
                                        name="terms"
                                        type="checkbox"
                                        required
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    >
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="terms" class="text-gray-700">
                                        Saya menyetujui
                                        <a href="#" class="text-indigo-600 hover:text-indigo-500 underline">Syarat & Ketentuan</a>
                                        dan
                                        <a href="#" class="text-indigo-600 hover:text-indigo-500 underline">Kebijakan Pembatalan</a>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-8">
                            <button
                                type="submit"
                                class="w-full bg-indigo-600 text-white py-4 px-6 rounded-lg font-semibold text-lg hover:bg-indigo-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center gap-3"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Pesan Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantitySelect = document.getElementById('quantity');
    const totalPriceElement = document.getElementById('total-price');
    const paymentMethodSelect = document.getElementById('payment_method');
    const paymentDetails = document.getElementById('payment-details');
    const basePrice = {{ $ticketType->price }};

    // Update total price when quantity changes
    quantitySelect.addEventListener('change', function() {
        const quantity = parseInt(this.value);
        const total = basePrice * quantity;
        totalPriceElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
    });

    // Show payment method details
    paymentMethodSelect.addEventListener('change', function() {
        const method = this.value;

        // Hide all payment details
        document.getElementById('bank-transfer-info').classList.add('hidden');
        document.getElementById('e-wallet-info').classList.add('hidden');
        document.getElementById('cod-info').classList.add('hidden');

        // Show selected payment details
        if (method === 'bank_transfer') {
            document.getElementById('bank-transfer-info').classList.remove('hidden');
            paymentDetails.classList.remove('hidden');
        } else if (method === 'e_wallet') {
            document.getElementById('e-wallet-info').classList.remove('hidden');
            paymentDetails.classList.remove('hidden');
        } else if (method === 'cod') {
            document.getElementById('cod-info').classList.remove('hidden');
            paymentDetails.classList.remove('hidden');
        } else {
            paymentDetails.classList.add('hidden');
        }
    });

    // Auto-fill customer info from user data
    document.getElementById('customer_name').value = '{{ Auth::user()->name }}';
    document.getElementById('customer_email').value = '{{ Auth::user()->email }}';
});
</script>

<style>
/* Custom styles for checkout */
select:focus {
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

input:focus, textarea:focus {
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}
</style>
@endsection