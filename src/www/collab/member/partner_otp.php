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

    $query = "select * from tbl_otp where to_pseq = '{$_SESSION['member_info']['tm_refPartner']}' and status = 'Y'";
    $otp_data = _MQ_assoc($query);
?>

<div class="article article--partner-otp">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">인증정보 수정하기</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <div class="jt-form__wrap">
                    <h2 class="jt-form__title jt-typo--04">담당자
                        <a href="/collab/member/partner_modify" class="jt-otp__member-btn jt-btn__underline">
                            <span>담당자 정보 수정</span>
                            <i class="jt-guide--icon">
                                <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#C40452" stroke-width="2" stroke-miterlimit="10" />
                                </svg>
                            </i>
                        </a><!-- .jt-otp__member-btn -->
                    </h2>
                    <div class="jt-otp__member">
                        <ul class="jt-otp__member-info">
                            <li class="jt-typo-en--07"><b>이름</b><span><?php echo $data['tm_name']; ?></span></li>
                            <li class="jt-typo-en--07"><b>휴대폰 번호</b><span><?php echo $enc->decrypt($data['tm_phone']); ?></span></li>
                            <li class="jt-typo-en--07"><b>이메일</b><span><?php echo $enc->decrypt($data['tm_email']); ?></span></li>
                        </ul><!-- .jt-otp__member-info -->
                    </div><!-- .jt-otp__member -->
                </div><!-- .jt-form__wrap -->

                <form class="jt-form" method="post" autocomplete="off">
                    <div class="jt-form__wrap">
                        <h2 class="jt-form__title jt-typo--04">인증정보 구성원 추가</h2>
                        <div class="jt-form__field-wrap jt-form--full">
                            <input type="text" name="to_name" class="jt-form__field jt-typo--07" placeholder="이름을 입력해 주세요." autocapitalize="off" />
                        </div><!-- .jt-form__field-wrap -->

                        <div class="jt-certificator jt-form__field-wrap">
                            <div class="jt-form__field-wrap jt-form--certify jt-form--tel jt-form--full">
                                <input type="tel" name="to_phone" id="field__tel" class="jt-form__field jt-typo--07" placeholder="휴대폰 번호를 입력해 주세요." maxlength="13" />
                                <button class="jt-form__btn jt-form__btn-code" type="button"><span class="jt-typo--06"><em>인증번호 </em>발송</span></button>
                            </div><!-- .jt-form__field-wrap -->
                            <div class="jt-form__field-wrap jt-form--certify jt-form--code jt-form--full">
                                <input type="tel" name="phone_check_num" id="inp_certify" class="jt-form__field jt-form__field-code jt-typo--07" placeholder="인증번호를 입력해주세요." autocomplete="one-time-code" />
                                <button class="jt-form__btn jt-form__btn-confirm" type="button"><span class="jt-typo--06">확인</span></button>
                            </div><!-- .jt-form__field-wrap -->
                        </div><!-- .jt-form__field-wrap -->
                        
                        <div class="jt-form__field-wrap jt-form--full">
                            <input type="text" name="to_email" class="jt-form__field jt-typo--07" placeholder="이메일을 입력해 주세요." autocapitalize="off" />
                        </div><!-- .jt-form__field-wrap -->

                        <div class="jt-form__control">
                            <button class="jt-btn__basic jt-btn--type-02" id="btn_ph_certify" type="submit"><span>추가하기</span></button>
                        </div><!-- .jt-form__control -->
                    </div><!-- .jt-form__wrap -->
                </form>

                <div class="jt-form__wrap">
                    <?foreach($otp_data as $key => $val){?>
                        <div class="multiple-login-list-wrap">
                            <ul>
                                <li class="jt-typo--07"><b>이름</b><span><?=$val['to_name']?></span></li>
                                <li class="jt-typo--07"><b>휴대폰 번호</b><span><?=$enc->decrypt($val['to_phone'])?></span></li>
                                <li class="jt-typo--07"><b>이메일</b><span><?=$enc->decrypt($val['to_email'])?></span></li>
                                <li class="jt-typo--07"><b>최근 로그인</b><span><?=substr($val['to_logindate'],0,16)?></span></li>
                                <li class="jt-typo--07">
                                    <b>OTP 인증수단</b>
                                    <span class="jt-checkbox">
                                        <label>
                                            <input type="checkbox" name="to_authentication" data-seq="<?=$val['to_seq']?>" value="P" <?php echo (Utils::get('to_authentication', $val) == 'A' ? 'checked' : Utils::the_checked('to_authentication', $val, 'A', 'P')); ?> />
                                            <span class="jt-typo--07">휴대폰</span>
                                        </label>
                                        <label>
                                            <input type="checkbox" name="to_authentication" data-seq="<?=$val['to_seq']?>" value="E" <?php echo (Utils::get('to_authentication', $val) == 'A' ? 'checked' : Utils::the_checked('to_authentication', $val, 'A', 'E')); ?> />
                                            <span class="jt-typo--07">이메일</span>
                                        </label>
                                    </span>
                                </li>
                            </ul>
                            <a class="multiple-login-delete-btn" href="#" data-seq="<?=$val['to_seq']?>">삭제하기</a>
                        </div><!-- .multiple-login-list-wrap -->
                    <?}?>
                </div><!-- .jt-form__wrap -->
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->    
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>

    // certification
    var $form = $('.jt-certificator');

    var certificator = new JtCertificator( $form[0], {
        phoneFieldName  : 'to_phone',
        codeFieldName   : 'phone_check_num',
        requireFields: [
            $('[name=to_name]')[0]
        ]
    });

    var phone = '';
    var phone_check = false;
    var phone_double_check = false;

    $('.jt-form__btn-code').on('click', function(){

        var $this = $(this),
            $input = $('[name=to_phone]'),
            $name = $('[name=to_name]');

        if( phone_double_check ){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }
        phone = $input.val();
        name = $name.val();

        if( phone == '' || name == '' ){
            // JtCertificator empty alert
            return false;
        }

        phone_double_check = true;

        JT_HELPER.sender.post(
            '/sms/curl_send',
            { phone: phone },
            function( result ){
                if( result.result_code < 1 ){
                    alert('sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요.');
                    return false;
                }
                
                alert( result.msg );

                if ( result.code ) {
                    $this.prop('disabled', true);
                    $input.prop('readonly', true);
                    $name.prop('readonly', true);
                } else {
                    phone_double_check = false;
                }
            }
        );
    });

    $('.jt-form__btn-confirm').on('click', function(){

        var $this = $(this),
            $input = $('[name=phone_check_num]');

        var number = $input.val();

        if( number == '' ){
            return false;
        }

        JT_HELPER.sender.post(
            '/collab/quotation_request/proc/phone_check',
            { phone: phone, number: number },
            function( result ){
                alert( result.msg );

                if( result.code ){

                    $this.html('<span class="jt-typo--06"><em>인증 </em>완료</span>').prop('disabled', true);
                    $input.prop('disabled', true);

                    phone_check = true;
                }
            },
            function( error ){
                console.error( error );
            }
        );
    });

    $('#btn_ph_certify').on('click', function(){
        var email_regex = new RegExp(/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/);

        name = $('[name="to_name"]').val();
        phone = $('[name="to_phone"]').val();
        email = $('[name="to_email"]').val();

        if (!name){
            alert('이름을 입력해 주세요.');
            $('[name="to_name"]').focus();
            return false;
        }

        if (!phone){
            alert('휴대폰 번호를 입력해 주세요.');
            $('[name="to_phone"]').focus();
            return false;
        }

        if (!email){
            alert('이메일을 입력해 주세요.');
            $('[name="to_email"]').focus();
            return false;
        }

        // 이메일 : 필수 & 패턴 
        if( !email_regex.test(email) ) {
            alert('유효한 이메일을 입력해 주세요.');
            $('[name="to_email"]').focus();
            return false;
        }

        if(!phone_check){
            alert('휴대전화번호 인증을 완료해주세요.');
            $('[name="phone_check_num"]').focus();
            return false;
        }

        JT_HELPER.sender.post(
            '/collab/member/proc/proc_otp',
            { phone: phone, name: name, email: email },
            function( result ){
                alert( result.msg );

                if( result.code ) {
                    location.href='/collab/member/partner_otp';
                } else {
                    location.reload();
                }
            },
            function( error ){
                console.error( error );
            }
        );
    });

    $('.multiple-login-delete-btn').click(function(e){
        e.preventDefault();

        if(confirm('정말로 삭제하시겠습니까?')){
            seq = $(this).data('seq');

            JT_HELPER.sender.post(
                '/collab/member/proc/delete_otp',
                { seq: seq },
                function( result ){
                    alert( result.msg );

                    if( result.code ){
                        location.href='/collab/member/partner_otp';
                    }
                },
                function( error ){
                    console.error( error );
                }
            );
        }
    });

    $('.multiple-login-list-wrap').each(function( idx, item ){

        var $item = $(item);
        var clicked = false;

        $('[name="to_authentication"]', $item).on('click', function( e ){
            e.preventDefault();

            if( clicked ) return;

            var clicked = true;

            var $this = $(this);
            var input = this;
            var isChecked = input.checked;
            var seq = $this.data('seq');
            var authentication = '';
            var message = '';

            if( $('[name="to_authentication"]:checked', $item).length === 2 ){
                authentication = 'A';
                message = '휴대폰, 이메일로';
            } else if( $('[name="to_authentication"]:checked', $item).length === 1 ) {
                authentication = $('[name="to_authentication"]:checked', $item).val();
                if( authentication === 'P' ){
                    message = '휴대폰으로';
                } else {
                    message = '이메일로';
                }
            } else {
                clicked = false;
                return;
            }

            JT_HELPER.sender.post(
                '/collab/member/proc/proc_authentication',
                { seq: seq, authentication: authentication },
                function( result ){
                    if( result.code ) {
                        alert(`OTP 인증수단이 ${ message } 변경되었습니다.`);
                        input.checked = isChecked;
                        clicked = false;
                    } else {
                        alert( result.msg );
                        clicked = false;
                    }
                },
                function( error ){
                    console.error( error );
                    clicked = false;
                }
            );
        });

    });

</script>

</body>
</html>