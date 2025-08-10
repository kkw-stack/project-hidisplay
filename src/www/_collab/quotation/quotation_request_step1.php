<? include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php

@$tm_seq = $_SESSION['tm_seq'];
if (empty($tm_seq)) {
    page_move('/collab/member/login', '로그인을 해주세요.');
};

$seq = $_REQUEST['seq'];
if (empty($seq)) {
    page_move('/', '잘못된 접근입니다.');
}

$type = $_SESSION['member_info']['tm_refPartner'];

$query = "select * from tbl_quotation_request as A 
				join tbl_partner as B on A.tq_pseq=B.tp_seq
				join tbl_member as E on A.tq_mseq=E.tm_seq
where tq_seq = {$seq} and tq_mseq = '{$_SESSION['tm_seq']}'";
$rq_data = _MQ($query);
if (empty($rq_data)) {
    page_move('/', '잘못된 접근입니다.');
}
$step = 1;

if(!empty($rq_data['tq_pfseq'])) {
    $query = "select * , tpf.tp_seq as tpf_seq , tp.tp_seq as part_seq , tpf.tp_thumbnail as tpf_thumbnail from tbl_portfolio tpf join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq   where tpf.tp_seq = '{$rq_data['tq_pfseq']}' ";
    $po_data = _MQ($query);
}
?>
    <div id="container" class="container my-page request custom">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">나의 견적요청</h2>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <?if(!empty($po_data)){?>
                        <div class="contract-client" style="margin-bottom: 20px;">
                            <div class="request-info-wrap">
                                <div class="flex-between">
                                    <div class="info-area">
                                        <div class="img-area">
                                            <img src="<?=$po_data['tp_logo']?>" alt="">
                                        </div>
                                        <div class="request-data-list">
                                            <p  style="cursor: pointer" onclick="location.href='/collab/partner/partner_view?seq=<?=$po_data['part_seq']?>'" class="client"><?=$po_data['tp_name']?></p>
                                            <span class="client-place" style="cursor: pointer" onclick="location.href='/collab/portfolio/portfolio_view?seq=<?=$po_data['tpf_seq']?>'"><?=$po_data['tp_title']?></span>
                                            <dl>
                                                <dt>업종</dt>
                                                <dd><?=$config['tp_business'][$po_data['tp_business']]?></dd>
                                            </dl>
                                            <dl>
                                                <dt>기술</dt>
                                                <dd><?=$config['tp_skill'][$po_data['tp_skill']]?></dd>
                                            </dl>
                                            <dl>
                                                <dt>고객사</dt>
                                                <dd><?=$po_data['tp_client']?></dd>
                                            </dl>
                                        </div>
                                    </div>
                                    <div class="info-area">
                                        <div class="img-wrap">
                                            <img src="<?=$po_data['tpf_thumbnail']?>" alt=""
                                                 class="img">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?}?>
                    <div class="fieldset">
                        <div class="estimate-info-wrap">
                            <div class="estimate-check-wrap">
                                <div class="item-list-wrap max-390">
                                    <div class="item-list estimate">
                                        <div class="title-wrap">
                                            <h3 class="title">견적요청 정보</h3>
                                        </div>
                                        <div class="data-list-wrap">
                                            <dl>
                                                <dt>요청일시</dt>
                                                <dd><?= substr($rq_data['tq_regdate'], 0, 10) ?></dd>
                                            </dl>
                                            <dl>
                                                <dt>문의업종</dt>
                                                <dd><?= $rq_data['tq_type'] ?></dd>
                                            </dl>
                                            <? if (!empty($rq_data['tq_price'])) { ?>
                                                <dl>
                                                    <dt>예산</dt>
                                                    <dd><?= $rq_data['tq_price'] ?>만원</dd>
                                                </dl>
                                            <? } ?>
                                            <? if (!empty($rq_data['tq_address'])) { ?>
                                                <dl>
                                                    <dt>주소</dt>
                                                    <dd><?= $rq_data['tq_address'] ?>
                                                        / <?= $rq_data['tq_address_sub'] ?></dd>
                                                </dl>
                                            <? } ?>
                                            <dl>
                                                <dt>형태</dt>
                                                <dd><? if ($rq_data['tq_order_type'] == 1) { ?>구매<? } else { ?>렌탈<? } ?></dd>
                                            </dl>
                                            <? if (!empty($rq_data['tq_date'])) { ?>
                                                <dl>
                                                    <dt>설치희망</dt>
                                                    <dd><?= substr($rq_data['tq_date'], 0, 10) ?></dd>
                                                </dl>
                                            <? } ?>
                                            <? if (!empty($rq_data['tq_cl_date'])) { ?>
                                                <dl>
                                                    <dt>견적희망</dt>
                                                    <dd><?= substr($rq_data['tq_cl_date'], 0, 10) ?></dd>
                                                </dl>
                                            <? } ?>
                                            <? if (!empty($rq_data['tq_file1_name']) || !empty($rq_data['tq_file2_name'])) { ?>
                                                <dl>
                                                    <dt>첨부파일</dt>
                                                    <dd>
                                                        <? if (!empty($rq_data['tq_file1_name'])) { ?>
                                                            <button type="button" class="btn underline"
                                                                    onclick="location.href='/collab/file_down?file=<?= $rq_data['tq_file1'] ?>'"><?= $rq_data['tq_file1_name'] ?> </button>
                                                            <br>
                                                        <? } ?>
                                                        <? if (!empty($rq_data['tq_file2_name'])) { ?>
                                                            <button type="button" class="btn underline"
                                                                    onclick="location.href='/collab/file_down?file=<?= $rq_data['tq_file2'] ?>'"><?= $rq_data['tq_file2_name'] ?> </button>
                                                        <? } ?>
                                                    </dd>
                                                </dl>
                                            <? } ?>

                                            <? if (!empty($rq_data['tq_content'])) { ?>
                                                <div class="field">
                                                    <span class="label">견적 요청 내용</span>
                                                    <div class="insert">
                                                    <textarea class="textarea"
                                                              readonly><?= $rq_data['tq_content'] ?></textarea>
                                                    </div>
                                                </div>
                                            <? } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-list-wrap">
                                    <div class="item-list estimate">
                                        <div class="title-wrap">
                                            <h4 class="title">견적 대기중</h4>
                                        </div>
                                        <div class="contract-form-wrap" style="text-align: center">
                                            견적 대기중
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-area ta-c">
                            <a href="/collab/quotation/quotation_list" class="btn large normal">목록으로 돌아가기</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>