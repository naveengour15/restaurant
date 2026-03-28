
@include('qrtheme.qrmenu.layouts.header')
@include('qrtheme.qrmenu.layouts.loadinPage')

@yield('content')

    
    @include('qrtheme.qrmenu.layouts.footer')
    @include('qrtheme.qrmenu.layouts.cart')
@stack('scripts')