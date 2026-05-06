<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CRUD Project</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link type="text/css" href="/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link type="text/css" href="/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
<link type="text/css" href="/css/theme.css" rel="stylesheet">
<link type="text/css" href="/images/icons/css/font-awesome.css" rel="stylesheet">
</head>
<body>
    @include('header')
   <div class="wrapper">
            <div class="container">
                <div class="row">
                    <div class="span3">
                        @yield('content101')
                        @include('sidebar')
                        <!--/.sidebar-->
                    </div>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                            @yield('content')
                        </div>
                        <!--/.content-->
                    </div>
                    <!--/.span9-->
                </div>
            </div>
            <!--/.container-->
        </div>

    

    @include('footer')

<script src="/scripts/jquery-1.9.1.min.js"></script>
<script src="/scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="/bootstrap/js/bootstrap.min.js"></script>
<script src="/scripts/flot/jquery.flot.js"></script>
<script src="/scripts/flot/jquery.flot.resize.js"></script>
<script src="/scripts/datatables/jquery.dataTables.js"></script>
<script src="/scripts/common.js"></script>
</body>
</html>