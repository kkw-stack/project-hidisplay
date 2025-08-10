<?php
$og_title = '하이디플 X MUSTAD | 하이디플';
$site_title = '하이디플 X MUSTAD | 하이디플';
$og_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$site_description = '하이디플에서 진행중인 이벤트를 확인하시고 다양한 경품 받아가세요.';
$og_image = '/@resource/images/event/mustad00.png';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<link type="text/css" rel="stylesheet" href="/@resource/css/old.css" />
<div id="container" class="container launch mustad">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
                <div class="category blind">이벤트</div>
            </div>
        </div>
        <div class="content-primary">
            <!-- <div class="btn-area content-page-btn">
                <a href="event_221019.html" class="btn event1">EVENT 1</a>
                <a href="javascript:void(0);" class="btn event2">EVENT 2</a>
            </div> -->
            <div class="section mustad-1 mustad-bg">
                <div class="img-wrap">
                    <img src="/@resource/images/event/mustad00.png" alt="" class="img">
                </div>
            </div>
            <div class="section mustad-2 mustad-bg">
                <div class="img-wrap">
                    <img src="/@resource/images/event/mustad01.png" alt="" class="img">
                </div>
            </div>
            <div class="section mustad-3 mustad-bg">
                <div class="img-wrap">
                    <img src="/@resource/images/event/mustad02.png" alt="" class="img">
                </div>
            </div>
            <div class="section mustad-4 mustad-bg">
                <div class="img-wrap">
                    <img src="/@resource/images/event/mustad03.png" alt="" class="img">
                </div>
            </div>
            <div class="section mustad-form">
                <form id="mustadForm" method="post" class="form">
                    <fieldset class="fieldset">
                        <p class="title ta-c">
                            나의 사업장 홍보의 기회를 위해 <br>
                            <span>우리 매장 정보를 입력해 주세요.</span>
                        </p>
                        <div class="field-wrap">
                            <div class="field">
                                <div class="insert">
                                    <label for="storeName" class="label">
                                        ㆍ내 매장 이름
                                    </label>
                                    <input type="text" id="storeName" name="storeName" class="input-text medium">
                                </div>
                            </div>
                            <!-- [D] 내 매장 위치 클릭 시 (Map api 적용) -->
                            <div class="field">
                                <div class="insert">
                                    <label for="storeMap" class="label">
                                        ㆍ내 매장 위치
                                    </label>
                                    <input type="text" id="storeMap" name="storeMap" class="input-text medium" readonly style="cursor: pointer">
                                </div>
                            </div>
                            <div class="field">
                                <div class="insert">
                                    <label for="storeMap_detail" class="label">
                                        ㆍ매장 상세위치
                                    </label>
                                    <input type="text" id="storeMap_detail" name="storeMap_detail" class="input-text medium">
                                </div>
                            </div>
                            <!-- // [D] 내 매장 위치 클릭 시 (Map api 적용) -->
                            <p class="text ta-c">우리 매장의 이름 및 위치를 정확하게 입력해야 당첨 가능합니다.
                            </p>
                        </div>
                        <div class="rules">
                            <div class="fs-16">
                                <input type="checkbox" class="checkbox receive" value="Y" name="agree" id="rules_s2">
                                <div>
                                    <label for="rules_s2">(선택) <a href="#popupNewsEvent3" class="fc-red btn open-pop">개인정보 제3차 제공동의</a> <br><span>- 상품 발송 대행 ㈜퍼틸레인, ㈜LG전자, ㈜와이제이정보, ㈜바다정보, ㈜알리는사람들</span></label>
                                </div>
                            </div>
                            <p class="text">※ 미 동의시 당첨자에서 제외되며 상품이 발송되지 않습니다.​</p>
                        </div>
                        <div class="btn-area ta-c">
                            <button type="button" class="btn event" id="btn_save">
                                이벤트 응모하기 <i class="ico event-arrow"></i>
                            </button>
                        </div>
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
                    </fieldset>
                </form>
            </div>
            <div class="section notice-wrap">
                <div class="text-wrap">
                    <p class="title ta-c">
                        <span>디스플레이 서치부터 설치까지</span> <br>
                        디스플레이의 모든 궁금증은 <br>
                        이제 하이디플에서 해결!
                    </p>
                    <div class="img-wrap ta-c">
                        <img src="/@resource/images/event/logo_w.png" alt="{하이디플}" class="img">
                    </div>
                    <hr class="line">
                    <p class="notice-title">이벤트 유의사항</p>
                    <ul>
                        <li><span>상기 이벤트는 당사 사정에 따라 변경될 수 있습니다.</span></li>
                        <li><span>정보 입력시 이벤트 참여 및 개인정보 이용/수집/위탁에 동의로 간주, <br class="for-pc"> 이벤트에 응모 됩니다.</span></li>
                        <li><span>본 이벤트는 중복 참여가 불가능하며, 불법적인 방법을 사용해 당첨 시 <br class="for-pc"> 취소될 수 있습니다.</span></li>
                        <li><span>고객 부주의로 인한 불이익은 책임지지 않으며, 리워드의 정상 지급 <br class="for-pc"> 이후의 재발송 및 고객센터 응대는 불가합니다.</span></li>
                    </ul>
                </div>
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
                        ‘hidipl.com'(이하 '하이디플')은 ‘개인정보 보호법’ 등 관련 법률상의 개인정보 보호 규정을 성실히 준수하며, 관련 법률에 의거하여 하이디플 x Mustad 이벤트 진행기간 동안 상품의 발송업무 수행을 위해 귀하의 개인정보를 수집•이용하는데 동의를 받고자 합니다.
                    </p>
                    <div class="text-wrap">
                        <h3>동의하지 않는 경우 하이디플 x Mustad 이벤트 당첨자에서 제외되며 상품이 발송되지 않습니다.</h3>
                        <ol class="text">
                            <li>제공되는 업체명 : ㈜퍼틸레인, ㈜LG전자, ㈜와이제이정보, ㈜바다정보, ㈜알리는사람들
                            </li>
                            <li>제공되는 개인정보 항목 : 이름 / 주소 / 핸드폰 번호
                            </li>
                            <li>개인정보 활용 목적 : MUSTAD 베이직 멤버십 MMS 발송/ OOH 설치를 위한 정보 제공</li>
                            <li>개인정보 활용 기간 : 2022.10.31 ~ 2023.04.31</li>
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

<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>

<script>

    $('#storeMap').click(function () {
        new daum.Postcode({
            oncomplete: function (data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분입니다.
                // 예제를 참고하여 다양한 활용법을 확인해 보세요.
                var zonecode = data.zonecode;
                var address = data.roadAddress;
                $('#storeMap').val('[' + zonecode + ']' + ' ' + address);
                $('#storeMap').focus();
            }
        }).open();
    });

    $('#storeName').click(function () {
        let $tc_tm_seq = '<?= $_SESSION['tm_seq']; ?>';
        if ($tc_tm_seq == "") {
            alert('로그인을 해주세요.');
            location.href = "/collab/member/login?link=" + "<?= urlencode($_SERVER['REQUEST_URI']) ?>";
            return false;
        }
    })

    $('#btn_save').click(function () {
        tem_store_name = $('#storeName').val();
        tem_store_location = $('#storeMap').val();
        tem_store_location_detail = $('#storeMap_detail').val();

        if (tem_store_name == '') {
            alert('매장 이름을 입력해주세요');
            $('#storeName').focus();
            return false;
        }

        if (tem_store_location == '') {
            alert('매장 위치를 입력해주세요');
            $('#storeMap').focus();
            return false;
        }

        if (tem_store_location_detail == '') {
            alert('매장 상세 위치를 입력해주세요');
            $('#storeMap_detail').focus();
            return false;
        }


        var form = $('#mustadForm')[0];
        var data = new FormData(form);
        fn_ajax("/collab/event/proc/proc_mustad_event", data);

    })
</script>

</body>

</html>
