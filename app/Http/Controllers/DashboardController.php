<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\Unit ; 
use App\Models\UnitSale;
use App\Models\Project ; 
class DashboardController extends Controller
{
    public function index(){
        $totalPrice = UnitSale::sum('total_price') ;
        $totalPaid = Payment::sum('amount_paid') ; 
        $totalRemaining = $totalPrice - $totalPaid ; 
        return view('dashboard', [
            'projects' => Project::with('units')->get(),
            'projectsCount' => Project::count(),
            'unitsCount' => Unit::count(),
            'availableUnitsCount' => Unit::where('status', 'available')->count(),
            'soldUnitsCount' => Unit::where('status', 'sold')->count(),
            'reservedUnitsCount' => Unit::where('status', 'reserved')->count(),
            'totalPaid' => $totalPaid,
            'totalRemaining' => $totalRemaining  ,
        ]);
    }
}
