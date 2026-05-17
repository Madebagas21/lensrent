@extends('layouts.app')

@section('content')
<div class="mb-10 border-b-4 border-black pb-4 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <h2 class="text-4xl font-black uppercase tracking-tight">Staff Desk</h2>
        <p class="mt-2 text-sm font-bold uppercase tracking-widest text-gray-600">Review payments and monitor all orders</p>
    </div>
    <div class="border-2 border-black bg-yellow-300 px-4 py-2 text-sm font-bold uppercase tracking-widest">
        Pending: {{ $pendingPaymentsCount }}
    </div>
</div>

<div class="border-4 border-black bg-white shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] mb-12">
    <div class="border-b-4 border-black p-6 bg-gray-50 flex justify-between items-center">
        <h3 class="text-2xl font-black uppercase tracking-tight">Verification Queue</h3>
    </div>
    <div class="overflow-x-auto p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Customer</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Order Details</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Proof</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-gray-200">
                @forelse($pendingRentals as $rental)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="py-6 pr-4">
                        <div class="font-black uppercase tracking-tight text-lg">{{ $rental->user->name }}</div>
                        <div class="text-sm font-medium text-gray-500 mt-1">{{ $rental->user->email }}</div>
                    </td>
                    <td class="py-6 px-4">
                        <div class="font-bold border border-black inline-block px-2 py-0.5 mb-2 bg-black text-white">{{ $rental->camera->name }}</div>
                        <div class="text-sm font-bold flex gap-4 mt-2">
                            <span>Start Date: {{ $rental->start_date->format('d/m/y') }}</span>
                            <span>End Date: {{ $rental->end_date->format('d/m/y') }}</span>
                        </div>
                        <div class="font-black text-lg mt-2">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
                    </td>
                    <td class="py-6 px-4">
                        <a href="{{ asset('storage/' . $rental->payment->payment_proof) }}" target="_blank" class="border-2 border-black bg-white px-4 py-1 text-xs font-bold uppercase tracking-widest hover:bg-black hover:text-white transition-colors">Open Proof</a>
                    </td>
                    <td class="py-6 pl-4 text-right">
                        <div class="flex justify-end gap-2">
                            <form action="{{ route('admin.payments.verify', $rental->payment->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="verified">
                                <button type="submit" class="border-2 border-black bg-black text-white px-4 py-2 text-xs font-bold uppercase tracking-widest hover:bg-green-500 transition-colors">Approve</button>
                            </form>
                            <form action="{{ route('admin.payments.verify', $rental->payment->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="border-2 border-black bg-white text-black px-4 py-2 text-xs font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white transition-colors">Reject</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-gray-500 font-bold uppercase tracking-widest">
                        No pending payments.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="border-4 border-black bg-white shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] mb-12">
    <div class="border-b-4 border-black p-6 bg-gray-50 flex justify-between items-center">
        <h3 class="text-2xl font-black uppercase tracking-tight">Transactions Log</h3>
    </div>
    <div class="overflow-x-auto p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Customer</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Order Details</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4">Status</th>
                    <th class="border-b-4 border-black pb-4 text-sm font-bold uppercase tracking-widest w-1/4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-gray-200">
                @forelse($rentals as $rental)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="py-6 pr-4">
                        <div class="font-black uppercase tracking-tight text-lg">{{ $rental->user->name }}</div>
                        <div class="text-sm font-medium text-gray-500 mt-1">{{ $rental->user->email }}</div>
                    </td>
                    <td class="py-6 px-4">
                        <div class="font-bold border border-black inline-block px-2 py-0.5 mb-2 bg-black text-white">{{ $rental->camera->name }}</div>
                        <div class="text-sm font-bold flex gap-4 mt-2">
                            <span>Start Date: {{ $rental->start_date->format('d/m/y') }}</span>
                            <span>End Date: {{ $rental->end_date->format('d/m/y') }}</span>
                        </div>
                        <div class="font-black text-lg mt-2">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
                    </td>
                    <td class="py-6 px-4">
                        @if($rental->status == 'pending')
                            <span class="border-2 border-black bg-yellow-300 px-3 py-1 text-xs font-black uppercase tracking-widest shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                Pending
                            </span>
                        @elseif($rental->status == 'approved')
                            <span class="border-2 border-black bg-blue-400 px-3 py-1 text-xs font-black uppercase tracking-widest shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                Approved
                            </span>
                        @elseif($rental->status == 'completed')
                            <span class="border-2 border-black bg-green-400 px-3 py-1 text-xs font-black uppercase tracking-widest shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                Completed
                            </span>
                        @else
                            <span class="border-2 border-black bg-gray-200 px-3 py-1 text-xs font-black uppercase tracking-widest">
                                {{ $rental->status }}
                            </span>
                        @endif

                        @if($rental->payment && $rental->payment->status == 'pending')
                            <div class="mt-4 text-xs font-black uppercase tracking-widest text-red-600 flex items-center gap-1 animate-pulse">
                                <div class="w-2 h-2 bg-red-600 rounded-full"></div>
                                Check Payment
                            </div>
                        @endif
                    </td>
                    <td class="py-6 pl-4 text-right">
                        @if($rental->payment && $rental->payment->status == 'pending')
                            <div class="flex flex-col items-end gap-2">
                                <a href="{{ asset('storage/' . $rental->payment->payment_proof) }}" target="_blank" class="border-2 border-black bg-white px-4 py-1 text-xs font-bold uppercase tracking-widest hover:bg-black hover:text-white transition-colors">Check Payment</a>
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.payments.verify', $rental->payment->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="verified">
                                        <button type="submit" class="border-2 border-black bg-black text-white px-4 py-1 text-xs font-bold uppercase tracking-widest hover:bg-green-500 transition-colors">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.payments.verify', $rental->payment->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="border-2 border-black bg-white text-black px-4 py-1 text-xs font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white transition-colors">Reject</button>
                                    </form>
                                </div>
                            </div>
                        @elseif($rental->status == 'approved')
                            <form action="{{ route('staff.rentals.return', $rental->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="border-2 border-black bg-black text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-black transition-colors shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1">Return</button>
                            </form>
                        @else
                            <span class="text-xs font-bold uppercase tracking-widest text-gray-400">No Action</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-gray-500 font-bold uppercase tracking-widest">
                        No transactions recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection