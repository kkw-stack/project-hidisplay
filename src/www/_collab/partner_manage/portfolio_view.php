<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_header.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$tp_seq = $_SESSION['member_info']['tm_refPartner'];
if(empty($tp_seq)){
    page_move('/','로그인을 해주세요.');
};
$query ="select * from tbl_partner where tp_seq  = {$tp_seq}";
$partner_title = _MQ($query);
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_portfolio where tp_seq = {$seq} and tp_partner_seq ='{$tp_seq}' ";
    $data = _MQ($query);
    
    $solution_array = explode(',',$data['tp_solution']);
    if(empty($data)){
        page_move('/collab/partner_manage/portfolio','타 파트너 설치 사례는 접근 불가입니다.');
		exit;
    }
    // print_x($solution_array);
}

// echo('<pre>');print_r(json_decode($data['tp_field'])[0]);echo('</pre>');
?>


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
    <div class="inner-wrapper" style="padding-top: 55px;">

        <section role="main" class="panel-body" style="height: 100vh;">
            <header class="page-header" style="left: 0;top:0px;">
                <h2><?=$partner_title['tp_name']?> 설치 사례</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="./partner.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>파트너 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-12">
                    <div class="panel-heading">
                        <h2 class="panel-title"></h2>
                        <div class="panel-actions">
                            <button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i>
                                목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

                        </div>

                        <h2 class="panel-title"><?=$type?></h2>
                    </div>
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                            <input type="hidden" name='seq' value="<?=$seq?>">
                            <input type="hidden" name='tp_seq' value="<?=$tp_seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 타이틀</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tp_title" value="<?=$data['tp_title']?>"
                                            class="form-control">
                                    </td>
                                    <!-- <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                    </td> -->
                                    <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="hidden" name="tp_sub_title" value="<?=$data['tp_sub_title']?>"
                                            class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">유형</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tp_type">
                                            <?foreach($config['portfolio_type'] as $key => $val){?>
                                            <option value="<?=$key?>" <?if($data['tp_type']==$key){?>selected
                                                <?}?> ><?=$val?>
                                            </option>
                                            <?}?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">실제여부</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tp_real">
                                            <?foreach($config['portfolio_real'] as $key => $val){?>
                                            <option value="<?=$key?>" <?if($data['tp_real']==$key){?>selected
                                                <?}?> ><?=$val?>
                                            </option>
                                            <?}?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">용도</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tp_use">
                                            <?foreach($config['portfolio_use'] as $key => $val){?>
                                            <option value="<?=$key?>" <?if($data['tp_use']==$key){?>selected
                                                <?}?> ><?=$val?>
                                            </option>
                                            <?}?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">용처</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tp_use_where">
                                            <?foreach($config['portfolio_use_where'] as $key => $val){?>
                                            <option value="<?=$key?>" <?if($data['tp_use_where']==$key){?>selected
                                                <?}?> ><?=$val?>
                                            </option>
                                            <?}?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">설치지역</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tp_address" value="<?=$data['tp_address']?>"
                                            class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">고객사</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tp_client" value="<?=$data['tp_client']?>"
                                            class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">완성일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker=""
                                                data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control"
                                                    name="tp_complete_date"
                                                    value="<?=$data['tp_complete_date']?substr($data['tp_complete_date'],0,10):date('Y-m-d')?>"
                                                    id="regdate" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용
                                            됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력
                                            됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;"><?if($data['tp_type']=='1'){?>대여기간<?}else{?>공사기간<?}?></th>
                                    <td class="col-sm-2">
                                        <input type="text" name="tp_rental_date" value="<?=$data['tp_rental_date']?>"
                                            placeholder="공사기간"> 일
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">예산</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tp_price" value="<?=$data['tp_price']?>"
                                            class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none"
                                style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">솔루션 범위</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <span class="checkbox-box">
                                            <?foreach($config['portfolio_solution'] as $key => $val){?>
                                            <input type="checkbox" <?if(in_array($key, $solution_array)){?>checked
                                            <?}?> name="tp_solution[]" id="tp_solution<?=$key?>" value="<?=$key?>">
                                            <label for="tp_solution<?=$key?>"><em></em><?=$val?></label>
                                            <?}?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">소개</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <textarea id="tp_content" name="tp_content" rows="4"
                                            cols="100"><?=$data['tp_content']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                    <td class="col-sm-5" style="text-align: left !important;">

                                        <?if(!empty($data['tp_thumbnail'])){?>
                                        <p style="padding:10px;">
                                            <img src="<?=$data['tp_thumbnail']?>" alt=""
                                                style="width:100px;cursor:pointer" class="onHonverImg">
                                        </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tp_thumbnail" class="form-control"
                                                value="<?=$data['tp_thumbnail']?>">
                                            <input type="file" name="tp_thumbnail" id="tp_thumbnail"
                                                class="form-control" style="width:300px;"> <br />
                                            <i class="fa fas fa-warning">360 X 480 해상도로 입력해주세요.</i>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">이미지</th>
                                    <td class="col-sm-4" style="text-align: left !important;">
                                        <p style="padding:10px;">
                                            <input type="file" multiple="multiple" name="tp_image[]" id="tp_image"
                                                class="form-control" style="width:50%"> <br />
                                            <i class="fa fas fa-warning"> 멀티업로드가 가능합니다.</i><br />
                                            <i class="fa fas fa-warning"> 1200 X 600 해상도로 입력해주세요. 3장 이상 등록 바랍니다.</i>
                                        </p>
                                        <?$image_array = json_decode($data['tp_image'],'true'); ?>
                                        <div class="col-md-12 preview-wrap" id="sortable"
                                            style="text-align: left !important; padding-bottom: 40px;">
                                            <?if(!empty($image_array)){?>
                                            <?foreach ($image_array as $key => $val){?>
                                            <div class="img-wrap center">
                                                <img src="<?=$val?>" width="100" class="onHonverImg">
                                                <button tabindex="-1" data-seq="<?=$key?>"
                                                    class="btn btn-danger btn-privew-del" type="button">삭제</button>
                                            </div>
                                            <?}?>
                                            <?}?>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker=""
                                                data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control" name="regdate"
                                                    value="<?=$data['regdate']?substr($data['regdate'],0,10):date('Y-m-d')?>"
                                                    id="regdate" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용
                                            됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력
                                            됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y"
                                                <?if($data['tp_show']=="Y" || empty($data)){?>checked
                                            <?}?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N"
                                                <?if($data['tp_show']=="N" ){?>checked
                                            <?}?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> <?=$type?>
                                    하기</button>
                                <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                            </div>
                        </div>
                </section>
            </div>
            <?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_footer.php'; ?>
        </section>
        <script>
            var seq = '<?=$seq?>';
        $('.btn-go-list').click(function() {
            history.back();
        })

        jQuery.viewImage({
            'target': '.onHonverImg'
        });

        CKEDITOR.replace('tp_content', {
            height: 200
        });

        $('#btn-save').click(function() {
            var tp_content = CKEDITOR.instances['tp_content'].getData();
            var form = $('#view_form')[0];
            var data = new FormData(form);
            data.append('tp_content', tp_content);
            fn_ajax("./proc/proc_portfolio", data);
        })

        function fn_callBack(data) {
            alert(data.msg);
            if (data.code) {
                if (seq == '') {
                    history.back();
                } else {
                    location.reload();
                }
            }
        }

        $('.btn-privew-del').click(function() {
            if (confirm('정말로 삭제하시겠습니까?')) {
                index = $(this).data('seq');
                $.ajax({
                    url: './proc/delete_portfolio_multi_img',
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