<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['popup'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_popup where tp_seq = {$seq} and status = 'Y' ";
    $data = _MQ($query);

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='팝업 상세조회 || 조회팝업 : ".$seq ." ',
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
                <h2><i class="fas fa fa-external-link-alt"></i> 팝업 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>회원 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-10">
                    <div class="panel-heading">
                        <h2 class="panel-title"></h2>
                        <div class="panel-actions">
                            <button class="btp btp-xs btp-go-list btp-primary"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

                        </div>

                        <h2 class="panel-title"><?=$type?></h2>
                    </div>
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/bannerProc.php">
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">제목</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="tp_title" name="tp_title"  value='<?=$data['tp_title']?>' class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출 시작</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
														<span class="input-group-addon" style="border-width:1px;">
															<i class="fa fa-calendar" aria-hidden="true"></i>
														</span>
                                                <input type="text" readonly="" class="form-control" name="tp_sdate" value="<?=$data['tp_sdate']?substr($data['tp_sdate'],0,10):date('Y-m-d')?>" id="tp_sdate" placeholder="작성일자">
                                            </div>
                                        </div>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">노출 종료</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
														<span class="input-group-addon" style="border-width:1px;">
															<i class="fa fa-calendar" aria-hidden="true"></i>
														</span>
                                                <input type="text" readonly="" class="form-control" name="tp_edate" value="<?=$data['tp_edate']?substr($data['tp_edate'],0,10):date('Y-m-d')?>" id="tp_edate" placeholder="작성일자">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">타입</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tp_type" id="tp_type1" value="NEW"  <?if($data['tp_type']=="NEW" || empty($data) || $data['tp_type']==''){?>checked<?}?>>
                                            <label for="tp_type1"><em></em>새창 링크</label>
                                            <input type="radio" name="tp_type" id="tp_type2" value="IN" <?if($data['tp_type']=="IN"){?>checked<?}?>>
                                            <label for="tp_type2"><em></em>이동 페이지</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr id="OUT" class="link_area" <?if($data['tp_type']=="IN" || empty($data)){?> style="display: none"<?}?>>
                                    <th class="col-sm-1" style="text-align: center !important;">링크</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="tp_link" name="tp_link"  value="<?=$data['tp_link']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr id="IN" class="link_area" <?if($data['tp_type']=="OUT"){?>style="display: none"<?}?> >
                                    <th class="col-sm-1" style="text-align: center !important;"> 내용</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <textarea id="tp_content" name="tp_content"  style="height:200px; width:100%"><?=$data['tp_content']?></textarea>
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($data['tp_thumbnail'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$data['tp_thumbnail']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="form-control" style="width:300px;" accept="image/*"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 300 x 210 이미지</i> 
<!--                                            <i class="fa fas fa-warning"></i> 배너 이미지는 --><?//=$upload_max_filesize?><!-- 이하의  jpg.png 파일만 가능합니다.<br/><br/>-->
<!--                                            <i class="fa fas fa-warning"></i> 플랫폼 메인 배경 이미지 권장 사이즈 1920px * 700px<br>-->
<!--                                            <i class="fa fas fa-warning"></i> CENTER 메인 배경 이미지 권장 사이즈 1920px * 700px<br>-->
<!--                                            <i class="fa fas fa-warning"></i> EXPERT 메인 권장 사이즈 648px * 454px<br>-->
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-2">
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
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y"  <?if($data['tp_show']=="Y" || empty($data['tp_show'])){?>checked<?}?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N" <?if($data['tp_show']=="N"){?>checked<?}?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btp btp-primary" id="btp-save"><i class="fas fa fa-save"></i> <?=$type?> 하기</button>
                                <button class="btp btp-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            seq = '<?=$seq?>';
            $('[name="tp_type"]').click(function(){
                // val = $(this).val();
                // $('.link_area').hide();
                // $('#'+val).show();
            })
            $('.btp-go-list').click(function(){
                history.back();
            })

            jQuery.viewImage({
                'target': '.onHonverImg'
            });

            CKEDITOR.replace('tp_content', {
                height: 200
            });

            $('#btp-save').click(function(){
                var ta_content = CKEDITOR.instances['tp_content'].getData();
                var form = $('#view_form')[0];
                var data = new FormData(form);
                data.append('tp_content', ta_content);
                fn_ajax("/cdxmanage/proc/proc_popup", data);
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