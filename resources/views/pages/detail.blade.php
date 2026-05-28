@extends('layout.master')


@section('meta')
    {{-- SEO meta tags --}}

    <!-- SEO meta tags for Bing, Yahoo,... -->
    <meta name="keywords" content="{{ $blog->keyword ?? '' }}">
    <!-- SEO meta tags for Google -->
    <meta name="title" content="{{ $blog->title ?? '' }}" />
    <meta name="description" content="{{ $blog->description ?? '' }}">

    {{-- Share link url --}}
    <!-- Open Graph meta tags for Facebook, LinkedIn, Telegram, Twitter, etc. -->
    <meta property="og:title" content="{{ $blog->title ?? '' }}" />
    <meta property="og:description" content="{{ $blog->description ?? '' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image"
        content="{{ $blog->thumbnail ? url($blog->thumbnail) : asset(Storage::url('logo/placeholder.png')) }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="{{ $blog->description ?? '' }}" />
@endsection




@section('title')
    <title>{{ $blog->title }}</title>
@endsection


@section('link')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/detail.css') }}">
@endsection




@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="row">


                {{-- ---------------- img background --------------  --}}

                <div class="col-12  mt-3">



                    <h2 class="card-title card-title-h2 mb-3">{{ $blog->title }}</h2>
                    <p style="opacity: 0.7" class="card-title mb-3">{{ $blog->formatted_time }} - Lượt xem :
                        {{ $blog->formatted_views }}<sp>



                            <div class="p-6">
                                <img id="img-background" src="{{ $blog->banner ? $blog->banner : '' }}"
                                    class="card-img-top mt-2" alt="Hình ảnh bài viết">
                            </div>



                            <p><em class="italic-text">{{ $blog->description }}</em></p>

                            {{-- <hr> --}}
                            <p class="mt-4">

                                {!! $blog->content !!}

                            </p>

                </div>


            </div>




            <hr>
            <div class="col-12  mt-3">
                <h4 class="mb-3">Bài viết liên quan</h4>
                <div class="row">



                    @if ($related_blogs->isNotEmpty())
                        @foreach ($related_blogs as $item)
                            <div class="col-md-4 mb-4">

                                <div class="card">
                                    <a href="{{ route('detail', [$categories_blog->slug, $item->slug]) }}"
                                        style="text-decoration: none; color: black;">

                                        <div style="height: 200px">
                                            <img id="img-item" src="{{ $item->thumbnail ? $item->thumbnail : '' }}"
                                                class="card-img-top" alt="Hình ảnh bài viết">
                                        </div>

                                        <div class="card-body ">
                                            <h2 class="card-title">{{ $item->title }}</h2>
                                            <p class="card-text">
                                                {{ \Illuminate\Support\Str::words($blog->description, 40, '...') }}</p>
                                            <p style="opacity: 0.5">
                                                {{ $blog->formatted_time }}
                                                <span>-</span>
                                                Lượt xem : {{ $blog->formatted_views }}
                                            </p>
                                        </div>
                                    </a>

                                </div>


                            </div>
                        @endforeach
                    @else
                        <p class="text-center mt-3 ">Không có bài viết nào.</p>
                    @endif





                </div>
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
                                <li class="list-group-item"><a style="text-decoration: none"
                                        href="{{ route('category', $item->slug) }}">{{ $item->title }}</a></li>
                            @endforeach
                        @endif

                    </ul>
                </div>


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




                {{-- <div class="border-bottom border-success mt-5"></div> --}}
                {{-- slider  --}}
                {{-- <div class="card mb-4 mt-3 col-md-12">
                    <div class="card-header">Xu hướng</div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="#">Bài viết 1</a></li>
                        <li class="list-group-item"><a href="#">Bài viết 2</a></li>
                        <li class="list-group-item"><a href="#">Bài viết 3</a></li>
                    </ul>
                </div> --}}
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
