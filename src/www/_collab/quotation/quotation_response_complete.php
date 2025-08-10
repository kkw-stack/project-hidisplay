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

$query = "select * from tbl_quotation_request where tq_seq = {$seq}";
$rq_data = _MQ($query);
$query = "select * from tbl_quotation_request_step1 where ts1_tqseq = {$seq}";
$ts1_data = _MQ($query);

$step =1 ;
?>
    <div id="container" class="container request custom">
        <div id="content">
            <div class="content-header weight">
                <div class="header-wrap">
					<div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">견적 회신하기</h2>
                    <div class="location">
                        <a href="javascript:void(0)" class="home"><i class="ico home" title="HOME"></i></a>
                        <a href="javascript:void(0)">견적 회신하기</a>
                        <span class="current">맞춤형</span>
                    </div>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">

                    <div class="estimate-info-wrap">
                        <div class="title-wrap">
                            <h3 class="title">
                                <span class="fc-red">고객이 귀사의 견적을 기다립니다.</span>
                            </h3>
                            <dl>
                                <dt>견적 요청일시</dt>
                                <dd><?=substr($rq_data['tq_regdate'],0,16)?></dd>
                            </dl>
                        </div>
                        <div class="estimate-check-wrap">

                            <div class="item-list-wrap">
                                <div class="item-list estimate">
                                    <div class="title-wrap">
                                        <h4 class="title">고객 정보</h4>
                                    </div>
                                    <div class="enterprise-info-wrap flex-center">
                                        <div class="img-area">
                                            <img src="https://hanbom.com/@resource/images/common/logo_02.png" alt="한봄스튜디오">
                                        </div>
                                        <h3 class="name">한봄스튜디오</h3>
                                    </div>
                                    <div class="data-list-wrap">
                                        <dl>
                                            <dt>전화번호</dt>
                                            <dd><?=$enc->decrypt($rq_data['tq_cl_phone'])?></dd>
                                        </dl>
                                        <dl>
                                            <dt>이메일</dt>
                                            <dd><?=$enc->decrypt($rq_data['tq_cl_email'])?></dd>
                                        </dl>
                                        <dl>
                                            <dt>업종</dt>
                                            <dd><?=$rq_data['tq_ptn_type1']?>/<?=$rq_data['tq_ptn_type2']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>사업자등록번호</dt>
                                            <dd><?=$rq_data['tq_ptn_business_number']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>대표자명</dt>
                                            <dd><?=$rq_data['tq_ptn_name']?></dd>
                                        </dl>
                                    </div>
                                    <div class="title-wrap">
                                        <h3 class="title">견적요청 정보</h3>
                                    </div>
                                    <div class="data-list-wrap">
                                        <dl>
                                            <dt>요청일시</dt>
                                            <dd>2022.04.05 12:00</dd>
                                        </dl>
                                        <dl>
                                            <dt>문의업종</dt>
                                            <dd><?=$rq_data['tq_type']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>예산</dt>
                                            <dd><?=$rq_data['tq_price']?>만원</dd>
                                        </dl>
                                        <dl>
                                            <dt>설치 주소</dt>
                                            <dd><?=$rq_data['tq_address']?> / <?=$rq_data['tq_address_sub']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>형태</dt>
                                            <dd><?if($rq_data['tq_order_type']==1){?>구매<?}else{?>렌탈<?}?></dd>
                                        </dl>
                                        <dl>
                                            <dt>설치희망</dt>
                                            <dd><?=substr($rq_data['tq_date'],0,10)?></dd>
                                        </dl>
                                        <dl>
                                            <dt>견적희망</dt>
                                            <dd><?=substr($rq_data['tq_cl_date'],0,10)?></dd>
                                        </dl>
                                        <div class="field">
                                            <div class="insert">
                                                    <textarea class="textarea" disabled><?=$rq_data['tq_content']?></textarea>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <?if(!empty($rq_data['tq_file1_name'])){?>
                                                <div class="insert">
                                                    <div class="input-wrap with-btn">
                                                        <input type="text" class="input-text medium" value="<?=$rq_data['tq_file1_name']?>" disabled>
                                                        <button class="btn dark medium" type="button" onclick="location.href='/collab/file_down?file=<?=$data['tq_file1']?>'">다운로드</button>
                                                    </div>
                                                </div>
                                            <?}?>
                                            <?if(!empty($rq_data['tq_file2_name'])){?>
                                                <div class="insert">
                                                    <div class="input-wrap with-btn">
                                                        <input type="text" class="input-text medium" value="<?=$rq_data['tq_file2_name']?>" disabled>
                                                        <button class="btn dark medium" type="button" onclick="location.href='/collab/file_down?file=<?=$data['tq_file2']?>'">다운로드</button>
                                                    </div>
                                                </div>
                                            <?}?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-list-wrap">
                                <form class="form" id="view_form">
                                    <div class="item-list estimate">
                                        <div class="title-wrap">
                                            <h4 class="title">견적회신 정보</h4>
                                        </div>
                                        <div class="contract-form-wrap">
                                            <div class="data-list-wrap">
                                                <dl>
                                                    <dt>견적일시</dt>
                                                    <dd><?=substr($ts1_data['ts1_regdate'],0,10)?></dd>
                                                </dl>
                                                <dl>
                                                    <dt>총 견적 금액</dt>
                                                    <dd><?=$ts1_data['ts1_price']?></dd>
                                                </dl>
                                                <dl>
                                                    <dt></dt>
                                                    <dd>부가세 <?=$ts1_data['ts1_type']?'포함':'별도';?></dd>
                                                </dl>
                                                <dl>
                                                    <dt><button class="btn dark medium">상세 견적서 미리보기</button></dt>
                                                </dl>
                                            </div>
                                            <div class="field">
                                                <span class="label">문의 내용</span>
                                                <div class="insert">
                                                    <textarea class="textarea" disabled><?=$ts1_data['ts1_content']?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-area">
                                        <button class="btn dark large full" type="button" id="btn_save">견적 완료></button>
                                    </div>
                                </form>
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
            // location.href='/collab/member/customer_mypage';
        }
    }
</script>
