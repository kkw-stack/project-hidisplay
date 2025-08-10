<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
if (!admin_auth_check($config['site_auth']['mail_log'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$type = '등록';
if (!empty($seq)) {
    $type = '수정';
    $query = "select * from tbl_mail_send_list where tms_seq = {$seq}";
    $data = _MQ($query);

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='메일 로그 상세조회 || 조회메일 로그 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
}

unset($_REQUEST['seq']);
$subquery = http_build_query($_REQUEST);
?>
<section class="body">
    <!-- start: header -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
    <!-- end: header -->

    <div class="inner-wrapper">
        <!-- start: sidebar -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
        <!-- end: sidebar -->
        
<section role="main" class="content-body">
    <header class="page-header">
        <h2>데이터 관리 > 메일 로그 관리</h2>
    </header>

    <div class="row ">
        <section class="panel col-sm-10">
            <div class="panel-body">
                <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name='seq' value="<?= $seq ?>">
                    <input type="hidden" name='tm_isDel' value="<?= $data['tm_isDel'] ?>">
                    <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">제목</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_title']?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">수신인</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_email']?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">일시</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_regdate']?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">내용</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_content']?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">수신여부</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_status']?>
                                </span>
                            </td>
                        </tr>
                        <?if($data['tms_status']=='ERR'){?>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">에러내용</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <span>
                                    <?=$data['tms_message']?>
                                </span>
                            </td>
                        </tr>
                        <?}?>
                    </table>
                </form>
                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 이전</button>
                    </div>
                </div>
        </section>
    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
    <script>
        seq = '<?=$seq?>';
        var subquery = "<?=$subquery?>";

        $('.btn-go-list').click(function(){
            history.back();
        })

        $(document).on('click', '#btn_islock', function () {
            var form = $('#view_form')[0];
            var data = new FormData(form);
            fn_ajax("proc/proc_member_lock", data);
        });

        function fn_callBack(data) {
            alert(data.msg);
            if(data.code){
                location.reload();
            }
        }
    </script>
