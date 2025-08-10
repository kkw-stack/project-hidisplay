<?php
$og_title = '하이디플 뉴스레터 구독 EVENT | 하이디플';
$site_title = '하이디플 뉴스레터 구독 EVENT | 하이디플';
$og_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$site_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$og_image = '/@resource/images/newsletter_event_image.jpg';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<link type="text/css" rel="stylesheet" href="/@resource/css/old.css" />
<div id="container" class="container launch news-evnet">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
                <div class="category blind">이벤트</div>
            </div>
        </div>
        <div class="content-primary">
            <section class="section news-event">
                <img src="/@resource/images/event/news_event1.png" alt="" class="event-bg">
                <img src="/@resource/images/event/news_event2.png" alt="" class="event-bg">
                <p class="winning-text ta-r">* 당첨 인원: 1명</p>
                <div class="event-end-container">
                    <form id="view_form" action="/" method="post" class="form">
                        <fieldset class="fieldset">
                            <div class="form-content">
                                <div class="field-wrap news-data">
                                    <div class="field">
                                        <span class="label">회사 이메일 입력<em class="requisite">*</em></span>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input type="text" name="email" class="input-text medium" placeholder="이메일을 입력해주세요.">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <span class="label">성<em class="requisite">*</em></span>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input type="text" name="first_name" class="input-text medium" placeholder="ex) 홍">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <span class="label">이름<em class="requisite">*</em></span>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input type="text" name="last_name" class="input-text medium" placeholder="ex) 길동">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <span class="label">휴대전화 번호<em class="requisite">*</em></span>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input type="text" name="phone" maxlength="13" class="input-text medium" placeholder="번호를 입력해주세요.">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="title-wrap">
                                    <p class="title ta-c">맞춤 뉴스를 선별해 드리기 위한 정보 입니다. <br> 잠시 시간을 내어 입력 부탁드려요!</p>
                                    <p class="text ta-r">* 선택 사항 (복수선택 가능)</p>
                                </div>
                                <div class="field-wrap news-custom">
                                    <h3 class="h3">사업종류</h3>
                                    <div class="field">
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck1" name="type1[]" value="기업 고객" type="radio" class="checkbox">
                                                <label for="newsCheck1" class="label">기업 고객</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck2" name="type1[]" value="시스템 통합사" type="radio" class="checkbox">
                                                <label for="newsCheck2" class="label">시스템 통합사</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck3" name="type1[]" value="세트 메이커" type="radio" class="checkbox">
                                                <label for="newsCheck3" class="label">세트 메이커</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="field-wrap news-custom">
                                    <h3 class="h3">활동산업</h3>
                                    <div class="field">
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck4" name="type2[]" value="교육" type="checkbox" class="checkbox">
                                                <label for="newsCheck4" class="label">교육</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck5" name="type2[]" value="사무" type="checkbox" class="checkbox">
                                                <label for="newsCheck5" class="label">사무</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck6" name="type2[]" value="리테일" type="checkbox" class="checkbox">
                                                <label for="newsCheck6" class="label">리테일</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck7" name="type2[]" value="교통" type="checkbox" class="checkbox">
                                                <label for="newsCheck7" class="label">교통</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck8" name="type2[]" value="엔터테인먼트" type="checkbox" class="checkbox">
                                                <label for="newsCheck8" class="label">엔터테인먼트</label>
                                            </div>
                                        </div>
                                        <div class="insert">
                                            <div class="input-wrap">
                                                <input id="newsCheck9" name="type2[]" value="기타" type="checkbox" class="checkbox">
                                                <label for="newsCheck9" class="label">기타</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="rules">
                                    <div class="fs-16">
                                        <input type="checkbox" class="checkbox" value="Y" name="agree1" id="agree1">
                                        <div>
                                            <label for="agree1">(필수)<a href="https://mat.lgdisplay.com/privacypolicy_kr?elqTrackId=1D6AEF986115BD9E2B0E114476A69CDD&elq=00000000000000000000000000000000&elqaid=315&elqat=2&elqCampaignId=&elqah=4E53C1DB98E84C9409029A160B5C6DE98864241656A80C2F741F03FF30EA1411" target="_blank" class="fc-red btn open-pop">개인정보 처리 방침 동의</a> - 개인정보 처리방침에 설명된 대로 LG Display가 귀하의 개인 데이터를 처리하는 것에 동의하는 것이 됩니다.</label>
                                        </div>
                                    </div>
                                    <div class="fs-16">
                                        <input type="checkbox" class="checkbox receive" value="Y" name="agree2" id="agree2">
                                        <div>
                                            <label for="agree2">(필수) <span class="fc-red" style="font-weight: 500;">마케팅 활용 동의</span> - LG Display로부터 전자메일 통하여 커머셜 디스플레이 산업의 최신 뉴스와 LGD 상품에 대한 안내를 받는 것에 동의합니다.</label>
                                        </div>
                                    </div>
                                    <div class="fs-16">
                                        <input type="checkbox" class="checkbox receive" value="Y" name="agree3" id="agree3">
                                        <div>
                                            <label for="agree3">(선택) <a href="#popupNewsEvent3" class="fc-red btn open-pop">개인정보 제3자 제공동의</a> - 상품 발송 대행 ㈜퍼틸레인</label>
                                        </div>
                                    </div>
                                    <p class="text">※ 미 동의시 당첨자에서 제외되며 상품이 발송되지 않습니다.​</p>
                                </div>
                            </div>
                            <div class="btn-area ta-c">
                                <button id="btn_save" type="button" class="btn event">뉴스레터 구독 신청 <i class="ico news-btn"></i></button>
                            </div>
                        </fieldset>
                    </form>
                    <div class="event-end">
                        <div class="title-wrap ta-c">
                            <div class="img-wrap">
                                <img src="/@resource/images/event/logo.png" alt="" class="img">
                            </div>
                            <p class="title">
                                런칭기념 이벤트가 종료되었습니다.
                            </p>
                        </div>
                    </div>
                    <img src="/@resource/images/event/news_event3.png" alt="" class="event-bg">
                </div>
            </section>
            <div class="notice-wrap">
                <p class="title">이벤트 유의사항</p>
                <ul>
                    <li><span>상기 이벤트는 당사 사정에 따라 변경될 수 있습니다.</span></li>
                    <li><span>상기 이벤트의 당첨 인원은 1명입니다.</span></li>
                    <li><span>정보 입력시 이벤트 참여 및 개인정보 이용/수집/위탁에 동의로 간주, 이벤트에 응모 됩니다.</span></li>
                    <li><span>본 이벤트는 중복 참여가 불가능하며, 이벤트 당첨 시, 11월 24일(목) 당첨자에 한해 <br class="for-pc">개별 연락을 드리며, 불법적인 방법을 사용해 당첨 시 취소될 수 있습니다.</span></li>
                    <li><span>고객 부주의로 인한 불이익은 책임지지 않으며, 리워드의 정상 지급 이후의 재발송 및 <br class="for-pc">고객센터 응대는 불가합니다.</span></li>
                </ul>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<!-- 개인정보 제3자 동의 -->
<div id="popupNewsEvent3" class="overlay popup-news-evnet3 policy">
    <div class="popup">
        <div class="popup-header">
            <h3 class="h3">개인정보 제3자 제공에 대한 동의</h3>
            <button type="button" class="btn-close" title="팝업 닫기"><i class="ico close"></i></button>
        </div>
        <div class="popup-body">
            <div class="primary-wrap">
                <div class="policy-body">
                    <p class="intro-title">
                        ‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 뉴스레터 구독 이벤트 진행 기간 상품의 발송업무 수행을 위해 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
                    </p>
                    <div class="text-wrap">
                        <h3>동의하지 않는 경우 뉴스레터 구독 이벤트 당첨자에서 제외되며 상품이 발송되지 않습니다.</h3>
                        <ol class="text">
                            <li>1.개인정보를 제공 받는자 : ㈜퍼틸레인</li>
                            <li>2.개인정보를 제공받는자의 개인정보 이용 목적 : 이벤트 상품 발송</li>
                            <li>3.제공하려는 개인정보의 항목 : 이름, 휴대전화 번호</li>
                            <li>4.개인정보를 제공받는자의 개인정보 보유 및 이용기간 : 이벤트 종료 및 상품 발송 완료시점 이후 파기</li>
                        </ol>
                    </div><!-- text-wrap -->
                </div>
            </div>

        </div>
        <div class="btn-area between">
            <button class="btn dark large cancel" style="flex:1">확인</button>
        </div>
    </div>
</div>
<!-- // 개인정보 제3자 동의 -->

<script>

    $('[name="phone"]').keydown(function (event) {
        $(this).val($(this).val().replace(/[^0-9-]/g, ""));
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

    $(function () {
        const newsEventElem = $('.btn-area .btn.event');
        newsEventElem.click(function () {

            if ($(this).hasClass('complete')) {

                email = $('[name="email"]').val();
                first_name = $('[name="first_name"]').val();
                last_name = $('[name="last_name"]').val();
                phone = $('[name="phone"]').val();
                agree1 = $('#agree1:checked').val();
                agree2 = $('#agree2:checked').val();
                agree3 = $('#agree3:checked').val();

                if (email == '') {
                    alert('회사 이메일을 입력해주세요.');
                    $('[name="email"]').focus();
                    return false;
                }

                if (!email_check(email)) {
                    alert('이메일 형식이 잘못되었습니다.');
                    $('[name="email"]').focus();
                    return false;
                }
                if (first_name == '') {
                    alert('성을 입력해주세요.');
                    $('[name="first_name"]').focus();
                    return false;
                }

                if (last_name == '') {
                    alert('이름을 입력해주세요.');
                    $('[name="last_name"]').focus();
                    return false;
                }

                if (phone == '') {
                    alert('휴대전화 번호를 입력해주세요.');
                    $('[name="phone"]').focus();
                    return false;
                }

                if (agree1 != 'Y') {
                    alert('개인정보 처리 방침 동의는 필수 선택 항목입니다.');
                    return false;
                }

                if (agree2 != 'Y') {
                    alert('마케팅 활용 동의는 필수 선택 항목입니다.');
                    return false;
                }


                var form = $('#view_form')[0];
                var data = new FormData(form);
                fn_ajax("/collab/event/proc/proc_newsletter_event", data);

                return false;
            }

            $('.container.launch.news-evnet .form-content').addClass('active');
            $(this).addClass('active');

            // [D] 폼 데이터 전송 후 버튼 변경
            newsEventElem.addClass('complete');
            newsEventElem.text('뉴스레터 구독 신청 완료')
            // // [D] 폼 데이터 전송 후 버튼 변경

        });

        function fn_callBack(data) {
            if (data.code) {
                alert(data.msg);
                location.reload();
            } else {
                alert(data.msg);
            }
        }
    });
</script>

</body>

</html>
