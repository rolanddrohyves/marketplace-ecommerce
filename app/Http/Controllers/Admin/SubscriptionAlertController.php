<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionAlertLog;
use Illuminate\Http\Request;

class SubscriptionAlertController extends Controller
{
    public function index(Request $request)
    {
        $query = SubscriptionAlertLog::with(['vendor', 'user'])->recent();

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('recipient_type')) {
            $query->where('recipient_type', $request->recipient_type);
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        $alerts = $query->paginate(20)->appends($request->query());

        return view('admin.subscription-alerts.index', compact('alerts'));
    }

    public function markAsRead(SubscriptionAlertLog $alert)
    {
        $alert->update([
            'status' => 'read',
            'read_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Alerte marquée comme lue.');
    }
}
