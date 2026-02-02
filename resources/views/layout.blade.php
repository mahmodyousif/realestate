<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body dir="rtl">
    <div class="container">
        <header>
            
            @yield('title')
    
            <nav class="nav-bar">
                <div class="nav-links">
                    <a href="{{route('dashboard')}}">📊 لوحة التحكم</a>
                    <button type="button" id="dropdown-btn" class="dropdown-btn">📊 الشركات
                            <span class="dropdown-arrow">▼</span>
                            <div id="dropdown-content" class="dropdown-content">
                              <ul>
                                @foreach(App\Models\Company::all() as $c)

                                    <li>
                                            <a href="{{ route('company', $c->id) }}">

                                            {{$c->name}}    
                                        </a>    
                                    </li>
                                @endforeach
                              </ul>
                            </div>
                    </button>
             

                    
                    <a href="{{route('projects')}}"> 🏗️ المشاريع </a>
                    <a href="{{route('units')}}">🏠 الوحدات</a>
                    <a href="{{route('reports')}}" >📈 التقارير</a>
                    <a href="{{route('customers')}}" >👥 العملاء</a>
                    <a href="#" >👨‍💼 المستخدمين</a>
                    <a href="{{route('payments')}}" >📋 إدارة الدفعات</a>
                </div>
            </nav>
        </header>
    
    
    </div>
 
    <div class="container">
        @yield('content')
    </div>
        

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
   </body>
</html>
