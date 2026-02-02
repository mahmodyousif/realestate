<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class ProjectInfoExport implements WithMultipleSheets
{
    protected $project;

    public function __construct($project)
    {
        $this->project = $project;
    }

    public function sheets(): array
    {
        return [
            new class($this->project) implements FromArray, WithTitle, WithStyles , ShouldAutoSize {
                protected $project;
                public function __construct($project) { $this->project = $project; }

                public function array(): array
                {
                    $units = $this->project->units;

                    // الوحدات المباعة والمحجوزة
                    $soldOrReservedUnits = $units->whereIn('status', ['sold', 'reserved']);
                
                    // حساب القيم المالية فقط للوحدات المباعة + المحجوزة
                    $totalUnitsPrice = $soldOrReservedUnits->sum('price'); // إجمالي أسعار المباعة + المحجوزة
                    $totalPaid = $soldOrReservedUnits->sum(function($unit) {
                        return $unit->unitSale ? $unit->unitSale->payments->sum('amount_paid') : 0;
                    });
                    $totalRemaining = $totalUnitsPrice - $totalPaid;
                
                    // عد الوحدات حسب الحالة
                    $soldUnitsCount = $units->where('status', 'sold')->count();
                    $reservedUnitsCount = $units->where('status', 'reserved')->count();
                    $availableUnitsCount = $units->where('status', 'available')->count();
                
                
                    $details =  [
                        ['المشروع', $this->project->name],
                        ['عدد الطوابق', $this->project->floors],
                        ['عدد الوحدات', $this->project->total_units],
                        ['نطاق المساحات', $this->project->aria_range],
                        ['الموقع', $this->project->location],
                        ['الحالة', $this->project->status === 'planning' ? 'تحت الإنشاء' : ($this->project->status === 'active' ? 'نشط' : 'مكتمل')],
                    ];
                  
                    $financialSummary = [
                        ['إجمالي أسعار الوحدات (المباعة + المحجوزة)', number_format($totalUnitsPrice) . ' ريال'],
                        ['الإيرادات المحققة', number_format($totalPaid) . ' ريال'],
                        ['المبالغ المتبقية', number_format($totalRemaining) . ' ريال'],
                        ['عدد الوحدات المباعة', $soldUnitsCount . ' وحدة'],
                        ['عدد الوحدات المحجوزة', $reservedUnitsCount . ' وحدة'],
                        ['عدد الوحدات المتاحة', $availableUnitsCount . ' وحدة'],
                    ];
                    return array_merge($details, [['']], $financialSummary); // [['']] صف فارغ بين الملخص والتفاصيل

                }

                public function title(): string { return 'تفاصيل المشروع'; }

                public function styles(Worksheet $sheet)
                {
                    $sheet->getStyle('A:B')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A1:B1')->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2196F3']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }
               
            },

            new class($this->project) implements FromArray, WithTitle, WithHeadings, WithStyles , ShouldAutoSize {
                protected $project;
                public function __construct($project) { $this->project = $project; }

                public function array(): array
                {
                    return $this->project->units->map(function($unit) {
                        $paid = $unit->unitSale ? $unit->unitSale->payments->sum('amount_paid') : 0;
                        $remaining = $unit->price - $paid;
                        $buyer = $unit->unitSale ? $unit->unitSale->buyer->name : '-'; 
                        return [
                            $unit->type,
                            $unit->unit_number,
                            $unit->area,
                            $unit->floor,
                            $unit->rooms,
                            number_format($unit->price) . ' ريال',
                            $buyer ,
                            number_format($paid) . ' ريال',     
                            number_format($remaining) . ' ريال',
                            $unit->status === 'sold' ? 'مباعة' : ($unit->status === 'reserved' ? 'محجوزة' : 'متاحة'),
                        ];
                    })->toArray();
                }

                public function headings(): array
                {
                    return ['نوع الوحدة','رقم الوحدة','المساحة','الطابق','عدد الغرف','السعر' ,'المشتري','المدفوع' , 'المتبقي' ,'الحالة'];
                }

                public function title(): string { return 'الوحدات'; }

                public function styles(Worksheet $sheet)
                {
                    $sheet->getStyle('A:J')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A1:J1')->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2196F3']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }
            }
        ];
    }
  
}
