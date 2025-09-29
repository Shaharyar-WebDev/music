<?php

namespace App\Filament\Widgets;

use App\Models\Purchase\Lot;
use Illuminate\Support\Facades\DB;
use App\Models\Purchase\PurchaseOrder;
use Filament\Widgets\StatsOverviewWidget;
use App\Models\Purchase\GoodsReceivedNote;
use App\Models\Inventory\RawMaterialInventory;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s'; // auto-refresh

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Open Purchase Orders (not completed)
        $openPOs = PurchaseOrder::where('status', '!=', 'completed')->count();

        // Lots that still need QC approval
        $pendingQC = Lot::whereHas('qualityControls', function ($q) {
            $q->where('status', 'qc_pending');
        })->count();

        // GRNs created today
        $todayGRNs = GoodsReceivedNote::whereDate('created_at', today())->count();

        // Total raw material inventory (all materials combined)
        $totalStock = RawMaterialInventory::sum('quantity');

        return [
            Stat::make('Open POs', $openPOs)
                ->description('Waiting for GRN / completion')
                ->descriptionIcon('heroicon-m-clock')
                ->chart([$openPOs, $openPOs + 2, $openPOs + 3]) // simple fake trend
                ->color($openPOs > 0 ? 'warning' : 'success'),

            Stat::make('Pending QC Lots', $pendingQC)
                ->description('Lots needing QC approval')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->chart([$pendingQC, $pendingQC + 1, max(0, $pendingQC - 1)])
                ->color($pendingQC > 0 ? 'danger' : 'success'),

            Stat::make('Today’s GRNs', $todayGRNs)
                ->description('Goods received today')
                ->descriptionIcon('heroicon-m-arrow-down-on-square-stack')
                ->chart([$todayGRNs, $todayGRNs + 1, $todayGRNs + 2])
                ->color('success'),

            Stat::make('Total Yarn Stock', number_format($totalStock, 2) . ' kg')
                ->description('Live raw material inventory')
                ->descriptionIcon('heroicon-m-cube')
                ->chart([$totalStock, $totalStock + 5, max(0, $totalStock - 3)])
                ->color('primary'),
        ];
    }
}
