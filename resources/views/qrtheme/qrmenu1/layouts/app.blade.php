
{{-- @include('qrtheme.qrmenu.layouts.header') --}}

@extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.header')

{{-- @include('qrtheme.qrmenu.layouts.loadinPage') --}}
@extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.loadinPage')

@yield('content')

    
    {{-- @include('qrtheme.qrmenu.layouts.footer')
    @include('qrtheme.qrmenu.layouts.cart') --}}
    @extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.footer')
    @extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.cart')
@stack('scripts')