<?php

namespace App\Exports;

use App\Models\Unit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


class SalesReportExport implements FromCollection, WithHeadings , WithStyles , WithColumnWidths
{
    /**
     * تجميع البيانات للتصدير
     */
    public function collection()
    {
        // جلب البيانات مع العلاقات
        $units = Unit::with(['project', 'unitSale.payments', 'unitSale.buyer'])->where('status' ,'!=', 'available')->get();
        $exportData = $units->map(function($unit) {
            $unitPrice = $unit->price;
            $totalPaid = $unit->unitSale ? $unit->unitSale->payments->sum('amount_paid') : 0;
            $remainingAmount = $unitPrice - $totalPaid;
            $buyerName = $unit->unitSale && $unit->unitSale->buyer ? $unit->unitSale->buyer->name : '-';
            $saleDate = $unit->unitSale ? $unit->unitSale->sale_date : '-';
            $status = $unit->status == 'sold' ? 'مباعة': 'محجوزة' ;

            return [
                'رقم الوحدة' => $unit->unit_number,
                'المشروع' => $unit->project->name,
                'المساحة' => $unit->area,
                'السعر الكلي' => $unitPrice,
                'المبلغ المدفوع' => $totalPaid,
                'المتبقي' => $remainingAmount ,
                'المشتري' => $buyerName,
                'تاريخ البيع' => $saleDate,
                'الحالة' => $status,
            ];
        });

        return collect($exportData);
    }

    /**
     * رؤوس الأعمدة
     */
    public function headings(): array
    {
        return [
            'رقم الوحدة',
            'المشروع',
            'المساحة',
            'السعر الكلي',
            'المبلغ المدفوع',
            'المتبقي',
            'المشتري',
            'تاريخ البيع',
            'الحالة',
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // الصف الأول (Header)
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'], 
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF2196F3'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],

            'A:I' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
{
    return [
        'A' => 15, // رقم الوحدة
        'B' => 25, // المشروع
        'C' => 12, // المساحة
        'D' => 15, // السعر الكلي
        'E' => 18, // المبلغ المدفوع
        'F' => 15, // المتبقي
        'G' => 25, // المشتري
        'H' => 18, // تاريخ البيع
        'I' => 15, // الحالة
    ];
}
}
