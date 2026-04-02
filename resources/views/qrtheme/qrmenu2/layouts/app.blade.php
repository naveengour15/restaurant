
@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.header')

@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.loadinPage')

@yield('content')

@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.footer')

@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.cart')

@include('qrtheme.' . request()->tenant->qr_theme . '.layouts.notification')

@stack('scripts')