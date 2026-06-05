<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function create(Booking $booking)
    {
        $this->authorize('view', $booking);

        if ($booking->payment && $booking->payment->status === 'completed') {
            return redirect()->route('bookings.show', $booking)->with('error', 'Payment already completed');
        }

        return view('payments.create', compact('booking'));
    }

    public function processStripe(Request $request, Booking $booking)
    {
        $this->authorize('view', $booking);

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => (int) ($booking->final_price * 100),
                'currency' => 'usd',
                'description' => 'Booking - ' . $booking->booking_reference,
                'metadata' => [
                    'booking_id' => $booking->id,
                    'user_id' => auth()->id(),
                ]
            ]);

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function confirmStripe(Request $request, Booking $booking)
    {
        $this->authorize('view', $booking);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'amount' => $booking->final_price,
            'payment_method' => 'stripe',
            'status' => 'completed',
            'transaction_id' => $request->input('payment_intent_id'),
            'payment_date' => now(),
        ]);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('bookings.show', $booking)->with('success', 'Payment completed successfully!');
    }

    public function processRazorpay(Request $request, Booking $booking)
    {
        $this->authorize('view', $booking);

        try {
            $client = new \Razorpay\Api\Api(
                config('services.razorpay.public_key'),
                config('services.razorpay.secret_key')
            );

            $order = $client->order->create([
                'amount' => (int) ($booking->final_price * 100),
                'currency' => 'INR',
                'receipt' => $booking->booking_reference,
                'notes' => [
                    'booking_id' => $booking->id,
                ]
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function confirmRazorpay(Request $request, Booking $booking)
    {
        $this->authorize('view', $booking);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'amount' => $booking->final_price,
            'payment_method' => 'razorpay',
            'status' => 'completed',
            'transaction_id' => $request->input('razorpay_payment_id'),
            'payment_date' => now(),
        ]);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('bookings.show', $booking)->with('success', 'Payment completed successfully!');
    }

    public function downloadInvoice(Booking $booking)
    {
        $this->authorize('view', $booking);

        $pdf = \PDF::loadView('invoices.booking', compact('booking'));
        return $pdf->download('invoice-' . $booking->booking_reference . '.pdf');
    }
}
