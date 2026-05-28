@extends('layout.master')

@section('meta')
    {{-- SEO meta tags --}}
    <meta name="title" content="Trang chủ">
    <meta name="description" content="Trang chủ về D NEWS">
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('assets/img/logo.png') }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
@endsection

@section('title')
    <title>Trang chủ</title>
@endsection


@section('link')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/home.css') }}">
@endsection


@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="row">


                {{-- ---------------- img background --------------  --}}

                <div class="col-12 mb-4 height-background">
                    <!-- Swiper -->
                    <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff" class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-1.jpg') }}" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-2.jpg') }}" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-6.jpg') }}" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-7.jpg') }}" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-3.jpg') }}" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img src="{{ asset('assets/img/bg-5.jpg') }}" alt="">
                            </div>




                        </div>
                        <div class="swiper-pagination"></div>
                    </div>

                </div>


            </div>



            {{-- ------------------------------ --}}
            {{--
            <div class="row mt-4">


                @if ($blogs !== null)
                    @foreach ($blogs as $blog)
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                @php
                                    $category = $categories->FirstWhere('id', $blog->category_id)->first();
                                @endphp

                                <a href="{{ route('detail', [$category->slug, $blog->slug]) }}"
                                    class="text-black  fw-normal" style="text-decoration: none">
                                    <div class="row">

                                        <div class="col-md-4">
                                            <img src="{{ $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : '' }}"
                                                class="card-img-left" alt="No image">
                                        </div>


                                        <div class="card-body col-md-8">
                                            <h2 class="card-title" style="font-size: 1.2rem;">{{ $blog->title }}</h2>
                                            <p class="card-text"><em
                                                    class="italic-text">{{ \Illuminate\Support\Str::words($blog->description, 40, '...') }}</em>
                                            </p>

                                            <p style="opacity: 0.7" class="card-text card-meta">


                                                {{ $blog->formatted_time }}
                                                <span>-</span>
                                                Lượt xem : {{ $blog->formatted_views }}
                                            </p>


                                        </div>

                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <span class="text-center mt-3">Không có bài viết nào.</span>
                @endif



                {{ $blogs->links('pagination::bootstrap-5', ['nextText' => '<i class="fas fa-arrow-right"></i>', 'prevText' => '<i class="fas fa-arrow-left"></i>']) }}

            </div> --}}

            <div class="row mt-4">
                <!-- Image item -->

                @if ($blogs !== null)
                    @foreach ($blogs as $blog)
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                @php
                                    $category = $categories->FirstWhere('id', $blog->category_id)->first();
                                @endphp

                                <a href="{{ route('detail', [$category->slug, $blog->slug]) }}" class="text-black fw-normal"
                                    style="text-decoration: none">
                                    <div class="row">
                                        <!-- Image -->
                                        <div class="col-md-4 " style="height: 200px">
                                            {{-- <img src="{{ $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : '' }}"
                                                class="card-img-left" alt="No image"> --}}
                                            <img data-src="{{ $blog->thumbnail ? $blog->thumbnail : '' }}"
                                                class="card-img-left lazy" alt="No image">
                                        </div>

                                        <!-- Text content -->
                                        <div class="card-body col-md-8">
                                            <h2 class="card-title" style="font-size: 1.2rem;">{{ $blog->title }}</h2>
                                            <p class="card-text">
                                                <em
                                                    class="italic-text">{{ \Illuminate\Support\Str::words($blog->description, 40, '...') }}</em>
                                            </p>

                                            <p style="opacity: 0.7" class="card-text card-meta">
                                                {{ $blog->formatted_time }}
                                                <span>-</span>
                                                Lượt xem: {{ $blog->formatted_views }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <span class="text-center mt-3">Không có bài viết nào.</span>
                @endif

                <!-- Phân trang với Bootstrap -->
                {{ $blogs->links('pagination::bootstrap-5', ['nextText' => '<i class="fas fa-arrow-right"></i>', 'prevText' => '<i class="fas fa-arrow-left"></i>']) }}
            </div>



        </div>









        {{-- -----------  danh mục ----------- --}}


        <div class="col-md-3">
            <div class="row">
                <div class="card mb-4 col-md-12">
                    <div class="card-header">Danh mục</div>
                    <ul class="list-group list-group-flush">
                        @if ($categories)
                            @foreach ($categories as $item)
                                <li class="list-group-item "><a class="text-dark" style="text-decoration: none"
                                        href="{{ route('category', $item->slug) }}">{{ $item->title }}</a></li>
                            @endforeach
                        @endif

                    </ul>
                </div>
                <div class="card mb-4 col-md-12">
                    <div class="card-header">Bài viết phổ biến</div>
                    <ul class="list-group list-group-flush">

                        @if ($blog_views !== null)
                            @foreach ($blog_views as $item)
                                @php
                                    $category = $categories->FirstWhere('id', $item->category_id)->first();
                                @endphp

                                <li class="list-group-item "><a class="text-dark"
                                        href="{{ route('detail', [$category->slug, $item->slug]) }}"
                                        style="text-decoration: none">{{ $item->title }}</a></li>
                            @endforeach
                        @else
                            <span class="text-center mt-3">Không có bài viết nào.</span>
                        @endif

                    </ul>
                </div>



                {{-- --------------------ads------------- --}}
                {{-- f-88  --}}
                <div class="card mb-4 col-md-12">
                    <div>
                        <a href="#">
                            <img id="img-ads"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBaMCiAxx8d0_QxHwTA1mdFR-szxAe65o4zQ&s"
                                alt="">
                        </a>
                    </div>
                </div>

                {{-- f-88  --}}
                <div class="card mb-4 col-md-12">
                    <div>
                        <a href="#">
                            <img id="img-ads"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7J1SIwI4f0UPHYNkWh3-PNkA-n9NED0hvOA&s"
                                alt="">
                        </a>
                    </div>
                </div>

                {{-- f-88  --}}
                <div class="card mb-4 col-md-12">
                    <div>
                        <a href="#">
                            <img id="img-ads"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJiCXqajn9Go5LzjdvAa6_PkyPt5znoDXzSg&s"
                                alt="">
                        </a>
                    </div>
                </div>




                {{-- sellphone  --}}
                <div class="card mb-4 col-md-12">
                    <div>
                        <a href="#">
                            <img id="img-ads"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7EJ1Y2cyQjOHV4ytdyPek9tyLncziHTHegA&s"
                                alt="">
                        </a>
                    </div>
                </div>





            </div>

        </div>







        {{-- ------------------ banner ads --------------- --}}
        {{-- <div class="banner" id="banner">
            <div class="banner-content">
                <h2 class="banner-title">Khuyến mãi đặc biệt!</h2>
                <p class="banner-description">Mua Samsung Galaxy M55 5G với giá chỉ 9.19 triệu đồng, giảm thêm đến 600K cho
                    sinh viên.</p>
                <a href="#" class="btn-banner">Mua ngay</a>
                <span class="close-btn" id="closeBtn">X</span> <!-- Nút đóng -->
            </div>
        </div> --}}

    @endsection


    @section('script')
        <script>
            var swiper = new Swiper(".mySwiper", {
                direction: "vertical",
                slidesPerView: 1,
                autoplay: { // Thêm tự động chạy
                    delay: 2000, // Thời gian chờ giữa các slide (3000ms = 3 giây)
                    disableOnInteraction: false, // Tiếp tục chạy ngay cả khi người dùng tương tác
                },
                spaceBetween: 30,
                mousewheel: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        </script>

        <script>
            // IntersectionObserver to handle lazy loading
            document.addEventListener("DOMContentLoaded", function() {
                const images = document.querySelectorAll('img.lazy');

                const observer = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            const src = img.getAttribute('data-src');
                            if (src) {
                                img.setAttribute('src', src);
                            }
                            img.classList.remove('lazy');
                            observer.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '0px 0px 200px 0px' // Start loading when the image is 200px from the viewport
                });

                images.forEach(image => {
                    observer.observe(image);
                });
            });
        </script>


        <script>
            // Lấy phần tử banner và nút đóng
            const banner = document.getElementById('banner');
            const closeBtn = document.getElementById('closeBtn');

            // Thêm sự kiện khi nhấn nút "X"
            closeBtn.addEventListener('click', function() {
                // Áp dụng hiệu ứng slideOut khi đóng banner
                banner.style.animation = 'slideOut 0.5s ease-out';

                // Sau khi animation kết thúc, ẩn banner
                setTimeout(function() {
                    banner.style.display = 'none'; // Ẩn hoàn toàn sau khi animation
                }, 500); // Thời gian chờ bằng với độ dài của animation
            });
        </script>
    @endsection
