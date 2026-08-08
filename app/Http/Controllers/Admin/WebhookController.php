<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GatewayWebhookLog;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function index(Request $request)
    {
        $query = GatewayWebhookLog::orderBy('created_at', 'desc');

        if ($status = $request->query('processing_status')) {
            $query->where('processing_status', $status);
        }

        $webhooks = $query->paginate(20)->withQueryString();

        $statusCounts = GatewayWebhookLog::selectRaw('processing_status, count(*) as count')
            ->groupBy('processing_status')
            ->pluck('count', 'processing_status');

        return view('admin.webhooks.index', compact('webhooks', 'statusCounts'));
    }

    public function show(GatewayWebhookLog $webhookLog)
    {
        return view('admin.webhooks.show', compact('webhookLog'));
    }
}
