<?php
$og_title = '회원가입';
$site_title = '회원가입';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>



<div id="container" class="container join intro">
    <div id="content">
        <div class="content-header">
			<div class="category blind">회원가입</div>
            <h2 class="h2 ta-c" onclick="location.href='/collab/member/join_step_2'">회원가입</h2>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <form class="form">
                    <fieldset class="fieldset">
                        <button class="btn large dark full" type="button" onclick="location.href='/collab/member/join_client'" style="margin-bottom: 20px">하이디플 회원 가입하기</button>
<!--                        <button class="btn large dark full" type="button" onclick="location.href='/collab/member/join_partner'">하이디플 COLLAB 파트너 가입하기</button>-->
                        <div class="text-join">SNS계정으로 하이디플 회원 가입을 해보세요.</div>
                        <div class="sns-btn-wrap">
                            <a onclick="kakaoLogin();" href="javascript:void(0)" class="btn small kakao"><i class="ico kakao"></i>카카오로 로그인</a>
                            <div id="naverIdLogin">
                            <a id="naverIdLogin_loginButton" href="javascript:void(0)" class="btn small naver"><i class="ico naver"></i>네이버로 로그인</a>
                            </div>
                            <a onclick="fnFbCustomLogin();" href="javascript:void(0)" class="btn small facebook"><i class="ico facebook"></i>페이스북으로 로그인</a>
							<div class="googleCover">
                            	<a id="GgCustomLogin" href="javascript:void(0)"  class="btn small google" style="text-align: -webkit-center;background:none;"><i class="ico 	google"></i>구글로 로그인</a>
							</div>
							<script>
								$('.join.intro .sns-btn-wrap .googleCover').click(function(){
									// console.log($('#GgCustomLogin').contents().find('iframe').get(0).contentWindow);
									$('.join.intro .sns-btn-wrap .googleCover').addClass('click-effect');
								});
							</script>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<!-- //구글 api 사용을 위한 스크립트 -->
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<script>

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
        google.accounts.id.renderButton( document.getElementById("GgCustomLogin"),{ 
				theme: "outline",
				size: "large",
				logo_alignment: "center",
				width: "400",
			}  // customization attributes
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
    //         , data: {personFields:'birthdays', key:'AIzaSyCPHqYKZRFXPCcdNkNh7pCxW6w-AEUeB7A', 'access_token': access_token}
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
     callbackUrl: "<?=$site_https_link?>/collab/member/join_step_1",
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
                    location.href="/";
                }
            }
        })
    }

    $('.btn_login').click(function(){
        email = $('#email').val();
        pass = $('#pass').val();
        $.ajax({
            url : "/collab/member/proc/proc_login",
            dataType : "json",
            type : "post",
            data : {
                email : email,
                pass : pass,
            },success : function(result){
                if(!result.code){
                    alert(result.msg);
                    return;
                }else{
                    alert(result.nick+"님 환영합니다.");

                }
            }
        })
    })
</script>