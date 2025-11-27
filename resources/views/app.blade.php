<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{app()->getLocale() == 'ar' ? 'rtl' :'ltr'}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow"/>

    @php
        $seo = \Modules\Base\Models\Seo::pluck('value', 'key');
        $settings = \Modules\Base\Models\Settings::pluck('value', 'key');
    @endphp
    <meta name="author" content="{{ $seo->get('website_name') }}">
    <meta name="theme-color" content="#cc3333"/>

    <title inertia>{{ $page['props']['meta']['title'] ?? $seo->get('website_name') }}</title>
    <meta name="description" content="{{ $page['props']['meta']['description'] ?? $seo->get('website_desc') }}">

    <link rel="canonical" href="{{ $page['props']['meta']['canonical'] ?? url()->current() }}">

    <meta property="og:title" content="{{ $page['props']['meta']['og']['title'] ?? $seo->get('website_name') }}">
    <meta property="og:description" content="{{ $page['props']['meta']['og']['description'] ?? $seo->get('website_desc') }}">
    <meta property="og:image" content="{{ $page['props']['meta']['og']['image'] ?? $settings->get('meta_img') }}">

    <meta name="twitter:title" content="{{ $page['props']['meta']['twitter']['title'] ?? $seo->get('website_name') }}">
    <meta name="twitter:description" content="{{ $page['props']['meta']['twitter']['description'] ?? $seo->get('website_desc') }}">
    <meta name="twitter:image" content="{{ $page['props']['meta']['twitter']['image'] ?? $settings->get('meta_img') }}">

    <link rel="alternate" hreflang="en" href="{{env('app_url')}}/en"/>
    <link rel="alternate" hreflang="ar" href="{{env('app_url')}}/ar"/>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon/favicon-96x96.png') }}" sizes="96x96"/>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon/favicon.svg') }}"/>
    <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.ico') }}"/>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-touch-icon.png') }}"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @routes
    @inertiaHead
    <link rel="stylesheet" href="{{asset('site/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/vendor/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/plugins/swiper.min.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/vendor/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/vendor/fontawesome-pro.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/vendor/spacing.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/vendor/custom-font.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/main.css')}}">
    @if(app()->getLocale() === "ar")
        <style>
            @font-face {
                font-family: 'NoorRegular';
                src: url('{{ asset("ar_font/NoorRegular.ttf") }}') format('truetype');
                font-weight: 400;
                font-style: normal;
            }

            @font-face {
                font-family: 'NoorLight';
                src: url('{{ asset("ar_font/NoorLight.ttf") }}') format('truetype');
                font-weight: 300; /* light */
                font-style: normal;
            }

            @font-face {
                font-family: 'NoorBold';
                src: url('{{ asset("ar_font/NoorBold.ttf") }}') format('truetype');
                font-weight: 700;
                font-style: normal;
            }


        </style>
        <link rel="stylesheet" href="{{asset('site/css/rtl.css')}}">
    @endif

    {!! $settings->get('header_scripts') !!}
</head>
<body>
@inertia

@php

    $branches =\Modules\Base\Models\Branch::all();
@endphp

<div id="whatsapp-btn" aria-label="Open chat" title="Chat with us">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="Open chat">
</div>

<div id="whatsapp-widget">
    <div class="header">
        <h5>{{__("Hi There")}} 👋</h5>
        <p>{{__("Click to start a conversation with the nearest of our branches")}}</p>
    </div>

    @foreach($branches as $branch)
        <div class="option" onclick="window.open('https://wa.me/{{$branch->phone}}','_blank')">
            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png">
            <div>
                <strong>{{$branch->name}}</strong>
            </div>
        </div>
    @endforeach


</div>


<script src="{{asset('site/js/vendor/jquery-3.6.0.min.js')}}"></script>

@php

    $appLogoUrl = asset('images/logo.png');
@endphp
<script>
    window.APP_LOGO = "{{$appLogoUrl}}";
</script>
<script src="{{asset('site/js/plugins/waypoints.min.js')}}"></script>
<script src="{{asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('site/js/plugins/meanmenu.min.js')}}"></script>
<script src="{{asset('site/js/plugins/swiper.min.js')}}"></script>
<script src="{{asset('site/js/plugins/wow.js')}}"></script>
<script src="{{asset('site/js/vendor/magnific-popup.min.js')}}"></script>
<script src="{{asset('site/js/vendor/type.js')}}"></script>
<script src="{{asset('site/js/plugins/counterup.js')}}"></script>
<script src="{{asset('site/js/plugins/nice-select.min.js')}}"></script>
<script src="{{asset('site/js/vendor/jquery-ui.min.js')}}"></script>
<script src="{{asset('site/js/plugins/parallax-scroll.js')}}"></script>
<script src="{{asset('site/js/plugins/jquery.countdown.min.js')}}"></script>
<script src="{{asset('site/js/plugins/isotope-docs.min.js')}}"></script>
<script src="{{asset('site/js/vendor/ajax-form.js')}}"></script>
<script src="{{asset('site/js/plugins/slick.min.js')}}"></script>
<script src="{{ asset('site/js/main.js') }}?v={{ filemtime(public_path('site/js/main.js')) }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "test",
      "url": "{{env('APP_URL')}}",
      "logo": "{{$appLogoUrl}}"
    }
</script>
<script>

    const btn = document.getElementById('whatsapp-btn');
    const widget = document.getElementById('whatsapp-widget');

    btn.onclick = () => {
        widget.style.display = widget.style.display === 'block' ? 'none' : 'block';
    };

    @if (session('success'))
    toastr.success('{{ session('success') }}');
    @elseif (session('error'))
    toastr.error('{{ session('error') }}');
    @elseif(session('status'))
    toastr.info('{{ session('status') }}');
    @endif
    @if ($errors->any())
    @foreach ($errors->all() as $error)
    toastr.error('{{ $error }}');
    @endforeach
    @endif
</script>
{!! $settings->get('body_scripts') !!}
</body>
</html>
