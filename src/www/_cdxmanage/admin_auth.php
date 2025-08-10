<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
//$where_query = " where 1 = 1 and status = 'Y' and mm_master_yn = 'N' "; // 2022-12-29 JJW 전체계정 노출
$where_query = " where 1 = 1 and status = 'Y' ";
$rows = 10;
if(empty($page)){
    $page=1;
}

if($_SESSION['admin_info']['mm_master_yn']=='N'){
    page_back('접근 권한이 없습니다.');
    exit;
}
if(!empty($mm_name)){
    $where_query .= " and mm_name like '%{$mm_name}%' ";
}
$query ="select count(*) as cnt from tbl_manager_member {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select * from tbl_manager_member {$where_query} order by mm_regdate desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);
?>
<style>
    .onHonverImg{cursor:pointer;}
    /* The Modal (background) */
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 999999; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    .modal p{text-align: center}
    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto; /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 50%; /* Could be more or less, depending on screen size */
    }
    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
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
                <h2> <i class="fas fa fa-map-signs"></i> 권한 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>권한 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel panel-featured col-md-12 " style="border:none;">
                    <header class="panel-heading" >
                        <div class="panel-actions">
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>

                        <h2 class="panel-title">검색</h2>
                    </header>
                    <div class="panel-body  col-md-12 " style="display: block;">
                        <form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">
                            <div class="form-group col-md-12">
                                <label class="col-md-1 control-label " style="line-height: 30px;">이름</label>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group col-md-12">
                                        <input type="text"  class="form-control mb-md" name="mm_name" value="<?=$mm_name?>">
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                    <button tabindex="-1" class="btn btn-primary" type="submit"> 검색하기 <i class="fa fa-search"></i> </button>
                                    <button  type='button' class="btn" onclick="location.href='admin_auth'">검색 초기화 <i class="fa fa-refresh"></i></button>

                                </div>

                            </div>
                        </form>
                    </div>
                </section>
            </div>
            <div class="row">
                <section class="panel">
                    <div class="panel-heading">
                        검색 결과 :  <span style="color:#0d1cfc;font-weight:bold;"><?=$data['cnt']?></span> 건
                        <button class="btn btn-primary btn-view" data-seq = '' style="float:right;margin-top:-5px;"><i class="fas fa fa-plus"></i> 정보 등록</button>
                    </div>
            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-2" style="text-align: center !important;">이름</th>
                        <th class="col-sm-1" style="text-align: center !important;">계정권한</th>
                        <th class="col-sm-3" style="text-align: center !important;">아이디</th>
                        <th class="col-sm-4" style="text-align: center !important;">관리</th>

                    </thead>
                    <tbody>
                    <?if(!empty($list)){?>
                        <?foreach ($list as $val){?>
                            <tr>
                                <td class="center"><?=$numbering--?></td>
                                <td class="center"><?=$val['mm_name']?></td>
                                <td class="center"> <button type="button" class="btn btn-xs btn-default btn-auth_view" data-seq=<?=$val['mm_seq']?>>권한보기</button></td>
                                <td class="center"><?=$val['mm_id']?></td>
                                <td style="text-align: center !important;">
                                    <button type="button" class="btn btn-xs btn-warning btn-view" data-seq=<?=$val['mm_seq']?>>수정</button>
                                    <?if($val['mm_lock']=='Y'){?>
                                        <button type="button" class="btn btn-xs btn-default btn-lock" data-seq=<?=$val['mm_seq']?> data-type="N" data-text ='잠금'>잠금</button>
                                    <?}else{?>
                                        <button type="button" class="btn btn-xs btn-dark btn-lock" data-seq=<?=$val['mm_seq']?> data-type="Y" data-text ='잠금 해제'>잠금 해제</button>
                                    <?}?>
                                    <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq=<?=$val['mm_seq']?>>삭제</button>
                                </td>
                            </tr>
                        <?}?>
                    <?}else{?>
                        <tr>
                            <td colspan="8" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <?}?>
                    </tbody>
                </table>
                <div class="col-sm-12 col-md-12">
                    <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                        <?=get_page_html_for_admin($page, $total_rows, $rows,10,$subquery)?>
                    </div>
                    <button class="btn btn-primary btn-view"  data-seq = '' style="float:right;"><i class="fas fa fa-plus"></i> 정보 등록</button>
                </div>
            </div>
        </section>
    </div>
    <div id="myModal" class="modal">

    </div>

</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
<script>
    var page ="<?=$page?>";
    var subquery = "<?=$subquery?>";

    jQuery.viewImage({
        'target': '.onHonverImg'
    });

    var modal = document.getElementById('myModal');

    // When the user clicks on the button, open the modal
    $('.btn-view').click(function(){
        seq = $(this).data('seq');
        $.ajax({
            url : '/cdxmanage/pop/admin_auth_proc_pop',
            data : {seq:seq},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('#myModal').html(data);
            }
        })
        modal.style.display = "block";
    })

    $('.btn-auth_view').click(function(){
        seq = $(this).data('seq');
        $.ajax({
            url : '/cdxmanage/pop/admin_auth_proc_pop',
            data : {seq:seq,'type':'auth'},
            type : 'post',
            dataType : 'html',
            success : function(data){
                $('#myModal').html(data);
            }
        })
        modal.style.display = "block";
    })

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


    $(document).on('click','#btn_save',function(){

        if(!email_check($('input[name="mm_email"]').val())){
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
        fn_ajax("proc/proc_auth", data);
    });
    function fn_callBack(data){
        alert(data.msg);
        if(data.code){
            location.reload();
        }
    }

    $('.btn-lock').click(function(){
        text = $(this).data('text');
        type = $(this).data('type');
        seq = $(this).data('seq');
        if(confirm('선택하신 계정을 '+text+'처리를 하시겠습니까?')){
            $.ajax({
                url : '/cdxmanage/proc/proc_auth_lock',
                data : {text:text,type:type,seq:seq},
                type : 'post',
                dataType : 'json',
                success : function(data){
                    alert(data.msg);
                    if(data.code){
                        $('#form_proccess').submit();
                    }
                }
            })
        }
    })
    $('.btn_delete').click(function(){
        if(confirm('정말로 삭제하시겠습니까?')){
            seq =$(this).data('seq');
            $.ajax({
                url : '/cdxmanage/proc/delete_auth',
                data : {seq:seq},
                type : 'post',
                dataType : 'json',
                success : function(data){
                    alert(data.msg);
                    if(data.code){
                        $('#form_proccess').submit();
                    }
                }
            })
        }
    })
    $(document).on('click','.close,.btn_close',function(){
        modal.style.display = "none";
    })


</script>