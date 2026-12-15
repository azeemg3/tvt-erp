<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>{{ config('app.name') }} | Dashboard</title>
	<link rel="icon" type="image/x-icon" href="{{ URL::asset('public/dist/img/favicon.ico') }}"/>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Font Awesome -->
	{{--<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>--}}
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/fontawesome-free/css/all.min.css') }}">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
	<!-- DataTables -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
	<!-- Tempusdominus Bbootstrap 4 -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
	<!-- iCheck -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
	<!-- JQVMap -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/jqvmap/jqvmap.min.css') }}">
	<!-- Theme style -->
	<link rel="stylesheet" href="{{ URL::asset('public/dist/css/adminlte.min.css') }}">
	<!-- overlayScrollbars -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
	<!-- Daterange picker -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/daterangepicker/daterangepicker.css') }}">
	<!-- summernote -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/summernote/summernote-bs4.css') }}">
	<!-- Google Font: Source Sans Pro -->
	<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
	<link rel="stylesheet" href="{{ URL::asset('public/dist/css/style.css') }}">
	<!-- Select2 -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/select2/css/select2.min.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('public/dist/css/toastr.min.css') }}">
	<!-- summernote -->
	<link rel="stylesheet" href="{{ URL::asset('public/plugins/summernote/summernote-bs4.css') }}">
	<!-- Dreams ERP theme skin (visual layer only; must stay last) -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="{{ URL::asset('public/dist/css/dreams-theme.css') }}?v=4">
</head>
<body class="hold-transition sidebar-mini layout-navbar-fixed layout-footer-fixed text-sm">
        {{--<div class="loader-bg">--}}
				{{--<div class="loader-bar">--}}
				{{--</div>--}}
		{{--</div>--}}
		@include('loader')
        <div class="wrapper">
           @include('layouts.navbar')
           @include('layouts.aside')
            @yield('content')
			@php
				$footerCompany = $company ?? \App\Models\Company::current();
			@endphp
			<footer class="main-footer">
				<strong>{!! $footerCompany->footerCopyrightHtml(true) !!}</strong>
				All rights reserved.
				<div class="float-right d-none d-sm-inline-block">
					<b>Version</b> {{ $footerCompany->app_version }}
				</div>
			</footer>
			<!-- Control Sidebar -->
			<aside class="control-sidebar control-sidebar-dark">
				<!-- Control sidebar content goes here -->
			</aside>
			<!-- /.control-sidebar -->
    </div>
	<!--wrapper-->
		<!-- jQuery -->
		<script src="{{ URL::asset('public/plugins/jquery/jquery.min.js') }}"></script>
		<!-- jQuery UI 1.11.4 -->
		<script src="{{ URL::asset('public/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
		<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
		<script>
            $.widget.bridge('uibutton', $.ui.button)
		</script>
		<!-- Select2 -->
		<script src="{{ URL::asset('public/plugins/select2/js/select2.full.min.js') }}"></script>
		<!-- Bootstrap 4 -->
		<script src="{{ URL::asset('public/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<!-- ChartJS -->
		<script src="{{ URL::asset('public/plugins/chart.js/Chart.min.js') }}"></script>
		<!-- Sparkline -->
		<script src="{{ URL::asset('public/plugins/sparklines/sparkline.js') }}"></script>
		<!-- JQVMap -->
		<script src="{{ URL::asset('public/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
		<script src="{{ URL::asset('public/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
		<!-- jQuery Knob Chart -->
		<script src="{{ URL::asset('public/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
		<!-- daterangepicker -->
		<script src="{{ URL::asset('public/plugins/moment/moment.min.js') }}"></script>
		<script src="{{ URL::asset('public/plugins/daterangepicker/daterangepicker.js') }}"></script>
		<!-- Tempusdominus Bootstrap 4 -->
		<script src="{{ URL::asset('public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
		<!-- Summernote -->
		<script src="{{ URL::asset('public/plugins/summernote/summernote-bs4.min.js') }}"></script>
		<!-- overlayScrollbars -->
		<script src="{{ URL::asset('public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
		<!-- AdminLTE App -->
		<script src="{{ URL::asset('public/dist/js/adminlte.js') }}"></script>
		<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
		<script src="{{ URL::asset('public/dist/js/pages/dashboard.js') }}"></script>
		<!-- AdminLTE for demo purposes -->
		<script src="{{ URL::asset('public/dist/js/demo.js') }}"></script>
		<script src="{{ URL::asset('public/js/inc.func.js') }}"></script>
		<script src="{{ URL::asset('public/dist/js/toastr.min.js') }}"></script>
		<script src="{{ URL::asset('public/plugins/summernote/summernote-bs4.min.js') }}"></script>
		@include('js_functions.inc_func')
<script>
	function lead_alert() {
        {{--$.ajax({--}}
            {{--url:"{{ url('lms/lead_alerts') }}",--}}
            {{--headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},--}}
            {{--dataType:"JSON",--}}
            {{--success:function (data) {--}}
                {{--if(data>0) {--}}
                    {{--toastr.info('You have Pending Leads please take over for client coordination')--}}
                {{--}--}}

            {{--}--}}
        {{--})--}}
    }
    // $(document).ready(function () {
    //     setInterval(lead_alert,100000);
    // })
</script>
<script src="//js.pusher.com/3.1/pusher.min.js"></script>
<script type="text/javascript">
	var pusher = new Pusher('5b61c38692b9d9d203fb', {
		encrypted: true,
		"cluster":'ap2'
	});
	// Subscribe to the channel we specified in our Laravel Event
	var channel = pusher.subscribe('notification-send');
	// Bind a function to a Event (the full Laravel class)
	channel.bind('App\\Events\\NotificationEvent', function(data) {
		toastr.success(data.message);
	});
	// Enable pusher logging - don't include this in production
	//Pusher.logToConsole = true;
	//count notification in menu
    setInterval(function () {
        count_menu_noti();
    },10000);
	function count_menu_noti() {
		$.ajax({
			url:"{{ url('menu_notification') }}",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type:"GET",
            dataType:"JSON",
			success:function (data) {
			    if(data.countUmrahGroups>0) {
                    $("#umrah_count").html('<span data-toggle="tooltip" title="New Groups" class="badge bg-warning">' + data.countUmrahGroups + '</span>');
                    $("#hub-badge-umrah").removeClass('d-none').text(data.countUmrahGroups);
                }
                if(data.countUmrahGroups>0) {
                    $("#group_count").html('<span data-toggle="tooltip" title="New Groups" class="badge bg-warning">' + data.countUmrahGroups + '</span>');
                }
                if(data.total_agents>0){
                    $("#total_agent_noti").html('<span data-toggle="tooltip" title="New Groups" class="badge bg-warning">' + data.total_agents + '</span>');
                    $("#hub-badge-agent").removeClass('d-none').text(data.total_agents);
                    if(data.countUmrahTrips>0){
                        $("#countUmrahTrips").html('<span data-toggle="tooltip" title="New Groups" class="badge bg-warning">' + data.countUmrahTrips + '</span>');
					}
					if(data.countAgentWallet>0){
                        $("#countAgentWallet").html('<span data-toggle="tooltip" title="New Groups" class="badge bg-warning">' + data.countAgentWallet + '</span>');
					}
				}

            }
		})
    }
    //update seen menu which is seen
	function seen_menu(tbl_name) {
        $.ajax({
            url:"{{ url('seen_notification') }}/"+tbl_name,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"GET",
            dataType:"JSON",
            success:function (data) {

            }
        })
    }
</script>
<script>
	// Theme: add a close (x) button to modal headers that have none.
	// It clicks the modal's existing Close button, so any onclick logic still runs.
	$(document).on('show.bs.modal', '.modal', function (e) {
		if (e.target !== this) {
			return;
		}
		var $modal = $(this);
		var $header = $modal.find('.modal-header').first();
		if (!$header.length || $header.find('.close, [data-dismiss="modal"]').length) {
			return;
		}
		$('<button type="button" class="close dt-modal-close" aria-label="Close"><span aria-hidden="true">&times;</span></button>')
			.appendTo($header)
			.on('click', function () {
				var $dismiss = $modal.find('.modal-footer [data-dismiss="modal"]').first();
				if ($dismiss.length) {
					$dismiss.trigger('click');
				} else {
					$modal.modal('hide');
				}
			});
	});
</script>
@stack('scripts')
</body>
</html>