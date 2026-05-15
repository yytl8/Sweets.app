<!-- Navbar -->

<head>
    <style>
        /* تخصيص اللون وحجم الأشرطة */


        .navbar-toggler-bar {
            background-color: #eb0000;
            /* لون الأشرطة (مثال: أبيض) */
            height: 4px;
            /* سمك الأشرطة */
            border-radius: 5px;
            /* زاوية مدورة للأشرطة */
            width: 30px;
            /* عرض الأشرطة */
            margin: 5px 0;
            /* المسافة بين الأشرطة */
        }

        /* تغيير مظهر زر التبديل عند التفاعل مع الزر */



        }
    </style>
</head>
<div class="container position-sticky z-index-sticky top-0" dir="rtl">
    <div class="row">
        <div class="col-12">
            <nav dir="rtl"
                class="navbar navbar-expand-lg blur blur-rounded top-0 z-index-fixed shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
                <div class="container-fluid">
                    {{-- <a class="navbar-brand font-weight-bolder ms-sm-3" href="{{ route('home') }}">
                        {{ $siteTitle ?? 'منصة الحلويات' }}
                    </a> --}}
                    <a class="navbar-brand font-weight-bolder ms-sm-3 d-flex align-items-center"
                        href="{{ route('home') }}">
                        <img src="{{ asset('logo/sweets.png') }}" alt="شعار الموقع"
                            style="height: 60px; width:60px; margin-left: 8px;">
                        {{ $siteTitle ?? 'منصة الحلويات' }}
                    </a>



                    <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon mt-2">
                            <span class="navbar-toggler-bar bar1"></span>
                            <span class="navbar-toggler-bar bar2"></span>
                            <span class="navbar-toggler-bar bar3"></span>
                        </span>
                    </button>

                    <div class="collapse navbar-collapse pt-3 pb-2 py-lg-0" id="navigation">

                        <!-- روابط التنقل -->
                        <ul class="navbar-nav ms-lg-auto">
                            <li class="nav-item mx-2 font-weight-bolder">
                                <a class="nav-link font-weight-bolder" href="{{ route('home') }}">الرئيسية</a>
                            </li>
                            <li class="nav-item mx-2 font-weight-bolder">
                                <a class="nav-link font-weight-bolder" href="{{ route('stores.index') }}">المتاجر</a>
                            </li>
                            <li class="nav-item mx-2 font-weight-bolder">
                                <a class="nav-link font-weight-bolder" href="{{ route('products.index') }}">المنتجات</a>
                            </li>
                            <li class="nav-item mx-2 font-weight-bolder">
                                <a class="nav-link font-weight-bolder" href="{{ route('orders.index') }}">الطلبات</a>
                            </li>
                            <li class="nav-item mx-2 font-weight-bolder">
                                <a class="nav-link font-weight-bolder" href="">خدمة العملاء</a>
                            </li>
                        </ul>

                        <!-- الأيقونات اليمنى -->
                        <ul class="navbar-nav d-flex align-items-center">
                            {{-- <li class="nav-item position-relative">
                                <input type="text" id="search-input" class="form-control form-control-sm"
                                    placeholder="ابحث هنا...">
                                <div id="search-results" class="list-group position-absolute w-100"
                                    style="z-index: 1000;"></div>
                            </li> --}}
                            <li class="nav-item position-relative">
                                <form id="search-form" action="{{ route('search.full') }}" method="GET"
                                    class="w-100">
                                    <input type="text" id="search-input" name="query"
                                        class="form-control form-control-sm"             placeholder="ابحث هنا...">
                                </form>
                                <div id="search-results" class="list-group position-absolute w-100"
                                    style="z-index: 1000;"></div>
                            </li>


                            <!-- زر السلة -->
                            <li class="nav-item mx-0 position-relative">
                                <a href="{{ route('cart.index') }}" class="nav-link text-dark">
                                    <ion-icon name="bag-handle-outline"
                                        style="font-size: 24px; color: #218e15;"></ion-icon>
                                    @if ($cartCount > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $cartCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>


                            <!-- زر المفضلة -->
                            <li class="nav-item mx-0 position-relative">
                                <a class="nav-link text-dark" href="">
                                    <ion-icon name="heart-outline" style="font-size: 24px; color: #ff0000;"></ion-icon>
                                    @if ($wishlistCount > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $wishlistCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>


                            @guest
                                <li class="nav-item mx-2 position-relative">
                                    <a class="btn btn-outline-primary" href="{{ route('login') }}">تسجيل الدخول</a>
                                </li>
                            @else
                                <li class="nav-item dropdown mx-2">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                        data-bs-toggle="dropdown">
                                        {{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                        <li>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#accountModal">
                                                حسابي
                                            </button>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button class="dropdown-item" type="submit">تسجيل
                                                    الخروج</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- Modal عرض معلومات المستخدم -->
<div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accountModalLabel">معلومات الحساب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                @if (Auth::check())
                    <p><strong>الاسم:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>البريد الإلكتروني:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>تاريخ التسجيل:</strong> {{ Auth::user()->created_at->format('Y-m-d') }}</p>
                @else
                    <p>لم يتم تسجيل الدخول.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
<!-- إضافة أيقونات Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
    // إضافة تأثير عند الضغط على زر التبديل
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarTogglerIcon = document.querySelector('.navbar-toggler-icon');
    navbarToggler.addEventListener('click', function() {
        navbarTogglerIcon.classList.toggle('change'); // إضافة/إزالة فئة التغيير
    });
</script>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#search-input').on('input', function() {
                let query = $(this).val();
                if (query.length > 1) {
                    $.ajax({
                        url: "{{ route('search.ajax') }}",
                        type: "GET",
                        data: {
                            query: query
                        },
                        success: function(data) {
                            $('#search-results').html('');
                            if (data.length > 0) {
                                data.forEach(function(item) {
                                    let label = '';
                                    if (item.type === 'product') {
                                        label =
                                            '<span class="badge bg-primary me-2">منتج</span>';
                                    } else if (item.type === 'store') {
                                        label =
                                            '<span class="badge bg-success me-2">متجر</span>';
                                    } else if (item.type === 'category') {
                                        label =
                                            '<span class="badge bg-warning text-dark me-2">فئة</span>';
                                    }

                                    let link = '#';
                                    if (item.type === 'product') {
                                        link = "{{ url('/product') }}/" + item.id;
                                    } else if (item.type === 'store') {
                                        link = "{{ url('/store') }}/" + item.id;
                                    } else if (item.type === 'category') {
                                        link = "{{ url('/category') }}/" + item.id;
                                    }

                                    $('#search-results').append(
                                        `<a href="${link}" class="list-group-item list-group-item-action d-flex align-items-center">${label} ${item.name}</a>`
                                    );
                                });
                            } else {
                                $('#search-results').append(
                                    `<div class="list-group-item">لا توجد نتائج</div>`);
                            }
                        }
                    });
                } else {
                    $('#search-results').html('');
                }
            });

            // إرسال النموذج عند الضغط على Enter
            $('#search-input').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('#search-form').submit();
                }
            });
        });
        // $(document).ready(function() {
        //     $('#search-input').on('input', function() {
        //         let query = $(this).val();

        //         if (query.length > 1) {
        //             $.ajax({
        //                 url: "{{ route('search.ajax') }}",
        //                 type: "GET",
        //                 data: {
        //                     query: query
        //                 },
        //                 success: function(data) {
        //                     $('#search-results').html('');

        //                     if (data.length > 0) {
        //                         data.forEach(function(item) {
        //                             let label = '';
        //                             if (item.type === 'product') {
        //                                 label =
        //                                     '<span class="badge bg-primary me-2">منتج</span>';
        //                             } else if (item.type === 'store') {
        //                                 label =
        //                                     '<span class="badge bg-success me-2">متجر</span>';
        //                             } else if (item.type === 'category') {
        //                                 label =
        //                                     '<span class="badge bg-warning text-dark me-2">فئة</span>';
        //                             }

        //                             let link = '#';
        //                             if (item.type === 'product') {
        //                                 link = "{{ url('/product') }}/" + item.id;
        //                             } else if (item.type === 'store') {
        //                                 link = "{{ url('/store') }}/" + item.id;
        //                             } else if (item.type === 'category') {
        //                                 link = "{{ url('/category') }}/" + item.id;
        //                             }

        //                             $('#search-results').append(
        //                                 `<a href="${link}" class="list-group-item list-group-item-action d-flex align-items-center">${label} ${item.name}</a>`
        //                             );
        //                         });
        //                     } else {
        //                         $('#search-results').append(
        //                             `<div class="list-group-item">لا توجد نتائج</div>`);
        //                     }
        //                 }
        //             });
        //         } else {
        //             $('#search-results').html('');
        //         }
        //     });
        // });
    </script>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/smoothness/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>


<script>
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCartCount();
                        toastr.success('تمت إضافة المنتج إلى السلة');
                    } else {
                        toastr.error(data.message || 'حدث خطأ ما');
                    }
                })
                .catch(() => toastr.error('فشل الاتصال بالخادم'));
        });
    });

    function updateCartCount() {
        fetch('{{ route('cart.count') }}')
            .then(response => response.json())
            .then(data => {
                const countElement = document.getElementById('cart-count');
                const iconElement = document.getElementById('cart-icon');

                countElement.textContent = data.count;

                // تطبيق تأثير بصري
                iconElement.classList.add('bounce');
                setTimeout(() => {
                    iconElement.classList.remove('bounce');
                }, 300);
            });
    }

    function addToCart(productId) {
        fetch("/cart/add/" + productId, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "Accept": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(); // لتحديث العدد
                    toastr.success("تمت إضافة المنتج إلى السلة!");
                } else {
                    toastr.error(data.message || "حدث خطأ أثناء الإضافة.");
                }
            })
            .catch(() => {
                toastr.error("فشل الاتصال بالخادم.");
            });
    }
</script>
