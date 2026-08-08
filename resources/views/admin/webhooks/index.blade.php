@extends('layouts.admin')

@php
$statuses = ['unprocessed', 'processed', 'failed', 'ignored'];
$currentStatus = request()->query('processing_status');
$counts = $statusCounts ?? [];
$totalCount = array_sum($counts);

function statusBadge($status) {
    return match($status) {
        'processed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
        'failed' => 'bg-red-50 text-red-700 ring-red-600/10',
        'ignored' => 'bg-gray-50 text-gray-400 ring-gray-500/10',
        'unprocessed' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
        default => 'bg-gray-50 text-gray-600 ring-gray-500/10',
    };
}
@endphp

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Webhook Audit Logs</h1>
        <p class="text-sm text-gray-500 mt-1">Gateway webhook event history</p>
    </div>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('admin.webhooks.index') }}"
        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ !$currentStatus ? 'bg-gray-900 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        All <span class="ml-1.5 text-xs opacity-60">{{ $totalCount }}</span>
    </a>
    @foreach($statuses as $status)
    <a href="{{ route('admin.webhooks.index', ['processing_status' => $status]) }}"
        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ $currentStatus === $status ? 'bg-gray-900 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        {{ ucfirst($status) }} <span class="ml-1.5 text-xs opacity-60">{{ $counts[$status] ?? 0 }}</span>
    </a>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                <th class="pl-6 pr-3 py-3.5">Event ID</th>
                <th class="px-3 py-3.5">Gateway</th>
                <th class="px-3 py-3.5">Event Type</th>
                <th class="px-3 py-3.5">Processing</th>
                <th class="pl-3 pr-6 py-3.5">Timestamp</th>
                <th class="pl-3 pr-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($webhooks as $webhook)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="pl-6 pr-3 py-3.5 font-mono text-xs text-gray-600">{{ Str::limit($webhook->idempotency_event_id, 20) }}</td>
                <td class="px-3 py-3.5 text-gray-900">{{ $webhook->gateway_name }}</td>
                <td class="px-3 py-3.5 font-mono text-xs text-gray-600">{{ $webhook->event_type }}</td>
                <td class="px-3 py-3.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium ring-1 ring-inset {{ statusBadge($webhook->processing_status) }}">{{ ucfirst($webhook->processing_status) }}</span>
                </td>
                <td class="pl-3 pr-6 py-3.5 text-gray-500 text-xs">{{ $webhook->created_at->format('M d, Y H:i:s') }}</td>
                <td class="pl-3 pr-6 py-3.5 text-right">
                    <a href="{{ route('admin.webhooks.show', $webhook) }}" class="text-sm text-gray-600 hover:text-gray-900">View Payload</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No webhook logs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $webhooks->links() }}</div>
@endsection
