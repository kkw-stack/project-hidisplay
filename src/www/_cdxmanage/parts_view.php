<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['parts'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_parts  where tp_seq = {$seq} and status = 'Y' ";
    $data = _MQ($query);

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }
    
    $area_array = explode(',',$data['tp_area']);

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='부품업체 상세조회 || 조회부품업체 : ".$seq ." ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

}

// echo('<pre>');print_r(json_decode($data['tp_field'])[0]);echo('</pre>');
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
<style>
    th {
        background: #eee;
    }

    .itext {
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

    input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio] {
        vertical-align: middle;
    }

    label {
        vertical-align: sub;
    }

    .fa-warning {
        color: #ff9900;
    }

    .img-wrap {
        height: 150px;
        width: 150px;
        display: inline-block;
        margin: 30px 0;
        padding: 14px;
    }

    .img-wrap img {
        height: 100%;
        width: 100%;
    }

    .img-wrap button {
        margin-top: 10px;
    }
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
                <h2>🧑‍🤝‍🧑 부품업체 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>부품업체 관리</span></li>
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
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data">
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <input type="hidden" name = 'tm_seq' value="<?=$data['tm_seq']?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">부품업체 이름</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_name"  value="<?=$data['tp_name']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">대표자</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_ceo"  value="<?=$data['tp_ceo']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">연락처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_phone"  value="<?=$enc->decrypt($data['tp_phone'])?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="email"  name="tp_email"  value="<?=$enc->decrypt($data['tp_email'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">분야</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tp_type">
                                            <option>분야 전체</option>
                                            <?foreach($config['parts_type'] as $key => $val){?>
                                                <option <?if($data['tp_type']==$key){?>selected<?}?> value="<?=$key?>"><?=$val?></option>
                                            <?}?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y"  <?if($data['tp_show']=="Y" || empty($data) || empty($seq)){?>checked<?}?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N" <?if($data['tp_show']=="N"){?>checked<?}?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">위치</th>
                                    <td class="col-sm-2"  style="text-align: left !important;">
                                        <input type="text" name="tp_address" class="form-control" value="<?=$data['tp_address']?>">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">상세위치</th>
                                    <td class="col-sm-2"  style="text-align: left !important;">
                                        <input type="text" name="tp_address_sub" class="form-control" value="<?=$data['tp_address_sub']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1"  style="text-align: center !important;">소개</th>
                                    <td class="col-sm-5" colspan=3   style="text-align: left !important;">
                                        <textarea id="tp_content" name="tp_content" rows="4" cols="100"><?=$data['tp_content']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                    <td class="col-sm-5"  colspan=3  style="text-align: left !important;">

                                        <?if(!empty($data['tp_thumbnail'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$data['tp_thumbnail']?>" alt="" class="onHonverImg" style="width:100px;cursor:pointer">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tp_thumbnail" class="form-control" value="<?=$data['tp_thumbnail']?>">
                                            <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="form-control" style="width:300px;" accept="image/*"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 1920 x 500 이미지</i>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">로고</th>
                                    <td class="col-sm-5" colspan=3  style="text-align: left !important;">

                                        <?if(!empty($data['tp_logo'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$data['tp_logo']?>" class="onHonverImg" alt="" style="width:100px;cursor:pointer">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tp_logo" class="form-control" value="<?=$data['tp_logo']?>">
                                            <input type="file" name="tp_logo" id="tp_logo" class="form-control" style="width:300px;" accept="image/*"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 300 x 78 이미지</i>  
                                        </p>
                                    </td>
                                </tr>
<!--                                <tr>-->
<!--                                    <th class="col-sm-1" style="text-align: center !important;">이미지</th>-->
<!--                                    <td class="col-sm-5" colspan=3 style="text-align: left !important;">-->
<!--                                        <p style="padding:10px;">-->
<!--                                            <input type="file" multiple="multiple" name="tp_image[]" id="tp_image"-->
<!--                                                   class="form-control" style="width:50%"> <br />-->
<!--                                            <i class="fa fas fa-warning"> 멀티업로드가 가능합니다.</i><br />-->
<!--                                            <i class="fa fas fa-warning"> 1200 X 600 해상도로 입력해주세요. 3장 이상 등록 바랍니다.</i>-->
<!--                                        </p>-->
<!--                                        --><?//$image_array = json_decode($data['tp_image'],'true'); ?>
<!--                                        <div class="col-md-12 preview-wrap" id="sortable"-->
<!--                                             style="text-align: left !important; padding-bottom: 40px;">-->
<!--                                            --><?//if(!empty($image_array)){?>
<!--                                                --><?//foreach ($image_array as $key => $val){?>
<!--                                                    <div class="img-wrap center">-->
<!--                                                        <img src="--><?//=$val?><!--" width="100" class="onHonverImg">-->
<!--                                                        <button tabindex="-1" data-seq="--><?//=$key?><!--"-->
<!--                                                                class="btn btn-danger btn-privew-del" type="button">삭제</button>-->
<!--                                                    </div>-->
<!--                                                --><?//}?>
<!--                                            --><?//}?>
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                </tr>-->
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
                                                <input type="text" readonly="" class="form-control" name="regdate" value="<?=$data['regdate']?substr($data['regdate'],0,10):date('Y-m-d')?>" placeholder="등록일">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2">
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

            var pw_passed = true; // 추후 벨리데이션 처리시에 해당 인자값 확인을 위해
    
            function fn_pw_check() {
                var pw = $('input[name="tm_password"]').val(); //비밀번호
                var pw2 = $('input[name="tm_password_confirm"]').val(); // 확인 비밀번호
                pw_passed = true;
                var pattern1 = /[0-9]/;
                var pattern2 = /[a-zA-Z]/;
                var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거

                if (pw.length == 0) {
                    alert("비밀번호를 입력해주세요");
                    return false;
                } else {
                    if (pw != pw2) {
                    alert("비밀번호가 일치하지 않습니다.");
                    return false;
                    }
                }

                if(/(\w)\1\1/.test(pw)){
                    alert('비밀번호는 3회이상의 연속된 문자를 사용할 수 없습니다.');
                    return false;
                }

                if (
                    !pattern1.test(pw) ||
                    !pattern2.test(pw) ||
                    !pattern3.test(pw) ||
                    pw.length < 8 ||
                    pw.length > 50
                ) {
                    $('.alert-text').show();
                    alert("영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.");
                    return false;
                }
                return true;
            }

            jQuery.viewImage({
            'target': '.onHonverImg'
            });
            $('.btn-go-list').click(function(){
                history.back();
            })

            CKEDITOR.config.allowedContent = true;
            CKEDITOR.replace('tp_content', {
                height: 200
            });
            $('#tp_areaAll').click(function(){
                if($(this).is(":checked")){
                    $('input[name="tp_area[]"]').prop("checked",true);
                    
                }else{
                    $('input[name="tp_area[]"]').prop("checked",false);
                }
            })
            $('#btn-save').click(function(){
                    var ckdata = CKEDITOR.instances['tp_content'].getData();
                    var chkPW;
                    var form = $('#view_form')[0];
                    var data = new FormData(form);
                    data.append('tp_content',ckdata);
                    fn_ajax("/cdxmanage/proc/proc_parts", data);
                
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


            $('.btn-privew-del').click(function() {
                if (confirm('정말로 삭제하시겠습니까?')) {
                    index = $(this).data('seq');
                    $.ajax({
                        url: '/cdxmanage/proc/delete_parts_multi_img',
                        data: {
                            seq: seq,
                            index: index
                        },
                        dataType: 'json',
                        type: 'post',
                        success: function(data) {
                            alert(data.msg);
                            if (data.code) {
                                location.reload();
                            }
                        }
                    })
                }
            })
        </script>