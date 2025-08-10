<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

if (!Session::get('tm_seq')) {
    Utils::page_move('/collab/member/login', '로그인을 해주세요.');
}

if (Utils::get('tm_type', Session::get('member_info', [])) == 'P') {
    Utils::page_move('/', '잘못된 접근입니다.');
    exit;
}

//$member_email = Utils::get('tm_email', Session::get('member_info', []));
//$member_phone = Utils::get('tm_phone', Session::get('member_info', []));

$member_seq = Session::get('tm_seq');

$data = Container::instance()->resolve(MemberService::class)->get_data($member_seq);
$qna = Container::instance()->resolve(QnaService::class)->get_user_statics($member_seq);

$quotation = Container::instance()->resolve(QuotationService::class)->get_user_statics($member_seq);
$partners = Container::instance()->resolve(QuotationService::class)->get_partner_count($member_seq);
$complete = Container::instance()->resolve(QuotationService::class)->get_complete_count($member_seq);

$qna_list_link = '/collab/member/my_qna_list';
$consult_list_link = '/collab/member/my_consult_list';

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
                    <a href="./customer_modify" class="mypage__info-btn mypage__info-btn--dark">내 정보 수정하기</a>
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
                            <span class="jt-typo--04"><span class="mypage__card-num jt-typo-en--04" lang="en"><?php echo number_format(Utils::get('total', $quotation)); ?></span>건</span>
                        </div><!-- .mypage__card-header -->
                    </a>

                    <ul class="mypage__card-list">
                        <li>
                            <a class="jt-typo--06" href="<?php echo $consult_list_link . Utils::get_querystring('?', array('status' => 'new')); ?>">
                                답변대기
                                <span class="mypage__card-count jt-typo-en--06" lang="en"><?php echo number_format(Utils::get('new', $quotation)); ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </a>
                        </li>
                        <li>
                            <a class="jt-typo--06" href="<?php echo $consult_list_link . Utils::get_querystring('?', array('status' => 'complete')); ?>">
                                답변완료
                                <span class="mypage__card-count jt-typo-en--06" lang="en"><?php echo number_format(Utils::get('total', $complete)); ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </a>
                        </li>
                        <li>
                            <a class="jt-typo--06" href="<?php echo $consult_list_link . Utils::get_querystring('?', array('status' => 'consult')); ?>">
                                <span>파트너스 연결</span>
                                <span class="mypage__card-count jt-typo-en--06" lang="en"><?php echo number_format(Utils::get('total', $partners)); ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </a>
                        </li>
                    </ul>
                </div><!-- .mypage__card -->
            </div><!-- .mypage__card-group -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    get_newsletter(1);
    function get_newsletter(page){
        seq = $(this).data('seq');
        $.ajax({
            url : '/collab/member/proc/get_ajax_newsletter',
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

    $(document).ready(function(){
        if(window.location.search == "?scroll=scrap"){
            $(window).scrollTop($('.section.scrap').offset().top-100);
        }
    })

	// 스크랩한 설치 사례 swiper
	var swiper = new Swiper('#sliderPortfolio .swiper-container', {
		slidesPerView: 'auto',
		freeMode: false,
		scrollbar: {
			el: '#sliderPortfolio .swiper-scrollbar',
			draggable: true,
		},
		navigation: {
			nextEl: "#sliderPortfolio .swiper-button-next",
			prevEl: "#sliderPortfolio .swiper-button-prev",
		},
		on: {
			init: function () {
				if (this.slides.length <= 3) {
					this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
				}
			},
		},
	});

	// 스크랩한 파트너 swiper
	var swiper = new Swiper('#sliderPartner .swiper-container', {
		slidesPerView: 'auto',
		freeMode: false,
		scrollbar: {
			el: '#sliderPartner .swiper-scrollbar',
			draggable: true,
		},
		navigation: {
			nextEl: "#sliderPartner .swiper-button-next",
			prevEl: "#sliderPartner .swiper-button-prev",
		},
		on: {
			init: function () {
				if (this.slides.length <= 3) {
					this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
				}
			},
		},
	});

    $('.btn.edit').click(function(){
        $('input[name="tm_profile"]').click();
    });

    $('.btn.like').click(function(e){
        e.preventDefault();
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $seq = $(this).attr('tposeq');
        let $type = $(this).data('type');
        let $eq = $(this).attr('eq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
        }else{
            let $flag="FALSE";
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
                data : {
                    type: $type,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    seq: $seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){
                },
                complete: function(data){
                    // $('.btn.bookmark').eq($eq).parent().parent().parent().remove();
                    location.reload();
                }
            });
        }
    });
    $(document).on('click','.btn.bookmark',function(e){
        e.preventDefault();
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $seq = $(this).attr('tposeq');
        let $type = $(this).data('type');
        let $eq = $(this).attr('eq');
        if($tc_tm_seq == ""){
            alert('로그인을 해주세요.');
            location.href="/collab/member/login";
        }else{
            let $flag="FALSE";
            $.ajax({
                url : '/collab/partner/proc/proc_partner',
                data : {
                    type: $type,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    seq: $seq,
                },
                type : 'post',
                dataType : 'json',
                success : function(data){
                },
                complete: function(data){
                    // $('.btn.bookmark').eq($eq).parent().parent().parent().remove();
                    location.reload();
                }
            });
        }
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
    };


</script>


</body>
</html>
