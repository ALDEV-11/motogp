<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <!-- Required meta tags -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MotoGP™ - Tiket</title>
    <meta name="description" content="MotoGP™ - Platform penjualan tiket event, konser, dan festival terbaik. Temukan event seru dan beli tiket online dengan mudah.">
    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="MotoGP™ - Tiket">
    <meta property="og:description" content="MotoGP™ - Tiket">
    {{-- <meta property="og:image" content="{{ asset('dist-landing/images/og-image.jpg') }}"> --}}
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="MotoGP - Tiket">
    <meta name="twitter:description" content="MotoGP - Tiket">
    {{-- <meta name="twitter:image" content="{{ asset('dist-landing/images/og-image.jpg') }}"> --}}

    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('dist-landing/css/bootstrap.min.css') }}">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="{{ asset ('dist-landing/css/fontawesome-all.min.css')}}">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="{{ asset ('dist-landing/css/swiper.min.css') }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset ('dist-landing/style.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="header-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-10 col-lg-4">
                        <h1 class="site-branding flex">
                            <a href="#">MotoGP</a>
                        </h1>
                    </div>

                    <div class="col-2 col-lg-8">
                        <nav class="site-navigation">
                            <div class="hamburger-menu d-lg-none">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div><!-- .hamburger-menu -->

                            <ul>
                                <li><a href="#home">Home</a></li>
                                <li><a href="#event">Event</a></li>
                                <li><a href="#contact">Contact</a></li>
                            </ul><!-- flex -->
                        </nav><!-- .site-navigation -->
                    </div><!-- .col-12 -->
                </div><!-- .row -->
            </div><!-- container-fluid -->
        </div><!-- header-bar -->
    </header><!-- .site-header -->

    <div class="hero-content" id="home" @if(isset($activeHero) && $activeHero->image) style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('storage/' . $activeHero->image) }}'); background-size: cover; background-position: center; background-attachment: fixed;" @endif>
        <div class="container">
            <div class="row">
                <div class="col-12 offset-lg-2 col-lg-10">
                    <div class="entry-header">
                        <h2>{{ $activeHero->title ?? 'The wait is over!' }}</h2>

                        <div class="entry-meta-date">
                            @if(isset($activeHero->subtitle) && $activeHero->subtitle)
                                {{ $activeHero->subtitle }}
                            @elseif(isset($events[0]) && $events[0]->tanggal)
                                {{ $events[0]->tanggal->format('d F Y') }}
                            @else
                                -
                            @endif
                        </div><!-- .entry-meta-date -->
                    </div><!-- .entry-header -->

                    <div class="countdown flex flex-wrap justify-content-between" data-date="@if(isset($events[0]) && $events[0]->tanggal){{ $events[0]->tanggal->format('Y/m/d') }}@else{{ date('Y/m/d', strtotime('+30 days')) }}@endif">
                        <div class="countdown-holder">
                            <div class="dday">0</div>
                            <label>Days</label>
                        </div><!-- .countdown-holder -->

                        <div class="countdown-holder">
                            <div class="dhour">0</div>
                            <label>Hours</label>
                        </div><!-- .countdown-holder -->

                        <div class="countdown-holder">
                            <div class="dmin">0</div>
                            <label>Minutes</label>
                        </div><!-- .countdown-holder -->

                        <div class="countdown-holder">
                            <div class="dsec">0</div>
                            <label>Seconds</label>
                        </div><!-- .countdown-holder -->
                    </div><!-- .countdown -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    var countdown = document.querySelector('.countdown');
    if (!countdown) return;
    var dateStr = countdown.getAttribute('data-date');
    var targetDate = new Date(dateStr.replace(/-/g, '/'));
    function updateCountdown() {
        var now = new Date();
        var diff = targetDate - now;
        if (diff < 0) diff = 0;
        var days = Math.floor(diff / (1000 * 60 * 60 * 24));
        var hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
        var mins = Math.floor((diff / (1000 * 60)) % 60);
        var secs = Math.floor((diff / 1000) % 60);
        countdown.querySelector('.dday').textContent = days;
        countdown.querySelector('.dhour').textContent = hours;
        countdown.querySelector('.dmin').textContent = mins;
        countdown.querySelector('.dsec').textContent = secs;
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
});
</script>
                </div><!-- .col-12 -->
            </div><!-- row -->

            <div class="row">
                <div class="col-12 ">
                    <div class="entry-footer">
                        <a href="{{ route('auth.login') }}" class="btn">Buy Tickets</a>
                        <a href="{{ route('auth.login') }}" class="btn current">See Lineup</a>
                    </div>
                </div>
            </div>
        </div><!-- .container -->
    </div><!-- .hero-content -->

    <div class="content-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="lineup-artists-headline">
                        <div class="entry-title">
                            <p>THERE CAN BE ONLY ONE</p>
                            <h2>The Title contender</h2>
                        </div><!-- entry-title -->

                        <div class="lineup-artists">
                            <div class="lineup-artists-wrap flex flex-wrap">
                                <figure class="featured-image">
                                    <a href="#"> <img src="{{ asset ('dist-landing/images/marc-2.jpg') }}" alt=""> </a>
                                </figure><!-- featured-image -->

                                <div class="lineup-artists-description">
                                    <div class="lineup-artists-description-container">
                                        <div class="entry-title">
                                            Marc Marquez 
                                        </div><!-- entry-title -->

                                        <div class="entry-content">
                                            <p>Juara dunia MotoGP 9 kali yang dikenal dengan gaya balap agresif dan kemampuan luar biasa dalam mengendalikan motor di batas limit.</p>
                                        </div><!-- entry-content -->

                                        <div class="box-link">
                                            <a href=""><img src="{{ asset ('dist-landing/images/box.jpg') }}" alt=""></a>
                                        </div><!-- box-link -->
                                    </div><!-- lineup-artists-description-container -->
                                </div><!-- lineup-artists-description -->
                            </div><!-- lineup-artists-wrap -->

                            <div class="lineup-artists-wrap flex flex-wrap">
                                <div class="lineup-artists-description">
                                    <figure class="featured-image d-md-none">
                                        <a href="#"> <img src="{{ asset ('dist-landing/images/alex.jpeg') }}" alt=""> </a>
                                    </figure><!-- featured-image -->

                                    <div class="lineup-artists-description-container">
                                        <div class="entry-title">
                                            Alex Marquez
                                        </div><!-- entry-title -->

                                        <div class="entry-content">
                                            <p>Dua kali juara dunia (Moto3 & Moto2) yang kini tampil kompetitif di kelas utama dengan gaya balap yang teknis dan konsisten.</p>
                                        </div><!-- entry-content -->

                                        <div class="box-link">
                                            <a href="#"><img src="{{ asset ('dist-landing/images/box.jpg') }}" alt=""></a>
                                        </div><!-- box-link -->
                                    </div><!-- lineup-artists-description-container -->
                                </div><!-- lineup-artists-description -->

                                <figure class="featured-image d-none d-md-block">
                                    <a href="#"> <img src="{{ asset ('dist-landing/images/alex.jpeg') }}" alt=""> </a>
                                </figure><!-- featured-image -->
                            </div><!-- lineup-artists-wrap -->
                                    <br>
                            <div class="lineup-artists-wrap flex flex-wrap">
                                <figure class="featured-image">
                                    <a href="#"> <img src="{{ asset ('dist-landing/images/Marco.jpg') }}" alt=""> </a>
                                </figure><!-- featured-image -->

                                <div class="lineup-artists-description">
                                    <div class="lineup-artists-description-container">
                                        <div class="entry-title">
                                            Marco Bezzechi
                                        </div><!-- entry-title -->

                                        <div class="entry-content">
                                            <p>Bintang muda Italia dari VR46 Academy yang dikenal dengan semangat pantang menyerah dan performa impresif di lintasan balap.</p>
                                        </div><!-- entry-content -->

                                        <div class="box-link">
                                            <a href="#"> <img src="{{ asset ('dist-landing/images/box.jpg') }}" alt=""></a>
                                        </div><!-- box-link -->
                                    </div><!-- lineup-artists-description-container -->
                                </div><!-- lineup-artists-description -->
                            </div><!-- lineup-artists-wrap -->
                        </div><!-- lineup-artists -->
                    </div><!-- lineup-artists-headline -->
                </div><!-- col-12 -->
            </div><!-- row -->

            <!-- row -->
        </div><!-- container -->

        <div class="homepage-next-events">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="entry-title">
                            <p>JUST THE BEST</p>
                            <h2>Our Next Race</h2>
                        </div><!-- entry-title -->
                    </div><!-- col-12 -->
                </div><!-- row -->
            </div><!-- container -->

            <div class="next-event-slider-wrap">
                <div class="swiper-container next-event-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/brazil.jpg') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>Ayrton Senna GP</h3>
                                        <p>Sao Paulo, Brazil</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->

                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/austin.jpg') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>COTA GP</h3>
                                        <p>Austin, Texas</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->

                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/jerez.jpg') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>Gran Premio de Jerez</h3>
                                        <p>Jerez, Spanyol</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->

                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/lemans.png') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>Grand Prix de France</h3>
                                        <p>Le Mans, Prancis</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->

                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/catalunya.jpg') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>Gran Premi de Catalunya</h3>
                                        <p>Barcelona, Spanyol</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->

                        <div class="swiper-slide">
                            <div class="next-event-content">
                                <figure class="featured-image">
                                    <img src="{{ asset ('dist-landing/images/ITA.jpg') }}" alt="">

                                    <a href="#" class="entry-content flex flex-column justify-content-center align-items-center">
                                        <h3>Gran Premio d'Italia</h3>
                                        <p>Mugello, Italia</p>
                                    </a>
                                </figure><!-- featured-image -->
                            </div><!-- next-event-content -->
                        </div><!-- swiper-slide" -->
                    </div><!-- .swiper-wrapper -->
                </div><!-- .swiper-container -->

                <div class="swiper-button-next">
                    <img src="{{ asset ('dist-landing/images/button.png') }}" alt="">
                </div><!-- .slider-button -->
            </div><!-- .next-event-slider-wrap -->
        </div><!-- homepage-next-events -->
        <div class="home-page-last-news" id="event">
            <div class="container">
                <div class="header">
                    <div class="entry-title">
                        <p>JUST THE BEST</p>
                        <h2>Event Terbaru</h2>
                    </div>
                </div>
                <div class="home-page-last-news-wrap">
                    <div class="row">
                        @foreach($events as $event)
                        <div class="col-12 col-md-6 d-flex align-items-stretch">
                            <div class="event-card-custom" style="background:#fff; border-radius:16px; box-shadow:0 2px 16px rgba(0,0,0,0.06); overflow:hidden; width:100%; min-height:420px; display:flex; flex-direction:column;">
                                <figure class="featured-image" style="margin:0; height:220px; overflow:hidden;">
                                    <a href="#">
                                        <img src="{{ $event->gambar ? asset('storage/' . $event->gambar) : asset('dist-landing/images/news-image-1.jpg') }}" alt="{{ $event->nama_event }}" style="width:100%; height:220px; object-fit:cover; object-position:center; display:block;">
                                    </a>
                                </figure>
                                <div class="box-link-date" style="position:relative; top:-30px; left:16px;">
                                    <a href="#" style="background:#1de9b6; color:#fff; padding:6px 18px; border-radius:4px; font-weight:600; font-size:1rem; box-shadow:0 2px 8px rgba(0,0,0,0.08); display:inline-block;">{{ $event->tanggal ? $event->tanggal->format('d.m.y') : '-' }}</a>
                                </div>
                                <div class="content-wrapper" style="flex:1; display:flex; flex-direction:column; justify-content:flex-end; padding:24px 20px 20px 20px;">
                                    <div class="entry-content">
                                        <div class="entry-header">
                                            <h2 style="font-size:1.4rem; font-weight:700; margin-bottom:8px;"><a href="#" style="color:#222; text-decoration:none;">{{ $event->nama_event }}</a></h2>
                                        </div>
                                        <div class="entry-meta" style="font-size:1rem; color:#222; margin-bottom:6px;">
                                            <span class="author-name"><a href="#" style="color:#888; text-decoration:none; font-weight:500;">{{ $event->venue->nama_venue ?? '' }}</a></span>
                                        </div>
                                        <div class="entry-description" style="font-size:1rem; color:#888;">
                                            <p style="margin-bottom:0;">{{ Str::limit(strip_tags($event->deskripsi), 120) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('partials.footer')
    <!-- site-footer -->

    <script type='text/javascript' src="{{asset ('dist-landing/js/jquery.js') }}"></script>
    <script type='text/javascript' src='{{ asset('dist-landing/js/masonry.pkgd.min.js') }}'></script>
    <script type='text/javascript' src='{{asset ('dist-landing/js/jquery.collapsible.min.js')}}'></script>
    <script type='text/javascript' src='{{ asset ('dist-landing/js/swiper.min.js') }}'></script>
    <script type='text/javascript' src='{{ asset('dist-landing/js/jquery.countdown.min.js') }}'></script>
    <script type='text/javascript' src='{{ asset('dist-landing/js/circle-progress.min.js') }}'></script>
    <script type='text/javascript' src='{{ asset('dist-landing/js/jquery.countTo.min.js') }}'></script>
    <script type='text/javascript' src='{{ asset('dist-landing/js/custom.js') }}'></script>
</body>
</html>
