<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
if(!admin_auth_check($config['site_auth']['agreement'] ,$_SESSION['admin_info']['mm_auth_num'],$_SESSION['admin_info']['mm_id'])){
    page_back('접근 권한이 없습니다.');
    exit;
}

$where_query = " where 1 = 1 and ta.status= 'Y' " ;
if(empty($type)){
    $type = 1;
}
if(!empty($type)){
    $where_query .= " and ta_type = '{$type}'  ";
}
$rows = 10;
if(empty($page)){
    $page=1;
}
$query ="select count(*) as cnt from tbl_agreement ta join tbl_manager_member tmm on ta.ta_mmseq = tmm.mm_seq {$where_query}";
$data = _MQ($query);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;
$query ="select ta.* , tmm.mm_id, tmm.mm_email from tbl_agreement ta join tbl_manager_member tmm on ta.ta_mmseq = tmm.mm_seq  {$where_query} order by ta_ver desc limit {$from} , {$rows}";
$list = _MQ_assoc($query);

if($type==1){
    $log_title = '이용 약관';
}else if($type==2){
    $log_title = '개인정보처리방침 약관';
}else if($type==3){
    $log_title = '이메일 무단 수집 거부 약관';
}
$mem_arr=array();
for($i=0;$i<sizeof($list);$i++){
    array_push($mem_arr,$list[$i]['ta_seq']);
}
$mem_arr_txt = implode(",",$mem_arr);
$query="INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='{$log_title} 조회 || 조회번호 : ".$mem_arr_txt ." ',
					ml_act_ip=?,
					ml_act_date=now()";
@$ps = pdo_query($db,$query,array(  $admin_idx, $my_ip  ));

?>
    <!-- end: sidebar -->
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
        <h2>메인 관리 > 약관 관리</h2>
        <div class="right-wrapper pull-right">
            <ol class="breadcrumbs">
                <li>
                    <button class="btn btn-view" data-seq='' style="color: #0a0a0a"><i class="fas fa fa-plus"></i> 약관
                        등록하기
                    </button>
                </li>
            </ol>
        </div>
    </header>
    <div class="row">
        <section class="panel panel-featured  col-md-6" style="border:none;">
            <div class="form-group col-md-4">
                <div style="height: 60px; display: flex;">
                    <button class="btn <? if ($type == 1 || empty($type)) { ?>btn-success<? } else { ?>btn-default<? } ?>"
                            style="width: 100%" onclick="location.href='/cdxmanage/agreement?type=1'">이용 약관
                    </button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <div style="height: 60px;display: flex;">
                    <button class="btn <? if ($type == 2) { ?>btn-success<? } else { ?>btn-default<? } ?>"
                            style="width: 100%" onclick="location.href='/cdxmanage/agreement?type=2'">개인정보처리방침 약관
                    </button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <div style="height: 60px;display: flex;">
                    <button class="btn <? if ($type == 3) { ?>btn-success<? } else { ?>btn-default<? } ?>"
                            style="width: 100%" onclick="location.href='/cdxmanage/agreement?type=3'">이메일 무단 수집 거부 약관
                    </button>
                </div>
            </div>
        </section>
    </div>
    <div class="row">
        <section class="panel">
            <div class="panel-heading">
                검색 결과 : <span style="color:#0d1cfc;font-weight:bold;"><?= $data['cnt'] ?></span> 건
                <button class="btn btn-primary " id="btn_delete" data-seq = '' style="float:right; position: relative; bottom: 5px;"> 삭제하기</button>
            </div>

            <div class="panel-body">
                <table class="table table-bordered table-striped  table-hover mb-none" style="table-layout:fixed ">
                    <thead>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">
                            <input type="checkbox" id="all-chk" style="width:18px;height:18px;"/>
                        </th>
                        <th class="col-sm-1" style="text-align: center !important;">No.</th>
                        <th class="col-sm-2" style="text-align: center !important;">작성자</th>
                        <th class="col-sm-3" style="text-align: center !important;">아이디</th>
                        <th class="col-sm-2" style="text-align: center !important;">등록일</th>
                        <th class="col-sm-1" style="text-align: center !important;">버전</th>
                        <th class="col-sm-1" style="text-align: center !important;">노출여부</th>
                        <th class="col-sm-1" style="text-align: center !important;">비고</th>
                    </thead>
                    <tbody>
                    <? if (!empty($list)) { ?>
                        <? foreach ($list as $val) { ?>
                            <tr>
                                <td class="center">
                                    <input type="checkbox" class="class-chk" seq='<?=$val['ta_seq']?>' style="width:18px;height:18px;" />
                                </td>
                                <td class="center" style="width:40px;"><?= $numbering-- ?></td>
                                <td class="center"><?=$val['mm_id']?></td>
                                <td class="center"><?=$val['mm_email']?></td>
                                <td class="center"><?= substr($val['ta_regdate'], 0, 10) ?></td>
                                <td class="center"><?= $val['ta_ver'] ?></td>
                                <td class="center" style="<?=$val['ta_show']=='N'?"color:red":''?>"><?=$val['ta_show']=='Y'?"노출":'비노출' ?></td>
                                <td class="center">
                                    <button type="button" class="btn btn-xs btn-default btn-view" data-seq=<?=$val['ta_seq']?>><i class="fas fa fa-edit"></i> 수정하기</button>
                                </td>
                            </tr>
                        <? } ?>
                    <? } else { ?>
                        <tr>
                            <td colspan="6" class="center hidden-xs">검색된 데이터가 없습니다. <br/>검색 조건을 다시 확인하시고 검색해 주세요</td>
                        </tr>
                    <? } ?>
                    </tbody>
                </table>
                <div class="col-sm-12 col-md-12">
                    <div class="dataTables_paginate paging_bs_normal center" id="datatable-default_paginate22">
                        <?= get_page_html_for_admin($page, $total_rows, $rows, 10, $subquery) ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            var subquery = "<?=$subquery?>";
            $('.btn-view').click(function () {
                seq = $(this).data('seq');
                location.href = 'agreement_view?seq=' + seq + '&' + subquery;
            });



            $('#btn_delete').click(function(){
                sel_array = [];
                $('.class-chk:checked').each(function(i,e){
                    sel_array.push($(e).attr('seq'));
                });

                if(sel_array.length<1){
                    return alert('최소 하나의 게시물을 선택해주세요.');
                }

                if(confirm('해당 게시물들을 삭제 처리 하시겠습니까?')){
                    $.ajax({
                        url : '/cdxmanage/proc/delete_agreement',
                        data : {
                            seq_array : sel_array,
                        },
                        type : 'post',
                        dataType : 'json',
                        success : function(data){
                            alert(data.msg);
                            if(data.code){
                                location.reload();
                            }
                        }
                    })
                }

            })

            $('#all-chk').click(function(){
                if($(this).hasClass('active')){
                    $(this).removeClass('active');
                    $('.class-chk').prop('checked',false);
                    $('.class-chk').attr('checked',false);
                }else{
                    $(this).addClass('active');
                    $('.class-chk').prop('checked',true);
                    $('.class-chk').attr('checked',true);
                }
            });
            $('.class-chk').click(function(){
                if($(this).is(':checked')){
                    $(this).prop('checked',true);
                    $(this).attr('checked',true);

                }else{
                    $(this).prop('checked',false);
                    $(this).attr('checked',false);
                }
            })

        </script>
