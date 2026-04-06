
{{-- @include('qrtheme.qrmenu.layouts.header') --}}

@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.header')

{{-- @include('qrtheme.qrmenu.layouts.loadinPage') --}}
@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.loadinPage')

@yield('content')

    
    {{-- @include('qrtheme.qrmenu.layouts.footer')
    @include('qrtheme.qrmenu.layouts.cart') --}}
    @include('qrtheme.' . request()->tenant->qr_theme . '.layouts.footer')
    @include('qrtheme.' . request()->tenant->qr_theme . '.layouts.cart')
    {{-- @include('qrtheme.' . request()->tenant->qr_theme . '.layouts.notification') --}}
    {{-- @include('qrtheme.' . request()->tenant->qr_theme . '.layouts.firebase') --}}
@stack('scripts')