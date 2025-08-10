<?
	header("Content-Type: text/html; charset=UTF-8");
	include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
	include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/auth_check.php';
?>


<!doctype html>
<!-- 221011 수정 -->
<!-- <html class="fixed sidebar-left-collapsed"> -->
<html class="fixed">
<!-- // 221011 수정 -->	

	<head>

		<!-- Basic -->
		<meta charset="UTF-8">
		<link rel="shortcut icon" type="image/x-icon" href="/@resource/favi.png" />
		<title>we_display | CMS</title>
		<meta name="keywords" content="" />
		<meta name="description" content="">
		<meta name="author" content="">
		<script src="https://kit.fontawesome.com/900457b11f.js" crossorigin="anonymous"></script>

		<!-- 파비콘 -->
		<!--
		<link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon" />
		<link rel="icon" href="assets/images/icon.png" type="image/x-icon" />
		-->

		<!-- Mobile Metas -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

		<!-- Web Fonts  -->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.css" />

		<link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.css" />
		<link rel="stylesheet" href="assets/vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
        

		<!-- Specific Page Vendor CSS -->
		<link rel="stylesheet" href="assets/vendor/owl.carousel/assets/owl.carousel.css" />
		<link rel="stylesheet" href="assets/vendor/owl.carousel/assets/owl.theme.default.css" />

		<!-- Theme CSS -->
		<link rel="stylesheet" href="assets/stylesheets/theme.css" />

		<!-- Skin CSS -->
		<link rel="stylesheet" href="assets/stylesheets/skins/default.css?t=202107131920" />

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="assets/stylesheets/theme-custom.css">

		<!-- Head Libs -->
		<script src="assets/vendor/modernizr/modernizr.js"></script>
        <script src="/lib/lib.js"></script>
		
				<!-- Specific Page Vendor CSS -->
		<link rel="stylesheet" href="assets/vendor/morris.js/morris.css" />
		<link rel="stylesheet" href="assets/vendor/chartist/chartist.min.css" />
		
		
		

		<!-- 에디터 -->
		<!-- <link href="assets\vendor\summernote\summernote.css" rel="stylesheet">
		<script src="assets\vendor\summernote\summernote.js"></script> -->
		<script src="assets/vendor/jquery/jquery.js"></script>
		
		<script type="text/javascript" src="./ckeditorfolder/ckeditor/ckeditor.js"> </script>
		<script src="/cdxmanage/js/view-image.js"></script>
		
		


		<!-- Sortable -->
		 <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
		<style type="text/css">
			.table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td{padding:5px;}
			body{font-size:13px;}
		</style>	




	</head>
	<body>
	<script>
		// Maintain Scroll Position
		if (typeof localStorage !== 'undefined') {
			if (localStorage.getItem('sidebar-left-position') !== null) {
				var initialPosition = localStorage.getItem('sidebar-left-position'),
					sidebarLeft = document.querySelector('#sidebar-left .nano-content');
				
				sidebarLeft.scrollTop = initialPosition;
			}
		}
	</script>

