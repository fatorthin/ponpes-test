@php
    $reportData = $this->getReportData();
    $data = $reportData['data'] ?? [];
    $months = $reportData['months'] ?? [];
    $year = $reportData['year'] ?? now()->year;
@endphp

<div class="space-y-6">
    <!-- Monthly Report Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                    @foreach ($months as $monthNum => $monthName)
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ $monthName }}</th>
                    @endforeach
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($data as $row)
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
                        @php
                            $rowTotal = 0;
                        @endphp
                        @for ($month = 1; $month <= 12; $month++)
                            @php
                                $amount = $row[$month] ?? 0;
                                $rowTotal += $amount;
                            @endphp
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                @if ($amount > 0)
                                    <span class="font-medium">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        @endfor
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                            <span
                                class="px-3 py-1 rounded-md {{ $row['type'] === 'Pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                Rp {{ number_format($rowTotal, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-100">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900" colspan="2">
                        TOTAL
                    </td>
                    @php
                        $monthlyTotals = [];
                        for ($month = 1; $month <= 12; $month++) {
                            $monthlyTotals[$month] = 0;
                            foreach ($data as $row) {
                                $monthlyTotals[$month] += $row[$month] ?? 0;
                            }
                        }
                    @endphp
                    @for ($month = 1; $month <= 12; $month++)
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                            Rp {{ number_format($monthlyTotals[$month], 0, ',', '.') }}
                        </td>
                    @endfor
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                        Rp {{ number_format(array_sum($monthlyTotals), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Monthly Chart -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Tren Bulanan</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Income vs Expense Chart -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-700">Pemasukan vs Pengeluaran per Bulan</h4>
                @php
                    $incomeData = [];
                    $expenseData = [];
                    foreach ($data as $row) {
                        for ($month = 1; $month <= 12; $month++) {
                            if ($row['type'] === 'Pemasukan') {
                                $incomeData[$month] = ($incomeData[$month] ?? 0) + ($row[$month] ?? 0);
                            } else {
                                $expenseData[$month] = ($expenseData[$month] ?? 0) + ($row[$month] ?? 0);
                            }
                        }
                    }
                @endphp
                @foreach ($months as $monthNum => $monthName)
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium">{{ $monthName }}</span>
                            <span class="text-gray-600">Pemasukan: Rp
                                {{ number_format($incomeData[$monthNum] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full"
                                style="width: {{ array_sum($incomeData) > 0 ? (($incomeData[$monthNum] ?? 0) / max(array_sum($incomeData), array_sum($expenseData))) * 100 : 0 }}%">
                            </div>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span></span>
                            <span class="text-gray-600">Pengeluaran: Rp
                                {{ number_format($expenseData[$monthNum] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full"
                                style="width: {{ array_sum($expenseData) > 0 ? (($expenseData[$monthNum] ?? 0) / max(array_sum($incomeData), array_sum($expenseData))) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Category Breakdown -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-700">Breakdown Kategori</h4>
                @php
                    $categoryTotals = [];
                    foreach ($data as $row) {
                        $total = 0;
                        for ($month = 1; $month <= 12; $month++) {
                            $total += $row[$month] ?? 0;
                        }
                        $categoryTotals[$row['category']] = $total;
                    }
                    $grandTotal = array_sum($categoryTotals);
                @endphp
                @foreach ($categoryTotals as $category => $total)
                    @if ($total > 0)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">{{ $category }}</span>
                            <div class="flex items-center space-x-2">
                                <div
                                    class="w-3 h-3 {{ $data[array_search($category, array_column($data, 'category'))]['type'] === 'Pemasukan' ? 'bg-green-500' : 'bg-red-500' }} rounded-full">
                                </div>
                                <span
                                    class="text-sm text-gray-600">{{ $grandTotal > 0 ? number_format(($total / $grandTotal) * 100, 1) : 0 }}%</span>
                                <span class="text-sm font-medium text-gray-900">Rp
                                    {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
