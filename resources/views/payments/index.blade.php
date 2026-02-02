@extends('layout') 

@section('title')
<h1>💰 إدارة الدفعات المالية</h1>
@endsection

@section('content')

<div class="paymentsPage">
    <div class="stats-overview">
        <div class="stat-box collected">
            <span>إجمالي المبيعات</span>
            <p>{{ number_format($totalPrice) }} ريال</p>
        </div>
        <div class="stat-box pending-today">
            <span>اجمالي المدفوع</span>
            <p>{{ number_format($totalPaid) }} ريال</p>
        </div>
        <div class="stat-box remaining">
            <span>إجمالي المتبقي</span>
            <p>{{ number_format($remaining) }} ريال</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>سجل دفعات العملاء</h2>
            <button class="btn-add" onclick="toggleModal()">+ تسجيل دفعة جديدة</button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>رقم العقد</th>
                    <th>الوحدة</th>
                    <th>اسم العميل</th>
                    <th>إجمالي السعر</th>
                    <th>المدفوع</th>
                    <th>المتبقي</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>

                @foreach($unitSales as $unit)
                @php
                    $total_price = $unit->total_price;
                    $paid = $unit->total_paid;   // مجموع الدفعات من جدول payments
                    $remaining = $unit->remaining;
                    $rowClass = $remaining > 0 ? 'pending-payment' : 'completed-payment';
                @endphp

                <tr class="{{ $rowClass }}">
                    <td>{{ $unit->contract_number }}</td>
                    <td>{{ $unit->unit->type }} {{ $unit->unit->unit_number }}</td>
                    <td>{{ $unit->buyer->name }}</td>
                    <td>{{ number_format($total_price) }} ريال</td>
                    <td>{{ number_format($paid) }}</td>
                    <td>{{ number_format($remaining) }}</td>
                    <td>
                        @if($remaining > 0)
                            يوجد أقساط
                        @else
                            مكتمل
                        @endif
                    </td>
                    <td>
                        <a href="{{route('payments.show' , $unit->id ) }}" class="btn-sm">تفاصيل</a>
               
                    </td>
                </tr>
                @endforeach    

            </tbody>
        </table>
    </div>
</div>

<!-- مودال تسجيل دفعة جديدة -->
<div id="paymentModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>تسجيل دفعة مالية جديدة</h3>
            <button class="close-btn" onclick="toggleModal()">&times;</button>
        </div>
        
        <form method="POST" action="{{route('add_payment')}}">
            @csrf
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>اختر العملية</label>
                        <select name="unit_sale_id" required>
                            <option value="">اختر العملية...</option>
                            @foreach($remainingUnits as $sale)
                                <option value="{{ $sale->UnitSale->id }}">
                                    {{$sale->type}} - {{$sale->unit_number}} - {{$sale->UnitSale->buyer->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>المبلغ المدفوع</label>
                        <input type="number" name="amount_paid" step="0.01" placeholder="0.00" required>
                    </div>

                    <div class="form-group">
                        <label>تاريخ الدفع</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required>
                    </div>


                    <div class="form-group">
                        <label>وسيلة الدفع</label>
                        <select name="payment_method" required>
                            <option value="cash">نقداً</option>
                            <option value="transfer">تحويل بنكي</option>
                            <option value="check">شيك</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الرقم المرجعي</label>
                        <input type="text" name="reference_number">
                    </div>
                    <div class="form-group full-width">
                        <label>ملاحظات</label>
                        <textarea name="notes" rows="3" placeholder="أي تفاصيل إضافية..."></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="toggleModal()">إلغاء</button>
                <button type="submit" class="btn-save">حفظ الدفعة</button>
            </div>
        </form>
    </div>
</div>

<!-- CSS لتلوين الصفوف حسب الحالة -->
<style>
.pending-payment {
    background-color: #fff3cd; /* أصفر فاتح للأقساط الجزئية */
}
.completed-payment {
    background-color: #d4edda; /* أخضر فاتح للمكتملة */
}
</style>

@endsection
