@extends('layout')

@section('title')
    <h1>{{ $company->name }}</h1>
@endsection
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@section('content')
    <div class="dashboard">

        <button class="add-client-btn" type="button" onclick="openAddCompany()">➕ إضافة شركة</button>
        <div class=" boxes">

            <div class="box">
                <h3>اجمالي المشاريع</h3>
                <h1 class="project-count" style="color:#3498db;"> {{ $company->projects_count }}</h1>
                <span>+2 هذا الشهر</span>
            </div>

            <div class="box">
                <h3> الوحدات المتاحة</h3>
                <h1 class="project-count" style="color: #27ae60">
                    {{ $company->available_units_count }}

                </h1>
                <span>+2 هذا الشهر</span>
            </div>
            <div class="box">
                <h3>الوحدات المباعة</h3>
                <h1 class="project-count" style="color:#e74c3c">
                    {{ $company->sold_units_count }}
                </h1>
                <span>+2 هذا الشهر</span>
            </div>
            <div class="box">
                <h3>الوحدات المحجوزة</h3>
                <h1 class="project-count">
                    {{ $company->reserved_units_count }}
                </h1>
                <span>+2 هذا الشهر</span>
            </div>

            <div class="box">
                <h3>إجمالي المبيعات</h3>
                <h1 class="project-count" style="color:#3498db;"> {{ number_format($totalSalesPrice) }} ريال</h1>
                <span>+2 هذا الشهر</span>
            </div>
            <div class="box">
                <h3>الإيرادات المحققة</h3>
                <h1 class="project-count" style="color:#3498db;"> {{ number_format($amountPaid) }} ريال</h1>
                <span>+2 هذا الشهر</span>
            </div>
            <div class="box">
                <h3> المبالغ المتبقية</h3>
                <h1 class="project-count" style="color:#3498db;"> {{ number_format($remainingAmount) }} ريال</h1>
                <span>+2 هذا الشهر</span>
            </div>
        </div>



        <div class="table-container">
            <div class="table-header">
                <h3>قائمة المشاريع</h3>
                <button class="custom-btn">Export To Excel</button>
            </div>
            <table class="property-table">
                <thead>

                    <tr>
                        <th>المشروع</th>
                        <th>عدد الطوابق</th>
                        <th>المنطقة</th>
                        <th>المساحة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($allProjects as $project)
                        <tr>
                            <td>{{ $project->name }}</td>
                            <td>{{ $project->floors }} طابق</td>
                            <td>{{ $project->location }}</td>
                            <td>{{ $project->aria_range }} م2</td>
                            <td>
                                <span
                                    class="status 
                            
                            @if ($project->status === 'completed') status-completed
                            @elseif($project->status === 'active')status-active
                            @else status-planning @endif  ">

                                    @if ($project->status === 'completed')
                                        مكتمل
                                    @elseif($project->status === 'active')
                                        نشط
                                    @else
                                        تحت الانشاء
                                    @endif
                                </span>

                            </td>





                            <td>
                                <button class="btn edit">تعديل</button>
                                <button class="btn view">عرض</button>
                            </td>
                        </tr>
                    @endforeach


                </tbody>

            </table>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3>قائمة الوحدات</h3>
                <button class="custom-btn">Export To Excel</button>
            </div>
            <table class="property-table">
                <thead>
                    <tr>
                        <th>رقم الوحدة</th>
                        <th>نوع الوحدة</th>
                        <th>المشروع</th>
                        <th>المساحة</th>
                        <th>الطابق</th>
                        <th>الحالة</th>
                        <th>السعر</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($allUnits as $unit)
                        <tr>
                            <td>{{ $unit->unit_number }}</td>
                            <td><strong>{{ $unit->type }}</strong></td>
                            <td>{{ $unit->project->name }}</td>
                            <td>{{ $unit->area }} م2</td>
                            <td>{{ $unit->floor }} طابق</td>
                            <td>
                                <span
                                    class="status 
                            
                            @if ($unit->status === 'available') status-available
                            @elseif($unit->status === 'reserved') status-reserved
                            @else status-sold @endif">

                                    @if ($unit->status === 'available')
                                        جاهزة للبيع
                                    @elseif ($unit->status === 'reserved')
                                        محجوزة
                                    @else
                                        مباعة
                                    @endif
                                </span>

                            </td>
                            <td>{{ $unit->price }} ر.س</td>




                            <td>
                                <a href="" class="btn edit">تعديل</a>
                                <button class="btn view">عرض</button>
                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>

    </div>

    </div>

    <div id="addCompanyModal" class="modal">


        <div class="modal-content">
            <button class="modal-close" onclick="closeAddCompanyModal()">✕</button>
            <h2 style="margin-bottom: 25px; color: #2c3e50;">إضافة شركة جديدة</h2>
            <form id="addCompanyForm" method="POST" action="{{ route('add_company') }}">
                @csrf
                <input type="hidden" name="unit_id" id="sale_unit_id">
                <div class="form-group">
                    <label>اسم الشركة</label>
                    <input type="text" id="sale_unit_name" name="name">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save">حفظ</button>
                    <button type="button" class="btn-cancel" onclick="closeAddCompanyModal()">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
@endsection
