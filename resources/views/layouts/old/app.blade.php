<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-XXX" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Tabler Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/dist/tabler-icons.min.css">

        <!-- Flag Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/6.6.6/css/flag-icon.min.css" integrity="sha512-XXX" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <style>
            #sidebar-wrapper {
                margin-top: 1px;
                width: 280px;
                background-color: white !important;
                position: fixed;
                height: 100%;
                float: left;
            }
            .menu {
                display: flex
            }
            
            .menu-inner {
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
                margin: 0;
                padding: 0;
                height: 100%;
                width: 100%;
            }
            
            .menu-inner-shadow {
                display: none;
                position: absolute;
                top: 3.4375rem;
                height: 3rem;
                width: 100%;
                pointer-events: none;
                z-index: 2
            }
            
            html:not(.layout-menu-fixed) .menu-inner-shadow {
                display: none !important
            }
            
            .menu-item {
                align-items: flex-start;
                justify-content: flex-start
            }
            
            .menu-item.menu-item-animating {
                transition: height .3s ease-in-out
            }
            
            .menu-item,
            .menu-header,
            .menu-divider,
            .menu-block {
                flex: 0 0 auto;
                flex-direction: column;
                margin: 0;
                padding: 0;
                list-style: none
            }
            
            .menu-header {
                opacity: 1;
                transition: opacity .3s ease-in-out
            }
            
            .menu-icon {
                flex-grow: 0;
                flex-shrink: 0;
                margin-right: .5rem;
                font-size: 1.375rem
            }
            
            .menu:not(.menu-no-animation) .menu-icon {
                transition: margin-right .3s ease
            }
            
            .menu:not(.menu-no-animation) [dir=rtl] .menu-icon {
                transition: margin-left .3s ease
            }
            
            .menu-link {
                position: relative;
                display: flex;
                align-items: center;
                flex: 0 1 auto;
                margin: 0;
                text-decoration: none;
                color: #6f6b7d;
                margin-left: 1.2rem;
                margin-top: 2rem;
                width: 100%;
            }
            
            .menu-item.active>.menu-link.menu-toggle {
                font-weight: 600
            }
            
            .menu-item.disabled .menu-link {
                cursor: not-allowed !important
            }
            
            .menu:not(.menu-no-animation) .menu-link {
                transition-duration: .3s;
                transition-property: color, background-color
            }
            
            .menu-link>:not(.menu-icon) {
                flex: 0 1 auto;
                opacity: 1
            }
            
            .menu:not(.menu-no-animation) .menu-link>:not(.menu-icon) {
                transition: opacity .3s ease-in-out
            }
            
            .menu-sub {
                display: none;
                flex-direction: column;
                margin: 0;
                padding: 0
            }
            
            .menu:not(.menu-no-animation) .menu-sub {
                transition: background-color .3s
            }
            
            .menu-item.open>.menu-sub {
                display: flex
            }
            
            .menu-toggle::after {
                content: "";
                position: absolute;
                top: 48%;
                display: block;
                width: .42em;
                height: .42em;
                border: 1.5px solid;
                border-bottom: 0;
                border-left: 0;
                transform: translateY(-50%) rotate(45deg)
            }

            .menu-item.active>.menu-link:not(.menu-toggle) {
                background: linear-gradient(72.47deg, #3D6796 25.16%, rgba(124, 142, 201, 0.7) 76.47%);
                box-shadow: 0px 2px 6px 0px rgba(109, 145, 192, 0.48);
                color: #fff !important;
            }

            .menu-inner .menu-item .menu-link {
                border-radius: .375rem;
            }

            .menu-item .menu-link, .menu-vertical .menu-block {
                padding: .561rem 1rem;
            }

            .menu-item .menu-link {
                font-size: .9375rem;
            }

            .menu-item.active > .menu-link:not(.menu-toggle) {
                z-index: 10; /* Menjamin elemen aktif muncul di atas */
            }

            a.menu-link {
                width: 237px;
                align-items: center;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            <!-- @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset -->

            <div class="bg-dark text-white" id="sidebar-wrapper" >
                @include('sidebar.sidebar')
            </div>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
