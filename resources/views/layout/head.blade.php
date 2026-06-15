<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta
    content="Premium Multipurpose Admin & Dashboard Template"
    name="description"
/>
<meta content="Themesbrand" name="author" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>@yield("title")</title>

<!-- App favicon -->
<link rel="shortcut icon" href="{{ asset("assets/images/favicon.ico") }}" />

<!-- jsvectormap css -->
<link
    href="{{ asset("assets/libs/jsvectormap/css/jsvectormap.min.css") }}"
    rel="stylesheet"
    type="text/css"
/>

<!--Swiper slider css-->
<link
    href="{{ asset("assets/libs/swiper/swiper-bundle.min.css") }}"
    rel="stylesheet"
    type="text/css"
/>

<!-- Layout config Js -->
<script src="{{ asset("assets/js/layout.js") }}"></script>
<!-- Bootstrap Css -->
<link
    href="{{ asset("assets/css/bootstrap.min.css") }}"
    rel="stylesheet"
    type="text/css"
/>
<!-- Icons Css -->
<link
    href="{{ asset("assets/css/icons.css") }}"
    rel="stylesheet"
    type="text/css"
/>
<!-- App Css-->
<link
    href="{{ asset("assets/css/app.min.css") }}"
    rel="stylesheet"
    type="text/css"
/>
<!-- custom Css-->
<link
    href="{{ asset("assets/css/custom.min.css") }}"
    rel="stylesheet"
    type="text/css"
/>
<style>
    .message-bubble {
        position: fixed;
        bottom: 50px;
        right: 25px;
        z-index: 1040;
        transition: opacity 0.2s ease;
    }

    .message-bubble .btn {
        width: 56px;
        height: 56px;
    }

    #message-offcanvas {
        z-index: 1060 !important;
    }
</style>

@stack("css")
