<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8" />
    <title>Akibayetu.com - Microfinance System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Financial System for microfinance" name="description" />
    <meta content="Sayd" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/logo.jpg')}}">

    <!-- App css -->
    <link href="{{asset('/assets/css/config/default/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet" />
    <link href="{{asset('assets/css/config/default/app.min.css')}}" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <link href="{{asset('/assets/css/config/default/bootstrap-dark.min.css')}}" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled" />
    <link href="{{asset('/assets/css/config/default/app-dark.min.css')}}" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled" />
    <!--Toast --->
    <link rel="stylesheet" type="text/css"
          href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- icons -->
    <link href="{{asset('/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/assets/css/custom.css')}}" rel="stylesheet" type="text/css" />
    @livewireStyles
</head>

<!-- body start -->
<body class="loading" data-layout-mode="horizontal" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "scrollable", "topbar": {"color": "dark"}}'>
<!-- Begin page -->

<div id="wrapper">
    @include('includes.top_bar')
    <!-- ============================================================== -->
    <!-- Start Page Content here -->
    <!-- ============================================================== -->

    <div class="content-page">
        <div class="content">

            <!-- Start Content-->
            <div class="container-fluid">
               @yield('content')

            </div> <!-- container-fluid -->

        </div> <!-- content -->

        <!-- Footer Start -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <script>document.write(new Date().getFullYear())</script> &copy;Developed by <a href="https://zmotion.co.tz">ZMOTION</a>
                    </div>
                    <div class="col-md-6">
                        <div class="text-md-end footer-links d-none d-sm-block">
                            <a href="https://zmotion.co.tz/contact">Help & Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->

    </div>
    <!-- ============================================================== -->
    <!-- End Page content -->
    <!-- ============================================================== -->


</div>
<!-- END wrapper -->
@include('sweetalert::alert')
@livewireScripts

<!-- Vendor js -->
<script src="{{asset('/assets/js/vendor.min.js')}}"></script>

<!--Toast-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<!-- knob plugin -->
<script src="{{asset('/assets/libs/jquery-knob/jquery.knob.min.js')}}"></script>

@stack('custom_scripts')

<!-- App js-->
<script src="{{asset('/assets/js/app.min.js')}}"></script>

<!--Custom Script-->

<script>
    $('.money_input').keyup(function(event) {

        // skip for arrow keys
        if(event.which >= 37 && event.which <= 40) return;

        // format number
        $(this).val(function(index, value) {
            return value
                .replace(/\D/g, "")
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
                ;
        });
    });

    $(document).ready(function(){
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            var hash = $(e.target).attr('href');
            if (history.pushState) {
                history.pushState(null, null, hash);
            } else {
                location.hash = hash;
            }
        });

        var hash = window.location.hash;
        if (hash) {
            $('.nav-link[href="' + hash + '"]').tab('show');
        }
    });



</script>

<script>
    @if(Session::has('success'))
        toastr.options =
        {
            "closeButton" : true,
            "progressBar" : true
        }
    toastr.success("{{ session('success') }}");
    @endif

        @if(Session::has('error'))
        toastr.options =
        {
            "closeButton" : true,
            "progressBar" : true
        }
    toastr.error("{{ session('error') }}");
    @endif

        @if(Session::has('info'))
        toastr.options =
        {
            "closeButton" : true,
            "progressBar" : true
        }
    toastr.info("{{ session('info') }}");
    @endif

        @if(Session::has('warning'))
        toastr.options =
        {
            "closeButton" : true,
            "progressBar" : true
        }
    toastr.warning("{{ session('warning') }}");
    @endif
</script>

@yield('scripts')

<script>
     function printElement(elem) {
        Popup($(elem).html());
    }

    function Popup(data) {
        //        Print date
        var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth() + 1; //January is 0!
        var yyyy = today.getFullYear();
        var h = today.getHours();
        var m = today.getMinutes();
        var s = today.getSeconds();
        if (h < 10) {
            h = '0' + h;
        }
        if (h < 10) {
            m = '0' + m;
        }
        if (h < 10) {
            s = '0' + s;
        }
        var time = h + ':' + m + ':' + s;

        if (dd < 10) {
            dd = '0' + dd
        }

        if (mm < 10) {
            mm = '0' + mm
        }
        today = dd + '/' + mm + '/' + yyyy + ' Time ' + time;
        var mywindow = window.open('', 'Report Print', 'height=800,width=900');
        mywindow.document.write('<html><head><title>Report Printing</title>');
        mywindow.document.write('<link rel="stylesheet" href="{{ asset('/assets/css/config/default/bootstrap.min.css') }}"></link>');
        mywindow.document.write('<link rel="stylesheet" href="{{ asset('css/custom.css') }}"></link>');
        mywindow.document.write('<h1 align="center"><img src="{{ asset('assets/images/logo.jpg') }}" width="100"> </h1>');
        mywindow.document.write('<h1 align="center">TAQWA MICROFINANCE</h1>');
        mywindow.document.write('<style>.printable{font-family: "Courier New","Courier", Arial, sans-serif;} table {border-collapse: collapse;width: 100%;}td, th { border: 1px solid #dddddd;text-align: left;padding: 4px;}tr:nth-child(even) {background-color: #ffffff;}</style>');
        mywindow.document.write('</head><body style="background:white">');
        mywindow.document.write(data);
        mywindow.document.write('Printed on: ' + today);
        mywindow.document.write('<div style="position: fixed;bottom:0;width: 100%;">' +
            '<hr/>' +
            '<small> Developed by ZMOTION| TAQWA MICROFINANCE</small> ' +
            '</div>');
        mywindow.document.write('</body></html>');

        mywindow.document.close(); // necessary for IE >= 10
        mywindow.focus(); // necessary for IE >= 10

        mywindow.print();
        // mywindow.close();

        return true;
    }
</script>

</body>
</html>
