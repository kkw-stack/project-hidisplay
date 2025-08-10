<?php
if (!empty(Utils::get_current_admin())) {
    Utils::page_move('/cdxmanage/main');
}
?><!doctype html>
<html class="fixed sidebar-left-collapsed">

<head>
    <!-- Basic -->
    <meta charset="UTF-8">

    <title>하이디플 | 관리자 모드</title>
    <meta name="keywords" content="" />
    <meta name="description" content="">
    <meta name="author" content="okler.net">
    
    <!-- Favicon -->
    <link rel="icon" href="/@resource/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" href="/@resource/favicon-192x192.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="/@resource/favicon-180x180.png" />
    <meta name="msapplication-TileImage" content="/@resource/favicon-270x270.png" />

    <!-- Font -->
    <link href="//fonts.googleapis.com/css?family=Noto+Sans" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css" />

    <script src="/cdxmanage/assets/vendor/jquery/jquery.js"></script>
    <script src="/cdxmanage/assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
    <script src="/@resource/js/vendors/jquery/jquery.cookie.js"></script>
    <script src="/cdxmanage/assets/js/jt.js"></script>
    <style>
        * { margin: 0 auto; padding: 0; font-family: "NotoKrR", sans-serif; font-size: 16px; } 
        button { cursor: pointer; } 
        .logo-container { padding: 20px; } 
        .title { padding: 40px 0; font-size: 2.2rem; font-weight: 100; color: #888888; } 
        section { width: 500px; height: 500px; text-align: center; margin-top: 4vw; display: table; } 
        .main { display: table-cell; vertical-align: middle; } 
        input { font-size: 0.8rem; border: none; width: 22vw; border-bottom: 1.2px solid #000; padding: 20px 10px; text-align: left; color: #000; } 
        input::placeholder { color: #b2b2b2 !important; } 
        .section4 { margin-top: 1vw; } 
        .section4_left { display: inline-block; text-align: center; width: 12vw; } 
        .section4_right { display: inline-block; } 
        .btn1 { font-size: 0.8rem; width: 5vw; height: 2.5vw; background-color: #fff; border: 1px solid #cfcccc; color: #000; text-align: center; } 
        .btn2 { font-size: 0.8rem; width: 5vw; height: 2.5vw; background-color: #fff; border: 1px solid #cfcccc; color: #000; text-align: center; } 
        i { margin-right: 0.2vw; } 
        .section6 { margin-top: 1.5vw; } 
        .btn3 { font-size: 1.2rem; width: 23vw; padding: 10px; background-color: #b263a2; border: none; color: #fff; text-align: center; } 
        .btn4 { font-size: 1rem; width: 10vw; padding: 2px; background-color: #b263a2; border: none; color: #fff; text-align: center; } 
        .btn5 { font-size: 1rem; width: 10vw; padding: 2px; background-color: #868686; border: none; color: #fff; text-align: center; } 
        p { margin-top: 1vw; font-size: 0.688rem; text-align: center; color: #000; } 

        @media (max-width: 1450px) {
            input { width: 32vw; }
            .btn1 { width: 7vw; height: 4vw; font-size: 0.8rem; }
            .btn2 { width: 7vw; height: 4vw; font-size: 0.8rem; }
            .section4_left { width: 18vw; }
            .btn3 { width: 34vw; }
            p { font-size: 0.788rem; }
        }

        @media (max-width: 1030px){
            .btn1 { font-size: 0.7rem; }
            .btn2 { font-size: 0.7rem; }
            .title { font-size: 2.2rem; }
        }

        @media (max-width: 930px) {
            section { margin-top: 10vw; } 
            .title { padding: 20px 0; font-size: 2rem; }
            .main > div { margin-top: 1.2vw; }
            .section4_left { width: 17vw; }
            .btn1 { width: 8vw; }
            .btn2 { width: 8vw; }
        }

        .recaptcha-wrap { padding-right: 10px; padding: 20px 10px 20px; text-align: center; } 
        .recaptcha-wrap span { font-size: 12px; color: #df1e36; text-align: center; } 
        .onHonverImg { cursor: pointer; }

        /* OTP POPUP */
        .jt-popup__overlay { position: fixed; top: 0; left: 0; bottom: 0; right: 0; padding:20px; background:rgba(0, 0, 0, .6); z-index: 10000; opacity: 0; visibility: hidden; transition: all .3s; }
        .jt-popup__overlay * { box-sizing: border-box; padding: 0; margin: 0; }
        .jt-popup__overlay.jt-popup--active { opacity: 1; visibility: visible; }
        .jt-popup__overlay input { width: auto; }

        .jt-popup__title { text-align: left; padding: 40px 55px 30px 40px; }
        .jt-popup__title b { display: block; font-size: 22px; line-height: 31px; letter-spacing: -.5px; }
        .jt-popup__container { position: absolute; top: 50%; left: 50%; background:#fff; transform: translate(-50%, -50%); width:calc(100% - 40px); max-width: 497px; overflow: auto; }
        .jt-popup__content-container { color: #666; }

        .jt-nicescroll { position:relative; padding: 0 20px 40px 40px; border: 0; background:#fff; overflow: hidden; }
        .jt-nicescroll__content { max-height: 366px; padding-right: 26px; position: relative; overflow: auto; }
        .jt-nicescroll__content::-webkit-scrollbar { width: 6px; height: 6px; background: transparent; }
        .jt-nicescroll__content::-webkit-scrollbar-track { background: #ddd; border-radius: 3px; }
        .jt-nicescroll__content::-webkit-scrollbar-thumb { background: #bbb; border-radius: 3px; }

        .jt-popup__close { position: absolute; right: 16px; top: 16px; }
        .jt-popup__close .jt-guide--icon { display:block; width: 24px; height: 24px; transition: transform .3s; margin-right: 0; }
        .jt-popup__close .jt-guide--icon svg { width: 100%; height: 100%; }
        .jt-popup__close .jt-guide--icon path { transition: stroke .3s; }
        .jt-popup__close:hover .jt-guide--icon { transform: rotate(90deg); }
        .jt-popup__close:hover .jt-guide--icon path { stroke: #111; }
        .jt-form__wrap { display: grid; gap: 41px; }
        .jt-form__data { position: relative; width: 100%; }
        .jt-form__data + .jt-form__data:before { content: ''; position: absolute; top: -20px; height: 1px; left: 0; width: 100%; background: #ddd; }
        .jt-form__field-wrap { position: relative; margin-top: 6px; font-size: 0; }
        .jt-form__label { font-size: 16px; line-height: 30px; font-weight: 700; letter-spacing: .2px; color: #111; }
        .jt-radiobox + .jt-radiobox { margin-top: 6px; }
        .jt-radiobox label { display: inline-block; padding: 0 0 0 32px; position: relative; color: #666; cursor: pointer; }
        .jt-radiobox input { position: absolute; opacity: 0; cursor: pointer; }
        .jt-radiobox label > span { font-size: 16px; line-height: 30px; letter-spacing: -.2px; }
        .jt-radiobox label > span:before { content: ''; display: block; height: 24px; width: 24px; position: absolute; top: 3px; left: 0; background: #fff; border: 2px solid #ddd; border-radius: 50%; box-sizing: border-box; }
        .jt-radiobox label > span:after { content: ''; display: none; position: absolute; width: 8px; height: 8px; left: 8px; top: 11px; background: #fff; border-radius: 50%; box-sizing: border-box; }
        .jt-radiobox input:checked + span:before { background: #b263a2; border-color: #b263a2; }
        .jt-radiobox input:checked + span:after { display: block; }
        .jt-radiobox label:hover > input:not(:checked) + span:before, .jt-radiobox input:not(:checked):focus + span:before { border-color: var(--color-base); }
        .jt-otp__selector { display: none; }
        .jt-otp__selector.jt-otp--active { display: block; }
        .jt-otp__field { display: none; }
        .jt-otp__field.jt-otp--active { display: block; }
        .jt-otp__loading { display: flex; position: absolute; width: calc(100% - 20px); height: 100%; left: 0; bottom: 0; background: #fff; align-items: center; justify-content: center; gap: 16px; visibility: hidden; opacity: 0; transition: opacity .3s, visibility .3s; }
        .jt-otp__loading.jt-otp--active { visibility: visible; opacity: 1; }
        .jt-otp__loading-circle { display: block; width: 16px; height: 16px; }
        .jt-otp__loading-circle:before { content: ''; display: block; width: 100%; height: 100%; background: #bbb; border-radius: 50%; transform: scale(0); }
        .jt-otp__loading-circle:nth-child(1):before { animation: otp-loading 1s infinite; }
        .jt-otp__loading-circle:nth-child(2):before { animation: otp-loading 1s .1s infinite; }
        .jt-otp__loading-circle:nth-child(3):before { animation: otp-loading 1s .2s infinite; }
        .jt-otp__code-wrap { display: flex; gap: 16px; align-items: center;; }
        .jt-otp__code-wrap time { color: #b263a2; margin: 0; font-size: 15px; line-height: 26px; letter-spacing: -.2px; }
        .jt-otp__code { display: flex; gap: 8px; }
        .jt-otp__code label { width: 54px; }
        .jt-otp__code input { font-size: 18px; font-weight: 700; color: #666; border: 2px solid #ddd; border-radius: 6px; width: 100%; height: 54px; text-align: center; padding-bottom: 2px; }
        .jt-otp__code input::-webkit-inner-spin-button { -webkit-appearance: none; appearance: none; }
        .jt-otp__code input:focus { color: #111; border-color: #111; }
        .jt-otp__desc { color: #666; font-size: 16px; line-height: 30px; letter-spacing: -.2px; margin-top: 30px; text-align: left; }
        .jt-otp__code--request { vertical-align: middle; color: #aaa; border: 0; background: none; position: relative; }
        .jt-otp__code--request > span { font-size: 16px; line-height: 30px; letter-spacing: -.2px; }
        .jt-otp__code--request > span:after { content: ''; display: block; width: 100%; height: 1px; position: absolute; left: 0; background: #aaa; bottom: 3px; background: #aaa; transform-origin: 0% 50%; transform: scale3d(1, 1, 1); transition: transform .3s; }
        .jt-otp__code--request:hover > span:after {transform-origin: 100% 50%;transform: scale3d(0, 1, 1);}

        @keyframes otp-loading {
            0% { transform: scale(0); }
            33% { transform: scale(0); }
            66% { transform: scale(1); }
            100% { transform: scale(0); }
        }
    </style>
</head>

<body>
    <!-- start: header -->
    <header class="header">
        <div class="logo-container"></div>
    </header>
    <!-- end: header -->

    <section>
        <form id="login_form" class="main">
            <div class="section1">
                <p class="title" style="text-align: center;">
                    <img src="/@resource/images/common/logo_hidipl.svg" alt="하이디플">
                </p>
            </div>
            <div class="section2" style="margin-top:0px;">
                <input type="id" name="id" placeholder="아이디를 입력해 주세요" />
            </div>
            <div class="section3">
                <input type="password" name="password" placeholder="비밀번호를 입력해 주세요" />
            </div>
            <div class="section6">
                <button class="btn3">로그인</button>
            </div>
            <p style="color:;">COPYRIGHT 2025 <br>하이디플 Co. All Rights Reserved.</p>
        </form>
        <div id="myModal" class="modal otp-sms-popup"></div>
    </section>

    <div class="jt-popup__overlay"></div>

    <script type="text/javascript">

        var sended = false;
        var phone  = '';
        var seq    = '';

        var otpTimePlay;
        var otpTimeout;

        var $form  = $('#login_form');
        var $popup = $('.jt-popup__overlay');

        $popup.on('change', '.jt-otp__selector input', function(){
            var $this = $(this);

            if( sended ) return;
            sended = true;

            seq   = $('[name="seq"]', $popup).val();
            phone = this.value;

            try {
                if( !seq ) {
                    throw Error('잘못된 접근입니다.');
                }

                if( !phone ) {
                    throw Error('수신번호를 선택해주세요.');
                }
            } catch( e ) {
                alert( e.message );
                return false;
            }

            send_otp();
        });

        $popup.on('input', '.jt-otp__code input', function( e ){
            var $this  = $(this);
            $this.val( e.target.value );

            var values = Array.from( $('.jt-otp__code input', $popup) ).map(function( input ){ return input.value || '#'; });
            var number = values.join('');

            $('[name=certify]', $popup).val( number );

            if( $this.val() && !!$this.closest('label').next().length ){
                $this.closest('label').next().find('input').focus();
            }

        });

        $popup.on('click', '.jt-otp__code--request', function(){

            if( sended ) return;
            sended = true;

            send_otp( true );
        });

        $popup.on('click', function( e ){
            if( ( this === e.target ) || ( e.target.closest('.jt-popup__close') ) ){
                $popup.removeClass('jt-popup--active');
                setTimeout(function(){
                    $popup.empty();
                }, 300);
            }
        });

        $form.on('submit', function(e){
            e.preventDefault();

            var data = new FormData(this);

            try {
                if (!data.get('id')) {
                    throw Error('아이디를 입력해주세요.');
                }

                JT.validator.password(data.get('password'), data.get('password'));
            } catch (e) {
                alert(e.message);
                return false;
            }

            JT.sender.post('/cdxmanage/login/proc/login', data, function (res) {
                /*
                if ( res.otp ) {
                    seq = res.mm_seq;
                    JT.sender.post('/cdxmanage/login/proc/otp_pop', { seq: res.mm_seq, }, function (res) {
                        if ( res.code ) {
                            $('.jt-popup__overlay').html(res.html).addClass('jt-popup--active');

                            $popup = $('.jt-popup__overlay');

                            var observer = new MutationObserver(function( mutations ){
                                mutations.forEach(function( mutation ){
                                    var value = mutation.target.value;
                                    var numbers = value.substring(0, 4).split('');

                                    Array.from( $('.jt-otp__code input', $popup) ).map(function( input, idx ){
                                        if( numbers[idx] !== '#' && numbers[idx] !== undefined ){
                                            input.value = numbers[idx];
                                        }
                                    });

                                    if( !numbers.includes('#') && numbers.length === 4 ){
                                        JT.sender.post(
                                            '/cdxmanage/login/proc/otp_check',
                                            {
                                                seq: seq,
                                                phone: phone,
                                                certify: numbers.join('')

                                            },
                                            function( res ) {
                                                if ( res.code ) {
                                                    location.href = '/cdxmanage/main';
                                                } else {
                                                    alert( res.msg );
                                                    $('[name=certify]', $popup).val('');
                                                    $('.jt-otp__code input', $popup).val('').eq(0).focus();
                                                }
                                            }
                                        );
                                    }
                                });
                            });

                            observer.observe( $('[name="certify"]', $popup)[0], { attributeOldValue: true } );

                            if( $('.jt-otp--active', $popup).hasClass('jt-otp__field') ){
                                phone = $('[name="phone"]', $popup).val();
                                send_otp();
                            } else {
                                document.activeElement.blur();
                            }

                        } else {
                            alert(res.msg);
                        }
                    });
                } else {
                    if ( res.code ) {
                        location.href = "/cdxmanage/main";
                    } else {
                        alert( res.msg );
                    }
                }
                */

                if ( res.code ) {
                    location.href = "/cdxmanage/main";
                } else {
                    alert( res.msg );
                }
            });

            return false;
        });

        function otp_timer(){
            clearInterval( otpTimePlay );
            clearTimeout( otpTimeout );

            var $timer = $('.jt-otp__timer', $popup);
            var time   = 180000;
            var min    = 3;
            var sec    = 60;

            $timer.text(`${ String( min ).padStart(2, 0) }:00`);

            otpTimePlay = setInterval(function(){
                time = ( time - 1000 );
                min  = ( time / ( 60 * 1000 ) );

                if( sec > 0 ){
                    sec = ( sec - 1 );
                    $timer.text(`${ String( Math.floor( min ) ).padStart(2, 0) }:${ String( sec ).padStart(2, 0) }`);
                }

                if( sec === 0 ){
                    sec = 60;
                    $timer.text(`${ String( Math.floor( min ) ).padStart(2, 0) }:00`);
                }
            }, 1000);

            otpTimeout = setTimeout(function(){
                clearInterval( otpTimePlay );
                $popup.removeClass('jt-popup--active');
                submit = false;
                setTimeout(function(){
                    $popup.empty();
                }, 300);
            }, 180000);
        }

        function send_otp( request ){
            $('.jt-otp__loading', $popup).addClass('jt-otp--active');
            $('.jt-otp__code input', $popup).prop('readonly', true);

            JT.sender.post(
                '/cdxmanage/login/proc/otp_send',
                {
                    seq: seq,
                    phone: phone
                },
                function( res ) {
                    if ( res.code ) {
                        if( request ){
                            alert('OTP 인증 코드를 재발송하였습니다.');
                        } else {
                            $('.jt-otp__selector', $popup).removeClass('jt-otp--active');
                            $('.jt-otp__field', $popup).addClass('jt-otp--active');
                        }
                        $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                        $('.jt-otp__code input', $popup).prop('readonly', false).eq(0).focus();;

                        otp_timer();
                        sended = false;
                    } else {
                        alert(res?.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요');
                        $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                        $('.jt-otp__selector', $popup).addClass('jt-otp--active');
                        $('.jt-otp__code input', $popup).prop('readonly', false);
                        sended = false;
                    }
                },
                function ( err ) {
                    // Error
                    alert( err.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요' );
                    $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                    $('.jt-otp__selector', $popup).addClass('jt-otp--active');
                    $('.jt-otp__code input', $popup).prop('readonly', false);
                    sended = false;
                }
            );
        }

    </script>
</body>

</html>
