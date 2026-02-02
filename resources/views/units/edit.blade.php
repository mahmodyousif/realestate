@extends('layout')
@section('title')

<h1>تعديل الوحدة</h1>
@endsection
<style>
    
</style>
@section('content')
<div class="container edit-section">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <form id="clientForm" method="POST" action="{{route('update_unit' , $unit['id'])}}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>المشروع</label>
                <select name="project_id" class="searchable-select5" required>
                    <option value="">اختر المشروع</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $unit->project_id == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>نوع الوحدة</label>
            <input type="text" placeholder="مثال: شقة" value="{{$unit->type}}" required="" name="type"/>
        </div>
      
        <div class="form-group">
            <label>رقم الوحدة</label>
            <input type="text" placeholder="مثال: 5A" value="{{$unit->unit_number}}"required="" name="unit_number"/>
        </div>
        <div class="form-group">
            <label>المساحة</label>
            <input type="number" placeholder="مثال: 500م" value="{{$unit->area}}"required="" name="area"/>
        </div>

        <div class="form-group">
            <label>الطابق</label>
            <input type="number" placeholder="الطابق"value="{{$unit->floor}}" required="" name="floor"/>
        </div>
        <div class="form-group">
            <label>عددالغرف</label>
            <input type="number" placeholder="مثال: 5" value="{{$unit->rooms}}"required="" name="rooms"/>
        </div>

        <div class="form-group">
            <label>السعر</label>
            <input type="number" placeholder="مثال: 5000" value="{{$unit->price}}" required="" name="price"/>
        </div>

        
  

        <input type="hidden" name="status" value="available">
        <div class="form-actions">
            <button type="submit" class="btn-save">حفظ</button>
        </div>
    </form>
</div>
</div>
@endsection