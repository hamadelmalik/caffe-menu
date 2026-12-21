<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class KashierController extends Controller
{
    /**
     * Create Kashier Payment
     */
    public function createPayment(Request $request)
    {
         \Log::info('🔥🔥🔥 CREATE PAYMENT REACHED');
        $request->validate([
            'order_id' => 'required|integer',
        ]);
 Log::info('🔥 VALIDATION PASSED', [
        'order_id' => $request->order_id,
    ]);
        $order = Order::findOrFail($request->order_id);

    Log::info('🔥 ORDER FOUND', [
        'order_id' => $order->id,
        'total' => $order->total,
    ]);
        $url = config('services.kashier.payment_url');
        $merchantId = config('services.kashier.merchant_id');
        $merchantOrderId = 'ORD-' . $order->id;

      $payload = [
    'merchantId' => $merchantId,
    'amount' => (string) $order->total,
    'currency' => 'EGP',

    'customer' => [
        'name' => $order->user->name ?? 'Guest',
        'reference' => 'CUST-' . $order->user_id,
    ],

    'description' => 'Order #' . $order->id,
    'merchantOrderId' => $merchantOrderId,
    'merchantRedirect' => config('services.kashier.redirect_url'),

    'display' => 'en',
];
Log::info('🔥 PAYLOAD READY', $payload);

        $headers = [
            'Authorization' => config('services.kashier.authorization'),
            'api-key' => config('services.kashier.api_key'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        try {
            Log::info('🔥 BEFORE KASHIER REQUEST');
           $response = Http::timeout(10)
    ->connectTimeout(5)
    ->withHeaders($headers)
    ->post($url, $payload);

Log::info('🔥 KASHIER STATUS', [
    'status' => $response->status(),
]);

Log::info('🔥 KASHIER BODY', [
    'body' => $response->body(),
]);

            if ($response->failed()) {
                return response()->json([
                    'error' => true,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ], $response->status());
            }

            $data = $response->json();

            if (!empty($data['sessionUrl'])) {
                return response()->json([
                    'success' => true,
                    'sessionUrl' => $data['sessionUrl'],
                    'order' => $order->id,
                    'merchantOrderId' => $merchantOrderId,

                ]);
            }

            return response()->json([
                'error' => true,
                'message' => 'Kashier did not return sessionUrl',
                'response' => $data,
            ], 500);

        } catch (\Throwable $e) {
            Log::error('Kashier Exception:', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => true,
                'message' => 'Kashier connection failed',
            ], 500);
        }
    }

    /**
     * Kashier Payment Callback
     */
    public function paymentCallback(Request $request)
    {
        Log::info('Kashier Callback:', [
            'query' => $request->query(),
            'body' => $request->all(),
        ]);

        $paymentStatus = $request->input('paymentStatus');
        $merchantOrderId = $request->input('merchantOrderId');
        $transactionId = $request->input('transactionId');
        $currency = $request->input('currency');
        $callbackAmount = $request->input('amount');

        // Basic validation
        if (!$merchantOrderId || !$transactionId) {
            return response()->json([
                'success' => false,
                'message' => 'merchantOrderId and transactionId are required',
            ], 400);
        }

        // Extract order ID
        if (!preg_match('/^ORD-(\d+)$/', $merchantOrderId, $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid merchantOrderId',
            ], 400);
        }

        $orderId = (int) $matches[1];
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        // Validate merchantOrderId
        if ($merchantOrderId !== 'ORD-' . $order->id) {
            return response()->json([
                'success' => false,
                'message' => 'Order mismatch',
            ], 400);
        }

        // Validate payment status
        if ($paymentStatus !== 'SUCCESS') {
            return response()->json([
                'success' => false,
                'message' => 'Payment was not successful',
                'paymentStatus' => $paymentStatus,
            ], 400);
        }

        // Validate currency
        if ($currency !== 'EGP') {
            return response()->json([
                'success' => false,
                'message' => 'Currency mismatch',
            ], 400);
        }

        // Validate amount
        $orderAmount = number_format((float) $order->total, 2, '.', '');
        $paidAmount = number_format((float) $callbackAmount, 2, '.', '');

        if ($orderAmount !== $paidAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Amount mismatch',
            ], 400);
        }

        // Prevent duplicate
        if ($order->status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Order already paid',
                'order_id' => $order->id,
            ]);
        }

        // Update order
        $order->update([
            'status' => 'paid',
            'payment_method' => 'kashier',
            'transaction_id' => $transactionId,
        ]);

        // Log transaction
        PaymentTransaction::create([
            'order_id' => $order->id,
            'transaction_id' => $transactionId,
            'amount' => $paidAmount,
            'currency' => $currency,
            'status' => 'SUCCESS',
            'gateway' => 'kashier',
        ]);

   $redirectUrl = url('/payment-success?order_id=' . $order->id);

Log::info('🔥 PAYMENT SUCCESS REDIRECT', [
    'url' => $redirectUrl,
    'order_id' => $order->id,
]);

return redirect($redirectUrl);
    }

// هنا سنضع منطق إنشاء الـ SDK session
public function createSdkPayment(Request $request)
{
    Log::info('🔥🔥🔥 CREATE SDK PAYMENT REACHED');

    $request->validate([
        'order_id' => 'required|integer',
    ]);

    Log::info('🔥 SDK VALIDATION PASSED', [
        'order_id' => $request->order_id,
    ]);

    $order = Order::findOrFail($request->order_id);

    Log::info('🔥 SDK ORDER FOUND', [
        'order_id' => $order->id,
        'total' => $order->total,
    ]);

    $url = config('services.kashier.payment_url');
    $merchantId = config('services.kashier.merchant_id');
    $merchantOrderId = 'ORD-' . $order->id;

    $payload = [
    'merchantId' => $merchantId,
    'amount' => (string) $order->total,
    'currency' => 'EGP',
    'customer' => [
        'name' => $order->user->name ?? 'Guest',
        'reference' => 'CUST-' . $order->user_id,
    ],
    'description' => 'Order #' . $order->id,
    'merchantOrderId' => $merchantOrderId,
    'merchantRedirect' => config('services.kashier.redirect_url'),
    'display' => 'en',

    // 👇 هنا التغيير الأساسي
   'allowedMethods' => 'card',
'defaultMethod' => 'card',
];

    Log::info('🔥 SDK PAYLOAD READY', [
        'merchantId' => $merchantId,
        'amount' => $payload['amount'],
        'currency' => $payload['currency'],
        'merchantOrderId' => $merchantOrderId,
    ]);

    $headers = [
        'Authorization' => config('services.kashier.authorization'),
        'api-key' => config('services.kashier.api_key'),
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ];

    try {

Log::info('🔥 BEFORE KASHIER SDK REQUEST', [
    'url' => $url,
    'merchantId' => $merchantId,
    'amount' => $payload['amount'],
    'merchantOrderId' => $merchantOrderId,
]);
        $response = Http::timeout(30)
            ->connectTimeout(15)
            ->withHeaders($headers)
            ->post($url, $payload);

        Log::info('🔥 KASHIER SDK STATUS', [
            'status' => $response->status(),
        ]);

        Log::info('🔥 KASHIER SDK BODY', [
            'body' => $response->body(),
        ]);

        if ($response->failed()) {
            return response()->json([
                'error' => true,
                'status' => $response->status(),
                'body' => $response->json(),
            ], $response->status());
        }

        $data = $response->json();



        if (!empty($data['_id'])) {

            return response()->json([
                'success' => true,
                'sessionId' => $data['_id'],
                'order' => $order->id,
                'merchantOrderId' => $merchantOrderId,
            ]);
        }

        return response()->json([
            'error' => true,
            'message' => 'Kashier did not return sessionId',
            'response' => $data,
        ], 500);

    } catch (\Throwable $e) {

        Log::error('🔥 KASHIER SDK EXCEPTION', [
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'error' => true,
            'message' => 'Kashier connection failed',
        ], 500);
    }
}



}
