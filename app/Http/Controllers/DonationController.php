<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Temple;
use Razorpay\Api\Api;

class DonationController extends Controller
{
    /**
     * Store donation details (before payment)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'   => 'required|string|max:255',
                'phone'  => 'required|string|max:15',
                'amount' => 'required|integer|min:1',
            ]);

            $temple = Temple::first();

            if (!$temple) {
                return response()->json([
                    'error' => 'Temple not found'
                ], 404);
            }

            $donation = Donation::create([
                'temple_id' => $temple->id,
                'name'      => $validated['name'],
                'phone'     => $validated['phone'],
                'amount'    => $validated['amount'],
                'status'    => 'initiated'
            ]);

            return response()->json([
                'donation_id' => $donation->id
            ]);

        } catch (\Throwable $e) {
            \Log::error('Donation error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Server error while creating donation'
            ], 500);
        }
    }
\Log::info('Razorpay key test', [
    'key' => config('services.razorpay.key')
]);
    public function createOrder(Request $request)

    {
        try {
            $request->validate([
                'donation_id' => 'required|exists:donations,id'
            ]);

            $donation = Donation::findOrFail($request->donation_id);

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $order = $api->order->create([
                'receipt'  => 'donation_' . $donation->id,
                'amount'   => $donation->amount * 100, // paise
                'currency' => 'INR'
            ]);

            $donation->update([
                'order_id' => $order['id']
            ]);

            return response()->json([
                'key'      => config('services.razorpay.key'),
                'amount'   => $donation->amount * 100,
                'order_id' => $order['id'],
                'name'     => 'Shri Ayyappan Temple – Pattabiram'
            ]);

        } catch (\Throwable $e) {
            \Log::error('Razorpay order error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Server error while creating Razorpay order'
            ], 500);
        }
    }
}
