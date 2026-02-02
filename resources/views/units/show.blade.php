@extends('layout') 
@section('title')
<h1>🏠 {{$unit->type . ' ' .  $unit->unit_number}}</h1>
@endsection

@section('content')

<div class="unit_info">

    <div class="table-container">
        <div class="table-header">
        <h3>تفاصيل الوحدة السكنية</h3>

        <div class="action-icons">
            <a href="{{route('edit_unit', $unit)}}" class="edit"><i class="fa-solid fa-pen-to-square"></i></a>
            |
            <a href="{{route('delete_unit', $unit)}}" class="delete"><i class="fa fa-trash"></i></a>
        </div>
    
    </div>
    <table class="property-table">
        @php 
            $status = "متاح" ; 
            if($unit->status === 'sold') {
                $status = 'مباعة' ;
            } elseif ($unit->status === 'reserved') {
                $status = 'محجوزة' ;
            }
        @endphp
        <tr>
            <th>المشروع</th>
            <td>{{$unit->project->name}}</td>
            </tr>
    
            <tr>
                <th>نوع الوحدة</th>
                <td>{{$unit->type}}</td>
            </tr>
            <tr>
                <th>رقم الوحدة</th>
                <td>{{$unit->unit_number}}</td>
            </tr>
            
            <tr>
                <th>مساحة الوحدة</th>
                <td>{{$unit->area}} م²</td>
            </tr>
            
            
            <tr>
                <th>الطابق</th>
                <td>{{$unit->floor}}</td>
            </tr>
            
            <tr>
                <th>عدد الغرف</th>
                <td>{{$unit->rooms}}</td>
            </tr>
            
            <tr>
                <th>السعر</th>
                <td>{{number_format($unit->price)}} ريال</td>
            </tr>            
            <tr>
                <th>الحالة</th>
                <td>
                    {{$status}}
                </td>
            </tr>
         
            @if($status === "مباعة")
            <tr>
                <th>المبلغ المدفوع</th>
                <td>{{ number_format($totalPaid) }} ريال</td>

            </tr>
           
            @elseif($status === 'محجوزة')
            <tr>
                <th>المبلغ المدفوع</th>
                <td>{{number_format($totalPaid)}} ريال</td>
            </tr>
           
            <tr>
                <th>المبلغ المتبقي</th>
                <td>{{number_format($remaining)}} ريال</td>
            </tr>
           
            @endif
            <tr>
                <th>المشتري</th>
                <td>{{$unit->unitSale->buyer->name}}</td>
            </tr>
        </table>
    </div>
</div>
    
    @endsection