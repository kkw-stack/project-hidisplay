<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if(!admin_auth_check($config['site_auth']['number'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$query = "select * from tbl_mainNumber where tmn_seq = 1";
$data = _MQ($query);

$query="INSERT INTO tbl_manage_log SET
				ml_mm_seq=?,
				ml_act_Type='활성화 숫자 조회 ',
				ml_act_ip=?,
				ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));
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
                <h2>📡 활성화 숫자 관리</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li><span>활성화 숫자 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-12">
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post"  enctype="multipart/form-data" action="/cdxmanage/proc/proc_mainNumber.php">
                            <input type="hidden" name = 'seq' value="<?=$seq?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-2" style="text-align: center !important;">설치 사례 수</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="te_title" name="tmn_customer"  value="<?=$data['tmn_customer']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-2" style="text-align: center !important;">파트너 수</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="te_title" name="tmn_partner"  value="<?=$data['tmn_partner']?>" class="form-control">
                                    </td>
                                    <th class="col-sm-2" style="text-align: center !important;">고객 수</th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                        <input type="text" id="te_title" name="tmn_request"  value="<?=$data['tmn_request']?>" class="form-control">
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> 저장</button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>

            $('#btn-save').click(function(){
                var form = $('#view_form')[0];
                var data = new FormData(form);
                fn_ajax("/cdxmanage/proc/proc_mainNumber", data);
            })
            function fn_callBack(data){
                
                if(data.code){
                    alert(data.msg);
                    location.reload();
                }
            }
        </script>