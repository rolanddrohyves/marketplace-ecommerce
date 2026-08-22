<?php

namespace App\Console\Commands;

use App\Models\InboxEntry;
use App\Models\SubscriptionAlertLog;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\SubscriptionAlertNotification;
use Illuminate\Console\Command;

class CheckVendorSubscriptions extends Command
{
    protected $signature = 'vendors:check-subscriptions';

    protected $description = 'Vérifie les abonnements expirés, envoie les alertes et suspend les boutiques concernées';

    public function handle(): int
    {
        $vendors = Vendor::where('status', 'active')
            ->where('is_active', true)
            ->whereNotNull('subscription_ends_at')
            ->get();

        foreach ($vendors as $vendor) {
            $endsAt = $vendor->subscription_ends_at;

            if (!$endsAt) {
                continue;
            }

            if ($endsAt->isPast()) {
                $vendor->suspend('Abonnement mensuel non payé');
                $this->notifyVendor($vendor, 'expired', 'Abonnement expiré', 'Votre abonnement mensuel est expiré. Merci de le renouveler pour réactiver votre boutique.');
                $this->notifyAdmins($vendor, 'expired', 'Abonnement expiré', 'La boutique ' . $vendor->name . ' a expiré son abonnement le ' . $endsAt->format('d/m/Y') . '.');
                $this->info('Boutique suspendue : ' . $vendor->name);
                continue;
            }

            $daysRemaining = now()->diffInDays($endsAt, false);
            if ($daysRemaining <= 7) {
                $this->notifyVendor($vendor, 'warning', 'Fin d\'abonnement prochaine', 'Votre abonnement mensuel se termine le ' . $endsAt->format('d/m/Y') . '. Merci de le renouveler avant la date limite.');
                $this->notifyAdmins($vendor, 'warning', 'Abonnement à échéance', 'La boutique ' . $vendor->name . ' doit renouveler son abonnement le ' . $endsAt->format('d/m/Y') . '.');
            }
        }

        return self::SUCCESS;
    }

    protected function notifyVendor(Vendor $vendor, string $stage, string $title, string $message): void
    {
        foreach ($vendor->users()->get() as $user) {
            $this->createInboxEntry($user, $vendor, $stage, $title, $message, 'vendor');
        }
    }

    protected function notifyAdmins(Vendor $vendor, string $stage, string $title, string $message): void
    {
        $admins = User::role('super-admin')->get();

        foreach ($admins as $admin) {
            $this->createInboxEntry($admin, $vendor, $stage, $title, $message, 'admin');
        }
    }

    protected function createInboxEntry(User $user, Vendor $vendor, string $stage, string $title, string $message, string $recipientType): void
    {
        $alreadySent = $user->inboxEntries()
            ->where('type', 'subscription_alert')
            ->where('meta->stage', $stage)
            ->where('meta->vendor_id', $vendor->id)
            ->exists();

        if ($alreadySent) {
            return;
        }

        $inboxEntry = InboxEntry::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => 'subscription_alert',
            'icon' => 'fas fa-credit-card',
            'is_read' => false,
            'meta' => [
                'vendor_id' => $vendor->id,
                'stage' => $stage,
                'recipient_type' => $recipientType,
                'subscription_ends_at' => $vendor->subscription_ends_at?->toDateTimeString(),
            ],
        ]);

        SubscriptionAlertLog::create([
            'vendor_id' => $vendor->id,
            'user_id' => $user->id,
            'recipient_type' => $recipientType,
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
