<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
session_start();
// echo('<pre>');print_r($_SESSION);echo('</pre>');
//파트너 데이터
$query ="select * from tbl_partner where status <> 'N' and tp_show <> 'N' order by rand()";
$list_partner = _MQ_assoc($query);
?>
<div id="container" class="container login intro">
    <div id="content">
        <div class="content-header">
			<div class="category blind">개인정보 제3자 제공 현황</div>
            <h2 class="h2 ta-c">개인정보 제3자 제공 현황</h2>
			</div>
        <div class="content-primary">
			<div class="primary-wrap">
                <p>
                    [제공 받는 자] <br>
                    - <?
                        foreach($list_partner as $index => $val){
                            if(count($list_partner) == $index+1){
                                echo $val['tp_name'];
                            }else{
                                echo $val['tp_name'].", ";
                            }
                        }
                        ?><br><br>

                    [제공 목적] <br>
                    - 견적의뢰<br><br>

                    [제공 항목] <br>
                    - 이메일, 휴대전화번호, 닉네임, 설치장소 주소<br><br>

                    [보유 및 이용기간] <br>
                    - 서비스 제공 목적 달성 시 까지<br><br>
            </p>
			</div>
		</div>
		 </div><!-- // #content -->
</div><!-- // #container -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>