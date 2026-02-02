@extends('layout')

@section('title')
<h1>🏢 نظام إدارة المشاريع العقارية</h1>
<p>إدارة شاملة لجميع مشاريعك السكنية</p>
@endsection

@section('content')



<div class="dashboard">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
         @endif
    
    <div class=" boxes">
        <div class="box">
            <h3>اجمالي المشاريع</h3>
            <h1 class="project-count" style="color:#3498db;">{{ $projectsCount }} </h1>
            <span>+2 هذا الشهر</span>
        </div>
        <div class="box">
            <h3> الوحدات المتاحة</h3>
            <h1 class="project-count" style="color: #27ae60">{{$availableUnitsCount}}</h1>
            <span>+2 هذا الشهر</span>
        </div>
        <div class="box">
            <h3>الوحدات المباعة</h3>
            <h1 class="project-count" style="color:#e74c3c">{{$soldUnitsCount}}</h1>
            <span>+2 هذا الشهر</span>
        </div>
        <div class="box">
            <h3>الوحدات المحجوزة</h3>
            <h1 class="project-count">{{$reservedUnitsCount}}</h1>
            <span>+2 هذا الشهر</span>
        </div>
    </div>


     <div class="main-content">


        <div class="card">
            <h2>🏗️ أحدث المشاريع</h2>
            @foreach($projects as $project)
            <div class="project-item">
                <h4>{{$project->name}}</h4>
                <p>
                    {{$project->floors}} طابق      -    {{$project->total_units}} وحدة سكنية
            
                </p>
                <span class="status-badge status-available">{{$project->units->count()}} وحدة متاحة</span>
            </div>
            @endforeach
        </div>

        <div class="card">
            <h2>🏠 آخر الوحدات المباعة</h2>
            <div class="unit-item">
                <h4>شقة 3A - برج النخيل</h4>
                <p>المساحة: 120 م² - الطابق: الثالث</p>
                <span class="status-badge status-sold">مباعة</span>
            </div>
            <div class="unit-item">
                <h4>شقة 7B - برج السحاب</h4>
                <p>المساحة: 150 م² - الطابق: السابع</p>
                <span class="status-badge status-sold">مباعة</span>
            </div>
            <div class="unit-item">
                <h4>شقة 2C - مجمع الورود</h4>
                <p>المساحة: 100 م² - الطابق: الثاني</p>
                <span class="status-badge status-sold">مباعة</span>
            </div>
        </div>
    </div>
</div>   
</div>
@endsection