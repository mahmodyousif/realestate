@extends('layout') 
@section('title')
<h1>🏠 إدارة الوحدات السكنية</h1>
@endsection

@section('content')

<div class="container">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="filters">
    <form method="GET" action="">

    <div class="filters-grid">
        <div class="filter-group">
            <div style="margin: 20px 0;">
                <button class="add-client-btn" onclick="openAddUnitModal()"  type="button" >
                    ➕ إضافة وحدة جديدة
                </button>
               
                <a href="{{route('unit_export')}}" class="btn btn-success">
                    تصدير الوحدات
                </a>
                <a href="{{route('sales_export')}}">
                    تصدير المبيعات
                </a>
            </div>
            <label>المشروع</label>
            <select  name="project_id">
                <option value="">جميع المشاريع</option>
                @foreach($projects as $project)
                <option value="{{ $project->id }}"
                    {{ request('project_id') == $project->id ? 'selected' : '' }}>
                    {{ $project->name }}
                </option>
            @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>حالة الوحدة</label>
             <select name="status">
                <option value="">جميع الحالات</option>
                <option value="available" {{ request('status')=='available'?'selected':'' }}>متاحة</option>
                <option value="sold" {{ request('status')=='sold'?'selected':'' }}>مباعة</option>
                <option value="reserved" {{ request('status')=='reserved'?'selected':'' }}>محجوزة</option>
            </select>
        </div>
        <div class="filter-group">
            <label>رقم الطابق</label>
            <input type="number" name="floor" value="{{ request('floor') }}">
        </div>
        <div class="filter-group">
            <button class="filter-btn">🔍 تصفية</button>
        </div>
    </div>
    </form>
</div>

<div class="units-grid">
    
    @foreach($data as $unit)

    <div class="unit-card">
        <div class="unit-header">
            <div class="unit-number">
                {{$unit->type . " ". $unit->unit_number}} 
                    - 
                {{$unit->project->name}}
            </div>
         
            <div class="unit-status 
            @if($unit->status === 'available') status-available
            @elseif($unit->status === 'reserved') status-reserved
            @else status-sold
            @endif">
            @if ($unit->status === 'available')
                جاهزة للبيع
            @elseif ($unit->status === 'reserved')
                محجوزة
            @else
                مباعة
            @endif
        </div>
        </div>
        <div class="unit-details">
            <div class="detail-row">
                <span class="detail-label">رقم الوحدة:</span>
                <span class="detail-value">{{$unit->unit_number}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">المساحة:</span>
                <span class="detail-value">{{$unit->area}} م²</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">الطابق:</span>
                <span class="detail-value">{{$unit->floor}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">عدد الغرف:</span>
                <span class="detail-value">{{$unit->rooms}}</span>
            </div>

            @if ($unit->status !== 'available')
                <div class="detail-row">
                    <span class="detail-label">المشتري:</span>
                    <span class="detail-value">{{$unit->unitSale->buyer->name}}</span>
                </div>
            @endif
        </div>
        <div class="price-section">
            <div class="price-row">
                <span class="price-label">السعر :</span>
                <span class="price-value">{{number_format($unit->price)}} ريال</span>
            </div>

            
        </div>
        <div class="unit-actions">
            <a href="{{route('units.show' ,$unit)}}" class="action-btn btn-view">عرض التفاصيل</a>
            <a href="{{route('edit_unit', $unit)}}" class="action-btn btn-edit">تعديل</a>
            @if ($unit->status === 'available')
             <button class="action-btn btn-sell"
             data-unit-id="{{ $unit->id }}"
             data-unit-name="{{ $unit->type }} {{ $unit->unit_number }}"
             data-project-name="{{ $unit->project->name }}"
             data-price="{{ $unit->price }}"
             onclick="openSellUnitModal(this)"
             >بيع</button>
            @endif
            
        </div>
    </div>
    @endforeach
</div>
</div>

</div>

<!-- Modal اضافة الوحدة -->
<div id="addUnitModal" class="modal">
    <div class="modal-content">
        <h2 style="margin-bottom: 25px; color: #2c3e50;">إضافة وحدة جديدة</h2>
        <form id="clientForm" method="POST" action="{{route('add_unit')}}">
            @csrf
            <div class="form-group">
                <label>المشروع</label>
                    <select name="project_id" class="searchable-select" required>
                        <option value="">اختر المشروع</option>
                        @foreach($projects as $project)
                        <option value="{{$project->id}}">
                            {{$project->name}}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>نوع الوحدة</label>
                <input type="text" placeholder="مثال: شقة" required="" name="type"/>
            </div>
          
            <div class="form-group">
                <label>رقم الوحدة</label>
                <input type="text" placeholder="مثال: 5A" required="" name="unit_number"/>
            </div>
            <div class="form-group">
                <label>المساحة</label>
                <input type="number" placeholder="مثال: 500م" required="" name="area"/>
            </div>

            <div class="form-group">
                <label>الطابق</label>
                <input type="number" placeholder="الطابق" required="" name="floor"/>
            </div>
            <div class="form-group">
                <label>عددالغرف</label>
                <input type="number" placeholder="مثال: 5" required="" name="rooms"/>
            </div>

            <div class="form-group">
                <label>السعر</label>
                <input type="number" placeholder="مثال: 5000" required="" name="price"/>
            </div>

            
      

            <input type="hidden" name="status" value="available">
            <div class="form-actions">
                <button type="submit" class="btn-save">حفظ</button>
                <button type="button" class="btn-cancel" onclick="closeAddClientModal()">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal بيع الوحدة  -->
<div id="sellUnitModal" class="modal">

    
    <div class="modal-content">
        <button class="modal-close" onclick="closeSellUnitModal()">✕</button>
        <h2 style="margin-bottom: 25px; color: #2c3e50;">بيع الوحدة السكنية</h2>
        <form id="sellUnitForm" method="POST" action="{{route('unit_sell')}}">
            @csrf
            <input type="hidden" name="unit_id" id="sale_unit_id">
            <div class="form-group">
                <label>الوحدة</label>
                <input type="text" id="sale_unit_name" disabled>
            </div>

            <div class="form-group">
                <label>المشروع</label>
                <input type="text" id="sale_project_name" disabled>
            </div>
   
           
            
            <div class="form-group">
                <label>اسم المسوق</label>
                <select name="marketer_id" class="searchable-select2" >
                    <option value="" {{ old('marketer_id') === null ? 'selected' : '' }}>الشركة</option>

                    @foreach($marketers as $marketer)
                    <option value="{{ $marketer->id }}" {{ old('marketer_id') == $marketer->id ? 'selected' : '' }}>
                        {{ $marketer->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>اسم المشتري</label>
                <select name="buyer_id" class="searchable-select3" required>
                    @foreach($buyers as $buyer)
                        <option value="{{$buyer->id}}">{{$buyer->name}}</option>
                    @endforeach
                </select>
            </div>
        
            <div class="form-group">
                <label>السعر الكلي (ريال)</label>
                <input type="number" placeholder="600000" required="" name="total_price" id="sale_total_price" readonly/>
            </div>

            <div class="form-group">
                <label>طريقة الدفع</label>
                <select required="" name="payment_method">
                    <option value="">اختر طريقة الدفع</option>
                    <option value="cash">كاش</option>
                    <option value="installment">تقسيط</option>
                    <option value="mortgage">رهن عقاري</option>
                </select>
            </div>

            <div class="form-group">
                <label>المبلغ المدفوع (ريال)</label>
                <input type="number" placeholder="مثال: 200000" required="" name="amount_paid"/>
            </div>
   
            <div class="form-group">
                <label>تاريخ البيع</label>
                <input type="date" required="" name="sale_date"/>
            </div>
            <div class="form-group">
                <label>رقم العقد</label>
                <input type="text" required="" name="contract_number" placeholder="مثال: 123456789"/>
            </div>

   
            <div class="form-group">
                <label>ملاحظات</label>
                <textarea rows="3" placeholder="أي ملاحظات إضافية..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">إتمام البيع</button>
                <button type="button" class="btn-cancel" onclick="closeSellUnitModal()">إلغاء</button>
            </div>
        </form>
    </div>
</div>
@endsection
