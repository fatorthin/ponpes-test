@php
    $reportData = $this->getReportData();
    $data = $reportData['data'] ?? [];
    $year = $reportData['year'] ?? now()->year;
@endphp

<div class="space-y-6">
    <!-- Yearly Report Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                        {{ $year }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @php
                    $totalAll = array_sum(array_column($data, 'amount'));
                @endphp
                @foreach ($data as $row)
                    @php
                        $percentage = $totalAll > 0 ? ($row['amount'] / $totalAll) * 100 : 0;
                    @endphp
                    <tr
                        class="{{ $row['type'] === 'Pemasukan' ? 'bg-green-50 hover:bg-green-100' : 'bg-red-50 hover:bg-red-100' }} transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $row['category'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $row['type'] === 'Pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $row['type'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                            <span
                                class="px-3 py-1 rounded-md {{ $row['type'] === 'Pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                Rp {{ number_format($row['amount'], 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-{{ $row['type'] === 'Pemasukan' ? 'green' : 'red' }}-500 h-2 rounded-full"
                                        style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-sm font-medium">{{ number_format($percentage, 1) }}%</span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-100">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900" colspan="2">
                        TOTAL
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                        <span class="px-3 py-1 rounded-md bg-gray-200 text-gray-800">
                            Rp {{ number_format($totalAll, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                        100.0%
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Income vs Expense Chart -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Pemasukan vs Pengeluaran</h4>
            <div class="space-y-4">
                @php
                    $totalIncome = 0;
                    $totalExpense = 0;
                    foreach ($data as $row) {
                        if ($row['type'] === 'Pemasukan') {
                            $totalIncome += $row['amount'];
                        } else {
                            $totalExpense += $row['amount'];
                        }
                    }
                    $maxValue = max($totalIncome, $totalExpense);
                @endphp
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Pemasukan</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-green-500 rounded"></div>
                            <span class="text-sm font-semibold text-gray-900">Rp
                                {{ number_format($totalIncome, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full"
                            style="width: {{ $maxValue > 0 ? ($totalIncome / $maxValue) * 100 : 0 }}%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Pengeluaran</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-red-500 rounded"></div>
                            <span class="text-sm font-semibold text-gray-900">Rp
                                {{ number_format($totalExpense, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-red-500 h-3 rounded-full"
                            style="width: {{ $maxValue > 0 ? ($totalExpense / $maxValue) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Breakdown -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Breakdown Kategori</h4>
            <div class="space-y-3">
                @foreach ($data as $row)
                    @if ($row['amount'] > 0)
                        @php
                            $percentage = $totalAll > 0 ? ($row['amount'] / $totalAll) * 100 : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">{{ $row['category'] }}</span>
                            <div class="flex items-center space-x-2">
                                <div
                                    class="w-3 h-3 {{ $row['type'] === 'Pemasukan' ? 'bg-green-500' : 'bg-red-500' }} rounded-full">
                                </div>
                                <span class="text-sm text-gray-600">{{ number_format($percentage, 1) }}%</span>
                                <span class="text-sm font-medium text-gray-900">Rp
                                    {{ number_format($row['amount'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-green-600">Rata-rata Pemasukan</p>
                    <p class="text-2xl font-bold text-green-800">Rp {{ number_format($totalIncome / 12, 0, ',', '.') }}
                    </p>
                    <p class="text-green-600 text-xs">per bulan</p>
                </div>
            </div>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-red-600">Rata-rata Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-800">Rp {{ number_format($totalExpense / 12, 0, ',', '.') }}
                    </p>
                    <p class="text-red-600 text-xs">per bulan</p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-blue-600">Efisiensi</p>
                    <p class="text-2xl font-bold text-blue-800">
                        {{ $totalIncome > 0 ? number_format((($totalIncome - $totalExpense) / $totalIncome) * 100, 1) : 0 }}%
                    </p>
                    <p class="text-blue-600 text-xs">margin keuntungan</p>
                </div>
            </div>
        </div>
    </div>
</div>
