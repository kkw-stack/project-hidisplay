<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (!Session::get('tm_seq')) {
    Utils::page_move('/collab/member/login', '로그인을 해주세요.');
}

if (Utils::get('tm_type', Session::get('member_info', [])) != 'P') {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

$data = Container::instance()->resolve(MemberService::class)->get_data(Session::get('tm_seq'));
$qna = Container::instance()->resolve(QnaService::class)->get_user_statics(Session::get('tm_seq'));
$quotation_data = Container::instance()->resolve(QuotationService::class)->partner_search(
    array(
        'partner' => Utils::get('tm_refPartner', Session::get('member_info', [])),
    ),
    null
);

$qna_list_link = '/collab/member/my_qna_list';
$consult_list_link = '/collab/member/connect_consult_list';

include_once $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--mypage">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">마이페이지</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <div class="mypage__info">
                <h2 class="mypage__info-title jt-typo--05"><span><?php Utils::the('tm_name', $data); ?></span>님, 환영합니다!</h2>
                <span class="mypage__info-email jt-typo-en--07" lang="en"><?php Utils::the('tm_email', $data); ?></span>
                <div class="mypage__info-btn-wrap">
                    <a href="./partner_modify" class="mypage__info-btn mypage__info-btn--dark">내 정보 수정하기</a>
                    <a href="./partner_modify?pageType=2" class="mypage__info-btn">파트너 정보 수정하기</a>
                    <?php /* ?><a href="./partner_otp" class="mypage__info-btn">인증번호 수정하기</a><?php */ ?>
                </div>
            </div>

            <div class="mypage__card-group">
                <div class="mypage__card">
                    <a class="jt-typo--06" href="<?php echo $qna_list_link; ?>">
                        <div class="mypage__card-header">
                            <h2 class="jt-typo--04">등록문의</h2>
                            <span class="jt-typo--04"><span class="mypage__card-num jt-typo-en--04" lang="en"><?php echo number_format(Utils::get('total', $qna)); ?></span>건</span>
                        </div><!-- .mypage__card-header -->
                    </a>
                    <ul class="mypage__card-list">
                        <li>
                            <a class="jt-typo--06" href="<?php echo $qna_list_link . Utils::get_querystring('?', array('status' => 'new')); ?>">
                                답변대기
                                <span class="mypage__card-count jt-typo-en--06" lang="en"><?php echo number_format(Utils::get('new', $qna)); ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </a>
                        </li>
                        <li>
                            <a class="jt-typo--06" href="<?php echo $qna_list_link . Utils::get_querystring('?', array('status' => 'complete')); ?>">
                                답변완료
                                <span class="mypage__card-count jt-typo-en--06" lang="en"><?php echo number_format(Utils::get('complete', $qna)); ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </a>
                        </li>
                    </ul>
                </div><!-- .mypage__card -->

                <div class="mypage__card">
                    <a class="jt-typo--06" href="<?php echo $consult_list_link; ?>">
                        <div class="mypage__card-header">
                            <h2 class="jt-typo--04">견적상담</h2>
                            <span class="jt-typo--04"><span class="mypage__card-num jt-typo-en--04" lang="en"><?php echo number_format($quotation_data[1]); ?></span>건</span>
                        </div><!-- .mypage__card-header -->
                    </a>

                    <?php if (!empty($quotation_data[0])): ?>
                        <ul class="mypage__card-list">
                            <?php foreach ($quotation_data[0] as $key => $row): ?>
                                <?php if ($key < 3): ?>
                                <li>
                                    <a class="jt-typo--06" href="<?php echo $consult_list_link . Utils::get_querystring('?', array('q' => Utils::get('id', $row))); ?>">
                                        <span class="mypage__card-txt">
                                            <?php
                                                if (!empty(Utils::get('qp_title', $row))) {
                                                    echo nl2br(Utils::get('qp_title', $row));
                                                } else {
                                                    Utils::the('name', $row);
                                                    echo ' 고객님, 견적 요청';
                                                }
                                            ?>
                                        </span>
                                        <span class="mypage__card-date jt-typo-en--06"><?php Utils::the_date('created', $row, 'Y.m.d'); ?></span>
                                        <i class="jt-guide--icon">
                                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                                <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                    </a>
                                </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <?php // nothing (연결된 고객 없을 때) ?>
                        <p class="mypage__card-nothing jt-typo--06">연결된 고객님이 없습니다.</p>
                    <?php endif; ?>
                </div><!-- .mypage__card -->
            </div><!-- .mypage__card-group -->

            <div class="mypage__parts">
                <a href="/collab/parts/parts_list">
                    <h2 class="mypage__parts-title jt-typo--05">부품업체 살펴보기 <br class="smbr" />(Component Supplier)</h2>
                    <i class="jt-guide--icon">
                        <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                            <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                        </svg>
                    </i><!-- .jt-guide--icon -->
                </a>
            </div><!-- .mypage__parts -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    get_newsletter(1);

    function get_newsletter(page){
        seq = $(this).data('seq');
        $.ajax({
            url : '/collab/member/proc/get_ajax_newsletter_partner',
            data : {page:page},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('.newsletter').html(data);
            }
        })
    }

    $(document).on('click','.btn_ajax_page',function(e){
        e.preventDefault();
        page = $(this).attr('page');
        get_newsletter(page);
    });

    $('#btn-partner').click(function(){
        // "/collab/partner_manage/partner"
        var filter = "win16|win32|win64|macintel|mac|";
        var uAgent = navigator.userAgent.toLowerCase(); // 아래는 모바일 장치들의 모바일 페이지 접속을위한 스크립트
        var mobilePhones = new Array('iphone', 'ipod', 'ipad', 'android', 'blackberry', 'windows ce','nokia', 'webos', 'opera mini', 'sonyericsson', 'opera mobi', 'iemobile');
        for (var i = 0; i < mobilePhones.length; i++){
            if (uAgent.indexOf(mobilePhones[i]) != -1){
                return alert("해당페이지는 PC에서 접근 바랍니다.");
            }else{
                var _width = '1200';
                var _height = '1000';

                // 팝업을 가운데 위치시키기 위해 아래와 같이 값 구하기
                var _left = Math.ceil(( window.screen.width - _width )/2);
                var _top = Math.ceil(( window.screen.height - _height )/2);

                window.open('/collab/partner_manage/partner', 'popup-test', 'width='+ _width +', height='+ _height +', left=' + _left + ', top='+ _top );
            }
        };


    })
// PORTFOLIO SLIDER 210723 수정
    var swiper = new Swiper('#sliderPortfolio .swiper-container', {
        slidesPerView: 'auto',
        freeMode: false,
        scrollbar: {
            el: '#sliderPortfolio .swiper-scrollbar',
            hide: false,
        },
    });

    $('.btn.edit').click(function(){
        $('input[name="tm_profile"]').click();
    });

    $('input[name="tm_profile"]').change(function(){
        var form = $('#formSubmit')[0];
        var data = new FormData(form);
        data.append('type',"이미지수정");
        data.append('seq',<?=$tm_seq?>);
        fn_ajax("/collab/member/proc/proc_modify", data);
    });

    function fn_callBack(data){
        if(data.code){
            alert(data.msg);
            location.reload();
        }else {
            alert(data.msg);
        }
    }

</script>

</body>
</html>
