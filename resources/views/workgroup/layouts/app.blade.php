<!DOCTYPE html>
<html lang="en">
@include('workgroup.layouts.header')

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('workgroup.layouts.sidebar')
        <!-- End Sidebar -->

        <div class="main-panel">
            @include('workgroup.layouts.topmenu')

            <div class="container">
                @yield('content')
            </div>

            @include('workgroup.layouts.footer')
        </div>

        <!-- End Custom template -->
    </div>
    @include('workgroup.layouts.js')

    @yield('customjs')
</body>

</html>
