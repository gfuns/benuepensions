<!DOCTYPE html>
<html lang="en">
@include('entrystaff.layouts.header')

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('entrystaff.layouts.sidebar')
        <!-- End Sidebar -->

        <div class="main-panel">
            @include('entrystaff.layouts.topmenu')

            <div class="container">
                @yield('content')
            </div>

            @include('entrystaff.layouts.footer')
        </div>

        <!-- End Custom template -->
    </div>
    @include('entrystaff.layouts.js')

    @yield('customjs')
</body>

</html>
