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
                                        <h3 class="title">견적요청 정보</h3>
                                    </div>
                                    <div class="data-list-wrap">
                                        <dl>
                                            <dt>문의사</dt>
                                            <dd>2022.04.05 12:00</dd>
                                        </dl><br>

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
                                            <dt>주소</dt>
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
                                <div class="item-list estimate">
                                    <div class="title-wrap">
                                        <h4 class="title">회신대기중</h4>
                                    </div>
                                    <div class="contract-form-wrap" style="text-align: center">
                                        회신대기중
                                    </div>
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
        fn_ajax("/collab/quotation/proc/proc_qutation_request_step2", data);
    })
    function fn_callBack(data){
        alert(data.msg);
        if(data.code){
            // location.href='/collab/member/customer_mypage';
        }
    }
</script>


