<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\UnitSale;
use App\Models\Payment;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    public function index($id)
    {
        $company = Company::withCount([
            'units as available_units_count' => fn($q) => $q->where('units.status', 'available'),
            'units as sold_units_count'      => fn($q) => $q->where('units.status', 'sold'),
            'units as reserved_units_count'  => fn($q) => $q->where('units.status', 'reserved'),
        ])->withCount('projects')->findOrFail($id);

        // مجموع السعر الإجمالي للوحدات التابعة للشركة
        $totalSalesPrice = UnitSale::whereHas('unit.project', function($q) use ($id) {
            $q->where('company_id', $id);
        })->sum('total_price');

        // مجموع المدفوعات الفعلية من جدول payments للوحدات التابعة للشركة
        $amountPaid = Payment::whereHas('unitSale.unit.project', function($q) use ($id) {
            $q->where('company_id', $id);
        })->sum('amount_paid');

        // المبلغ المتبقي
        $remainingAmount = $totalSalesPrice - $amountPaid;

        // جلب كل الوحدات والمشاريع للشركة
        $allUnits = $company->units()->with('project')->paginate(10);
        $allProjects = $company->projects()->paginate(10);

        return view('company', compact(
            'company',
            'allUnits',
            'allProjects',
            'totalSalesPrice',
            'amountPaid',
            'remainingAmount'
        ));
    }

    public function store(Request $request)
    {
        $dataToInsert = ['name' => $request->name];
        Company::create($dataToInsert);
        return redirect()->route('dashboard')->with('success', 'تم إضافة الشركة بنجاح');
    }
}
