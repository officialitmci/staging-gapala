<!DOCTYPE html>
<html
    lang="en"
    data-layout="vertical"
    data-topbar="light"
    data-sidebar="dark"
    data-sidebar-size="lg"
    data-sidebar-image="none"
    data-preloader="disable"
    data-theme="default"
    data-theme-colors="default"
>
    <head>
        @include("layout.head")
        @livewireStyles
    </head>
    <body>
        <div id="layout-wrapper">
            @include("layout.header")
            @include("layout.removeNotification")
            @include("layout.sidebar")

            <div class="main-content">
                @yield("main")
                @include("layout.footer")
            </div>
        </div>

        {{-- @include('layout.back-to-top') --}}
        {{-- @include('layout.preloader') --}}
        @include("layout.buble")
        @include("layout.theme")
        @include("layout.scripts")
        @livewireScripts
    </body>
</html>
