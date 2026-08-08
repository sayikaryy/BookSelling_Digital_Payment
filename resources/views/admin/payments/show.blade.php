@extends('layouts.admin')

@section('title', 'Payment Detail — ' . $payment->transaction_reference)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.payments.index') }}" class="hover:text-blue-600">Digital Payments</a>
                <span>&rarr;</span>
                <span>{{ $payment->transaction_reference }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Transaction Ref: {{ $payment->transaction_reference }}</h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.payments.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                &larr; Back to Payments
            </a>
        </div>
    </div>

    <!-- Main Payment Details & KHQR Simulation Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Payment Meta Column -->
        <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-6">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Status Badge</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border mt-1 {{ $payment->status_badge['bg'] }}">
                        <span class="w-2 h-2 rounded-full {{ $payment->status_badge['dot'] }}"></span>
                        {{ $payment->status_badge['label'] }}
                    </span>
                </div>
                <div class="text-right">
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Amount</span>
                    <span class="text-2xl font-extrabold text-slate-900">${{ number_format($payment->amount, 2) }} {{ $payment->currency }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">Gateway Name</span>
                    <span class="font-bold text-slate-900 text-sm mt-0.5 block">{{ $payment->gateway_name }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">Payment Method</span>
                    <span class="font-bold text-slate-900 text-sm mt-0.5 block">{{ $payment->method_label }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">External Reference</span>
                    <span class="font-mono text-slate-700 mt-0.5 block">{{ $payment->external_reference ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">Associated Order #</span>
                    @if($payment->order)
                        <a href="{{ route('admin.orders.show', $payment->order) }}" class="font-mono font-bold text-blue-600 hover:underline mt-0.5 block">
                            {{ $payment->order->order_number }}
                        </a>
                    @else
                        <span class="text-slate-400">N/A</span>
                    @endif
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">Created Date</span>
                    <span class="text-slate-700 mt-0.5 block">{{ $payment->created_at ? $payment->created_at->format('M d, Y H:i:s') : 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block">Captured / Settlement Date</span>
                    <span class="text-slate-700 mt-0.5 block">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y H:i:s') : 'Unsettled' }}</span>
                </div>
            </div>

            <!-- Simulation Controller Panel -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Academic Simulation Controller</h4>
                <p class="text-xs text-slate-500">Manually trigger simulated gateway callbacks to test backend order reconciliation.</p>
                
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.payments.simulate', $payment) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="successful">
                        <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-600/20 transition-all">
                            Simulate Payment Success (Green)
                        </button>
                    </form>
                    <form action="{{ route('admin.payments.simulate', $payment) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="failed">
                        <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-bold shadow-md shadow-rose-600/20 transition-all">
                            Simulate Payment Failure (Red)
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Simulated ABA KHQR Card -->
        <div class="bg-gradient-to-br from-red-600 via-rose-700 to-rose-900 rounded-2xl text-white p-6 shadow-xl flex flex-col justify-between items-center text-center">
            <div>
                <div class="inline-block bg-white/10 px-3 py-1 rounded-full text-[10px] font-mono tracking-widest uppercase mb-3 border border-white/20">
                    ABA KHQR Simulator
                </div>
                <h3 class="text-lg font-extrabold tracking-tight">KHQR Payment Tag</h3>
                <p class="text-xs text-rose-100 mt-1">EMVCo Compliant KHQR Payload</p>
            </div>

            <!-- Simulated QR Code Graphic -->
            <div class="bg-white p-4 rounded-2xl shadow-inner my-4 text-slate-900">
                <div class="w-36 h-36 border-4 border-slate-900 p-2 flex flex-col items-center justify-center relative bg-slate-50 rounded-lg">
                    <div class="text-[10px] font-black text-rose-600 tracking-tighter uppercase mb-1">KHQR</div>
                    <div class="grid grid-cols-6 gap-1 w-full h-24 p-1">
                        @for($i = 0; $i < 36; $i++)
                            <div class="bg-slate-900 rounded-xs {{ rand(0,1) ? 'opacity-100' : 'opacity-10' }}"></div>
                        @endfor
                    </div>
                </div>
                <span class="text-[10px] font-mono font-bold text-slate-600 mt-2 block">${{ number_format($payment->amount, 2) }} {{ $payment->currency }}</span>
            </div>

            <div class="text-[10px] text-rose-200 font-mono">
                Payload UUID: {{ substr($payment->payment_uuid, 0, 18) }}...
            </div>
        </div>

    </div>

</div>
@endsection
