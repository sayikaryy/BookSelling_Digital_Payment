@extends('layouts.admin')

@php
function webhookStatusClass($status) {
    return match($status) {
        'processed' => 'bg-green-100 text-green-700',
        'failed' => 'bg-red-100 text-red-700',
        'ignored' => 'bg-gray-100 text-gray-500',
        'unprocessed' => 'bg-yellow-100 text-yellow-700',
        default => 'bg-gray-100 text-gray-700',
    };
}
@endphp

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Webhook Detail</h1>
    <a href="{{ route('admin.webhooks.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Webhook Logs</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Event Information</h2>
        <dl class="space-y-3">
            <div class="flex justify-between">
                <dt class="text-gray-500">Event ID</dt>
                <dd class="font-mono text-xs">{{ $webhookLog->idempotency_event_id }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Gateway</dt>
                <dd>{{ $webhookLog->gateway_name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Event Type</dt>
                <dd class="font-mono text-xs">{{ $webhookLog->event_type }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Processing Status</dt>
                <dd><span class="px-2 py-1 text-xs rounded-full font-medium {{ webhookStatusClass($webhookLog->processing_status) }}">{{ ucfirst($webhookLog->processing_status) }}</span></dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Created At</dt>
                <dd>{{ $webhookLog->created_at->format('M d, Y H:i:s') }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Processed At</dt>
                <dd>{{ $webhookLog->processed_at ? $webhookLog->processed_at->format('M d, Y H:i:s') : 'N/A' }}</dd>
            </div>
            @if($webhookLog->error_message)
            <div class="flex justify-between">
                <dt class="text-gray-500">Error</dt>
                <dd class="text-red-600 text-sm">{{ $webhookLog->error_message }}</dd>
            </div>
            @endif
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">HTTP Headers</h2>
        <pre class="bg-gray-50 p-4 rounded text-xs overflow-x-auto">{{ json_encode($webhookLog->http_headers, JSON_PRETTY_PRINT) }}</pre>
    </div>

    <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Request Payload</h2>
        <pre class="bg-gray-50 p-4 rounded text-sm overflow-x-auto">{{ json_encode($webhookLog->payload, JSON_PRETTY_PRINT) }}</pre>
    </div>
</div>
@endsection
