<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['partner'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$type = '등록';
if(!empty($seq)){
    $type = '수정';
    $query = "select * from tbl_partner as tp 
    join tbl_member as tm on tp.tp_seq=tm.tm_refPartner where tp.tp_seq = {$seq} and status ='Y' and tm_isDel = 'FALSE'";
    $data = _MQ($query);

    if(empty($data)){
        page_back('잘못된 접근입니다.');
    }
    
    $area_array = explode(',',$data['tp_area']);

    $query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='파트너 상세조회 || 조회파트너 : ".$seq ." ',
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
                <h2>🧑‍🤝‍🧑 파트너 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>파트너 관리</span></li>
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
                                    <th class="col-sm-1" style="text-align: center !important;">이메일(ID)</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="email"  name="tm_email" readonly onfocus="if(this.hasAttribute('readonly')){this.removeAttribute('readonly');this.blur();this.focus();}"  value="<?=$enc->decrypt($data['tm_email'])?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">파트너 이름</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_name"  value="<?=$data['tp_name']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">파트너 연락처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tm_phone"  maxlength="13"  value="<?=$enc->decrypt($data['tm_phone'])?>" class="form-control">
                                    </td>

                                    <th class="col-sm-1" style="text-align: center !important;">회사 전화번호 </th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_tel" maxlength="12" value="<?=$enc->decrypt($data['tp_tel'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">대표자</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_ceo"  value="<?=$data['tp_ceo']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">담당자 연락처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_manage_phone"  maxlength="13" value="<?=$enc->decrypt($data['tp_manage_phone'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">담당자 이메일 </th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_manage_email"  value="<?=$enc->decrypt($data['tp_manage_email'])?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">업종</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_industry"  value="<?=$data['tp_industry']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">비밀번호</th>
                                    <td class="col-sm-2"  style="">
                                        <input type="password"  name="tm_password" class="form-control" placeholder="">
                                        <!-- <?if(empty($seq)){?>
                                            <i class="fa fas fa-warning"></i>  비밀번호는 영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상입력해주세요.<br/>
                                        <?}else{?>
                                            <i class="fa fas fa-warning"></i>  비밀번호 수정시에만 입력해주세요.<br/>
                                        <?}?> -->
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">비밀번호 확인</th>
                                    <td class="col-sm-2"  style="">
                                        <input type="password"  name="tm_password_confirm" class="form-control">
                                        <!-- <?if(empty($seq)){?>
                                            <i class="fa fas fa-warning"></i>  비밀번호는 영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상입력해주세요.<br/>
                                        <?}else{?>
                                            <i class="fa fas fa-warning"></i>  비밀번호 수정시에만 입력해주세요.<br/>
                                        <?}?> -->
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">직책</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_position"  value="<?=$data['tp_position']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">사업자 등록 번호</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_companyNumber"  value="<?=$enc->decrypt($data['tp_companyNumber'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">프로젝트 수 (3년 평균) : 건</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" name="tp_project_cnt"  value="<?=$data['tp_project_cnt']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">매출 (3년 평균) :억원</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" name="tp_sales"  value="<?=$data['tp_sales']?>" class="form-control">
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-5" colspan=3  style="text-align: left !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y" <?if($data['tp_show']=="Y" || empty($data)){?>checked<?}?> checked>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N" <?if($data['tp_show']=="N"){?>checked<?}?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">간단소개 (메인)</th>
                                    <td class="col-sm-5" colspan=3 style="text-align: left !important;">
                                        <textarea id="tp_short_content" name="tp_short_content" rows="2" cols="100"><?=$data['tp_short_content']?></textarea>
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
                                    <th class="col-sm-1" style="text-align: center !important;">설립일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
														<span class="input-group-addon" style="border-width:1px;">
															<i class="fa fa-calendar" aria-hidden="true"></i>
														</span>
                                                <input type="text" readonly="" class="form-control" name="tp_foundation" value="<?=$data['tp_foundation']?substr($data['tp_foundation'],0,10):date('Y-m-d')?>" placeholder="창립일">

                                            </div>
                                        </div>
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

            var pw_passed = true; // 추후 벨리데이션 처리시에 해당 인자값 확인을 위해

            // $('[name="tp_tel"]').keyup(function(event) {
            //     $(this).val( $(this).val().replace(/[^0-9]/g, "").replace(/(^02|^0505|^1[0-9]{3}|^0[0-9]{2})([0-9]+)?([0-9]{4})$/,"$1-$2-$3").replace("--", "-") );
            // });

            // $('[name="tp_manage_phone"]').keydown(function(event) {
            //     $(this).val($(this).val().replace(/[^0-9-]/g,""));
            //     var key = event.charCode || event.keyCode || 0;
            //     $text = $(this);
            //     if (key !== 8 && key !== 9) {
            //         if ($text.val().length === 3) {
            //             $text.val($text.val() + '-');
            //         }
            //         if ($text.val().length === 8) {
            //             $text.val($text.val() + '-');
            //         }
            //     }
            //     return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
            // });

            // $('[name="tm_phone"]').keydown(function(event) {
            //     $(this).val($(this).val().replace(/[^0-9-]/g,""));
            //     var key = event.charCode || event.keyCode || 0;
            //     $text = $(this);
            //     if (key !== 8 && key !== 9) {
            //         if ($text.val().length === 3) {
            //             $text.val($text.val() + '-');
            //         }
            //         if ($text.val().length === 8) {
            //             $text.val($text.val() + '-');
            //         }
            //     }
            //     return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
            // });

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

                if(!email_check($('input[name="tm_email"]').val())){
                    alert('이메일을 다시 확인해주세요.');
                    return false;
                }

                    var ckdata = CKEDITOR.instances['tp_content'].getData();
                    var chkPW;
                    var form = $('#view_form')[0];
                    var data = new FormData(form);
                    data.append('tp_content',ckdata);
                    <?if(empty($seq)){?>
                        chkPW = 'T';
                    <?}else{?>
                        if($('input[name="tm_password"]').val().length > 0){
                            chkPW = 'T';
                        }else{
                            chkPW = 'F';
                        }
                    <?}?>
                    data.append('confirmPW',chkPW);
                    fn_ajax("/cdxmanage/proc/proc_partner", data);
                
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