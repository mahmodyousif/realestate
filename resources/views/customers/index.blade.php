@extends('layout')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@section("content")
    <div class="container">
        <div class="client-tabs">
            <button class="tab-btn active" onclick="showTab(&#39;buyers&#39;)">👤 المشترون</button>
            <button class="tab-btn" onclick="showTab(&#39;investors&#39;)">🏢 المستثمرون</button>
            <button class="tab-btn" onclick="showTab(&#39;marketers&#39;)">📢 المسوقون</button>
        </div>

        <button class="add-client-btn" onclick="openAddClientModal()">
            ➕ إضافة عميل جديد
        </button>

      
        <!-- قسم المشترين -->
        <div id="buyers" class="tab-content">
            <div class="clients-grid">
                @foreach ($data as $customer)
                    @if($customer->type == 'buyer')
                    <div class="client-card">
                        <div class="client-header">
                            <div class="client-name">{{$customer->name}}</div>
                            <div class="client-type type-buyer">مشتري</div>
                        </div>
                        <div class="client-details">
                            <div class="detail-row">
                                <span class="detail-label">رقم الهوية:</span>
                                <span class="detail-value">{{$customer->id_card}}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">رقم الجوال:</span>
                                <span class="detail-value">{{$customer->phone}}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">البريد الإلكتروني:</span>
                                <span class="detail-value">{{$customer->email}}</span>
                            </div>
                          
                            <div class="detail-row">
                                <span class="detail-label">عدد المعاملات :</span>
                                <span class="detail-value">1</span>
                            </div>
                        </div>
                      
                        <div class="client-actions">
                            <a href="{{route('customer.show' , $customer->id)}}" class="action-btn btn-view">عرض التفاصيل</a>
                            
                            <a href="{{route('edit_customer' , $customer->id )}}" class="action-btn btn-edit">تعديل</a>

                            <button class="action-btn btn-contact">اتصال</button>
                        </div>
                    </div>
                    @endif
                @endforeach 
            </div>
        </div>

        <!-- قسم المستثمرين -->
        <div id="investors" class="tab-content" style="display: none;">
            <div class="clients-grid">
                @foreach($data as $customer)
                @if($customer->type === 'investor')
                <div class="client-card">
                    <div class="client-header">
                        <div class="client-name">{{$customer->name}}</div>
                        <div class="client-type type-investor">مستثمر</div>
                    </div>
                    <div class="client-details">
                        <div class="detail-row">
                            <span class="detail-label">رقم السجل التجاري:</span>
                            <span class="detail-value">{{$customer->id_card}}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">رقم الجوال:</span>
                            <span class="detail-value">{{$customer->phone}}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">البريد الإلكتروني:</span>
                            <span class="detail-value">{{$customer->email}}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">المشروع:</span>
                            <span class="detail-value">برج النخيل السكني</span>
                        </div>
                    </div>
                    <div class="client-stats">
                        <div class="stat-row">
                            <span class="stat-label">عدد الوحدات:</span>
                            <span class="stat-value">25 وحدة</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">إجمالي الاستثمار:</span>
                            <span class="stat-value">12.5 مليون ريال</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">نسبة المشاركة:</span>
                            <span class="stat-value">40%</span>
                        </div>
                    </div>
                    <div class="client-actions">
                        <button class="action-btn btn-view">عرض التفاصيل</button>
                        <button class="action-btn btn-edit">تعديل</button>
                        <button class="action-btn btn-contact">اتصال</button>
                    </div>
                </div>
                @endif
                @endforeach
              
            </div>
        </div>

        <!-- قسم المسوقين -->
        <div id="marketers" class="tab-content" style="display: none;">
            <div class="clients-grid">

                @foreach($data as $customer)
                @if($customer->type === 'marketer')
                    <div class="client-card">
                        <div class="client-header">
                            <div class="client-name">{{$customer->name}}</div>
                            <div class="client-type type-marketer">مسوق</div>
                        </div>
                        <div class="client-details">
                            <div class="detail-row">
                                <span class="detail-label">رقم الهوية:</span>
                                <span class="detail-value">{{$customer->id_card}}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">رقم الجوال:</span>
                                <span class="detail-value">{{$customer->phone}}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">البريد الإلكتروني:</span>
                                <span class="detail-value">{{$customer->email}}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الرخصة:</span>
                                <span class="detail-value">S-12345</span>
                            </div>
                        </div>
                        <div class="client-stats">
                            <div class="stat-row">
                                <span class="stat-label">الوحدات المباعة:</span>
                                <span class="stat-value">8 وحدات</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">إجمالي المبيعات:</span>
                                <span class="stat-value">3.2 مليون ريال</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">العمولة:</span>
                                <span class="stat-value">2%</span>
                            </div>
                        </div>
                        <div class="client-actions">
                            <a href="{{route('marketer.show' , $customer->id)}}" class="action-btn btn-view">عرض التفاصيل</a>
                      
                            <a href="{{route('edit_customer' , $customer->id )}}" class="action-btn btn-edit">تعديل</a>
                            <button class="action-btn btn-contact">اتصال</button>
                        </div>
                    </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal لإضافة عميل جديد -->
    <div id="addClientModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 25px; color: #2c3e50;">إضافة عميل جديد</h2>
            <form id="clientForm" method="POST" action="{{route('add_customer')}}">
                @csrf
                <div class="form-group">
                    <label>نوع العميل</label>
                    <select required="" name="type">
                        <option value="">اختر النوع</option>
                        <option value="buyer">مشتري</option>
                        <option value="investor">مستثمر</option>
                        <option value="marketer">مسوق</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" placeholder="مثال: أحمد محمد" required="" name="name"/>
                </div>
                <div class="form-group">
                    <label>رقم الهوية / السجل التجاري</label>
                    <input type="text" placeholder="رقم الهوية أو السجل التجاري" required="" name="id_card"/>
                </div>
                <div class="form-group">
                    <label>رقم الجوال</label>
                    <input type="tel" placeholder="05xxxxxxxx" required="" name="phone"/>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" placeholder="email@example.com" name="email"/>
                </div>
                <div class="form-group">
                    <label>العنوان</label>
                    <input type="text" placeholder="العنوان الكامل" name="address"/>
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea rows="3" placeholder="أي ملاحظات إضافية..." name="notes"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save">حفظ العميل</button>
                    <button type="button" class="btn-cancel" onclick="closeAddClientModal()">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
@endsection