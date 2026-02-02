@extends('layout')


@section('title')
    <h1> 🏗️ إدارة المشاريع </h1>
@endsection

@section('content')
<style>
    
</style>
<div>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif



<button class="add-project-btn text-in" onclick="openAddProjectModal()">
    ➕ إضافة مشروع جديد
</button>
<a href="{{route('projects.export')}}" class="add-project-btn text-in">
    تصدير المشاريع
</a>

<div class="projects-grid">

    @if(@isset($data) and !@empty($data))
        @foreach ($data as $project)
        <div class="project-card">
            <div class="project-header">
                <div class="project-name">{{$project->name}}</div>                
                <div class="project-status 
                    @if($project->status === 'completed') status-completed
                    @elseif($project->status === 'active')status-active
                    @else status-planning
                    @endif  ">
                    
                    @if($project->status === 'completed') مكتمل
                    @elseif($project->status === 'active')نشط
                    @else تحت الانشاء
                    @endif    
            </div>
            </div>
            <div class="project-details">
                <div class="detail-row">
                    <span class="detail-label"> الشركة:</span>
                    <span class="detail-value">{{$project->company->name}} </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">عدد الطوابق:</span>
                    <span class="detail-value">{{$project->floors}} طابق</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">إجمالي الوحدات:</span>
                    <span class="detail-value">{{$project->total_units}} وحدة</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">المساحات:</span>
                    <span class="detail-value">{{$project->aria_range}} م²</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">الموقع:</span>
                    <span class="detail-value">{{$project->location}}</span>
                </div>
            </div>
            <div class="progress-section">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span>نسبة البيع</span>
                    <span>42%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 42%;"></div>
                </div>
            </div>
            <div class="project-actions">
                <a href="{{route('project.show', $project)}}" class="action-btn btn-view">عرض التفاصيل</a>
                <button class="action-btn btn-edit">تعديل</button>
            </div>
        </div>
        @endforeach
    @endif
  
</div>
</div>

<!-- Modal لإضافة مشروع جديد -->
<div id="addProjectModal" class="modal">
<div class="modal-content">
    <button class="modal-close" onclick="closeAddProjectModal()">✕</button>

    <h2 style="margin-bottom: 25px; color: #2c3e50;">إضافة مشروع جديد</h2>
    <form id="projectForm" action="{{ route('add_project') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>الشركة</label>
            <select name="company" id="">
                <option value="">اختر الشركة</option>
                @foreach($companies as $company)
                <option value="{{$company->id}}">{{$company->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>اسم المشروع</label>
            <input type="text" name="name"placeholder="مثال: برج النخيل السكني" required=""/>
        </div>
        <div class="form-group">
            <label>عدد الطوابق</label>
            <input type="number" placeholder="15" required="" name="floors"/>
        </div>
        <div class="form-group">
            <label>إجمالي الوحدات</label>
            <input type="number" placeholder="60" required="" name="total_units"/>
        </div>
        <div class="form-group">
            <label>نطاق المساحات (م²)</label>
            <input type="text" placeholder="100 - 200" required="" name="aria_range"/>
        </div>
        <div class="form-group">
            <label>الموقع</label>
            <input type="text" placeholder="حي المروج" required="" name="location"/>
        </div>
        <div class="form-group">
            <label>حالة المشروع</label>
            <select required="" name="status">
                <option value="">اختر الحالة</option>
                <option value="active">نشط</option>
                <option value="completed">مكتمل</option>
                <option value="planning">تحت الإنشاء</option>
            </select>
        </div>
        <div class="form-group">
            <label>ملاحظات</label>
            <textarea rows="3" placeholder="أي ملاحظات إضافية..." name="notes"></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-save">حفظ المشروع</button>
            <button type="button" class="btn-cancel" onclick="closeAddProjectModal()">إلغاء</button>
        </div>
    </form>
</div>
</div>
</div>
<script>
   
</script>
@endsection