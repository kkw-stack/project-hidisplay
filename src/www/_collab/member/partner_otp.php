<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?
    @$tm_seq = $_SESSION['tm_seq'];
    @$pageType = $_REQUEST['pageType'];
    if(empty($tm_seq)){
        page_move('/','로그인을 해주세요.');
    };
    if(empty($pageType)){
        $pageType = 1;
    };
    $query="SELECT * FROM tbl_member as tm
    join tbl_partner as tp on tm.tm_refPartner = tp.tp_seq WHERE tm_seq = '{$tm_seq}' ";
    $ps = pdo_query($db,$query,array());
    $data = $ps->fetch(PDO::FETCH_ASSOC);

    $query = "select * from tbl_otp where to_pseq = '{$_SESSION['member_info']['tm_refPartner']}'";
   $otp_data = _MQ_assoc($query);
?>
<div id="container" class="container otp"> <!-- RE: .my-page, .modify, .basic 제거 / .otp 추가 -->
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">로그인 방식 관리</h2>
            </div>
            <ol class="tabs large line">
                <li class="li_target <?if($pageType==1){echo 'current';}?>" index=0 data-type="1"><a href="javascript:void(0)">단일 로그인</a></li>
                <li class="li_target <?if($pageType==2){echo 'current';}?>" index=1 data-type="2"><a href="javascript:void(0)">다중로그인(OTP)</a></li>
            </ol>
        </div>
        <div class="content-primary" style="padding-top: 0px"> <!-- 단일 로그인 -->
            <div class="primary-wrap">
				<!-- 220614 삭제 -->
                <!-- <div class="only-mo-title">
                    <h2 class="h2">기본 정보 수정</h2>
                </div> -->
				<!-- // 220614 삭제 -->
                <form class="form" id="formSubmit1" name="formSubmit1" >
                    <fieldset class="fieldset">
                        <div class="otp-login" style="margin-top: 0px">
                            <div class="otp-login-form">
                                <div class="info-text">
                                    <p class="text">단일 로그인으로 SMS 인증이 필요하지 않습니다.</p>									
                                </div>
								<!-- 220621 버튼 추가 -->
								<div class="btn-area ta-c">
									<button class="btn large dark full btn-submit1" type="button" >단일 로그인 사용하기</button>
								</div>
								<!-- // 220621 버튼 추가 -->
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
        <div class="content-primary"> <!-- 다중로그인(OTP) -->
            <div class="primary-wrap">
				<!-- 220614 삭제 -->
                <!-- <div class="only-mo-title">
                    <h2 class="h2">MY 관심 분야</h2>
                </div> -->
				<!-- // 220614 삭제 -->
                <form class="form" id="formSubmit2">
                    <fieldset class="fieldset">
                        <div class="otp-login"  style="margin-top: 0px">
                            <!-- 220614 삭제 -->
							<!-- <ul class="otp-login-header">
                                <li>이름</li>
                                <li>휴대전화</li>
                                <li>최근 로그인</li>
                                <li>관리</li>
                            </ul> -->
							<!-- // 220614 삭제 -->                           
                            <div class="otp-certify">
                                <div class="field-wrap">
                                    <div class="field">
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input type="type" class="input-text medium" name="to_name" placeholder="이름을 입력해주세요.">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <div class="insert">
                                            <div class="input-wrap with-btn">
                                                <input type="text" class="input-text medium phone_disabled"  maxlength="13"  name="to_phone"  placeholder="휴대전화번호를 입력해주세요.">
												<button type="button" class="btn dark medium phone_disabled"  id="btn_verification_code">인증번호발송</button>
                                            </div>
                                        </div>
                                    </div>
									<div class="field">
                                        <div class="insert">
                                            <div class="input-wrap with-btn">
                                                <input type="text" class="input-text medium phone_disabled" id="inp_certify">

												<div class="certify-offer"> <!-- RE: 마크업 추가 -->
													<div class="time">
														<span class="fc-red time_auth"></span>
													</div>
													<button type="button"  class="btn reset phone_disabled btn_reset" style="display: none">
														<i class="ico reset">
															<span class="blind">새로고침</span>
														</i>
													</button>
												</div>
												<button type="button" class="btn normal medium phone_disabled"  id="btn_auth">인증</button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="utility-wrap">
                                    <button type="button" class="btn" id="btn_ph_certify"><i class="ico plus"></i>추가하기</button>
                                </div>
								<!-- 220621 버튼 추가 -->
								<div class="btn-area ta-c">
									<button class="btn large dark full btn-submit1" type="button" >다중 로그인 사용하기</button>
								</div>
								<!-- // 220621 버튼 추가 -->
                            </div>
							 <div class="otp-login-form">
                                <ul class="data-list">
                                    <?foreach($otp_data as $key => $val){?>
									<!-- 220614 삭제 
                                    <li>
                                        <span><?=$val['to_name']?></span>
                                        <span><?=$enc->decrypt($val['to_phone'])?></span>
                                        <span><?=substr($val['to_logindate'],0,16)?></span>
                                        <span>
                                            <button type="button" class="btn light small btn_otp_delete" data-seq = "<?=$val['to_seq']?>" >
                                                삭제하기
                                            </button>
                                        </span>
                                    </li>
									 // 220614 삭제 -->
									<li>
										<dl>
											<dt>이름</dt>
											<dd><?=$val['to_name']?></dd>
										</dl>
										<dl>
											<dt>휴대전화</dt>
											<dd><?=$enc->decrypt($val['to_phone'])?></dd>
										</dl>
										<dl>
											<dt>최근 로그인</dt>
											<dd><?=substr($val['to_logindate'],0,16)?></dd>
										</dl>
                                        <div class="btn-area">
                                            <button type="button" class="btn normal medium btn_otp_delete" data-seq = "<?=$val['to_seq']?>" >
                                                삭제하기
                                            </button>
                                        </div>
                                    </li>
                                    <?}?>
                                </ul>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<script>

    $('[name="to_phone"]').keydown(function(event) {
        $(this).val($(this).val().replace(/[^0-9-]/g,""));
        var key = event.charCode || event.keyCode || 0;
        $text = $(this);
        if (key !== 8 && key !== 9) {
            if ($text.val().length === 3) {
                $text.val($text.val() + '-');
            }
            if ($text.val().length === 8) {
                $text.val($text.val() + '-');
            }
        }
        return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    });


    var phone = '';
    var phone_duoble_check = false;

    var phone_time_check =  false;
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
        second = today.getSeconds() ;  // 초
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
            $('.time_auth').hide();
            $('.btn_reset').show();
            return;
        }
        var hours = Math.floor((distance % _day) / _hour);
        var minutes = Math.floor((distance % _hour) / _minute);
        var seconds = Math.floor((distance % _minute) / _second);
        var seconds2 = Math.floor((distance % _second) / _second2);
        $('.time_auth').html(numberPad(minutes,2)+' : '+numberPad(seconds,2));
    }
    // 숫자 0~9 앞에 0 붙여주기
    function numberPad(n, width) {
        n = n + '';
        return n.length >= width ? n : new Array(width - n.length + 1).join('0') + n;
    }
    $('.btn_reset').click(function(){
        phone_reset();
    })

    function phone_reset(){
        if(!phone_time_check){
            alert('3분이 다지나면 연장이 가능합니다.');
            return false;
        }
        alert('인증시간이 연장되었습니다.');
        phone_time_check = false;

        $('.time_auth').show();
        $('.btn_reset').hide();
        timemer_start();
    }

    $('.btn-submit1').click(function(){
        state = $('.li_target.current').data('type');
        $.ajax({
            url: "/collab/member/proc/proc_otp_state",
            data: {state: state},
            type: 'post',
            dataType: 'json',
            async: false ,
            success: function (data) {
                alert(data.msg);
                if(data.code) {
                    location.href='/collab/member/partner_otp?pageType='+state;
                }
            }
        });
    })

    $('.btn_otp_delete').click(function(){
        if(confirm('정말로 삭제하시겠습니까?')){
            seq =$(this).data('seq');
            $.ajax({
                url : '/collab/member/proc/delete_otp',
                data : {seq:seq},
                type : 'post',
                dataType : 'json',
                success : function(data){
                    alert(data.msg);
                    if(data.code){
                        location.href='/collab/member/partner_otp?pageType=2';
                    }
                }
            })
        }
    })

    $('#btn_verification_code').click(function(){
        if($('[name="to_name"]').val()==''){
            alert('이름을 입력해주세요.');
            return false;
        }
        if(phone_duoble_check){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }
        phone_duoble_check = true;
        phone = $('[name="to_phone"]').val();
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

    var phone_check = false;
    $('#btn_auth').click(function(){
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
                    $('.phone_disabled').attr('disabled','true');
                    phone_check= true;
                    $('.certify-offer').remove();

                    // set_top();
                }
            }
        })
    })

    $('#btn_ph_certify').click(function(){
        if(!phone_check){
            alert('휴대전화번호 인증을 완료해주세요.');
            return false;
        }
        name = $('[name="to_name"]').val();
        phone = $('[name="to_phone"]').val();
        $.ajax({
            url: "/collab/member/proc/proc_otp",
            data: {phone: phone, name: name},
            type: 'post',
            dataType: 'json',
            async: false ,
            success: function (data) {
                alert(data.msg);
                if(data.code) {
                    location.href='/collab/member/partner_otp?pageType=2';
                }else{
                    location.reload();
                }
            }
        });
    });



    $('.btn.medium.light').click(function(){
        let $target = $('input[name="tp_field[]"]:checked');
        if($target.length >= 2){

            $($target).eq(1).prop('checked',false);
        }
    })
    <?if($pageType==1){?>
    $('.content-primary').eq(1).hide();
    <?}else{?>
        $('.content-primary').eq(0).hide();
    <?}?>
    $('.li_target').click(function(){
        let $index = $(this).attr('index');
        $('.content-primary').hide();
        $('.content-primary').eq($index).show();
    });

</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>