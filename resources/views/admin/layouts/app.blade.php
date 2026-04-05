<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Chaloonline | Restaurant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
	<meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('adminAssests/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/bootstrap.min.css?ver=3.2.3') }}">
    <script src="{{ asset('adminAssests/js/theme-script.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/lucide/lucide.css?ver=3.2.3') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/simplebar/simplebar.min.css?ver=3.2.3') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/select2/css/select2.min.css?ver=3.2.3') }}">
	<link rel="stylesheet" href="{{ asset('adminAssests/plugins/daterangepicker/daterangepicker.css?ver=3.2.3') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/style.css?ver=3.2.3') }}">
</head>

<body class="nk-body bg-lighter npc-default has-sidebar ">
    <div class="nk-app-root main-wrapper">
        <!-- main @s -->
        <div class="nk-main ">
            <!-- sidebar @s -->
            @include('admin.layouts.sidebar')
            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- main header @s -->
                @include('admin.layouts.header')
                <!-- main header @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                            @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                <div class="nk-footer">
                    <div class="container-fluid">
                        <div class="nk-footer-wrap">
                            <div class="nk-footer-copyright"> &copy; 2025 FSR.  by <a href="" target="_blank">FSR</a>
                            </div>
                          
                        </div>
                    </div>
                </div>
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->

    <!-- Global Delete Modal -->
    <div class="modal fade" id="delete_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-4">
                        <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                            <img src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash"
                                class="img-fluid w-auto h-auto">
                        </span>
                    </div>
                    <h4 class="mb-1">Delete Confirmation</h4>
                    <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                    <form method="post" action="">
                        @csrf
                        <div class="d-flex justify-content-center gap-2">
                            <a href="javascript:void(0);" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                            <button type="submit" class="btn btn-danger w-100">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Global Delete Modal -->

  @php
    $Kitchens = hasPermission('Kitchens') ? 1 : 0;
  @endphp
    
    {{-- <script src="{{ asset('adminassets/js/bundle.js?ver=3.2.3') }}"></script>
    <script src="{{ asset('adminassets/js/scripts.js?ver=3.2.3') }}"></script>
    <script src="{{ asset('adminassets/js/libs/editors/tinymce.js?ver=3.2.3') }}"></script> --}}


    <script src="{{ asset('adminAssests/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('adminAssests/js/bootstrap.bundle.min.js') }}"></script>    
	<script src="{{ asset('adminAssests/plugins/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('adminAssests/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
	<script src="{{ asset('adminAssests/plugins/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('adminAssests/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('adminAssests/js/moment.min.js') }}"></script>
    <script src="{{ asset('adminAssests/plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('adminAssests/plugins/apexchart/apexcharts.min.js') }}"></script>
    <script src="{{ asset('adminAssests/plugins/apexchart/chart-data.js') }}"></script>
    <script src="{{ asset('adminAssests/js/script.js') }}"></script>
    <script src="{{ asset('adminAssests/js/loader.min.js') }}"></script>
    <script src="{{ asset('adminAssests/js/custom.js') }}"></script>

<script>
// Scroll position preservation for sidebar navigation
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOMContentLoaded: Setting up sidebar scroll preservation');
    const sidebarScroll = document.querySelector('.sidebar-scroll');
    if (sidebarScroll) {
        // Store scroll position before navigation
        document.querySelectorAll('.sidebar-scroll a[href]').forEach(link => {
            link.addEventListener('click', function() {
                const scrollPos = sidebarScroll.scrollTop;
                sessionStorage.setItem('sidebarScrollPosition', scrollPos);
                console.log('Stored sidebar scroll position:', scrollPos);
            });
        });
    }
});

// Restore scroll position after page load
window.addEventListener('load', function() {
    console.log('Window load: Attempting to restore sidebar scroll position');
    const sidebarScroll = document.querySelector('.sidebar-scroll');
    const savedScrollPosition = sessionStorage.getItem('sidebarScrollPosition');
    console.log('Retrieved sidebar scroll position:', savedScrollPosition);
    if (sidebarScroll && savedScrollPosition) {
        // Small delay to ensure content is fully loaded
        setTimeout(function() {
            sidebarScroll.scrollTop = parseInt(savedScrollPosition);
            sessionStorage.removeItem('sidebarScrollPosition');
            console.log('Restored sidebar scroll position to:', savedScrollPosition);
        }, 100);
    } else {
        console.log('No sidebar element or saved scroll position found');
    }
});
</script>

    @stack('scripts')
</body>

</html>
