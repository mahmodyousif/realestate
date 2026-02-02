@extends('layout') 
@section('title')
<h1>
    {{$unitSale->buyer->name}}
</h1>
@endsection

@section('content')



    <div class="paymentsPage">

    
        <div class="card">
            <div class="card-header">
                <h2> سجل دفعات العميل<span style="font-weight: 900">
                    {{$unitSale->buyer->name}}
                    </span>
                 </h2>
                 <a href="{{route('paymentCustomer.export' , $unitSale->id)}}" class="export-btn">📤 تصدير التقرير</a>
                 
                </div>
            
            <table>
                <thead>
                    <tr>
                        <th>قيمة الدفعة</th>
                        <th>تاريخ الاستلام</th>
                        <th>طريقة الدفع</th>
                        <th>الرقم المرحعي</th>
                    </tr>

                </thead>
                <tbody>
    
                   
                    @foreach ($payments as $payment)
                    <tr>
                        <td>
                            {{number_format($payment->amount_paid)}} ريال
                        </td>
                        <td>
                            {{$payment->payment_date}}
                        </td>
                        <td>
                            {{$payment->payment_method == 'cash' ? 'نقديا' : 'شيك' }}
                        </td>
                        <td>
                            {{$payment->reference_number}}
                        </td>
                    </tr>
                    @endforeach    
    
                </tbody>
            </table>
        </div>
    </div>
@endsection