<x-filament-panels::page>
    <div class="space-y-6">
        @php
            $data = $this->getViewData();
            $stats = $data['stats'];
            $charts = $data['charts'];
            $topProducts = $data['topProducts'];
            $currentMonth = $data['currentMonth'];
        @endphp

        <!-- === STAT CARDS ROW 1 === -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <!-- OMZET -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Omzet</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($stats['omzet']['value'] / 1000000000, 2, ',', '.') }}Jt</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $stats['omzet']['label'] }}</p>
                    </div>
                    <a href="#" class="text-blue-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H4a2.5 2.5 0 0 0-2.5 2.5v12a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V9.5"/></svg></a>
                </div>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full {{ $stats['omzet']['change'] >= 0 ? 'bg-green-500' : 'bg-red-500' }} w-3/4"></div>
                    </div>
                    <p class="mt-2 text-xs {{ $stats['omzet']['change'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Bulan lalu {{ number_format($stats['omzet']['change'], 1) }}%
                    </p>
                </div>
            </div>

            <!-- NOTA -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Nota</p>
                        <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['nota']['value'] }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $stats['nota']['label'] }}</p>
                    </div>
                    <a href="#" class="text-blue-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H4a2.5 2.5 0 0 0-2.5 2.5v12a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V9.5"/></svg></a>
                </div>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 w-2/4"></div>
                    </div>
                    <p class="mt-2 text-xs text-blue-600">Bulan lalu {{ number_format($stats['nota']['change'], 1) }}%</p>
                </div>
            </div>

            <!-- QTY TERJUAL -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Qty Terjual</p>
                        <p class="mt-2 text-3xl font-bold text-orange-600">{{ number_format($stats['qty']['value'] / 1000000, 2, ',', '.') }}Rb</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $stats['qty']['label'] }}</p>
                    </div>
                    <a href="#" class="text-blue-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H4a2.5 2.5 0 0 0-2.5 2.5v12a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V9.5"/></svg></a>
                </div>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 w-3/4"></div>
                    </div>
                    <p class="mt-2 text-xs text-orange-600">Bulan lalu {{ number_format($stats['qty']['change'], 1) }}%</p>
                </div>
            </div>

            <!-- RATA-RATA TRANSAKSI -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Rata-rata Transaksi</p>
                        <p class="mt-2 text-3xl font-bold text-red-600">Rp {{ number_format($stats['avgTransaksi']['value'] / 1000000, 2, ',', '.') }}Jt</p>
                        <p class="mt-1 text-xs text-gray-500">Bulan lalu Rp {{ number_format($stats['avgTransaksi']['change'], 1) }}%</p>
                    </div>
                    <a href="#" class="text-blue-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H4a2.5 2.5 0 0 0-2.5 2.5v12a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V9.5"/></svg></a>
                </div>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 w-3/4"></div>
                    </div>
                    <p class="mt-2 text-xs text-red-600">Bulan lalu {{ number_format($stats['avgTransaksi']['change'], 1) }}%</p>
                </div>
            </div>
        </div>

        <!-- === STAT CARDS ROW 2 === -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <!-- PIUTANG -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-600">Piutang</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($stats['piutang']['value'] / 1000000000, 2, ',', '.') }}Jt</p>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 w-full"></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">{{ $stats['piutang']['label'] }}</p>
                </div>
            </div>

            <!-- HUTANG -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-600">Hutang</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($stats['hutang']['value'], 0, ',', '.') }}</p>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 w-full"></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">{{ $stats['hutang']['label'] }}</p>
                </div>
            </div>

            <!-- CUSTOMER AKTIF -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-600">Customer Aktif</p>
                <p class="mt-2 text-3xl font-bold text-orange-600">{{ $stats['customerAktif']['value'] }}</p>
                <div class="mt-4">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 w-3/4"></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">{{ $stats['customerAktif']['label'] }}</p>
                </div>
            </div>
        </div>

        <!-- === CHARTS ROW 1 === -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Omzet Bulan Ini (Donut) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Omzet Bulan Ini <span class="text-gray-500 font-normal">{{ $currentMonth }}</span></h3>
                <canvas id="chartMonthly" class="mx-auto" style="max-width: 250px; max-height: 250px;"></canvas>
            </div>

            <!-- Omzet per Bulan (Bar) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Omzet per Bulan <span class="text-gray-500 font-normal">2026</span></h3>
                <canvas id="chartYearly" class="mx-auto" style="max-width: 400px; max-height: 300px;"></canvas>
            </div>
        </div>

        <!-- === CHARTS ROW 2 === -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Omzet per Hari (Line) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm col-span-2">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Omzet per Hari <span class="text-gray-500 font-normal">{{ $currentMonth }}</span></h3>
                <canvas id="chartDaily" style="max-height: 300px;"></canvas>
            </div>
        </div>

        <!-- === CHARTS ROW 3 === -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Rasio Omzet Customer -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Rasio Omzet Customer</h3>
                <canvas id="chartCustomerRatio" class="mx-auto" style="max-width: 250px; max-height: 250px;"></canvas>
            </div>

            <!-- Omzet per Salesman -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Omzet per Salesman</h3>
                <canvas id="chartSalesman" class="mx-auto" style="max-width: 400px; max-height: 250px;"></canvas>
            </div>
        </div>

        <!-- === TOP 10 PRODUCTS TABLE === -->
        <div class="rounded-lg border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">10 Produk Terlaris</h2>
                <p class="text-xs text-gray-500 mt-1">{{ $currentMonth }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600">Satuan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-600">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-600">Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($topProducts as $index => $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $product->product->code ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900 font-medium">{{ $product->product->name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">Pcs</td>
                            <td class="px-6 py-3 text-sm text-right text-gray-900">{{ number_format($product->total_qty, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-right text-gray-900 font-medium">Rp {{ number_format($product->total_omzet, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const brandColor = '#3b82f6';
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true, position: 'bottom' }
            }
        };

        // Chart 1: Monthly Donut
        new Chart(document.getElementById('chartMonthly'), {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($charts['daily'])),
                datasets: [{
                    data: @json(array_values($charts['daily'])),
                    backgroundColor: [
                        '#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6',
                        '#06b6d4', '#ec4899', '#14b8a6', '#f97316', '#6366f1',
                        '#0ea5e9', '#84cc16', '#d946ef', '#22d3ee', '#eab308'
                    ]
                }]
            },
            options: chartOptions
        });

        // Chart 2: Yearly Bar
        new Chart(document.getElementById('chartYearly'), {
            type: 'bar',
            data: {
                labels: @json(array_keys($charts['monthly'])),
                datasets: [{
                    label: 'Omzet (Jt)',
                    data: @json(array_values($charts['monthly'])),
                    backgroundColor: brandColor
                }]
            },
            options: { ...chartOptions, indexAxis: 'y' }
        });

        // Chart 3: Daily Line
        const dailyDays = Array.from({length: Math.max(...Object.keys(@json($charts['dailyTrend']['current'])))}, (_, i) => i + 1);
        new Chart(document.getElementById('chartDaily'), {
            type: 'line',
            data: {
                labels: dailyDays,
                datasets: [
                    {
                        label: 'Periode Saat Ini',
                        data: @json(array_values($charts['dailyTrend']['current'])),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Periode Sebelumnya',
                        data: @json(array_values($charts['dailyTrend']['previous'])),
                        borderColor: '#bfdbfe',
                        backgroundColor: 'rgba(191, 219, 254, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: { ...chartOptions, plugins: { ...chartOptions.plugins, filler: { propagate: true } } }
        });

        // Chart 4: Customer Ratio Donut
        new Chart(document.getElementById('chartCustomerRatio'), {
            type: 'doughnut',
            data: {
                labels: ['Customer Baru', 'Customer Lama', 'CASH'],
                datasets: [{
                    data: [@json($charts['customerRatio']['new']), @json($charts['customerRatio']['repeat']), 0],
                    backgroundColor: ['#3b82f6', '#ef4444', '#10b981']
                }]
            },
            options: chartOptions
        });

        // Chart 5: Salesman Bar
        const salesmanNames = @json(array_column($charts['salesman'], 'name'));
        const salesmanValues = @json(array_column($charts['salesman'], 'total'));
        new Chart(document.getElementById('chartSalesman'), {
            type: 'bar',
            data: {
                labels: salesmanNames,
                datasets: [{
                    label: 'Omzet (Jt)',
                    data: salesmanValues,
                    backgroundColor: brandColor
                }]
            },
            options: chartOptions
        });
    </script>
</x-filament-panels::page>
