<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?
if(!admin_auth_check($config['site_auth']['open_event'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}
@$seq = $_REQUEST['seq'];	// 공지사항 번호
@$page = $_REQUEST['page'];
@$searchTitle = $_REQUEST['searchTitle'];
@$bCatagory = $_REQUEST['bCatagory'];


if(empty($seq)){
    page_move("/cdxmanage/member","잘못된 접근입니다.");exit;
}

$query="SELECT tm.* , tmw.tm_withdraw_type, tmw.tm_withdraw_memo , tmw.tm_phone as withphone , tmw.tm_email as withemail , tm_withdraw_date as tm_widthdate from tbl_member tm left join ".$_cfg3['db_database'].".tbl_member_withdraw_collab tmw on tm.tm_seq = tmw.tm_seq  where tm.tm_seq='{$seq}' and tm.tm_name is not null and tm.tm_type='C'";
$ps = pdo_query($db,$query,array());
$data = $ps->fetch(PDO::FETCH_ASSOC);

if(empty($data)){
    page_back('잘못된 접근입니다.');
}
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='고객관리 상세조회 || 조회고객 : ".$seq ." || 조회항목 : 이름,이메일주소,휴대폰번호',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

$subquery="&bCatagory=".$bCatagory."&searchTitle=".urlencode($searchTitle);
?>
<style>
    table tr td.active {border: 3px solid #000; font-weight: bold; font-size: large;}
</style>
<script type="text/javascript" src="/cdxmanage/ckeditorfolder/ckeditor.js"></script>

<section class="body">
    <!-- start: header -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
    <!-- end: header -->

    <div class="inner-wrapper">
        <!-- start: sidebar -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
        <!-- end: sidebar -->


        <!-- start: content-body -->
        <section role="main" class="content-body">
            <header class="page-header">
                <h2>🙎‍♂️ 고객관리 상세페이지</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="index.html">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li><span>고객관리 상세페이지</span></li>
                    </ol>
                </div>
            </header>

            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-12">
                    <div class="panel-heading">
                        <h2 class="panel-title" style="font-size:24px;">
                            <b><?=$enc->decrypt($data['tm_name'])?></b>
                            <span style="font-size:16px;">
                                <?=$enc->decrypt($data['tm_email'])?>
                                &nbsp;&nbsp;
                                <? if($data['tm_site']=="1"){?>파라솔<?}?>
                                <? if($data['tm_site']=="2"){?><img src="/@resource/images/common/log_kakako_large.png" style="width:20px;"> 카카오<?}?>
                                <? if($data['tm_site']=="3"){?><img src="/@resource/images/common/log_naver_large.png" style="width:20px;"> 네이버<?}?>
                                <? if($data['tm_site']=="4"){?>구글<?}?>
                                <? if($data['tm_site']=="5"){?><img src="/@resource/images/common/log_facebook_large.png" style="width:20px;"> 페이스북<?}?>
                            </span>
                        </h2>

                        <div class="panel-actions">
                            <button class="btn btn-go-list btn-default"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">가입 일시</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$data['regdate']?></span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">최근 로그인 일시</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$data['tm_lastLogin']?></span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">마케팅 정보 수신 동의</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span>
                                        <?
                                        if($data['tm_agree2']=="Y"){
                                            echo '<h5 style="margin-top:18px;">동의</h5>';
                                        }else echo '<h5 style="margin-top:18px;color: red">미동의</h5>';
                                        ?>
                                    </span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">개인정보 제 3자 제공동의(오픈 이벤트)</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span>
                                        <?
                                        if($data['tm_agree3']=="Y"){
                                            echo '<h5 style="margin-top:18px;">동의</h5>';
                                        }else echo '<h5 style="margin-top:18px;color: red">미동의</h5>';
                                        ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">이름</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span><?=$data['tm_name']?></span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">휴대전화번호</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$data['tm_isDel']=='TRUE'?$enc->decrypt($data['withphone']):$enc->decrypt($data['tm_phone'])?></span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$data['tm_isDel']=='TRUE'?$enc->decrypt($data['withemail']):$enc->decrypt($data['tm_email'])?></span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">기업명</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span><?=$data['tm_company_name']?></span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">사업자등록번호</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$enc->decrypt($data['tm_business_number'])?></span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">대표자명</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span><?=$data['tm_company_represent_name']?></span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1" style="text-align: center !important;">업종</th>
                                <td class="col-sm-2"  style="text-align: center !important;">
                                    <span><?=$data['tm_industry']?></span>
                                </td>
                                <th class="col-sm-1" style="text-align: center !important;">직책</th>
                                <td class="col-sm-2"   style="text-align: center !important;">
                                    <span><?=$data['tm_position']?></span>
                                </td>
                            </tr>
                            <?if($data['tm_isDel']=='TRUE'){?>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">탈퇴사유</th>
                                    <td class="col-sm-5" COLSPAN="3" style="text-align: left !important; ">
                                        <p style="color: red"><?=$data['tm_widthdate']?></p>
                                        <h3><?=$data['tm_withdraw_type']?></h3>
                                        <p><?=nl2br($data['tm_withdraw_memo'])?></p>
                                    </td>
                                </tr>
                            <?}?>
                        </table>
                    </div>
                </section>
            </div>
            <!-- end: page -->
        </section>
        <!-- end: content-body -->

    </div>

</section>
<script>
    let $page = "<?=$page?>";
    let $subquery = "<?=$subquery?>";

    $('.btn-go-list').click(function(){
        location.href="/cdxmanage/open_event?page="+$page+$subquery;
    });

</script>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
