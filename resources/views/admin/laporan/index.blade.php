@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Laporan Penjualan</h1>
        <p class="text-gray-500 mt-1">Ekspor dan analisis data penjualan Ghezka Kue</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Filter Laporan -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
            <h3 class="font-bold text-lg text-dark mb-4 border-b pb-4">Filter Laporan</h3>
            
            <form action="{{ route('admin.laporan.export.excel') }}" method="GET">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                        <select name="periode" id="periode" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                            <option value="hari_ini">Hari Ini</option>
                            <option value="minggu_ini">Minggu Ini</option>
                            <option value="bulan_ini">Bulan Ini</option>
                            <option value="custom">Kustom Range Tanggal</option>
                        </select>
                    </div>
                    
                    <div id="custom-date" class="hidden space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Format Export</label>
                        <div class="flex space-x-2">
                            <select name="bulan" class="border-gray-200 rounded-lg focus:ring-primary focus:border-primary text-sm text-gray-600">
                                <option value="">Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                            </select>
                        
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm mb-2 font-semibold flex items-center transition-colors">
                                <i class="ph ph-file-xls mr-2 text-lg"></i> Excel
                            </button>
                            <button type="submit" formaction="{{ route('admin.laporan.export.pdf') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center transition-colors">
                                <i class="ph ph-file-pdf mr-2 text-lg"></i> PDF
                            </button>
                    </div>
                </div>
                
                <div class="mt-8 space-y-3">
                    <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-semibold py-3 rounded-xl shadow-lg shadow-orange-200 transition-all flex items-center justify-center">
                        <i class="ph ph-download-simple mr-2 text-lg"></i> Download Laporan
                    </button>

                </div>
            </form>
        </div>
    </div>
    
    <!-- Preview Data -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-lg text-dark mb-4">Preview Data (Bulan Ini)</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-500 text-sm border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Tgl</th>
                            <th class="px-4 py-3 font-semibold">Invoice</th>
                            <th class="px-4 py-3 font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($previewData ?? [] as $order)
                            <tr>
                                <td class="px-4 py-3 text-gray-600">{{ $order->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-medium text-dark">{{ $order->nomor_invoice }}</td>
                                <td class="px-4 py-3 font-semibold text-primary">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                                    <i class="ph ph-chart-line-up text-3xl mb-2 text-gray-300 block"></i>
                                    Data preview tidak tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('periode').addEventListener('change', function() {
        if(this.value === 'custom') {
            document.getElementById('custom-date').classList.remove('hidden');
        } else {
            document.getElementById('custom-date').classList.add('hidden');
        }
    });
</script>
@endpush
@endsection
