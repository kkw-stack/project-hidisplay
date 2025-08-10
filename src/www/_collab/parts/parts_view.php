<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
@$seq = $_REQUEST['seq'];
@$sphere = $_REQUEST['sphere'];
@$where = " and tp_seq={$seq}";

$query ="select * from tbl_parts
where status <> 'N' and tp_show <> 'N' ".$where;
$data = _MQ($query);

$query ="select * from tbl_parts_image
where status <> 'N' and tpi_show <> 'N' and tpi_tpseq = '{$data['tp_seq']}' order by regdate desc";
$parts_list = _MQ_assoc($query);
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
				<div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">부품업체 살펴보기</h2>
				<!-- RE : .location 삭제
                <div class="location">
                    <a href="/" class="home"><i class="ico home" title="HOME"></i></a>
                    <a href="javascript:void(0)" class="btn-back">파트너스</a>
                    <span class="current"><?=$data['tp_name']?></span>
                </div> -->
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
                        </div>
                        <p class="sub"><?=$data['tp_address']?></p>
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
                                <dl>
                                    <dt>연락처</dt>
                                    <dd><?=$enc->decrypt($data['tp_phone'])?></dd>
                                </dl>
                                <dl>
                                    <dt>이메일</dt>
                                    <dd><?=$enc->decrypt($data['tp_email'])?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <?if(!empty($data['tp_image'])){
                        $image_array = json_decode($data['tp_image'],'true');
                    }?>
                    <div class="company-detail">
                        <div class="title-wrap">
                            <h4 class="title">회사 소개
                            </h4>
                        </div>
                        <div class="description">
                            <?=$data['tp_content']?>
                        </div>
                    </div>
                </div>
            </div>

            <?if(!empty($parts_list)){?>
            <div class="portfolio-section">
                <div class="primary-wrap">
					<div class="title-wrap">
						<h3 class="title">제품 정보</h3>
					</div>
                    <ul class="item-list col-3 portfolio">
					<!--
                        <?foreach ($parts_list as $key => $val){?>
                            <li class="">
                                <p><?=$val['tpi_title']?></p>
                                <p><?=$val['tpi_category']?></p>
                                <img src="<?=$val['tpi_image']?>" width="100" height="100" class="onHonverImg">
                            </li>
                        <?}?>
					-->

						<!-- RE : 마크업 수정 -->
                        <?foreach ($parts_list as $key => $val){?>
						<li>
							<a href="javascript:void(0);" class="item">
								<div class="thumb"><img src="<?=$val['tpi_image']?>" alt=""></div>
								<div class="text-wrap">
									<p class="company"><?=$val['tpi_category']?></p>
									<h4 class="ellipsis"><?=$val['tpi_title']?></h4>
<!--									<div class="tag-wrap">-->
<!--										<span class="tag text">문화/공공</span>-->
<!--										<span class="tag text">OLED</span>-->
<!--									</div>-->
								</div>
							</a>
						</li>
                        <?}?>
						<!-- // RE : 마크업 수정 -->
                    </ul>
					
					<!-- RE : .btn-wrap 마크업 추가 -->
					<div class="btn-wrap ta-c">
						<a class="btn normal large btn-back" href="javascript:void(0);">목록으로 돌아가기</a>
					</div>
					<!-- // RE : .btn-wrap  마크업 추가 -->
                </div>
            </div>
            <?}?>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
var $getSphere = '<?=$_REQUEST['sphere']?>';
$('.btn-back').click(function(e) {
    e.preventDefault();
    location.href = "/collab/parts/parts_list?&sphere=" + $getSphere;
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
            url: '/collab/parts/proc/proc_parts',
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
</script>