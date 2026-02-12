<?php

namespace App\Jobs;

use App\Mail\RelatorioVendasPronto;
use App\Models\Sale;
use App\Models\User;
use App\Support\CurrentStore;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\PermissionRegistrar;

class ExportSalesReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $storeId,
        public int $requestedBy
    ) {
    }

    public function handle(): void
    {
        CurrentStore::set($this->storeId);
        app(PermissionRegistrar::class)->setPermissionsTeamId($this->storeId);

        $sales = Sale::with(['items', 'customer', 'user'])->get();

        $pdf = Pdf::loadView('reports.vendas', [
            'sales' => $sales,
        ]);

        $path = 'reports/relatorio_vendas_' . $this->storeId . '_' . now()->format('Ymd_His') . '.pdf';

        Storage::put($path, $pdf->output());

        $user = User::find($this->requestedBy);
        if ($user && $user->email) {
            Mail::to($user->email)->send(new RelatorioVendasPronto(Storage::path($path)));
        }
    }
}