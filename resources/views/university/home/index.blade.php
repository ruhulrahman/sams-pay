<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset("vue-libs/sams-pay-university/dist/wc.css") }}" crossorigin="anonymous">
    
    <title>University of Central Lancashire | SAMS Pay</title>

  </head>
  <body class="horizontal-layout horizontal-menu  navbar-floating footer-static  " data-open="hover" data-menu="horizontal-menu">

    <sams-pay-university base_url="{{ url('/') }}"></sams-pay-university>

    <script src="{{ asset("vue-libs/sams-pay-university/dist/wc.umd.min.js") }}"></script>
  </body>
</html>
