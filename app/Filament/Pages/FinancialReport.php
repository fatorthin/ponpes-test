<?php

namespace App\Filament\Pages;

use App\Models\FinancialTransaction;
use Filament\Pages\Page;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use BackedEnum;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialReport extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static ?string $navigationLabel = 'Laporan Keuangan';
    protected static ?string $title = 'Laporan Keuangan Bulanan & Tahunan';
    protected static string | UnitEnum | null $navigationGroup = 'Sistem Keuangan';

    protected string $view = 'filament.pages.financial-report';

    public ?int $selectedYear = null;
    public ?string $reportType = 'monthly';
    public array $data = [];

    public function mount(): void
    {
        $this->selectedYear = now()->year;
        $this->reportType = 'monthly';
    }

    public function updatedData(): void
    {
        // Update properties when form data changes
        if (isset($this->data['selectedYear'])) {
            $this->selectedYear = $this->data['selectedYear'];
        }
        if (isset($this->data['reportType'])) {
            $this->reportType = $this->data['reportType'];
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Filter Laporan')
                    ->schema([
                        Select::make('selectedYear')
                            ->label('Tahun')
                            ->options($this->getYearOptions())
                            ->default(now()->year)
                            ->live()
                            ->afterStateUpdated(fn() => $this->dispatch('refresh-report')),
                        Select::make('reportType')
                            ->label('Jenis Laporan')
                            ->options([
                                'monthly' => 'Bulanan',
                                'yearly' => 'Tahunan'
                            ])
                            ->default('monthly')
                            ->live()
                            ->afterStateUpdated(fn() => $this->dispatch('refresh-report')),
                    ])
                    ->columns(2)
            ])
            ->statePath('data');
    }

    public function getYearOptions(): array
    {
        $years = [];
        $currentYear = now()->year;

        // Generate options for current year and previous 5 years
        for ($i = 0; $i < 6; $i++) {
            $year = $currentYear - $i;
            $years[$year] = $year;
        }

        return $years;
    }

    public function getMonthlyReportData(): array
    {
        if (!$this->selectedYear) {
            return [];
        }

        $categories = [
            // Income categories
            'SPP' => 'SPP',
            'Uang Pangkal' => 'Uang Pangkal',
            'Uang Makan' => 'Uang Makan',
            'Uang Asrama' => 'Uang Asrama',
            // Expense categories
            'Gaji Ustadz' => 'Gaji Ustadz',
            'Operasional' => 'Operasional',
            'Maintenance' => 'Maintenance',
            'Listrik' => 'Listrik',
            'Air' => 'Air',
            'Telepon' => 'Telepon',
            'Internet' => 'Internet',
        ];

        $months = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des'
        ];

        $reportData = [];

        foreach ($categories as $categoryKey => $categoryName) {
            $row = ['category' => $categoryName, 'type' => $this->getCategoryType($categoryKey)];

            for ($month = 1; $month <= 12; $month++) {
                $amount = FinancialTransaction::where('kategori', $categoryKey)
                    ->whereYear('tanggal_transaksi', $this->selectedYear)
                    ->whereMonth('tanggal_transaksi', $month)
                    ->where('status', 'confirmed')
                    ->sum('jumlah');

                $row[$month] = $amount;
            }

            $reportData[] = $row;
        }

        return [
            'data' => $reportData,
            'months' => $months,
            'year' => $this->selectedYear,
            'summary' => $this->getMonthlySummary($this->selectedYear)
        ];
    }

    public function getYearlyReportData(): array
    {
        if (!$this->selectedYear) {
            return [];
        }

        $categories = [
            'SPP' => 'SPP',
            'Uang Pangkal' => 'Uang Pangkal',
            'Uang Makan' => 'Uang Makan',
            'Uang Asrama' => 'Uang Asrama',
            'Gaji Ustadz' => 'Gaji Ustadz',
            'Operasional' => 'Operasional',
            'Maintenance' => 'Maintenance',
            'Listrik' => 'Listrik',
            'Air' => 'Air',
            'Telepon' => 'Telepon',
            'Internet' => 'Internet',
        ];

        $reportData = [];

        foreach ($categories as $categoryKey => $categoryName) {
            $amount = FinancialTransaction::where('kategori', $categoryKey)
                ->whereYear('tanggal_transaksi', $this->selectedYear)
                ->where('status', 'confirmed')
                ->sum('jumlah');

            $reportData[] = [
                'category' => $categoryName,
                'type' => $this->getCategoryType($categoryKey),
                'amount' => $amount
            ];
        }

        return [
            'data' => $reportData,
            'year' => $this->selectedYear,
            'summary' => $this->getYearlySummary($this->selectedYear)
        ];
    }

    private function getCategoryType(string $category): string
    {
        $incomeCategories = ['SPP', 'Uang Pangkal', 'Uang Makan', 'Uang Asrama'];
        return in_array($category, $incomeCategories) ? 'Pemasukan' : 'Pengeluaran';
    }

    private function getMonthlySummary(int $year): array
    {
        $totalIncome = FinancialTransaction::whereIn('kategori', ['SPP', 'Uang Pangkal', 'Uang Makan', 'Uang Asrama'])
            ->whereYear('tanggal_transaksi', $year)
            ->where('status', 'confirmed')
            ->sum('jumlah');

        $totalExpense = FinancialTransaction::whereIn('kategori', ['Gaji Ustadz', 'Operasional', 'Maintenance', 'Listrik', 'Air', 'Telepon', 'Internet'])
            ->whereYear('tanggal_transaksi', $year)
            ->where('status', 'confirmed')
            ->sum('jumlah');

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_income' => $totalIncome - $totalExpense
        ];
    }

    private function getYearlySummary(int $year): array
    {
        return $this->getMonthlySummary($year);
    }

    public function getReportData(): array
    {
        if ($this->reportType === 'yearly') {
            return $this->getYearlyReportData();
        }

        return $this->getMonthlyReportData();
    }
}
