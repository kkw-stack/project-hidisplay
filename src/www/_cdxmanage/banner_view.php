<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['banner'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_banner where tb_seq = {$seq} and status ='Y'";
    $data = _MQ($query);

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='배너 상세조회 || 조회배너 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

}
?>


<style>
    th{background:#eee;}
    .itext{
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    input{
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio]{
        vertical-align: middle;
    }
    label{vertical-align:sub;}
    .fa-warning{color:#ff9900;}

</style>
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
                <h2>🖼️ 배너 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li><span>배너 관리</span></li>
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
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/bannerProc.php">
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">배너 타이틀</th>
                                    <td class="col-sm-5"  style="text-align: center !important;">
                                        <textarea id="tb_title" name="tb_title"class="form-control"><?=$data['tb_title']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">배너 서브 타이틀</th>
                                    <td class="col-sm-5"  style="text-align: center !important;">
                                        <textarea id="tb_sub_title" name="tb_sub_title"class="form-control"><?=$data['tb_sub_title']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">버튼명</th>
                                    <td class="col-sm-5"  style="text-align: center !important;">
                                        <textarea id="tb_button_title" name="tb_button_title"class="form-control"><?=$data['tb_button_title']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tb_show" id="tb_show1" value="Y"  <?if($data['tb_show']=="Y" || empty($data['tb_show'])){?>checked<?}?>>
                                            <label for="tb_show1"><em></em>노출</label>
                                            <input type="radio" name="tb_show" id="tb_show2" value="N" <?if($data['tb_show']=="N"){?>checked<?}?>>
                                            <label for="tb_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">배너 URL</th>
                                    <td class="col-sm-5"  style="text-align: center !important;">
                                        <input type="text" name="tb_url"  value="<?=$data['tb_url']?>" class="form-control">
                                    </td>
                                </tr>
                            </table>

                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">WEB</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($data['tb_thumb_web'])){?>
                                            <p style="padding:10px;">
                                                <?if(strpos($data['tb_thumb_web'],'.mp4')){?>
                                                    <video width="100" autoplay loop muted>
                                                        <source src="<?=$data['tb_thumb_web']?>" type="video/mp4">
                                                    </video>
                                                <?}else{?>
                                                    <img src="<?=$data['tb_thumb_web']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                                <?}?>
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tb_thumb_web" id="tb_thumb_web" class="form-control" style="width:300px;">
                                        </p>
										<i class="fa fa-warning"></i> <?=ini_get("upload_max_filesize")?>이하의 파일만 업로드 가능합니다.<br/>
										<i class="fa fa-warning"></i> 3840x860 픽셀
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">MOBILE</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($data['tb_thumb_mobile'])){?>

                                            <p style="padding:10px;">
                                                <?if(strpos($data['tb_thumb_mobile'],'.mp4')){?>
                                                    <video width="100" autoplay loop muted>
                                                        <source src="<?=$data['tb_thumb_mobile']?>" type="video/mp4">
                                                    </video>
                                                <?}else{?>
                                                    <img src="<?=$data['tb_thumb_mobile']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                                <?}?>
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tb_thumb_mobile" id="tb_thumb_mobile" class="form-control" style="width:300px;"> 
                                        </p>
										<i class="fa fa-warning"></i> <?=ini_get("upload_max_filesize")?>이하의 파일만 업로드 가능합니다.<br/>
										<i class="fa fa-warning"></i> 1017 x330 픽셀
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-5">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
														<span class="input-group-addon" style="border-width:1px;">
															<i class="fa fa-calendar" aria-hidden="true"></i>
														</span>
                                                <input type="text" readonly="" class="form-control" name="regdate" value="<?=$data['regdate']?substr($data['regdate'],0,10):date('Y-m-d')?>" id="regdate" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</span>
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
            CKEDITOR.replace('tn_content1', {
                height: 200
            });


            $('#btn-save').click(function(){
                var form = $('#view_form')[0];
                var data = new FormData(form);
                fn_ajax("/cdxmanage/proc/proc_banner", data);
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