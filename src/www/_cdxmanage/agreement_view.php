<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
if(!admin_auth_check($config['site_auth']['agreement'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_agreement where ta_seq = {$seq} and status ='Y' ";
    $data = _MQ($query);

    if($data['ta_type']==1){
        $log_title = '이용 약관';
    }else if($data['ta_type']==2){
        $log_title = '개인정보처리방침 약관';
    }else if($data['ta_type']==3){
        $log_title = '이메일 무단 수집 거부 약관';
    }

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='{$log_title} 상세조회 || 조회{$log_title} : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }
}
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
                <h2><i class="fas fa fa-external-link-alt"></i> 약관 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>약관 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-10">
                    <div class="panel-heading">
                        <h2 class="panel-title"></h2>
                        <div class="panel-actions">
                            <button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

                        </div>

                        <h2 class="panel-title"><?=$type?></h2>
                    </div>
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data" >
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <th class="col-sm-1" style="text-align: center !important;">구분</th>
                                <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="ta_type" id="tn_show1" value="1"  <?if($data['ta_type']=="1" || empty($data)){?>checked<?}?>>
                                            <label for="tn_show1"><em></em>이용 약관</label>
                                            <input type="radio" name="ta_type" id="tn_show2" value="2" <?if($data['ta_type']=="2"){?>checked<?}?>>
                                            <label for="tn_show2"><em></em>개인정보처리방침 약관</label>
                                             <input type="radio" name="ta_type" id="tn_show2" value="3" <?if($data['ta_type']=="3"){?>checked<?}?>>
                                            <label for="tn_show2"><em></em>이메일 무단수집 거부 약관</label>
                                        </span>
                                </td>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="ta_show" id="ta_show1" value="Y"  <?if($data['ta_show']=="Y" || $data['ta_show']==''){?>checked<?}?>>
                                            <label for="ta_show1"><em></em>노출</label>
                                            <input type="radio" name="ta_show" id="ta_show2" value="N" <?if($data['ta_show']=="N"){?>checked<?}?>>
                                            <label for="ta_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">버전</th>
                                    <td class="col-sm-5"  style="text-align: center !important;">
                                        <input type="text" id="ta_ver" name="ta_ver" value='<?=$data['ta_ver']?>' class="form-control">
                                    </td>
                                    
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;"> 내용</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <textarea id="ta_content" name="ta_content"  style="height:200px; width:100%"><?=$data['ta_content']?></textarea>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> <?=$type?> 하기</button>
                                <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            seq = '<?=$seq?>';
            $('.btn-go-list').click(function(){
                history.back();
            })

            jQuery.viewImage({
            'target': '.onHonverImg'
            });
            
            CKEDITOR.replace('ta_content', {
                height: 200
            });

            $('#btn-save').click(function(){
                var ta_content = CKEDITOR.instances['ta_content'].getData();
                var form = $('#view_form')[0];
                var data = new FormData(form);
                data.append('ta_content', ta_content);
                fn_ajax("/cdxmanage/proc/proc_agreement", data);
            })
            function fn_callBack(data){
                alert(data.msg);
                if(data.code){
                    if(seq==''){
                        history.back();
                    }else{
                        location.reload();
                    }
                }
            }
        </script>