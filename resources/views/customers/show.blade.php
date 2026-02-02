@extends('layout') 

<style>
    
</style>
@section('title')
<h1>👥 {{$customer->name}}</h1>
@endsection

@section('content')


<div class="customerPage">

    <div class="page-header">
        <h1>تفاصيل العميل</h1>
        <a href="{{ route('customers.exportFull', $customer->id) }}" class="export-btn">📤 تصدير التقرير</a>

</div>

<!-- Customer Info -->
<div class="card">


    <h2>المعلومات الشخصية</h2>
    <div class="info-grid">
        <div><strong>الاسم:</strong> {{$customer->name}} </div>
        <div><strong>رقم الهاتف:</strong>{{$customer->phone}} </div>
        <div><strong>البريد الإلكتروني:</strong>{{$customer->email}}</div>
        <div><strong>نوع العميل:</strong>
        @if($customer->type =='buyer')
            مشتري
        @elseif($customer->type =='marketer')
            مسوق
        @else 
        مستثمر   
        @endif
        </div>
     
     
        <div><strong>تاريخ التسجيل:</strong> {{$customer->created_at->format('Y-m-d')}}</div>
    </div>
</div>
<div class="stats">
    <div class="stat-card">
        <h3>عدد الوحدات المشتراة</h3>
        <p>
            {{$customer->purchases_count}} وحدات
        </p>
    </div>
    <div class="stat-card">
        <h3>المبلغ المستحق</h3>
        
        <p>
            {{number_format($customer->totalPrice)}} ريال
        </p>
    </div>
    <div class="stat-card">
        <h3>المبلغ المدفوع</h3>
        <p>
            {{number_format($customer->totalPaid)}} ريال
        </p>
    </div>
    <div class="stat-card">
        <h3>المبلغ المتبقي </h3>
        <p>
            @if($remaining == 0)
                لا توجد مبالغ مستحقة
            @else
                {{ number_format($remaining) }} ريال
            @endif
        </p>
    </div>
</div>

<!-- Purchases Table -->
<div class="card">
    <h2>عمليات الشراء</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الوحدة</th>
                <th>السعر</th>
                <th>المبلغ المدفوع</th>
                <th>المبلغ المتبقي</th>
                <th>تاريخ البيع</th>
            </tr>
        </thead>
        <tbody>
            @php    
                $a = 1
            @endphp
            @foreach($customer->purchases as $pur)
            <tr>
                <td>{{$a++}}</td>
                <td>{{$pur->unit->type . " " .  $pur->unit->unit_number}}</td>
                <td>{{number_format($pur->total_price)}} ريال</td>
                <td>{{ number_format($pur->payments->sum('amount_paid')) }} ريال</td>
                <td>{{ number_format($pur->total_price - $pur->payments->sum('amount_paid')) }} ريال</td>
                <td>{{$pur->sale_date}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>

</div>


@endsection
