<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\InboxEntry;
use App\Models\SubscriptionAlertLog;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\SubscriptionAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SubscriptionController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendor;

        return view('vendor.subscription', compact('vendor'));
    }

    public function checkout(Request $request)
    {
        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            abort(403, 'Aucun compte vendeur associé.');
        }

        $secretKey = config('services.stripe.secret_key');
        $amount = 10000;

        if (!empty($secretKey)) {
            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => 'Basic ' . base64_encode($secretKey . ':'),
                ])
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'payment_method_types[]' => 'card',
                    'line_items[0][price_data][currency]' => 'xaf',
                    'line_items[0][price_data][product_data][name]' => 'Abonnement Marketplace - ' . $vendor->name,
                    'line_items[0][price_data][unit_amount]' => (string) $amount,
                    'line_items[0][quantity]' => 1,
                    'mode' => 'payment',
                    'success_url' => route('vendor.subscription.success', [], true) . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('vendor.subscription.cancelled', [], true),
                    'customer_email' => $vendor->email,
                    'metadata[vendor_id]' => (string) $vendor->id,
                ]);

            if ($response->successful() && !empty($response->json('url'))) {
                return redirect()->away($response->json('url'));
            }
        }

        return $this->renew($request, 'Paiement local validé sans clé Stripe configurée.');
    }

    public function success(Request $request)
    {
        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            abort(403, 'Aucun compte vendeur associé.');
        }

        $sessionId = $request->query('session_id');
        $secretKey = config('services.stripe.secret_key');

        if (!empty($sessionId) && !empty($secretKey)) {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode($secretKey . ':'),
            ])->get('https://api.stripe.com/v1/checkout/sessions/' . rawurlencode($sessionId));

            if ($response->successful()) {
                $status = $response->json('payment_status');
                $checkoutStatus = $response->json('status');

                if (($status === 'paid' || $checkoutStatus === 'complete')) {
                    $this->completeRenewal($vendor);
                    return redirect()->route('vendor.subscription')->with('success', 'Paiement validé. Votre abonnement a été renouvelé avec succès.');
                }
            }

            return redirect()->route('vendor.subscription')->with('error', 'Le paiement n’a pas encore été confirmé par Stripe.');
        }

        $this->completeRenewal($vendor);

        return redirect()->route('vendor.subscription')->with('success', 'Votre abonnement a été renouvelé avec succès.');
    }

    public function renew(Request $request, ?string $message = null)
    {
        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            abort(403, 'Aucun compte vendeur associé.');
        }

        $this->completeRenewal($vendor);

        return redirect()->route('vendor.subscription')->with('success', $message ?? 'Votre abonnement a été renouvelé avec succès.');
    }

    public function cancelled()
    {
        return redirect()->route('vendor.subscription')->with('error', 'Le paiement a été annulé.');
    }

    public function cancel(Request $request)
    {
        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            abort(403, 'Aucun compte vendeur associé.');
        }

        $vendor->withdraw('Retrait volontaire du vendeur');

        return redirect()->route('login')->with('success', 'Votre boutique a été retirée de la plateforme.');
    }

    protected function completeRenewal(Vendor $vendor): void
    {
        $newExpiry = now()->addMonth();

        $vendor->update([
            'status' => 'active',
            'payment_status' => 'paid',
            'is_active' => true,
            'is_verified' => true,
            'approved_at' => $vendor->approved_at ?? now(),
            'subscription_starts_at' => $vendor->subscription_starts_at ?? now(),
            'subscription_ends_at' => $newExpiry,
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        $this->createSubscriptionMessage($vendor, 'renewed', 'Abonnement renouvelé', 'Votre abonnement mensuel a bien été renouvelé jusqu’au ' . $newExpiry->format('d/m/Y') . '.');
        $this->createAdminSubscriptionMessage($vendor, 'renewed', 'Abonnement renouvelé', 'La boutique ' . $vendor->name . ' a renouvelé son abonnement jusqu’au ' . $newExpiry->format('d/m/Y') . '.');
    }

    protected function createSubscriptionMessage(Vendor $vendor, string $stage, string $title, string $message): void
    {
        foreach ($vendor->users()->get() as $user) {
            $existing = $user->inboxEntries()
                ->where('type', 'subscription_alert')
                ->where('meta->stage', $stage)
                ->where('meta->vendor_id', $vendor->id)
                ->exists();

            if ($existing) {
                continue;
            }

            $inboxEntry = InboxEntry::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'type' => 'subscription_alert',
                'icon' => 'fas fa-bell',
                'is_read' => false,
                'meta' => [
                    'vendor_id' => $vendor->id,
                    'stage' => $stage,
                    'recipient_type' => 'vendor',
                    'subscription_ends_at' => $vendor->subscription_ends_at?->toDateTimeString(),
                ],
            ]);

            SubscriptionAlertLog::create([
                'vendor_id' => $vendor->id,
                'user_id' => $user->id,
                'recipient_type' => 'vendor',
                'stage' => $stage,
                'title' => $title,
                'message' => $message,
                'type' => 'subscription_alert',
                'status' => 'sent',
                'sent_at' => now(),
                'meta' => [
                    'inbox_entry_id' => $inboxEntry->id,
                    'subscription_ends_at' => $vendor->subscription_ends_at?->toDateTimeString(),
                ],
            ]);

            $user->notify(new SubscriptionAlertNotification($vendor, $stage, $title, $message));
        }
    }

    protected function createAdminSubscriptionMessage(Vendor $vendor, string $stage, string $title, string $message): void
    {
        foreach (User::role('super-admin')->get() as $admin) {
            $existing = $admin->inboxEntries()
                ->where('type', 'subscription_alert')
                ->where('meta->stage', $stage)
                ->where('meta->vendor_id', $vendor->id)
                ->exists();

            if ($existing) {
                continue;
            }

            $inboxEntry = InboxEntry::create([
                'user_id' => $admin->id,
                'title' => $title,
                'message' => $message,
                'type' => 'subscription_alert',
                'icon' => 'fas fa-user-shield',
                'is_read' => false,
                'meta' => [
                    'vendor_id' => $vendor->id,
                    'stage' => $stage,
                    'recipient_type' => 'admin',
                    'subscription_ends_at' => $vendor->subscription_ends_at?->toDateTimeString(),
                ],
            ]);

            SubscriptionAlertLog::create([
                'vendor_id' => $vendor->id,
                'user_id' => $admin->id,
                'recipient_type' => 'admin',
                'stage' => $stage,
                'title' => $title,
                'message' => $message,
                'type' => 'subscription_alert',
                'status' => 'sent',
                'sent_at' => now(),
                'meta' => [
                    'inbox_entry_id' => $inboxEntry->id,
                    'subscription_ends_at' => $vendor->subscription_ends_at?->toDateTimeString(),
                ],
            ]);

            $admin->notify(new SubscriptionAlertNotification($vendor, $stage, $title, $message));
        }
    }
}
