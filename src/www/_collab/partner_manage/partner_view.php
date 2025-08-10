<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_header.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
    $seq = $_SESSION['member_info']['tm_refPartner'];
    if(empty($seq)){
        page_move('/','로그인을 해주세요.');
    };
    $type = '수정';
    $query = "select * from tbl_partner as tp 
    join tbl_member as tm on tp.tp_seq=tm.tm_refPartner where tp.tp_seq = '{$_SESSION['member_info']['tm_refPartner']}'";
    $data = _MQ($query);
    $area_array = explode(',',$data['tp_area']);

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



    <div class="inner-wrapper" style="padding-top: 55px;">

        <section role="main" class="panel-body" style="height: 100vh;">
            <header class="page-header" style="left: 0;top:0px;">
                <h2>🧑‍🤝‍🧑 파트너 관리</h2>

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
                                    <th class="col-sm-1" style="text-align: center !important;">파트너 이름</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_name"  value="<?=$data['tp_name']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">대표자</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_ceo"  value="<?=$data['tp_ceo']?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">닉네임</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tm_name"  value="<?=$data['tm_name']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="email"  name="tm_email"  value="<?=$enc->decrypt($data['tm_email'])?>" class="form-control">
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
                                    <th class="col-sm-1" style="text-align: center !important;">사업자 등록 번호</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tp_companyNumber"  value="<?=$enc->decrypt($data['tp_companyNumber'])?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">세금 계산서용 이메일</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="email"  name="tp_texEmail"  value="<?=$enc->decrypt($data['tp_texEmail'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">사업자 등록증</th>
                                    <td class="col-sm-2" colspan=3  style="text-align: left !important;">
                                        <? if(!empty($data['tp_companyFile'])){?>
                                            <a download href="<?=$data['tp_companyFile']?>" style="margin-bottom:20px;"><?=substr($data['tp_companyFile'],22,23)?>다운로드</a>
                                        <?}?>
                                        <input type="hidden" name="hidden_tp_companyFile" class="form-control" value="<?=$data['tp_companyFile']?>">
                                        <input type="file" name="tp_companyFile" class="form-control" style="width:100%;margin-top:20px;"> <br/>
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">SMS 받을 연락처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tm_snsPhone"  value="<?=$enc->decrypt($data['tm_snsPhone'])?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">연락처</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text"  name="tm_phone"  value="<?=$enc->decrypt($data['tm_phone'])?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">프로젝트 수 (3년 평균)</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" name="tp_project_cnt"  value="<?=$data['tp_project_cnt']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">매출 (3년 평균)</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" name="tp_sales"  value="<?=$data['tp_sales']?>" class="form-control">
                                    </td>
                                </tr>
                            </table>
                            <table  class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">전문분야</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <?
                                        if(!empty($data['tp_field'])){
                                            foreach(json_decode($data['tp_field']) as $index => $value){?>
                                            <select name="tp_field[]">
                                                <?foreach($config['field'] as $key => $val){?>
                                                    <option value="<?=$key?>" <?if($value==$key){?>selected<?}?> ><?=$val?></option>
                                                <?}?>
                                            </select>
                                        <?}}else{?>
                                            <select name="tp_field[]">
                                                <?foreach($config['field'] as $key => $val){?>
                                                    <option value="<?=$key?>" ><?=$val?></option>
                                                <?}?>
                                            </select>
                                            <select name="tp_field[]">
                                                <?foreach($config['field'] as $key => $val){?>
                                                    <option value="<?=$key?>" ><?=$val?></option>
                                                <?}?>
                                            </select>
                                        <?}?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">작업가능지역</th> 
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                       <span class="checkbox-box">
                                            <input type="checkbox" id="tp_areaAll" 
                                                <?if(in_array('1',json_decode($data['tp_area'])) && in_array('2',json_decode($data['tp_area']))
                                                && in_array('3',json_decode($data['tp_area'])) && in_array('4',json_decode($data['tp_area']))
                                                && in_array('5',json_decode($data['tp_area'])) && in_array('6',json_decode($data['tp_area']))
                                                && in_array('7',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_areaAll"><em></em>ALL</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area1" value="1"  <?if(in_array('1',json_decode($data['tp_area'])) ||  empty($data)){?>checked<?}?>>
                                            <label for="tp_area1"><em></em>서울</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area2" value="2" <?if(in_array('2',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area2"><em></em>경기</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area3" value="3" <?if(in_array('3',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area3"><em></em>충청</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area4" value="4" <?if(in_array('4',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area4"><em></em>경상</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area5" value="5" <?if(in_array('5',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area5"><em></em>전라</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area6" value="6" <?if(in_array('6',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area6"><em></em>강원</label>
                                            <input type="checkbox" name="tp_area[]" id="tp_area7" value="7" <?if(in_array('7',json_decode($data['tp_area']))){?>checked<?}?>>
                                            <label for="tp_area7"><em></em>제주</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr style="height: 100px;">
                                    <th class="col-sm-1" style="text-align: center !important;">수주 희망 금액</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <input type="text" name="tp_hopePrice" class="form-control" value="<?=$data['tp_hopePrice']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">소개</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <textarea id="tp_content" name="tp_content" rows="4" cols="100"><?=$data['tp_content']?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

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
                                    <td class="col-sm-5"  style="text-align: left !important;">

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
                                    <th class="col-sm-1" style="text-align: center !important;">창립일</th>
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
                                    <!-- <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
				                    	<span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y"  <?if($data['tp_show']=="Y" || empty($data)){?>checked<?}?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N" <?if($data['tp_show']=="N"){?>checked<?}?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td> -->
                                </tr>
                                <tr>
                                    
                                    <th class="col-sm-1" style="text-align: center !important;">주소</th>
                                    <td class="col-sm-2"  style="text-align: center !important;" colspan=3>
                                        <input type="text" id="tp_address" name="tp_address"  value="<?=$data['tp_address']?>" class="form-control">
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
            <?php include $_SERVER['DOCUMENT_ROOT'] . '/include/partner_manage_footer.php'; ?>
        </section>
        <script>
            seq = '<?=$_SESSION['member_info']['tm_refPartner']?>';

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
                    fn_ajax("./proc/proc_partner", data);
                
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