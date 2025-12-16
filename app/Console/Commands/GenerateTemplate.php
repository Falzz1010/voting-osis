<?php

namespace App\Console\Commands;

use App\Exports\UsersTemplateExport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class GenerateTemplate extends Command
{
    protected $signature = 'template:generate';
    protected $description = 'Generate Excel template for users import';

    public function handle()
    {
        Excel::store(new UsersTemplateExport, 'templates/template_siswa.xlsx');
        $this->info('Template generated successfully at storage/app/templates/template_siswa.xlsx');
    }
}
