{{-- resources/views/welcome.blade.php أو أي اسم تختاره --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome (لأيقونات لاحقًا إن لزم) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        <style>.smoke-effect {
            background: linear-gradient(to top, rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .smoke-effect {
            background: linear-gradient(to top, rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .smoke-svg {
            animation: float-up 10s ease-in-out infinite;
        }

        @keyframes float-up {
            0% {
                transform: translateY(0px) scaleX(1);
                opacity: 0.9;
            }

            50% {
                transform: translateY(-10px) scaleX(1.02);
                opacity: 0.5;
            }

            100% {
                transform: translateY(0px) scaleX(1);
                opacity: 0.9;
            }
        }
    </style>

    </style>
</head>


<header>

        <div id="slideshow" class="page-header min-vh-75 d-flex align-items-center justify-content-center fade-in card"
            style="background-size: cover; background-position: center center;">

            <div class="position-absolute w-100 z-index-1 bottom-0">
                <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 24 150 40" preserveAspectRatio="none" shape-rendering="auto">
                    <defs>
                        <path id="gentle-wave"
                            d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
                    </defs>
                    <g class="moving-waves">
                        <use xlink:href="#gentle-wave" x="48" y="-1" fill="rgba(255,255,255,0.40" />
                        <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.35)" />
                        <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.25)" />
                        <use xlink:href="#gentle-wave" x="48" y="8" fill="rgba(255,255,255,0.20)" />
                        <use xlink:href="#gentle-wave" x="48" y="13" fill="rgba(255,255,255,0.15)" />
                        <use xlink:href="#gentle-wave" x="48" y="16" fill="rgba(255,255,255,0.95" />
                    </g>
                </svg>
            </div>
        </div>
</header>
    <section class="pt-3 pb-4" id="count-stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 z-index-2 border-radius-xl mt-n10 mx-auto py-3 blur shadow-blur">
                    <div class="row">
                        <div class="col-md-4 position-relative">
                            <div class="p-3 text-center">
                                <h1 class="text-gradient text-dark"><span
                                        id="productsCount">{{ $productsCount }}</span>+</h1>
                                <h5 class="mt-3">المنتجات</h5>
                                <p class="text-sm">عدد المنتجات المتوفرة في المنصة</p>
                            </div>
                            <hr class="vertical dark">
                        </div>
                        <div class="col-md-4 position-relative">
                            <div class="p-3 text-center">
                                <h1 class="text-gradient text-dark"><span id="storesCount">{{ $storesCount }}</span>+
                                </h1>
                                <h5 class="mt-3">المتاجر</h5>
                                <p class="text-sm">عدد المتاجر النشطة على المنصة</p>
                            </div>
                            <hr class="vertical dark">
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 text-center">
                                <h1 class="text-gradient text-dark"><span id="clientsCount">{{ $usersCount }}</span>+
                                </h1>
                                <h5 class="mt-3">العملاء</h5>
                                <p class="text-sm">عدد العملاء المسجلين في المنصة</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
          <script>
        const images = [
            "{{ asset('storage/sweets/gateau.jpg') }}",
            "{{ asset('storage/sweets/gateaus.jpg') }}",
            "{{ asset('storage/sweets/gateau1.jpg') }}",
            "{{ asset('storage/sweets/gateau2.jpg') }}",
            "{{ asset('storage/sweets/gateau3.jpg') }}",
            "{{ asset('storage/sweets/gateau4.jpg') }}",
            "{{ asset('storage/sweets/gateau5.jpg') }}",
            "{{ asset('storage/sweets/gateau6.jpg') }}",
            // "{{ asset('storage/sweets/gateau7.jpg') }}",
        ];

        let currentIndex = 0;
        const slideshow = document.getElementById("slideshow");
        let fadeDuration = 1000;
        let intervalTime = 5000;
        let slideshowInterval;
        const title = document.getElementById("slideshow-title");
        const description = document.getElementById("slideshow-description");

        function showImage(index) {
            // أخفِ النصوص
            title.classList.remove("show");
            description.classList.remove("show");
            slideshow.classList.remove("fade-in");
            slideshow.classList.add("fade-out");

            setTimeout(() => {
                slideshow.style.backgroundImage = `url('${images[index]}')`;
                slideshow.classList.remove("fade-out");
                slideshow.classList.add("fade-in");

                // أظهر النصوص من جديد بعد تغيّر الصورة
                title.classList.add("show");
                description.classList.add("show");
            }, fadeDuration);
        }

        function showImage(index) {
            slideshow.style.opacity = 0;
            setTimeout(() => {
                slideshow.style.backgroundImage = `url('${images[index]}')`;
                slideshow.style.opacity = 1;
            }, fadeDuration);
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
            resetInterval();
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
            resetInterval();
        }

        function resetInterval() {
            clearInterval(slideshowInterval);
            slideshowInterval = setInterval(nextImage, intervalTime);
        }

        // بدء العرض التلقائي
        showImage(currentIndex);
        slideshowInterval = setInterval(nextImage, intervalTime);
    </script>

