<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
$seq = $_REQUEST['seq'];
$query ="select * from tbl_qna where tq_seq = '{$seq}' and tq_mnum = '{$_SESSION['tm_seq']}'";
$data = _MQ($query);

?>

    <div id="container" class="container news">
        <div id="content">
            <div class="content-header">
                <div class="header-wrap">
					<div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">문의상세</h2>
                </div>
            </div>

            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" id="view_form">
                        <fieldset class="fieldset">
                            <div class="contract-client">
                                <div class="contract-form-wrap">
                                    <div class="field-wrap">
                                        <div class="field">
                                            <span class="label">문의 유형</span>
                                            <div class="insert">
                                                <textarea class="textarea" name="tq_content" disabled><?=$get_tq_type[$data['tq_type']]?></textarea>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">답변 일시</span>
                                            <div class="insert">
                                                <textarea class="textarea"  name="tq_content" disabled><?=str_replace('-',',',substr($data['tq_regdate'],0,10))?></textarea>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">문의 내용</span>
                                            <div class="insert">
                                                <textarea class="textarea"  style="height: 300px" name="tq_content" disabled><?=$data['tq_content']?></textarea>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">답변 내용</span>
                                            <div class="insert">
                                                <textarea class="textarea"  style="height: 300px" name="tq_content" disabled><?=$data['tq_reContent']?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="btn-area ta-c">
                                <button class="btn large dark" id="btn_save" type="button" onclick="location.href='/collab/member/my_qna_list'">목록으로</button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>