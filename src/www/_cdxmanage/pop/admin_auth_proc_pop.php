<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$query = "select * from tbl_manager_member where mm_seq = '{$seq}'";
$data =_MQ($query);
$auth = false;
if($type=='auth'){
    $auth = true;
}
$type ='등록';
if(!empty($data)){
    $type ='수정';
}


$query="select * from tbl_manager_member_ip where mmi_mm_seq=? ";
$ps2 = pdo_query($db,$query,array($seq));
$list = array();
while($data2 = $ps2 ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data2);
}

$txtip="";
for($q=0;$q<sizeof($list);$q++){
	if($q==sizeof($list) || $q==0){
		$txtip.=$list[$q]['mmi_mm_ip'];
	}else{
		$txtip.="<br>".$list[$q]['mmi_mm_ip'];
	}
}

$query="select * from tbl_manager_member_otp where mmo_mmseq= '{$seq}' ";
$otp_list = _MQ_assoc($query);
?>
<div class="modal-content">
    <span class="close">&times;</span>
    <?if($auth){?>
        <p><?=$data['mm_name']?> 권한 보기</p>
    <?}else{?>
        <p>관리자 계정  <?=$type?></p>
    <?}?>
    <form id="view_form">
    <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
        <?if(!$auth){?>
        <input type="hidden" name = 'seq' value="<?=$seq?>">
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">아이디</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="text" id="mm_id" name="mm_id"  value="<?=$data['mm_id']?>" class="form-control">
            </td>
        </tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">비밀번호</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="password" id="mm_pwd" name="mm_pwd"  class="form-control" autocomplete='new-password'>
            </td>
        </tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">비밀번호 재입력</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="password" id="mm_pwd_confirm" name="mm_pwd_confirm"  class="form-control">
            </td>
        </tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">SMS 받을 연락처</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="text"name="mm_phone" maxlength="13"  value="<?=$data['mm_phone']?>" class="form-control">
            </td>
        </tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">이름</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="text"name="mm_name"  value="<?=$data['mm_name']?>" class="form-control">
            </td>
        </tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">이메일</th>
            <td class="col-sm-2"  style="text-align: center !important;">
                <input type="email" name="mm_email"  value="<?=$data['mm_email']?>" class="form-control">
            </td>
        </tr>
        <?}?>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">권한</th>
            <td class="col-sm-2"  style="text-align: left !important;">
                <span class="radio-box">
                    <?if(!$auth){?>
                        <?foreach($config['site'] as $key => $val){?>
                            <input type="checkbox" id='mm_auth_num<?=$key?>' name="mm_auth_num[]" <?if($data['mm_auth_num'] & $val[0]){?>checked<?}?> value="<?=$val[0]?>">
                            <label for="'mm_auth_num<?=$key?>"><em></em><?=$val[1]?></label>
                            <?if(($key+1) % 3 == 0 ){echo "<Br>";}?>
                        <?}?>
                    <?}?>
                    <?if($auth){?>
                        <?foreach($config['site'] as $key => $val){?>
                            <?if($data['mm_auth_num'] & $val[0]){?>✔<?}else{?>✖<?}?>
                            <label for="'mm_auth_num<?=$key?>"  <?if($data['mm_auth_num'] & $val[0]){?> style="color: green" <?}?>><?=$val[1]?></label>
                            <?if(($key+1) % 3 == 0 ){echo "<Br>";}?>
                        <?}?>
                    <?}?>
                </span>
            </td>
        </tr>
		<tr>
            <th class="col-sm-1" style="text-align: center !important;">접속 IP</th>
			  <td class="col-sm-2"  style="text-align: left !important;">
			  <textarea class="form-control" style="height:100px;" name="mm_ip"><?=$txtip?></textarea>
			   줄바꿈으로 구분해서 입력해주세요
			</td>
		</tr>
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">OTP 휴대폰번호</th>
            <td class="col-sm-2"  style="text-align: left !important;">
                <textarea class="form-control" style="height:100px;" name="mm_otp"><?foreach($otp_list as $key => $val){?><?=$enc->decrypt($val['mmo_phone'])."\n"?><?}?></textarea>
                줄바꿈으로 구분해서 입력해주세요
            </td>
        </tr>
    </table>
    </form>
    <?if(!$auth){?>
    <div style="text-align: center; margin-top: 10px;">
        <button class="btn btn-success" id="btn_save"><?=$type?>하기</button>
        <button type="button" class="btn btn-default btn_close">닫기</button>
    </div>
    <?}?>
</div>
<script>
    $('[name="mm_phone"]').keydown(function(event) {
        $(this).val($(this).val().replace(/[^0-9-]/g,""));
        var key = event.charCode || event.keyCode || 0;
        $text = $(this);
        if (key !== 8 && key !== 9) {
            if ($text.val().length === 3) {
                $text.val($text.val() + '-');
            }
            if ($text.val().length === 8) {
                $text.val($text.val() + '-');
            }
        }
        return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    });

</script>