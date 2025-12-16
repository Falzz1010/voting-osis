<?php

namespace App\Filament\Panitia\Widgets;

use App\Models\Election;
use Filament\Widgets\Widget;

class ExportReportWidget extends Widget
{
    protected string $view = 'filament.panitia.widgets.export-report-widget';
    
    protected static ?int $sort = 4;
    
    protected int | string | array $columnSpan = 'full';

    public function getActiveElection()
    {
        return Election::where('status', 'active')->first();
    }
}
