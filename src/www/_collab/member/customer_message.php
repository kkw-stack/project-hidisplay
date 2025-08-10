<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; 

@$tm_seq = $_SESSION['tm_seq'];


if(empty($tm_seq)){
	page_move('/');
};


$rows = 10;
$page = $_REQUEST['page'];
if(empty($page)){
    $page=1;
}

$query="SELECT COUNT(ml_seq) as cnt  FROM tbl_mail_log WHERE ml_tm_seq=?";
$ps = pdo_query($db,$query,array($tm_seq ));
$data = $ps->fetch(PDO::FETCH_ASSOC);
$total_rows = $data['cnt'];
if ($total_rows > 0) {
    $total_page = ceil($total_rows / $rows);
} else {
    $total_page = 1;
}
$from = ($page - 1) * $rows;
$numbering = $total_rows - $from;

$query="SELECT * FROM tbl_mail_log WHERE ml_tm_seq=? and ml_userType='U' order by ml_regdate desc limit {$from} , {$rows}";
$ps = pdo_query($db,$query,array($tm_seq));
$list = array();
while($data = $ps ->fetch(PDO::FETCH_ASSOC)){
	array_push($list,$data);
}

?>
<style>
.content-header .h2.solid{padding-bottom:10px;}
.content-header .notification{padding-bottom:10px;}
</style>
<div id="container" class="container news">
    <div id="content">
    
        <div class="content-header">
            <div class="header-wrap">
                <h2 class="h2 aside solid">알림 메시지</h2>
				<div class="category blind">알림 메시지</div>
                <div class="notification">
					 <?if(sizeof($list)>0){?>
					<i class="ico notice_02"></i>
                    총  <strong class="fc-red"><?=$total_rows?></strong>개의 알림이 있습니다.
                </div>
				<?}?>
            </div>
        </div>
        <div class="content-primary" style="padding-top:0px !important;">
			<div class="primary-wrap">
				 
				 <?if(sizeof($list)>0){?>
				 <ul class="item-list news">
				 	
					<?for($i=0;$i<sizeof($list);$i++){?>
						<li> 
							 <a href="javascript:void(0);" class="item" style="min-height:0px !important;cursor:default; padding-right: 2.5rem;">
							 <div class="text-wrap">
								<span class="category"><?=$list[$i]['ml_type']?></span>
								<h4 style="height: auto;"><?=$list[$i]['ml_content']?></h4>
								<span class="date"><?=substr($list[$i]['ml_regdate'],0,10)?> &nbsp;<?=substr($list[$i]['ml_regdate'],11,16)?></span>
							</div>
							</a>
						</li>
					<?}?>
				 </ul>

				  <?=get_page_html_v2($page, $total_rows, $rows,10,$subquery)?>

				 <?}else{?>
					 <!-- 검색결과 없을 때 210727 추가 -->
			
                        <div class="no-result">
                            <h3>알림 메시지가 없습니다.</h3>
                            <!-- <a class="btn normal large" href="javascript:void(0);">문의하기</a> -->
                        </div>
				
                        <!-- // 검색결과 없을 때 210727 추가 -->
				<?}?>

				
			</div>
		</div>
	</div>
</div>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
