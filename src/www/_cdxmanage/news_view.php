<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['news'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_news where tn_seq = {$seq} and status ='Y'";
    $data = _MQ($query);

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }

    $tn_categori = explode(',',$data['tn_categori']);
    $tn_industry = explode(',',$data['tn_industry']);
    $tn_product = explode(',',$data['tn_product']);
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

    input[type=radio],input[type=checkbox]{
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
                <h2><i class="fas fa fa-external-link-alt"></i> 뉴스캐스트 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>뉴스캐스트 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-12">
                    <div class="panel-heading">
                        <h2 class="panel-title"><?=$type?></h2>
                    </div>
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/bannerProc.php">
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-5">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:20%;">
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
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tn_show" id="tn_show1" value="Y"  <?if($data['tn_show']=="Y" || empty($data['tn_show'])){?>checked<?}?>>
                                            <label for="tn_show1"><em></em>노출</label>
                                            <input type="radio" name="tn_show" id="tn_show2" value="N" <?if($data['tn_show']=="N"){?>checked<?}?>>
                                            <label for="tn_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">파트너 노출</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tn_p_show" id="tn_p_show1" value="Y" <?if($data['tn_p_show']=="Y" || empty($data['tn_p_show'])){?>checked<?}?>>
                                            <label for="tn_p_show1"><em></em>노출</label>
                                            <input type="radio" name="tn_p_show" id="tn_p_show2" value="N" <?if($data['tn_p_show']=="N"){?>checked<?}?>>
                                            <label for="tn_p_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">타입</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tn_type" id="tn_type1" value="1"  <?if($data['tn_type']=="1" || $data['tn_type']==''){?>checked<?}?>>
                                            <label for="tn_type1"><em></em>내부작성</label>
                                            <input type="radio" name="tn_type" id="tn_type2" value="2" <?if($data['tn_type']=="2"){?>checked<?}?>>
                                            <label for="tn_type2"><em></em>외부링크</label>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">분류</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <?foreach($config['tn_categori'] as $key =>$val){?>
                                                <input type="checkbox" name="tn_categori[]" id="tn_categori<?=$key?>" value="<?=$key?>" <?if(in_array($key,$tn_categori)){?>checked<?}?> >
                                                <label for="tn_categori<?=$key?>"><em></em><?=$val?></label>
                                            <?}?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">산업</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                             <?foreach($config['tn_industry'] as $key =>$val){?>
                                                 <input type="checkbox" name="tn_industry[]" id="tn_industry<?=$key?>" value="<?=$key?>" <?if(in_array($key,$tn_industry)){?>checked<?}?> >
                                                 <label for="tn_industry<?=$key?>"><em></em><?=$val?></label>
                                             <?}?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">제품</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <?foreach($config['tn_product'] as $key =>$val){?>
                                                <input type="checkbox" name="tn_product[]" id="tn_product<?=$key?>" value="<?=$key?>" <?if(in_array($key,$tn_product)){?>checked<?}?> >
                                                <label for="tn_product<?=$key?>"><em></em><?=$val?></label>
                                            <?}?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">버튼명 지정</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <?foreach($config['tn_product'] as $key =>$val){?>
                                                <input type="radio" name="tn_btn_name" id="tn_btn_name<?=$key?>"  value="<?=$key?>" <?if($data['tn_btn_name']=='' && $key==1){echo "checked";}?> <?if($key==$data['tn_btn_name'] && !empty($seq)){?>checked<?}?> >
                                                <label for="tn_btn_name<?=$key?>"><em></em><?=$val?></label>
                                            <?}?>
                                        </span>
                                    </td>
                                </tr>
                                <tr id="OUT" class="link_area">
                                    <th class="col-sm-1" style="text-align: center !important;">원문 URL</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="tn_link" name="tn_link"  value="<?=$data['tn_link']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr id="OUT" class="link_area">
                                    <th class="col-sm-1" style="text-align: center !important;">Eloqua URL</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="tn_eq_link" name="tn_eq_link"  value="<?=$data['tn_eq_link']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr class="link_area">
                                    <th class="col-sm-1" style="text-align: center !important;">출처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="tn_source" name="tn_source"  value="<?=$data['tn_source']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일 (PC)</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($data['tn_thumbnail'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$data['tn_thumbnail']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tn_thumbnail" id="tn_thumbnail" class="form-control" style="width:300px;" accept="image/*"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 436 x 320 이미지</i>
                                        </p>
                                    </td>
                                </tr>
<!--                                <tr>-->
<!--                                    <th class="col-sm-1" style="text-align: center !important;">썸네일 (MO)</th>-->
<!--                                    <td class="col-sm-5"  style="text-align: left !important;">-->
<!---->
<!--                                        --><?//if(!empty($data['tn_m_thumbnail'])){?>
<!--                                            <p style="padding:10px;">-->
<!--                                                <img src="--><?//=$data['tn_m_thumbnail']?><!--" alt="" style="width:100px;cursor:pointer" class="onHonverImg">-->
<!--                                            </p>-->
<!--                                        --><?//}?>
<!--                                        <p style="padding:10px;">-->
<!--                                            <input type="file" name="tn_m_thumbnail" id="tn_m_thumbnail" class="form-control" style="width:300px;" accept="image/*"> <br/>-->
<!--                                            <i class="fa fas fa-warning"> 권장사이즈 343 x 252 이미지</i>-->
<!--                                        </p>-->
<!--                                    </td>-->
<!--                                </tr>-->
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">제목</th>
                                    <td class="col-sm-15"  style="text-align: center !important;">
                                        <input type="text" id="tn_title" name="tn_title"  value='<?=$data['tn_title']?>' class="form-control">
                                    </td>
                                </tr>
                                <tr id="IN" class="link_area"  >
                                    <th class="col-sm-1" style="text-align: center !important;">비노출 본문 작성</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <textarea id="tn_list_content" name="tn_list_content"  style="height:200px; width:100%"><?=$data['tn_list_content']?></textarea>
                                    </td>
                                </tr>
                                <tr id="IN" class="link_area"  >
                                    <th class="col-sm-1" style="text-align: center !important;"> 내용</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <textarea id="tn_content" name="tn_content"  style="height:200px; width:100%"><?=$data['tn_content']?></textarea>
                                    </td>
                                </tr>

                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 이전 </button>
                                <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> <?=$type?></button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            seq = '<?=$seq?>';
            $('[name="tn_type"]').click(function(){
                // val = $(this).val();
                // $('.link_area').hide();
                // $('#'+val).show();
            })
            $('.btn-go-list').click(function(){
                history.back();
            })

            jQuery.viewImage({
                'target': '.onHonverImg'
            });

            CKEDITOR.replace('tn_content', {
                height: 200
            });

            $('#btn-save').click(function(){
                var ta_content = CKEDITOR.instances['tn_content'].getData();
                var form = $('#view_form')[0];
                var data = new FormData(form);
                data.append('tn_content', ta_content);
                fn_ajax("/cdxmanage/proc/proc_news", data);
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