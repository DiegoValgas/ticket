<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        {{-- Meta --}}
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="user-name" content="{{ auth()->user()->name ?? '' }}">
        <meta name="avatar-url" content="{{ auth()->user()?->avatar_image_id ? route('app.avatar.show') : '' }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
        @yield('meta')

        {{-- Title --}}
        <title>@yield('title', 'Ticket')</title>

        @yield('app')
    </head>
    <body>
        <div id="app"></div>
    </body>
</html>
