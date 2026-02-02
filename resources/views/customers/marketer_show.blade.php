@extends('layout') 

@section('title')
<h1>👤 {{$marketer->name}}</h1>
@endsection

@section('content')

<div class="customerPage">

    <div class="page-header">
        <h1>تفاصيل المسوق</h1>
        <span class="status marketer">
            مسوق
        </span>
    </div>

    <!-- Marketer Info -->
    <div class="card">
        <h2>المعلومات الشخصية</h2>
        <div class="info-grid">
            <div><strong>الاسم:</strong> {{$marketer->name}}</div>
            <div><strong>رقم الهاتف:</strong> {{$marketer->phone}}</div>
            <div><strong>البريد الإلكتروني:</strong> {{$marketer->email}}</div>
            <div><strong>نوع العميل:</strong> مسوق</div>
            <div><strong>تاريخ التسجيل:</strong> {{$marketer->created_at->format('Y-m-d')}}</div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <h3>عدد الوحدات المباعة</h3>
            <p>
                {{$marketer->sales_count}} وحدة
            </p>
        </div>
        <div class="stat-card info">
            <h3>إجمالي المبيعات</h3>
            <p>{{ number_format($marketer->totalPrice ?? 0) }} ريال</p>
        </div>
        <div class="stat-card success">
            <h3>المبلغ المدفوع</h3>
            <p>{{ number_format($marketer->totalPaid ?? 0) }} ريال</p>
        </div>
        <div class="stat-card danger">
            <h3>المبلغ المتبقي</h3>
            <p>
                @if(($remaining ?? 0) == 0)
                    لا توجد مبالغ متبقية
                @else
                    {{ number_format($remaining) }} ريال
                @endif
            </p>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card">
        <h2>الوحدات المباعة</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الوحدة</th>
                    <th>المشتري</th>
                    <th>السعر</th>
                    <th>المدفوع</th>
                    <th>المتبقي</th>
                    <th>تاريخ البيع</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1 @endphp
                @foreach($marketer->marketedSales as $sale)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $sale->unit->type . ' ' . $sale->unit->unit_number }}</td>
                    <td>{{ $sale->buyer->name ?? '-' }}</td>
                    <td>{{ number_format($sale->total_price) }} ريال</td>
                    {{-- <td>{{ number_format($sale->amount_paid) }} ريال</td> --}}
                    <td>{{ number_format($sale->payments->sum('amount_paid')) }} ريال</td>
                    <td>{{ number_format($sale->total_price - $sale->payments->sum('amount_paid')) }} ريال</td>
                  
                    <td>{{ $sale->sale_date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
