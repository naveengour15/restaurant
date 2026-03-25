
@include('qrtheme.qrmenu.layouts.header')

@yield('content')

    
    @include('qrtheme.qrmenu.layouts.footer')
    @include('qrtheme.qrmenu.layouts.cart')
@stack('scripts')