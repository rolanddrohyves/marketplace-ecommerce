<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $secret = config('services.stripe.webhook_secret');

        if (empty($secret)) {
            Log::warning('Stripe webhook secret missing.');
            return response()->json(['ok' => false, 'message' => 'Webhook secret missing'], 400);
        }

        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        if (empty($signature)) {
            return response()->json(['ok' => false, 'message' => 'Missing Stripe signature'], 400);
        }

        $expected = hash_hmac('sha256', $payload, $secret);
        $signatures = explode(',', $signature);
        $valid = false;

        foreach ($signatures as $part) {
            $value = trim($part);
            if (str_starts_with($value, 'v1=')) {
                $actual = substr($value, 3);
                if (hash_equals($expected, $actual)) {
                    $valid = true;
                    break;
                }
            }
        }

        if (!$valid) {
            return response()->json(['ok' => false, 'message' => 'Invalid signature'], 400);
        }

        $event = json_decode($payload, true);
        if (!is_array($event) || empty($event['type'])) {
            return response()->json(['ok' => false, 'message' => 'Invalid payload'], 400);
        }

        $eventType = $event['type'];
        $object = $event['data']['object'] ?? [];

        if ($eventType === 'checkout.session.completed') {
            $vendorId = $object['metadata']['vendor_id'] ?? null;
            if ($vendorId) {
                $vendor = Vendor::find($vendorId);
                if ($vendor) {
                    $vendor->update([
                        'status' => 'active',
                        'payment_status' => 'paid',
                        'is_active' => true,
                        'is_verified' => true,
                        'approved_at' => $vendor->approved_at ?? now(),
                        'subscription_starts_at' => $vendor->subscription_starts_at ?? now(),
                        'subscription_ends_at' => now()->addMonth(),
                        'suspended_at' => null,
                        'suspension_reason' => null,
                    ]);
                }
            }
        }

        if ($eventType === 'invoice.paid') {
            $vendorId = $object['metadata']['vendor_id'] ?? null;
            if ($vendorId) {
                $vendor = Vendor::find($vendorId);
                if ($vendor) {
                    $vendor->update([
                        'status' => 'active',
                        'payment_status' => 'paid',
                        'is_active' => true,
                        'subscription_ends_at' => now()->addMonth(),
                    ]);
                }
            }
        }

        return response()->json(['ok' => true]);
    }
}
