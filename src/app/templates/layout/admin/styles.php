<?php 
    $style_version = '1.0.1';
?>

<!-- Web Fonts  -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

<!-- Vendor CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/vendor/bootstrap/css/bootstrap.css?v=<?php echo $style_version; ?>" />

<link rel="stylesheet" href="/cdxmanage/assets/vendor/font-awesome/css/font-awesome.css?v=<?php echo $style_version; ?>" />
<link rel="stylesheet" href="/cdxmanage/assets/vendor/magnific-popup/magnific-popup.css?v=<?php echo $style_version; ?>" />
<link rel="stylesheet" href="/cdxmanage/assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css?v=<?php echo $style_version; ?>" />
<!-- <link rel="stylesheet" href="/cdxmanage/assets/vendor/bootstrap-editable/css/bootstrap-editable.css" /> -->


<!-- Specific Page Vendor CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/vendor/owl.carousel/assets/owl.carousel.css?v=<?php echo $style_version; ?>" />
<link rel="stylesheet" href="/cdxmanage/assets/vendor/owl.carousel/assets/owl.theme.default.css?v=<?php echo $style_version; ?>" />

<!-- Theme CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/stylesheets/theme.css?v=<?php echo $style_version; ?>" />

<!-- Skin CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/stylesheets/skins/default.css?v=<?php echo $style_version; ?>" />

<!-- Theme Custom CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/stylesheets/theme-custom.css?v=<?php echo $style_version; ?>">

<!-- Head Libs -->
<script src="/cdxmanage/assets/vendor/modernizr/modernizr.js?v=<?php echo $style_version; ?>"></script>
<script src="/lib/lib.js"></script>

<!-- Specific Page Vendor CSS -->
<link rel="stylesheet" href="/cdxmanage/assets/vendor/morris.js/morris.css?v=<?php echo $style_version; ?>" />
<link rel="stylesheet" href="/cdxmanage/assets/vendor/chartist/chartist.min.css?v=<?php echo $style_version; ?>" />

<!-- 에디터 -->
<!-- <link href="assets\vendor\summernote\summernote.css" rel="stylesheet"> -->

<!-- SELECT2 -->
<link rel="stylesheet" href="/cdxmanage/assets/vendor/select2/css/select2.min.css?v=<?php echo $style_version; ?>" />

<!-- Sortable -->
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css?v=<?php echo $style_version; ?>">

<style type="text/css">
    .table>thead>tr>th,
    .table>tbody>tr>th,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>tbody>tr>td,
    .table>tfoot>tr>td {
        padding: 5px;
    }

    body {
        font-size: 13px;
    }

    .onHonverImg {
        cursor: pointer;
    }

    /* LEFT GNB */
    .nav-active {
        line-height: 12px;
    }

    ul.nav-main li i {
        font-size: 1.4rem;
    }

    ul.nav-main li span {
        font-size: 1.2rem;
    }

    p.description {
        font-size: 12px;
        padding-top: 3px;
    }

</style>


<style>
    /* view 페이지 공통 스타일 */
    #view_form th {
        background: #eee;
    }

    #view_form .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    #view_form input[type=radio] {
        vertical-align: middle;
    }

    #view_form label {
        vertical-align: sub;
    }

    #view_form .fa-warning {
        color: #ff9900;
    }

    #view_form th {
        background: #eee;
    }

    #view_form .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    #view_form input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        padding: 2px;
        outline: none;
    }
    #view_form input[type="file"] {
        border-radius: 4px;
        padding: 5px 10px;
    }

    #view_form input[type=radio] {
        vertical-align: middle;
    }

    #view_form label {
        vertical-align: sub;
    }

    #view_form .fa-warning {
        color: #ff9900;
    }

    #view_form .img-wrap {
        height: 150px;
        width: 150px;
        display: inline-block;
        margin: 30px 0;
        padding: 14px;
    }

    #view_form .img-wrap img {
        height: 100%;
        width: 100%;
    }

    #view_form .img-wrap button {
        margin-top: 10px;
    }

</style>

<style>
    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 999999;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    .modal p {
        text-align: center
    }

    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 50%;
        /* Could be more or less, depending on screen size */
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

</style>
