<?php
$og_title = '로그인';
$site_title = '로그인';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
session_start();
// echo('<pre>');print_r($_SESSION);echo('</pre>');
?>
<style>
    .recaptcha-wrap {
        position: relative;
        height: 76px;
        padding:1px 0 0 1px;
        background:#222;
    > div {
        position: absolute;
        bottom: 2px;
        right:2px;
        font-size:10px;
        color:#ccc;
    }
    }

    // Hides top border
       .recaptcha-wrap:after {
           content:'';
           display: block;
           background-color: #222;
           height: 2px;
           width: 100%;
           top: -1px;
           left: 0px;
           position: absolute;
       }

    // Hides left border
       .recaptcha-wrap:before {
           content:'';
           display: block;
           background-color: #222;
           height: 100%;
           width: 2px;
           top: 0;
           left: -1px;
           position: absolute;
           z-index: 1;
       }

    // Makes it responsive & hides cut-off elements
       #g-recaptcha {
           overflow: hidden;
           height: 76px;
           border-right: 60px solid #222222;
           border-top: 1px solid #222222;
           border-bottom: 1px solid #222;
           position: relative;
           box-sizing: border-box;
           max-width: 294px;
       }



</style>
<div id="container" class="container login intro">
    <div id="content">
        <div class="content-header">
			<div class="category blind">로그인</div>
            <h2 class="h2 ta-c">로그인</h2>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form">
                    <fieldset class="fieldset">
                        <input type="email" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" class="input-text medium" id="email" placeholder="이메일을 입력해주세요.">
                        <input type="password" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}" class="input-text medium" id="pass" placeholder="비밀번호를 입력해주세요.">
                        <input type="hidden" name="token" id="token" value="">
                        <div id="example3" style="display: none"></div>
                        <div class="btn-area ta-c" >
                            <button class="btn large dark btn_login full" type='button'>로그인</button>
                        </div>
                        <div class="text-wrap">
                            <div class="check-text">
                                <input type="checkbox" class="checkbox" name="saveEmail" id="saveEmail1"><label for="saveEmail1">이메일 저장</label>
                            </div>
                            <div class="aside-text">
                                <a href="/collab/member/find_pw" class="fc-grey fs-16">비밀번호 찾기</a>
                                <a href="/collab/member/join_step_1" class="fc-grey fs-16">회원가입</a>
                            </div>
                        </div>
                        <div class="sns-btn-wrap">
                            <a onclick="kakaoLogin();" href="javascript:void(0)" class="btn small kakao" ><i class="ico kakao"></i>카카오로 로그인</a>
                            <div id="naverIdLogin" >
                            <a id="naverIdLogin_loginButton" href="javascript:void(0)" class="btn small naver"><i class="ico naver"></i>네이버로 로그인</a>
                            </div>
<!--                            <div id="buttonDiv" lass="btn large google" style="margin-top: 0.625rem;"></div>-->
                            <a onclick="fnFbCustomLogin();" href="javascript:void(0)" class="btn small facebook" ><i class="ico facebook"></i>페이스북으로 로그인</a>
							<div class="googleCover" onclick="">
								<a id="GgCustomLogin" href="javascript:void(0)"  class="btn small google"></a>
							</div>
                            <script>
								$('.login.intro .sns-btn-wrap .googleCover').click(function(){
									// console.log($('#GgCustomLogin').contents().find('iframe').get(0).contentWindow);
									$('.login.intro .sns-btn-wrap .googleCover').adddClass('click-effect');
								});
							</script>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<div id="otpSms" class="overlay otp-sms-popup">
</div><!-- SMS 인증 팝업 -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
</script>
<!-- //구글 api 사용을 위한 스크립트 -->
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
<script>

    var link ="<?=$link?>";

    var login_cnt = 1;
    var verifyCallback = function(response) {
        $('#token').val(response);
    };

    var onloadCallback = function() {
        grecaptcha.render('example3', {
            'sitekey' : '6LcTP58jAAAAAMRUcj_tWfaFamvQ6AqlZf-J_Sop',
            'callback' : verifyCallback
        });
    }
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
    var timer;
    function timemer_start(){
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

    if(getCookie("email") != ""){
        $('#saveEmail1').prop('checked',true);
        $('#email').val(getCookie("email"));
    }
    $('#pass').keypress(function (e) {
        if (e.which == 13){
            $('.btn_login').click();  // 실행할 이벤트
        }
    });
    Kakao.init('3b810f98234772f6c8bbab02dca544a7'); //발급받은 키 중 javascript키를 사용해준다.
    //카카오로그인
    function kakaoLogin() {
        Kakao.Auth.login({
        success: function (response) {
            Kakao.API.request({
            url: '/v2/user/me',
            success: function (response) {
                ajax_login('K',response,Kakao.Auth.getAccessToken())
            },
            fail: function (error) {
                console.log(error)
            },
            })
        },
        fail: function (error) {
            console.log(error)
        },
        })
    }

    //페이스북로그인
    //기존 로그인 상태를 가져오기 위해 Facebook에 대한 호출
    function statusChangeCallback(res){
        statusChangeCallback(response);
    }

    function fnFbCustomLogin(){
        FB.login(function(response) {
            if (response.status === 'connected') {
                FB.api('/me', 'get', {fields: 'id,name,email'}, function(r) {
                    ajax_login('F',r,response.authResponse.accessToken);
                })
            }
        }, {scope: 'public_profile,email'});
    }

    window.fbAsyncInit = function() {
        FB.init({
            appId      : '426679952702017', // 내 앱 ID를 입력한다.
            cookie     : true,
            xfbml      : true,
            version    : 'v14.0'
        });
        FB.AppEvents.logPageView();
    };

    //네이버로그인
var naverLogin = new naver.LoginWithNaverId({
    clientId: "petmzSvUVo2XDTWEQ1om",
     callbackUrl: "<?=$site_https_link?>/collab/member/login",
     isPopup: false,
     /* callback 페이지가 분리되었을 경우에 callback 페이지에서는 callback처리를 해줄수 있도록 설정합니다. */
    });
    /* (3) 네아로 로그인 정보를 초기화하기 위하여 init을 호출 */
     naverLogin.init();

     /* (4) Callback의 처리. 정상적으로 Callback 처리가 완료될 경우 main page로 redirect(또는 Popup close) */
    window.addEventListener('load',function () {
        naverLogin.getLoginStatus(function (status) {
            if (status) {
                /* (5) 필수적으로 받아야하는 프로필 정보가 있다면 callback처리 시점에 체크 */
                // var uniqId = naverLogin.user.getId();
                ajax_login('N',{id:naverLogin.user.getId(),name:naverLogin.user.name,email:naverLogin.user.email},naverLogin.accessToken.accessToken);
            }
        });
    });

    function handleCredentialResponse(response) {
        const responsePayload = parseJwt(response.credential);
        ajax_login('G',{id:responsePayload.sub,name:responsePayload.name,email:responsePayload.email},response.credential);
    }

    function parseJwt (token) {
        var base64Url = token.split('.')[1];
        var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        var jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));

        return JSON.parse(jsonPayload);
    };

    window.onload = function () {

			google.accounts.id.initialize({
				client_id: "1082768211065-vbirego610sbk14k5b0a04tnnchmdkcu.apps.googleusercontent.com",
				// auto_select : "true",
				callback: handleCredentialResponse
			});

			/* 220823 수정 */
			google.accounts.id.renderButton(
				document.getElementById("GgCustomLogin"),
				{
					theme: "outline",
					size: "large",
					logo_alignment: "center",
					width: "400"
				}
				// customization attributes
			);
			/* // 220823 수정 */

			google.accounts.id.prompt(); // also display the One Tap dialog

	}

	/* 220823 수정 */
	// 구글 버튼 사이즈
	function googleBtnSize(){
		var windowInner = window.innerWidth;
		if(windowInner >= 769){
			google.accounts.id.renderButton(
         	document.getElementById("GgCustomLogin"),
            {
				theme: "outline",
				size: "large",
				logo_alignment: "center",
				width: "400"
			}
			// customization attributes
        	);
		}else{
			google.accounts.id.renderButton(
         	document.getElementById("GgCustomLogin"),
            {
				theme: "outline",
				size: "large",
				logo_alignment: "center",
				width: "344"
			}
			// customization attributes
        	);
		}

	}
	// // 구글 버튼 사이즈
	window.onresize = function(){
		// google 로그인 버튼 사이즈
		googleBtnSize();
	}
	/* // 220823 수정 */




    //구글 로그인
    //처음 실행하는 함수
    // function init() {
    //     gapi.load('auth2', function() {
    //         gapi.auth2.init();
    //         options = new gapi.auth2.SigninOptionsBuilder();
    //         options.setPrompt('select_account');
    //         // 추가는 Oauth 승인 권한 추가 후 띄어쓰기 기준으로 추가
    //         options.setScope('email profile openid https://www.googleapis.com/auth/user.birthday.read');
    //         // 인스턴스의 함수 호출 - element에 로그인 기능 추가
    //         // GgCustomLogin은 li태그안에 있는 ID, 위에 설정한 options와 아래 성공,실패시 실행하는 함수들
    //         gapi.auth2.getAuthInstance().attachClickHandler('GgCustomLogin', options, onSignIn, onSignInFailure);
    //     })
    // }
    //
    // function onSignIn(googleUser) {
    //     var access_token = googleUser.getAuthResponse().access_token
    //     $.ajax({
    //         // people api를 이용하여 프로필 및 생년월일에 대한 선택동의후 가져온다.
    //         url: 'https://people.googleapis.com/v1/people/me'
    //         // key에 자신의 API 키를 넣습니다.
    //         , data: {personFields:'birthdays', key:'AIzaSyA4qH9ftSuvs93m_Eq0T-leXlX-uqIH2I8', 'access_token': access_token}
    //         , method:'GET'
    //     })
    //     .done(function(e){
    //         //프로필을 가져온다.
    //         var profile = googleUser.getBasicProfile();
    //         // console.log(profile);
    //         ajax_login('G',{id:profile.US},access_token);
    //     })
    //     .fail(function(e){
    //         console.log(e);
    //     })
    // }
    // function onSignInFailure(t){
    //     console.log(t);
    // }


    function ajax_login(type,res,token){
        $.ajax({
            url : "/collab/member/proc/proc_snsLogin",
            dataType : "json",
            data : {
                type: type,
                response : res,
                token: token
            },
            success : function(result){
                if(result.type=="신규회원"){
                    location.href="./join_client?code="+result.data_code;
                }else if(result.type=="기존회원"){
                    if(link==''){
                        location.href="/";
                    }else{
                        location.href = decodeURI(link);
                    }
                }
            }
        })
    }

    $(document).on('click','.btn-close',function(){
        $('#otpSms').removeClass('active');
    })

    function get_otp(pseq){
        $.ajax({
            url: "/collab/member/proc/get_otp_pop",
            dataType: "html",
            type: "post",
            async : false ,
            data: {
                pseq: pseq,
            }, success: function (result) {
                $('#otpSms').html(result);
            }
        });
    }
    if($.cookie('login_cnt') >= 5 ) {
        $('#example3').show();
    }
    $('.btn_login').click(function(){
        email = $('#email').val();
        pass = $('#pass').val();
        var token = '';
        if($.cookie('login_cnt') >= 5 ) {
            token = $('#token').val();
            if(token=='' || token == null){
                alert('로봇인증을 해주세요.');
                return false;
            }
        }

        if($.cookie('login_cnt') > 0 ){
            login_cnt = $.cookie('login_cnt')*1 + 1 ;
        }
        $.cookie('login_cnt', login_cnt, {expires: 1});

        $.ajax({
            url : "/collab/member/proc/proc_login",
            dataType : "json",
            type : "post",
            async : false ,
            data : {
                email : email,
                pass : pass,
                token : token
            },success : function(result){
                if(!result.code){
                    grecaptcha.reset($('#example3'));
                    $('#token').val('');
                    if($.cookie('login_cnt') >= 5 ) {
                        $('#example3').show();
                    }
                    alert(result.msg);
                    return;
                }else{
                    $.removeCookie('login_cnt');
                    if(result.otp){
                        phone_duoble_check = false;
                        p_num = result.pseq;
                        get_otp(result.pseq);
                        $('#otpSms').addClass('active');

                    }else{
                    alert(result.nick+"님 환영합니다.");
                    if($('#saveEmail1').is(":checked")){
                        var date = new Date();
                        let $email = $('#email').val();
                        setCookie('email', $email,30*60*1000);
                    }else{
                        setCookie('email', '',30*60*1000);
                    }
                        if(link==''){
                            location.href="/";
                        }else{
                            location.href = decodeURI(link);
                        }
                    }
                }
            }
        })
    });

    $(document).on('click','#btn_verification_code',function(){
        if(phone_duoble_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }

        phone_duoble_check = true;
        phone = $('[name="to_phone"]').val();
        var regexp = /^[0-9]*$/
        // if( !regexp.test(phone) ) {
        //     alert("숫자만 입력하세요");
        //     return false;
        // }
        //
        // if(phone.length != 11){
        //     alert('핸드폰번호를 제대로 입력해주세요.');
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

    function otp_login(){
        phone_check_num = $('[name=phone_check_num]').val();
        $.ajax({
            url: "/collab/member/proc/proc_login_otp",
            dataType: "json",
            type: "post",
            async: false,
            data: {
                p_num: p_num
                ,phone : phone
                ,phone_check_num : phone_check_num
            }, success: function (result) {
                if(!result.code){
                    alert(result.msg);
                    return;
                }else{
                    alert(result.nick+"님 환영합니다.");
                    if($('#saveEmail1').is(":checked")){
                        var date = new Date();
                        let $email = $('#email').val();
                        setCookie('email', $email,30*60*1000);
                    }else{
                        setCookie('email', '',30*60*1000);
                    }
                    if(link==''){
                        location.href="/";
                    }else{
                        location.href = decodeURI(link);
                    }
                }
            }
        })
    }

    $(document).on('keypress','#inp_certify',function(e){
        if (e.which == 13){
            $('#btn_ph_certify').click();  // 실행할 이벤트
        }
    });

</script>
