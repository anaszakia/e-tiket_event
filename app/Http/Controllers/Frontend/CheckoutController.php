<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show($eventId, $ticketTypeId)
    {
        $event = Event::findOrFail($eventId);
        $ticketType = TicketType::where('event_id', $eventId)->findOrFail($ticketTypeId);

        return view('frontend.checkout.show', compact('event', 'ticketType'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'ticket_type_id' => 'required|exists:ticket_types,id',
            'quantity' => 'required|integer|min:1|max:10',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|in:bank_transfer,e_wallet,cod',
            'notes' => 'nullable|string|max:500',
        ]);

        $ticketType = TicketType::findOrFail($request->ticket_type_id);
        $event = Event::findOrFail($request->event_id);

        // Check if event is still available
        if ($event->date < now()) {
            return back()->withErrors(['error' => 'Event sudah berlalu.']);
        }

        // Check ticket availability
        if ($ticketType->available_quantity !== null && $ticketType->available_quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Jumlah tiket yang tersedia tidak mencukupi.']);
        }

        $totalAmount = $ticketType->price * $request->quantity;

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'event_id' => $request->event_id,
                'ticket_type_id' => $request->ticket_type_id,
                'quantity' => $request->quantity,
                'total_amount' => $totalAmount,
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_PENDING,
                'payment_method' => $request->payment_method,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'notes' => $request->notes,
            ]);

            // Update available quantity if limited
            if ($ticketType->available_quantity !== null) {
                $ticketType->decrement('available_quantity', $request->quantity);
            }

            DB::commit();

            return redirect()->route('checkout.success', $order->id)
                           ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pesanan.']);
        }
    }

    public function success($orderId)
    {
        $order = Order::with(['event', 'ticketType'])->findOrFail($orderId);

        // Ensure user can only see their own orders
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('frontend.checkout.success', compact('order'));
    }

    public function history()
    {
        $orders = Order::with(['event', 'ticketType'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('frontend.orders.history', compact('orders'));
    }
}