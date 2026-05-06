<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    @vite('resources/css/app.css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        WEBSITE SURVEY FAKULTAS SAINS DAN TEKNOLOGI
    </title>
    <link rel="shortcut icon" href="assets1/images/2.png" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('assets1/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets1/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets1/css/tailwind.css') }}" />
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/tailwind.output.css') }}"> -->


</head>

<body>
    <!-- navbar -->
    <x-navbar></x-navbar>
    <!-- content here -->
    {{ $slot }}

    <a
      href="javascript:void(0)"
      class="back-to-top fixed bottom-8 left-auto right-8 z-[999] hidden h-10 w-10 items-center justify-center rounded-md bg-primary text-white shadow-md transition duration-300 ease-in-out hover:bg-dark"
    >
      <span
        class="mt-[6px] h-3 w-3 rotate-45 border-l border-t border-white"
      ></span>
    </a>

    <!-- ====== All Scripts -->
    <!-- ==== WOW JS ==== -->
    <script src="{{ asset('assets1/js/wow.min.js') }}"></script>
    <script>
        new WOW().init();
    </script>
    <script src="{{ asset('assets1/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets1/js/main.js') }}"></script>
    <script>


        // Testimonial
        const testimonialSwiper = new Swiper(".testimonial-carousel", {
            slidesPerView: 1,
            spaceBetween: 30,

            // Navigation arrows
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },

            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                1280: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });
    </script>
</body>

</html>