<?include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php


@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/collab/member/login','로그인을 해주세요.');
};

$seq = $_REQUEST['seq'];
if(empty($seq)){
    page_move('/','잘못된 접근입니다.');
}

$type = $_SESSION['member_info']['tm_refPartner'];

$query = "select * from tbl_quotation_request where tq_seq = {$seq} and tq_pseq = '{$_SESSION['member_info']['tm_refPartner']}'";
$rq_data = _MQ($query);
if(empty($rq_data)){
    page_move('/','잘못된 접근입니다.');
}

$query = "select * from tbl_member where tm_seq = {$rq_data['tq_mseq']}";
$m_data = _MQ($query);
$step =1 ;
if(!empty($rq_data['tq_pfseq'])) {
    $query = "select * , tpf.tp_seq as tpf_seq , tp.tp_seq as part_seq , tpf.tp_thumbnail as tpf_thumbnail from tbl_portfolio tpf join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq   where tpf.tp_seq = '{$rq_data['tq_pfseq']}' ";
    $po_data = _MQ($query);
}
?>
    <div id="container" class="container request custom">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
                    <div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside"><?=$rq_data['tq_request_type']==1?$rq_data['tq_ptn_cname']:'개인'?>_<?if($rq_data['tq_order_type']==1){?>구매<?}else{?>렌탈<?}?>
                        <span>_<?=$rq_data['tq_price']?>만원</span>
                    </h2>
                    <!-- [D] RE: .location 클래스명 삭제
                   <div class="location">
                       <a href="javascript:void(0)" class="home"><i class="ico home" title="HOME"></i></a>
                       <a href="javascript:void(0)">견적 회신하기</a>
                       <span class="current">맞춤형</span>
                   </div>-->

                    <div class="notification"> <!-- RE: .title-wrap -> .notification 마크업 수정 -->
                        <i class="ico notice_02"></i>
<!--                        <span class="fc-red">--><?//=$rq_data['tq_ptn_cname']?><!--</span>에 <span class="fc-red">견적을</span> 요청 합니다.-->

                            <span>견적 요청일시: </span>
                            <span class="fc-red"><?=substr($rq_data['tq_regdate'],0,10)?></span>
                    </div>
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
                    <div class="form"> <!-- [D] RE: .form 추가 -->
                        <div class="fieldset"> <!-- [D] RE: .fieldset 추가 -->
                            <div class="estimate-info-wrap">
                                <!-- [D] RE: 삭제
                                <div class="title-wrap">
                                    <h3 class="title">
                                        <span class="fc-red">고객이 귀사의 견적을 기다립니다.</span>
                                    </h3>
                                    <dl>
                                        <dt>견적 요청일시</dt>
                                        <dd>2022.04.05 12:00</dd>
                                    </dl>
                                </div> -->
                                <div class="estimate-check-wrap">
                                    <div class="item-list-wrap max-390"> <!-- [D] RE: .max-390 클래스명 추가  -->
                                        <div class="item-list estimate">
                                            <div class="title-wrap">
                                                <h4 class="title">고객 정보</h4>
                                            </div>
                                            <!-- [D] RE: 삭제
                                            <div class="enterprise-info-wrap flex-center">
                                                <div class="img-area">
                                                    <img src="https://hanbom.com/@resource/images/common/logo_02.png" alt="한봄스튜디오">
                                                </div>
                                                <h3 class="name">한봄스튜디오</h3>
                                            </div>
                                            -->
                                            <div class="data-list-wrap">
                                                <dl>
                                                    <?if($rq_data['tq_request_type']==1){?>
                                                    <dt>기업명_이름</dt>
                                                    <dd><?=$rq_data['tq_ptn_cname']."_".$rq_data['tq_cl_name']?></dd>
                                                    <?}else{?>
                                                        <dt>이름</dt>
                                                        <dd><?=$rq_data['tq_cl_name']?></dd>
                                                    <?}?>
                                                </dl>
                                                <dl>
                                                    <dt>전화번호</dt>
                                                    <dd><?=$enc->decrypt($rq_data['tq_cl_phone'])?></dd>
                                                </dl>
                                                <dl>
                                                    <dt>이메일</dt>
                                                    <dd><?=$enc->decrypt($rq_data['tq_cl_email'])?></dd>
                                                </dl>
                                                <?if($rq_data['tq_request_type']==1){?>
                                                <dl>
                                                    <dt>업종</dt> <!-- [D] RE: 업종 -> 산업 문구수정 -->
                                                    <dd><?=$rq_data['tq_ptn_type1']?></dd>
                                                </dl>
                                                <dl>
                                                    <dt>사업자등록번호</dt>
                                                    <dd><?=$rq_data['tq_ptn_business_number']?></dd>
                                                </dl>
                                                <dl> <!-- [D] RE: 추가 -->
                                                    <dt>대표자명</dt>
                                                    <dd><?=$rq_data['tq_ptn_name']?></dd>
                                                </dl>
                                                <?}?>
                                            </div>
                                        </div>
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
                                        <form class="form" id="view_form">
                                        <div class="item-list estimate">
                                            <div class="title-wrap">
                                                <h4 class="title">견적 확인</h4>
                                            </div>
                                            <!-- <div class="contract-form-wrap">  [D] RE: .contract-form-wrap 삭제 -->
                                            <div class="field">
                                                <span class="label">총견적</span>
                                                <div class="insert">
                                                    <div class="input-wrap with-text">
                                                        <input type="text" onkeyup="inputNumberFormat(this)" class="input-text medium" name="ts1_price" placeholder="견적을 입력해주세요."> <!-- [D] RE: .small -> .medium 수정 , .ta-r 삭제, placeholder 추가 -->
                                                        <span class="text">원</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field">
                                                <span class="label">부가세</span>
                                                <div class="insert">
                                                    <div class="select-group">
                                                        <input type="radio" id="taxInc" name="ts1_type" value="1" checked>
                                                        <label for="taxInc" class="btn medium light">포함</label>
                                                        <input type="radio" id="taxApart"name="ts1_type" value="2">
                                                        <label for="taxApart" class="btn medium light">별도</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field">
                                                <span class="label">상세 견적서</span>
                                                <div class="insert">
                                                    <div class="file-wrap">
                                                        <div class="file-upload">
                                                            <div class="file-input">
                                                                <button type="button" class="btn medium dark">파일 첨부</button> <!-- [D] RE: 파일찾기 -> 파일 첨부 문구 수정 -->
                                                                <input type="file" name="ts1_file" class="file-hidden"
                                                                       onchange="javascript: document.getElementById('fileName').value = this.value">
                                                            </div>
                                                            <input type="text" id="fileName" class="file-text" readonly="" placeholder="10MB이하 PDF파일 업로드 가능">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field">
                                                <span class="label">추가 회신 내용</span>
                                                <div class="insert">
                                                    <textarea class="textarea" placeholder="300자 이내로 입력해주세요." name="ts1_content" maxlength="300"></textarea>  <!-- [D] RE: placeholder , maxlength 추가 -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-area ta-c">
                                    <a href="/collab/quotation/quotation_list" class="btn large normal">목록으로 돌아가기</a>
                                    <button class="btn large dark" type="button" id="btn_save">견적 전달</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    $('#btn_save').click(function(){
        var form = $('#view_form')[0];
        var data = new FormData(form);
        data.append('tq_seq', '<?=$seq?>');
        fn_ajax("/collab/quotation/proc/proc_qutation_response_step1", data);
    })
    function fn_callBack(data){
        alert(data.msg);
        if(data.code){
            location.href='/collab/quotation/quotation_list';
        }
    }

    function inputNumberFormat(obj) {
        obj.value = comma(uncomma(obj.value));
    }

    function comma(str) {
        str = String(str);
        return str.replace(/(\d)(?=(?:\d{3})+(?!\d))/g, '$1,');
    }

    function uncomma(str) {
        str = String(str);
        return str.replace(/[^\d]+/g, '');
    }
</script>
