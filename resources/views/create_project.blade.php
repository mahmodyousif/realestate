@extends("layout")

@section("title")
    <h1>اضافة مشروع جديد</h1>
@endsection



@section("content")

<div class="container">

    <h2 style="margin-bottom: 25px; color: #2c3e50;">إضافة مشروع جديد</h2>
    <button class="modal-close" onclick="closeAddProjectModal()">✕</button>

    <form id="projectForm" action="{{ route('add_project') }}" method="POST">
        @csrf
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
            <textarea rows="3" placeholder="أي ملاحظات إضافية..." name="note"></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-save">حفظ المشروع</button>
            <button type="button" class="btn-cancel" onclick="closeAddProjectModal()">إلغاء</button>
        </div>
    </form>
</div>

@endsection
