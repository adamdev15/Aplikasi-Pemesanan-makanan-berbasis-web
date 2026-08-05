@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Manajemen Pesanan</h1>
        <p class="text-gray-500 mt-1">Kelola data pesanan masuk dan status pengiriman</p>
    </div>
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex space-x-2">
            <select name="status_pesanan" onchange="this.form.submit()" class="border-gray-200 rounded-lg focus:ring-primary focus:border-primary text-sm text-gray-600">
                <option value="">Semua Status</option>
                <option value="dibuat" {{ request('status_pesanan') == 'dibuat' ? 'selected' : '' }}>Dibuat</option>
                <option value="diproses" {{ request('status_pesanan') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="dikirim" {{ request('status_pesanan') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="selesai" {{ request('status_pesanan') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status_pesanan') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="w-full md:w-72 relative flex">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice atau nama..." class="w-full pl-10 pr-4 py-2 border-gray-200 rounded-l-lg focus:ring-primary focus:border-primary text-sm">
            <button type="submit" class="bg-primary hover:bg-orange-600 text-white px-4 rounded-r-lg transition-colors">
                Cari
            </button>
        </div>
    </form>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white text-gray-500 text-sm border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-semibold">Invoice & Tgl</th>
                    <th class="px-6 py-4 font-semibold">Pelanggan</th>
                    <th class="px-6 py-4 font-semibold">Total & Pembayaran</th>
                    <th class="px-6 py-4 font-semibold">Status Pesanan</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-primary">{{ $order->nomor_invoice }}</div>
                            <div class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-dark">{{ $order->user->nama ?? $order->nama_penerima }}</div>
                            <div class="text-xs text-gray-500">{{ $order->nomor_whatsapp }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-dark">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</div>
                            @php
                                $payStatus = $order->payment->status_pembayaran ?? 'pending';
                                $payColor = [
                                    'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-200',
                                    'settlement' => 'bg-green-50 text-green-600 border-green-200',
                                    'expire' => 'bg-red-50 text-red-600 border-red-200',
                                    'cancel' => 'bg-red-50 text-red-600 border-red-200',
                                ][$payStatus] ?? 'bg-gray-50 text-gray-600';
                            @endphp
                            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded border {{ $payColor }}">
                                {{ strtoupper($payStatus) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $ordStatus = $order->status_pesanan;
                                $ordColor = [
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                    'diproses' => 'bg-blue-100 text-blue-700',
                                    'sedang_dibuat' => 'bg-indigo-100 text-indigo-700',
                                    'siap_diambil' => 'bg-teal-100 text-teal-700',
                                    'dikirim' => 'bg-purple-100 text-purple-700',
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'dibatalkan' => 'bg-red-100 text-red-700',
                                ][$ordStatus];
                            @endphp
                            <button onclick="editStatus({{ $order->id }}, '{{ $ordStatus }}')" class="px-3 py-1 text-xs font-bold rounded-lg border-b-2 hover:opacity-80 transition-opacity {{ $ordColor }} flex items-center justify-between w-full min-w-[140px]">
                                {{ ucwords(str_replace('_', ' ', $ordStatus)) }}
                                <i class="ph ph-caret-down ml-2"></i>
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 inline-flex items-center justify-center transition-colors">
                                <i class="ph ph-eye text-lg"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="ph ph-receipt text-4xl mb-2 text-gray-300 block"></i>
                            Belum ada data pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($orders->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>

<!-- Modal Edit Status -->
<div id="modalStatus" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Update Status Pesanan</h3>
                    <button onclick="closeModal('modalStatus')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form id="formStatus" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status Baru</label>
                            <select name="status_pesanan" id="status_pesanan" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
                                <option value="diproses">Diproses</option>
                                <option value="sedang_dibuat">Sedang Dibuat</option>
                                <option value="siap_diambil">Siap Diambil</option>
                                <option value="dikirim">Dikirim</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="closeModal('modalStatus')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function editStatus(id, currentStatus) {
        document.getElementById('status_pesanan').value = currentStatus;
        document.getElementById('formStatus').action = `/admin/orders/${id}`;
        openModal('modalStatus');
    }
</script>
@endpush
@endsection
