<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
@$seq = $_REQUEST['seq'];
@$sphere = $_REQUEST['sphere'];
@$where = " and tp_seq={$seq}";

$query ="select * from tbl_partner_temp
join tbl_member as tm on tbl_partner_temp.tp_seq=tm.tm_refPartner
where status <> 'N'  ".$where;
$data = _MQ($query);

$query ="SELECT count(tc_seq) as cnt,A.* from tbl_choice as A where tc_isDel <> 'TRUE' and tc_type='L' and tc_tp_seq='{$seq}' and tc_tm_seq='{$_SESSION['tm_seq']}' ";
$data_like = _MQ($query);

$query = "select count(*) as cnt from tbl_partner_temp tp join tbl_portfolio tpf on tpf.tp_partner_seq = tp.tp_seq where tpf.tp_show = 'Y' and tpf.status ='Y'  and  tp.status <> 'N' and tp.tp_show <> 'N' and tp.tp_seq = '{$seq}'";
$portfolio_cnt = _MQ($query);
// echo('<pre>');print_r($data);echo('</pre>');
// $subquery = "sphere={$_REQUEST['sphere']}";
// echo('<pre>');print_r($data_like);echo('</pre>');

?>
<style>
    .active.hide .ico.like {
        background: url("/@resource/images/common/ico_like.svg") 0 0 no-repeat;
    }

    @media (max-width: 768px) {
        .active.hide .ico.like {
            background-size: contain;
        }

        .active.hide .ico.bookmark {
            -webkit-background-size: contain;
            background-size: contain;
        }
    }
</style>
<div id="container" class="container partner detail">
    <div id="content">
        <div class="content-header weight">
            <div class="header-wrap">
                <div class="category blind">파트너스</div>
                <h2 class="h2 aside">파트너스</h2>
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="javascript:void(0)" class="btn-back">파트너스</a>
                    <span class="current"><?=$data['tp_name']?></span>
                </div>
            </div>
        </div>
        <div class="content-primary">
            <div class="main-banner-wrap">
                <picture class="img-area">
                    <? $thumbText = explode('.',$data['tp_thumbnail']);?>
                    <source srcset="<?=$data['tp_thumbnail']?>" media="(max-width: 768px)" />
                    <img src="<?=$thumbText[0]."_1920.jpeg"?>" alt="">
                </picture>
            </div>

            <div class="primary-wrap">
                <div class="company-info-wrap partner">
                    <div class="company-info">
                        <div class="logo">
                            <img src="<?=$data['tp_logo']?>" alt="<?=$data['tp_name']?>">
                        </div>
                        <div class="company">
                            <?=$data['tp_name']?>
                            <?if($_SESSION['member_info']['tm_type']!="P"){?>
                                <button tcseq='<?=$data_like['tc_seq']?>'
                                        class="btn like <?if($data_like['cnt']>0 && $data_like['tc_like']=="TRUE"){
                                            echo "active" ;};?>" title="좋아요">
                                    <ico class="ico like"></ico>
                                </button>
                            <?}?>
                        </div>
                        <p class="sub"><?=$enc->decrypt($data['tp_address'])?> <?=$enc->decrypt($data['tp_address_sub'])?></p>
                        <div class="data-list-wrap">
                            <div class="data-list-area">
                                <dl>
                                    <dt>대표자</dt>
                                    <dd><?=$data['tp_ceo']?></dd>
                                </dl>
                                <dl>
                                    <dt>업력</dt>
                                    <dd><?=Fn_GoneTime($data['tp_foundation'])?></dd>
                                </dl>
                                <?if(!empty($data['tp_project_cnt'])){?>
                                    <dl>
                                        <dt>프로젝트 수(3년 평균)</dt>
                                        <dd><?=$data['tp_project_cnt']?></dd>
                                    </dl>
                                <?}?>
                                <?if(!empty($data['tp_sales'])){?>
                                    <dl>
                                        <dt>매출(3년 평균)</dt>
                                        <dd><?=$data['tp_sales']?></dd>
                                    </dl>
                                <?}?>
                                <?if($portfolio_cnt['cnt']>0){?>
                                    <dl>
                                        <dt>등록 설치 사례수</dt>
                                        <dd><?=$portfolio_cnt['cnt']?></dd>
                                    </dl>
                                <?}?>
                                <?if(!empty($enc->decrypt($data['tp_manage_phone']))){?>
                                    <dl>
                                        <dt>연락처</dt>
                                        <dd><?=$enc->decrypt($data['tp_manage_phone'])?></dd>
                                    </dl>
                                <?}?>
                                <?if(!empty($enc->decrypt($data['tp_manage_email']))){?>
                                    <dl>
                                        <dt>이메일</dt>
                                        <dd><?=$enc->decrypt($data['tp_manage_email'])?></dd>
                                    </dl>
                                <?}?>
                            </div>
                        </div>
                        <!-- 220614 문구 변경, 이 설치 사례로 견적 문의하기 > 이 파트너에게 견적 문의하기 -->
                        <?if($_SESSION['member_info']['tm_type']!="P"){?>
                            <a href="/collab/quotation/quotation_request?partner_seq=<?=$data['tp_seq']?>" class="btn detail">이 파트너에게 견적 문의하기<i class="ico arrow"></i></a>
                        <?}?>
                    </div>
                    <div class="company-detail">
                        <div class="title-wrap">
                            <!-- 220614 문구변경, 회사소개 > 전문 분야 -->
                            <h4 class="title">회사 소개</h4>
                        </div>
                        <p class="description">
                            <?=$data['tp_content']?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="portfolio-section">
                <?if($portfolio_cnt['cnt']>0){?>
                <div class="primary-wrap">

                        <div class="title-wrap">
                            <!-- 220614 문구변경, 업체 설치 사례 > 업체 등록 설치 사례 -->
                            <h3 class="title">업체 등록 설치 사례</h3>
                        </div>
                        <!-- 220614 기존 마크업 -->
                        <!-- <ul class="item-list col-3 portfolio">
                            <//?
                                    $f_query ="select * from tbl_portfolio
                                    where tp_show = 'Y' and status ='Y'  and tp_partner_seq = {$seq}";
                                    $f_list = _MQ_assoc($f_query);
                            ?>
                            <//?foreach ($f_list as $key => $f_val){?>
                            <li>
                                <a href="/collab/portfolio/portfolio_view?seq=<//?=$f_val['tp_seq']?>" class="item">
                                    <div class="thumb"><img src="<//?=json_decode($f_val["tp_image"])[0]?>" alt=""></div>
                                    <div class="text-wrap">
                                        <h4 class="ellipsis sub"><//?=$f_val['tp_client']?></h4>
                                        <h4 class="ellipsis"><//?=$f_val["tp_title"]?></h4>
                                        <div class="tag-wrap">
                                            <span class="tag text"><//?=$config['tp_business'][$f_val['tp_business']]?></span>
                                            <span class="tag text"><//?=$config['tp_skill'][$f_val['tp_skill']]?></span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <//?}?>
                        </ul> -->
                        <!-- // 220614 기존 마크업 -->
                        <!-- 220614 마크업 변경 -->
                        <div class="slider-partner" id="sliderpartner">
                            <div class="swiper-container partner-detail">
                                <div class="item-list portfolio swiper-wrapper">
                                    <?
                                    $f_query ="select * from tbl_portfolio 
                                where tp_show = 'Y' and status ='Y'  and tp_partner_seq = {$seq} order by regdate desc ";
                                    $f_list = _MQ_assoc($f_query);
                                    ?>
                                    <?foreach ($f_list as $key => $f_val){?>
                                        <div class="swiper-slide">
                                            <a href="/collab/portfolio/portfolio_view?seq=<?=$f_val['tp_seq']?>" class="item">
                                                <div class="thumb"><img src="<?=json_decode($f_val["tp_image"])[0]?>" alt=""></div>
                                                <div class="text-wrap">
                                                    <p class="company"><?=$f_val['tp_client']?></p>
                                                    <h4 class="ellipsis"><?=$f_val["tp_title"]?></h4>
                                                    <div class="tag-wrap">
                                                        <span class="tag text"><?=$config['tp_business'][$f_val['tp_business']]?></span>
                                                        <span class="tag text"><?=$config['tp_skill'][$f_val['tp_skill']]?></span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?}?>
                                </div>
                                <!-- 220614 스크롤 바, next/prev 추가 -->
                                <div class="swiper-page-group">
                                    <div class="swiper-scrollbar"></div>
                                    <div class="swiper-buttons">
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-button-next"></div>
                                    </div>
                                </div>
                                <!-- // 220614 스크롤 바, next/prev 추가 -->
                            </div>
                        </div>
                        <!-- // 220614 마크업 변경 -->
                        <div class="btn-wrap ta-c">
                            <a class="btn normal large btn-back" onclick="history.back();">목록으로 돌아가기</a>
                        </div>
                </div>
                <?}?>
            </div>

        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>


    var $getSphere = '<?=$_REQUEST['sphere']?>';
    $('.btn-back').click(function(e) {
        e.preventDefault();
        location.href = "/collab/partner/partner_list?&sphere=" + $getSphere;
    });

    $('.btn.like').click(function() {
        let $tc_tm_seq = '<?=$_SESSION['tm_seq'];?>';
        let $tc_tp_seq = '<?=$_REQUEST['seq'];?>';
        if ($tc_tm_seq == "") {
            alert('로그인을 해주세요.');
            location.href = "/collab/member/login";
            $('.btn.like').addClass('hide');
        } else {
            let $tc_seq = $(this).attr('tcseq');
            let $flag = "FALSE";
            if (!$(this).hasClass('active')) {
                $flag = "TRUE";
            }
            $.ajax({
                url: '/collab/partner/proc/proc_partner',
                data: {
                    type: "추천",
                    tc_seq: $tc_seq,
                    flag: $flag,
                    tc_tm_seq: $tc_tm_seq,
                    tc_tp_seq: $tc_tp_seq,
                },
                type: 'post',
                dataType: 'json',
                success: function(data) {

                }
            });
        }
    });

    /* 220614 추가 */
    // NEWSLETTER SLIDER
    var partnerSlider = new Swiper('#sliderpartner .swiper-container', {
        slidesPerView: 'auto',
        freeMode: false,
        scrollbar: {
            el: '#sliderpartner .swiper-scrollbar',
            hide: false,
            draggable: true,
        },
        navigation: {
            nextEl: "#sliderpartner .swiper-button-next",
            prevEl: "#sliderpartner .swiper-button-prev",
        },
        on: {
            init: function () {
                if (this.slides.length <= 3) {
                    this.el.classList.add('hide-navigation'); // 자료 3개 이하일 시 navigation 버튼 비노출 위해 클래스명 활성화됨
                }
            },
        },
    });

    swiperNav();
    $(window).on('resize', function(){
        swiperNav();
    });
    /* // 220614 추가 */

    // nav
    nav.current(2,0);
</script>