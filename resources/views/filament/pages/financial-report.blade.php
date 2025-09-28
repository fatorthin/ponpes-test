<x-filament-panels::page>
    <div class="space-y-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Laporan Keuangan</h1>
                    <p class="text-blue-100 mt-2">Analisis keuangan pondok pesantren secara detail</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-semibold">{{ $this->selectedYear ?? now()->year }}</div>
                    <div class="text-blue-200 capitalize">
                        {{ $this->reportType === 'monthly' ? 'Laporan Bulanan' : 'Laporan Tahunan' }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z">
                    </path>
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Filter Laporan</h2>
            </div>
            {{ $this->form }}
        </div>

        <!-- Summary Cards -->
        @php
            $reportData = $this->getReportData();
            $summary = $reportData['summary'] ?? [];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Pemasukan -->
            <div
                class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-sm font-medium uppercase tracking-wide">Total Pemasukan</p>
                        <p class="text-3xl font-bold text-green-800 mt-2">Rp
                            {{ number_format($summary['total_income'] ?? 0, 0, ',', '.') }}</p>
                        <p class="text-green-600 text-sm mt-1">Pendapatan tahun {{ $this->selectedYear ?? now()->year }}
                        </p>
                    </div>
                    <div class="bg-green-500 rounded-full p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Pengeluaran -->
            <div
                class="bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-600 text-sm font-medium uppercase tracking-wide">Total Pengeluaran</p>
                        <p class="text-3xl font-bold text-red-800 mt-2">Rp
                            {{ number_format($summary['total_expense'] ?? 0, 0, ',', '.') }}</p>
                        <p class="text-red-600 text-sm mt-1">Biaya operasional tahun
                            {{ $this->selectedYear ?? now()->year }}</p>
                    </div>
                    <div class="bg-red-500 rounded-full p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Laba Bersih -->
            <div
                class="bg-gradient-to-br {{ ($summary['net_income'] ?? 0) >= 0 ? 'from-blue-50 to-blue-100 border-blue-200' : 'from-orange-50 to-orange-100 border-orange-200' }} border rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p
                            class="{{ ($summary['net_income'] ?? 0) >= 0 ? 'text-blue-600' : 'text-orange-600' }} text-sm font-medium uppercase tracking-wide">
                            Laba Bersih</p>
                        <p
                            class="text-3xl font-bold {{ ($summary['net_income'] ?? 0) >= 0 ? 'text-blue-800' : 'text-orange-800' }} mt-2">
                            Rp {{ number_format($summary['net_income'] ?? 0, 0, ',', '.') }}</p>
                        <p
                            class="{{ ($summary['net_income'] ?? 0) >= 0 ? 'text-blue-600' : 'text-orange-600' }} text-sm mt-1">
                            {{ ($summary['net_income'] ?? 0) >= 0 ? 'Surplus' : 'Defisit' }} tahun
                            {{ $this->selectedYear ?? now()->year }}
                        </p>
                    </div>
                    <div class="bg-{{ ($summary['net_income'] ?? 0) >= 0 ? 'blue' : 'orange' }}-500 rounded-full p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-600 mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <h2 class="text-xl font-semibold text-gray-800">
                            {{ $this->reportType === 'monthly' ? 'Laporan Keuangan Bulanan' : 'Laporan Keuangan Tahunan' }}
                            {{ $this->selectedYear ?? now()->year }}
                        </h2>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $this->reportType === 'monthly' ? 'Bulanan' : 'Tahunan' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6">
                @if ($this->reportType === 'monthly')
                    @include('filament.pages.partials.monthly-report')
                @else
                    @include('filament.pages.partials.yearly-report')
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('refresh-report', () => {
                // Trigger re-render of the report
                Livewire.dispatch('$refresh');
            });
        });
    </script>
</x-filament-panels::page>
