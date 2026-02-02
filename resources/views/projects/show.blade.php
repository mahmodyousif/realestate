@extends('layout') 
@section('title')
<h1>🏠 {{$project->name}}</h1>
@endsection

@section('content')

<div style="margin: 20px">
    <a href="{{ route('projects.info.export', $project->id) }}"  class="export-btn">📤 تصدير التقرير</a>
</div>

<div class="summary-grid">
    <div class="summary-card">
    <h3>إجمالي اسعار الوحدات</h3>
    <div class="amount income">{{number_format($totalPrice)}} ريال</div>
</div>

<div class="summary-card">
    <h3> إجمالي الإيرادات  </h3>
    <div class="amount income">{{number_format($totalSoldPrice)}} ريال</div>
</div>
<div class="summary-card">
    <h3>الإيرادات المحققة</h3>
    <div class="amount income">{{number_format($totalPaid)}} ريال</div>
</div>
<div class="summary-card">
    <h3>المبالغ المتبقية</h3>
    <div class="amount expense">{{number_format($totalRemaining)}} ريال</div>
</div>
<div class="summary-card">
    <h3>عدد الوحدات المباعة</h3>
    <div class="amount profit">{{$soldUnitsCount}} وحدة</div>
</div>
<div class="summary-card">
    <h3>عدد الوحدات المحجوزة</h3>
    <div class="amount profit">{{$reservedUnitsCount}} وحدة</div>
</div>
<div class="summary-card">
    <h3>عدد الوحدات المتاحة</h3>
    <div class="amount profit">{{$availableUnitsCount}} وحدة</div>
</div>
</div>
<div class=" unit_info">

    <div class="table-container">
        <div class="table-header">
        <h3>تفاصيل المشروع</h3>

        <div class="action-icons">
            <a href="{{route('edit_project', $project)}}" class="edit"><i class="fa-solid fa-pen-to-square"></i></a>
            |
            <a href="{{route('delete_project', $project)}}" class="delete"><i class="fa fa-trash"></i></a>
        </div>
    
    </div>
    <table class="property-table">
        <tr>
            <th>المشروع</th>
            <td>{{$project->name}}</td>
            </tr>
    
            <tr>
                <th>عدد الطوابق</th>
                <td>{{$project->floors}}</td>
            </tr>
            <tr>
                <th>عدد الوحدات</th>
                <td>{{$project->total_units}}</td>
            </tr>
            
            <tr>
                <th>نطاق المساحات</th>
                <td>{{$project->aria_range}}</td>
            </tr>
            
            
            <tr>
                <th>الموقع</th>
                <td>{{$project->location}}</td>

            </tr>
            <tr>
                <th>الحالة</th>
                <td>
                    @if($project->status === 'planning')
                        تحت الإنشاء
                    @elseif($project->status === 'active')
                        نشط
                    @else
                        مكتمل
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="table-container">
        <div class="table-header">
        <h3>الوحدات</h3>

    
    </div>
    <table class="property-table">
        <tr>
            <th>نوع الوحدة</th>
            <th>رقم الوحدة</th>
            <th>المساحة</th>
            <th>الطابق</th>
            <th>عدد الغرف</th>
            <th>السعر</th>
            <th>المشتري</th>
            <th>المدفوع</th>
            <th>المتبقي</th>
            <th>الحالة</th>
            
        </tr>
        @foreach($project->units as $unit)
            @php
            $amountPaid = $unit->unitSale->payments->sum('amount_paid') ;
            $unitPrice = $unit->price ; 
            $remaining = $unitPrice - $amountPaid; 
            $buyer = $unit->unitSale ? $unit->unitSale->buyer->name : '-' ; 
            @endphp 
            <tr>
                <td>{{$unit->type}}</td>
                <td>{{$unit->unit_number}}</td>
                <td>{{$unit->area}}</td>
                <td>{{$unit->floor}}</td>
                <td>{{$unit->rooms}}</td>
                <td>{{number_format($unitPrice)}}</td> 
                <td>{{$buyer}}</td>
                <td>
                    {{$unit->unitSale ? number_format($amountPaid) : 0}}
                </td> 
                <td>
                    {{$unit->unitSale ? number_format($remaining) : 0}}
                </td> 
                
                <td>
                    @if($unit->status === 'sold')
                        مباعة
                    @elseif($unit->status === 'reserved')
                        محجوزة
                    @else
                        متاحة
                    @endif
                </td>
                
            </tr>
        @endforeach
        </table>
    </div>

    
</div>
    <style>
        
    </style>
    @endsection