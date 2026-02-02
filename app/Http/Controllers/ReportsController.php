<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\UnitSale;
use App\Models\Unit;
use App\Models\Project;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;
class ReportsController extends Controller
{
    public function index(){
        $data = Unit::with(['project' , 'unitSale.payments' , 'unitSale.buyer'])->where('status' ,'!=', 'available')->get() ;
        $unitSalesCount = UnitSale::count();
        $totalPrice = UnitSale::sum('total_price');
        $totalPaid = Payment::sum('amount_paid') ;
        $remaining = $totalPrice - $totalPaid  ;
        return view('reports' , compact('data' , 'unitSalesCount' , 'totalPrice' , 'totalPaid' , 'remaining'));
    }

    public function export() 
    {
        return Excel::download(new SalesReportExport, 'reports.xlsx');
    }
}
