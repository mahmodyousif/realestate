@extends('layout')  

@section('title')
<h1>📈 التقارير والإحصائيات</h1>
@endsection

@section('content')

<div class="reportsPage">

    <div class="summary-grid">
        <div class="summary-card">
            <h3>إجمالي المبيعات</h3>
            <div class="amount income">{{ number_format($totalPrice) }} ريال</div>
            <div class="change income">+15% عن الشهر الماضي</div>
        </div>
        <div class="summary-card">
            <h3>الإيرادات المحققة</h3>
            <div class="amount income">{{ number_format($totalPaid) }} ريال</div>
            <div class="change income">+12% عن الشهر الماضي</div>
        </div>
        <div class="summary-card">
            <h3>المبالغ المتبقية</h3>
            <div class="amount expense">{{ number_format($remaining) }} ريال</div>
            <div class="change">قيد التحصيل</div>
        </div>
        <div class="summary-card">
            <h3>عدد الوحدات المباعة</h3>
            <div class="amount profit">{{ number_format($unitSalesCount) }} وحدة</div>
            <div class="change profit">+8 هذا الشهر</div>
        </div>
    </div>


    <div class="report-card full-width-card">

        <div class="report-card-head">
            <h2>📋 تقرير المبيعات التفصيلي</h2>
            <a href="{{route('reports.export')}}" class="export-btn">📤 تصدير التقرير</a>
      
        </div>
          <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>رقم الوحدة</th>
                        <th>المشروع</th>
                        <th>المساحة</th>
                        <th>السعر الكلي</th>
                        <th>المبلغ المدفوع</th>
                        <th>المتبقي</th>
                        <th>المشتري</th>
                        <th>تاريخ البيع</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $unit)
                        @php
                            $unitPrice = $unit->price;
                            $totalPaidByUnit = $unit->unitSale ? $unit->unitSale->payments->sum('amount_paid') : 0;
                            $remainingAmount = $unitPrice - $totalPaidByUnit;
                            $buyerName = $unit->unitSale && $unit->unitSale->buyer ? $unit->unitSale->buyer->name : '-';
                            $saleDate = $unit->unitSale ? $unit->unitSale->sale_date : '-';
                            $status = $unit->unitSale 
                                        ? ($remainingAmount > 0 ? 'محجوزة' : 'مباعة') 
                                        : 'جاهزة للبيع';
                        @endphp
                        <tr>
                            <td>{{ $unit->unit_number }}</td>
                            <td>{{ $unit->project->name }}</td>
                            <td>{{ $unit->area }} م²</td>
                            <td>{{ number_format($unitPrice) }} ريال</td>
                            <td>{{ number_format($totalPaidByUnit) }} ريال</td>
                            <td>{{ number_format($remainingAmount) }} ريال</td>
                            <td>{{ $buyerName }}</td>
                            <td>{{ $saleDate }}</td>
                            <td>
                                <span class="status-badge
                                    @if($status === 'جاهزة للبيع') status-available
                                    @elseif($status === 'محجوزة') status-reserved
                                    @else status-sold
                                    @endif">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
