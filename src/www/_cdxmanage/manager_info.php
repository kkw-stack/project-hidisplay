<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
    $query = "select * from tbl_manager_member where mm_seq = '{$_SESSION['admin_idx']}'";
    $data =_MQ($query);

$seq = $_SESSION['admin_idx'];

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
<!-- end: sidebar -->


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
        <h2>내정보 수정</h2>
    </header>

    <div class="row ">
        <section class="panel col-sm-12">
            <div class="panel-body">
                <form name="view_form" id="view_form" method="post" enctype="multipart/form-data" >
                    <input type="hidden" name = 'seq' value="<?=$_SESSION['admin_idx']?>">
                    <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">아이디</th>
                            <td class="col-sm-5" style="text-align: left !important; ">
                                <input type="text"
                                       id="mm_id" name="mm_id"  value="<?=$data['mm_id']?>"
                                       class="form-control" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">이름</th>
                            <td class="col-sm-5" style="text-align: center !important;">
                                <input type="text" name="mm_name"  value="<?=$data['mm_name']?>"
                                       class="form-control" <?if($_SESSION['admin_info']['mm_master_yn']=='N'){?>disabled<?}?>>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                            <td class="col-sm-5"  style="text-align: center !important;">
                                <input type="email" name="mm_email"  value="<?=$data['mm_email']?>" class="form-control" <?if($_SESSION['admin_info']['mm_master_yn']=='N'){?>disabled<?}?>>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">SMS 받을 연락처</th>
                            <td class="col-sm-2"  style="text-align: center !important;">
                                <input type="text"name="mm_phone"  maxlength="13"   value="<?=$data['mm_phone']?>" class="form-control" <?if($_SESSION['admin_info']['mm_master_yn']=='N'){?>disabled<?}?>>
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
                            <th class="col-sm-1" style="text-align: center !important;">접속 IP</th>
                            <td class="col-sm-2"  style="text-align: left !important;">
                                <textarea class="form-control" style="height:100px;" name="mm_ip" <?if($_SESSION['admin_info']['mm_master_yn']=='N'){?>disabled<?}?>><?=$txtip?></textarea>
                                줄바꿈으로 구분해서 입력해주세요
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1" style="text-align: center !important;">OTP 휴대폰번호</th>
                            <td class="col-sm-2"  style="text-align: left !important;">
                                <textarea class="form-control" style="height:100px;" name="mm_otp" <?if($_SESSION['admin_info']['mm_master_yn']=='N'){?>disabled<?}?>><?foreach($otp_list as $key => $val){?><?=$enc->decrypt($val['mmo_phone'])."\n"?><?}?></textarea>
                                줄바꿈으로 구분해서 입력해주세요
                            </td>
                        </tr>
                    </table>
                </form>
                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btn_save"><i class="fas fa fa-save"></i> 저장하기</button>
                    </div>
                </div>
        </section>
    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>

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

        $(document).on('click','#btn_save',function(){
            email = $('input[name="mm_email"]').val();
            if(!email_check(email) && email != ''){
                alert('이메일을 다시 확인해주세요.');
                return false;
            }

            pass_check = true;
            let pw = $('input[name="mm_pwd"]').val(); //비밀번호
            let pw2 = $('input[name="mm_pwd_confirm"]').val(); // 확인 비밀번호
            if(pw != "" || pw2 != ""){
                pass_check = fn_pw_check();
            }
            if(!pass_check){
                return false;
            }
            
            var form = $('#view_form')[0];
            var data = new FormData(form);
            fn_ajax("proc/proc_manager_info", data);
        });
        function fn_callBack(data){
            alert(data.msg);
            if(data.code){
                location.reload();
            }
        }

        var pattern1 = /[0-9]/;
        var pattern2 = /[a-zA-Z]/;
        var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거

        function fn_pw_check() {
            var pw = $('input[name="mm_pwd"]').val(); //비밀번호
            var pw2 = $('input[name="mm_pwd_confirm"]').val(); // 확인 비밀번호

            if (pw.length == 0) {
                alert("비밀번호를 입력해주세요");
                return false;
            }

            if (pw != pw2) {
                alert("비밀번호가 일치하지 않습니다.");
                return false;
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
    </script>
