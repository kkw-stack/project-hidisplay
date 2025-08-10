<?php
    header("Content-Type: text/html; charset=UTF-8");
    include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
    session_start();
    if (!empty($_SESSION['admin_info'])) {
        page_move('/cdxmanage/main.php');
        exit;
    }
?>
<!doctype html>
<html class="fixed sidebar-left-collapsed">
    <head>
        <!-- Basic -->
        <meta charset="UTF-8">

        <title>we_display | 관리자 모드</title>
        <meta name="keywords" content="" />
        <meta name="description" content="">
        <meta name="author" content="okler.net">
        <link rel="shortcut icon" href="/@resource/favi.png" type="image/x-icon" />
        <!-- 파비콘 -->
        <!--
        <link rel="icon" href="assets/images/icon.png" type="image/x-icon" />
        -->

        <!-- 폰트 -->
        <link href='http://fonts.googleapis.com/css?family=Noto+Sans' rel='stylesheet' type='text/css'>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css" />

        <script src="assets/vendor/jquery/jquery.js"></script>
        <script src="assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
        <script src="/@resource/js/jquery.cookie.js"></script>
        <style>
            * {
                margin: 0 auto;
                padding: 0;
                font-family: 'NotoKrR', sans-serif;
                font-size: 16px;
            }
            button {
                cursor: pointer;
            }
            .logo-container {
                padding: 20px;
            }
            .title {
                padding: 40px 0;
                font-size: 2.2rem;
                font-weight: 100;
                color: #888888;
            }
            section {
                width: 500px;
                height: 500px;
                text-align: center;
                margin-top: 4vw;
                display:table;
            }
            .main {
                display:table-cell;
                vertical-align:middle;
            }
            input {
                font-size: 0.8rem;
                border: none;
                width: 22vw;
                border-bottom: 1.2px solid #000;
                padding: 20px 10px;
                text-align: left;
                color: #000;

            }
            input::placeholder {
                color: #b2b2b2 !important;
            }
            .section4 {
                margin-top: 1vw;
            }
            .section4_left {
                display: inline-block;
                text-align: center;
                width: 12vw;
            }
            .section4_right {
                display: inline-block;
            }
            .btn1 {
                font-size: 0.8rem;
                width: 5vw;
                height: 2.5vw;
                background-color: #fff;
                border: 1px solid #cfcccc;
                color: #000;
                text-align: center;
            }
            .btn2 {
                font-size: 0.8rem;
                width: 5vw;
                height: 2.5vw;
                background-color: #fff;
                border: 1px solid #cfcccc;
                color: #000;
                text-align: center;

            }
            i {
                margin-right: 0.2vw;
            }
            .section6 {
                margin-top: 1.5vw;
            }
            .btn3 {
                font-size: 1.2rem;
                width: 23vw;
                padding: 10px;
                background-color: #c40452;
                border: none;
                color: #fff;
                text-align: center;
            }
            .btn4 {
                font-size: 1rem;
                width: 10vw;
                padding: 2px;
                background-color: #c40452;
                border: none;
                color: #fff;
                text-align: center;
            }
            .btn5 {
                font-size: 1rem;
                width: 10vw;
                padding: 2px;
                background-color: #868686;
                border: none;
                color: #fff;
                text-align: center;
            }
            p {
                margin-top: 1vw;
                font-size: 0.688rem;
                text-align: center;
                color: #000;
            }
            @media (max-width: 1450px) {
                input {
                    width: 32vw;
                }
                .btn1{
                    width: 7vw;
                    height: 4vw;
                    font-size: 0.8rem;
                }
                .btn2{
                    width: 7vw;
                    height: 4vw;
                    font-size: 0.8rem;
                }
                .section4_left {
                    width: 18vw;
                }
                .btn3 {
                    width: 34vw;
                }
                p {
                    font-size: 0.788rem;
                }
            }
            @media (max-width: 1030px) {
                .btn1 {
                    font-size: 0.7rem;
                }
                .btn2 {
                    font-size: 0.7rem;
                }
                .title {
                    font-size: 2.2rem;
                }
            }
            @media (max-width: 930px) {
                section{
                    margin-top: 10vw;
                }
                .title {
                    padding: 20px 0;
                    font-size: 2rem;
                }
                .main > div {
                    margin-top: 1.2vw;
                }
                .section4_left {
                    width: 17vw;
                }
                .btn1 {
                    width: 8vw;
                }
                .btn2 {
                    width: 8vw;
                }
            }
            .recaptcha-wrap {
                padding-right: 10px;
                padding: 20px 10px 20px;
                text-align: center;
            }
            .recaptcha-wrap span {
                font-size: 12px; color: #df1e36;text-align:center;
            }
            .onHonverImg {
                cursor:pointer;
            }
            /* The Modal (background) */
            .modal {
                display: none; /* Hidden by default */
                position: fixed; /* Stay in place */
                z-index: 999999; /* Sit on top */
                left: 0;
                top: 0;
                width: 100%; /* Full width */
                height: 100%; /* Full height */
                overflow: auto; /* Enable scroll if needed */
                background-color: rgb(0,0,0); /* Fallback color */
                background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
            }

            .modal p{text-align: center}
            /* Modal Content/Box */
            .modal-content {
                background-color: #fefefe;
                margin: 15% auto; /* 15% from the top and centered */
                padding: 20px;
                border: 1px solid #888;
                width: 50%; /* Could be more or less, depending on screen size */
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

            /* 220727 추가 */
            .popup {display: -webkit-box; display: -ms-flexbox; display: flex; -webkit-box-orient: vertical; -webkit-box-direction: normal; -ms-flex-direction: column; flex-direction: column; position: relative; width: 80%; max-width: 28.625rem; max-height: 580px; margin: 15% auto 0; background-color: #fff; }
            .popup-header {display: block; width: 100%; padding: 1.75rem; border-bottom: 2px solid #111; box-sizing: border-box; -webkit-box-sizing: border-box; }
            .popup-header .h3 {font-size: 1rem; } .btn-close {position: absolute; top: 1.625rem; right: 1.75rem; width: 1.5rem; height: 1.5rem; background-color: #fff; border: 0 none; }
            .ico.close {display: inline-block; width: 1.5rem; height: 1.5rem; background: url('https://wedisplay.solutions/@resource/images/common/ico_close.svg') 0 0 no-repeat; }
            .popup-body {width: 100%; overflow-y: auto; padding: 1.75rem; box-sizing: border-box; -webkit-box-sizing: border-box; }
            .otp-certify {-webkit-box-orient: vertical; -webkit-box-direction: normal; -ms-flex-direction: column; flex-direction: column; }
            .otp-certify .field-wrap {display: -webkit-box; display: -ms-flexbox; display: flex; -webkit-box-align: center; -ms-flex-align: center; align-items: center; -webkit-box-orient: vertical; -webkit-box-direction: normal; -ms-flex-direction: column; flex-direction: column; float: none; width: 100%; padding-right: 0; }
            .field {display: -ms-flexbox; display: -webkit-flex; display: flex; -webkit-flex-direction: column; -ms-flex-direction: column; flex-direction: column; -webkit-justify-content: flex-start; -ms-flex-pack: start; justify-content: flex-start; -webkit-align-content: flex-start; -ms-flex-line-pack: start; align-content: flex-start; -webkit-align-items: flex-start; -ms-flex-align: flex-start; align-items: flex-start; }
            .otp-certify .field {width: 100%; padding-top: 0; box-sizing: border-box; -webkit-box-sizing: border-box; }
            .otp-sms-popup .field {min-height: 3.125rem; padding-top: 0; }
            .otp-sms-popup .field + .field {margin-top: 1.25rem; }
            .field > .label {display: block; margin: 0; font-weight: 700; font-size: 1rem; line-height: 1.5; color: #111; }
            .field > .insert {position: relative; width: 100%; margin-top: 1.25rem; box-sizing: border-box; -webkit-box-sizing: border-box; }
            .input-wrap.with-btn {position: relative; width: 100%; padding-right: 10.625rem; -webkit-box-sizing: border-box; box-sizing: border-box; }
            .otp-sms-popup .input-wrap.with-btn {padding-right: 8.625rem; }
            .otp-sms-popup .input-wrap.with-btn input{width: 100%;box-sizing: border-box;}
            .select {position: relative; vertical-align: middle; border: 1px solid #e5e5e5; background: #fff url('https://wedisplay.solutions/@resource/images/@uio/select-arr.svg') no-repeat calc(100% - 1.25rem) 50%; background-size: 0.75rem 0.438rem; width: 10rem; color: #111; appearance: none; -webkit-appearance: none; }
            .select.medium {height: 3.438rem; padding: 0 1.25rem; font-size: 1rem; }
            .select.light {background-color: transparent; }
            .field > .insert .select {width: 100%; font-size: 1rem; }
            .input-wrap.with-btn .btn {position: absolute; top: 0; right: 0; z-index: 1; width: 10.3125rem; }
            .btn.medium {height: 3.438rem; line-height: calc(3.438rem - 2px); font-size: 0.875rem; padding: 0 0.75rem; }
            .btn.large {min-width: 14.375rem; height: 3.75rem; line-height: calc(3.75rem - 2px); font-size: 1.25rem; padding: 0 0.75rem; }
            .btn.dark {background-color: #000; color: #fff; }
            .input-wrap.with-btn .btn {position: absolute; top: 0; right: 0; z-index: 1; width: 10.3125rem; }
            .otp-sms-popup .input-wrap.with-btn .btn {width: 8.375rem; }
            .input-wrap::after {content: ''; display: block; clear: both; height: 0; visibility: hidden; }
            .btn-area.full .btn {width: 100%; }
            .fieldset{border: 0 none;}
            .otp-certify .certify-offer {display: -webkit-box; display: -ms-flexbox; display: flex; -webkit-box-align: center; -ms-flex-align: center; align-items: center; position: absolute; top: 50%; right: 10.625rem; padding: 0 1.25rem; transform: translateY(-50%); }
            .otp-sms-popup .otp-certify .certify-offer {right: 8.625rem; }
            .otp-sms-popup .otp-certify .certify-offer .time{color: #c40452 !important;}
            .btn-area.full{width: 100%;}
        </style>
    </head>
    <body >
        <!-- start: header -->
        <header class="header">
            <div class="logo-container">

            </div>
        </header>
        <!-- end: header -->

        <section>
            <div class="main">
                <div class="section1">
                    <p class="title" style="text-align: center;">
                        <img src="/@resource/images/common/logo_hidipl.svg" alt="하이디플">
                    </p>
                </div>
                <div class="section2" style="margin-top:0px;">
                    <input type="id" name="id" id="inputId" placeholder="아이디를 입력해 주세요">
                </div>
                <div class="section3">
                    <input type="password" name="password" id="inputPwd" placeholder="비밀번호를 입력해 주세요">
                </div>
                <div class="section6">
                    <button class="btn3" id="btn_login" onclick="func_login()">로그인</button>
                </div>
                <p style="color:;">COPYRIGHT 2022 <br>All Rights wedisplay reserved.</p>
            </div>
            <div id="myModal" class="modal otp-sms-popup"></div>
        </section>
    </body>

    <script type="text/javascript">
        var modal = document.getElementById('myModal');

        function onSubmit(token){
            $('#validChk').val('Y');
        }

        $(document).on('click','.close,.btn_close',function () {
            modal.style.display = "none";
        })

        var phone = '';
        var phone_duoble_check = false;
        var phone_time_check =  false;
        var p_num = '';

        var end = '';
        var _second2 = '';
        var _second = '';
        var _minute = '';
        var _hour = '';
        var _day = '';
        var mm_seq = '';
        var timer;
        function timemer_start() {
            let today = new Date();
            year = today.getFullYear(); // 년도
            month = today.getMonth() + 1;  // 월
            date = today.getDate();  // 날짜
            hour = today.getHours(); // 시간
            minute = today.getMinutes() + 3;  // 분
            second = today.getSeconds();  // 초
            dt = year + '/'+month + '/' + date +'/ '+ hour +':'+ minute +':'+ second;

            end = new Date(dt);
            _second2 = 100;
            _second = 1000;
            _minute = _second * 60;
            _hour = _minute * 60;
            _day = _hour * 24;

            showRemaining();
            timer = setInterval(showRemaining, 70);
            // 카운트 다운 end
        }

        function showRemaining() {
            var now = new Date();
            var distance = end - now;
            if (distance < 0) {
                phone_time_check = true;
                clearInterval(timer);
                return;
            }
            var hours = Math.floor((distance % _day) / _hour);
            var minutes = Math.floor((distance % _hour) / _minute);
            var seconds = Math.floor((distance % _minute) / _second);
            var seconds2 = Math.floor((distance % _second) / _second2);
            $('.time').html(numberPad(minutes,2)+' : '+numberPad(seconds,2));
        }

        // 숫자 0~9 앞에 0 붙여주기
        function numberPad(n, width) {
            n = n + '';
            return n.length >= width ? n : new Array(width - n.length + 1).join('0') + n;
        }

        function phone_reset(){
            if(!phone_time_check){
                alert('3분이 다지나면 연장이 가능합니다.');
                return false;
            }
            alert('인증시간이 연장되었습니다.');
            phone_time_check = false;
            timemer_start();
        }


        $(document).on('click','#btn_ph_certify',function(){
            number = $('#inp_certify').val();
            if(number==''){
                alert('인증번호를 입력해주세요.');
                return false;
            }
            if(phone_time_check){
                alert('인증시간이 만료되었습니다.');
                return false;
            }
            $.ajax({
                url : "/collab/quotation_request/proc/phone_check",
                data : {phone:phone,number:number},
                type : 'post',
                dataType : 'json',
                async : false ,
                success : function (data){
                    alert(data.msg);
                    if(data.code){
                        otp_login();
                    }
                }
            })
        })

        $(document).on('click','#btn_verification_code',function(){
            if(phone_duoble_check){
                alert('인증번호를 이미 받으셨습니다.');
                return false;
            }

            phone_duoble_check = true;
            phone = $.trim($('[name="to_phone"]').val());
            var regexp = /^[0-9]*$/
            // if( !regexp.test(phone) ) {
            //     alert("숫자만 입력하세요");
            //     phone_duoble_check= false;
            //     return false;
            // }
            //
            // if(phone.length != 11){
            //     alert('핸드폰번호를 제대로 입력해주세요.');
            //     phone_duoble_check= false;
            //     return false;
            // }

            $.ajax({
                url : "/sms/curl_send",
                data : {phone:phone},
                type : 'post',
                dataType : 'json',
                success : function (data){
                    if(data.result_code < 1){
                        alert('sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해주세요');
                    }else{
                        alert('인증번호를 전송했습니다.');
                        timemer_start();
                        // $('#certification_area').show();
                    }
                }
            })
        });

        const func_login = (function() {
            var chk = $('#validChk').val();
            var inputId = $.trim($('#inputId').val());
            var inputPwd = $.trim($('#inputPwd').val());
            var inputCaptcha = $.trim($('#inputCaptcha').val());
            if(inputId==""){
                alert("아이디를 입력해주세요");
                return;
            }
            if(inputPwd==""){
                alert("비밀번호를 입력해주세요");
                return;
            }

            $.ajax({
                url : "/cdxmanage/proc/adminLogin",
                data : {
                    id : inputId,
                    pwd : inputPwd,
                    captcha : inputCaptcha
                },
                dataType : "json",
                method : 'POST',
                success : function(result){
                    if(result.otp){
                        phone_duoble_check = false;
                        mm_seq = result.mm_seq;
                        get_otp(result.mm_seq);
                        modal.style.display = "block";
                    }else {
                        alert(result.msg);
                        if (result.code == 'TRUE') {
                            location.href = "/cdxmanage/main.php";
                        }else{

                        }
                    }
                }
            })
        });

        function otp_login(){
            $.ajax({
                url: "/cdxmanage/proc/adminLogin_otp",
                dataType: "json",
                type: "post",
                async: false,
                data: {
                    mm_seq: mm_seq
                    ,phone : phone
                }, success: function (result) {
                    alert(result.msg);
                    if (result.code == 'TRUE') {
                        location.href = "/cdxmanage/main.php";
                    }
                }
            })
        }

        function get_otp(pseq){
            $.ajax({
                url: "/cdxmanage/pop/get_otp_pop",
                dataType: "html",
                type: "post",
                async : false ,
                data: {
                    mm_seq: mm_seq,
                }, success: function (result) {
                    $('#myModal').html(result);
                }
            });
        }

        $(document).on('keypress','#inp_certify',function (e) {
            if (e.which == 13){
                $('#btn_ph_certify').trigger('click');
            }
        });

        $('#inputPwd').keypress(function(e){
            if(e.keyCode==13){
                func_login();
            }
        })
    </script>
</html>
