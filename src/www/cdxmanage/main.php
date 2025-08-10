<?php
Utils::check_admin_permission();

try {
    $params = $_GET;

    $sDate = Utils::get('sDate', $_GET);
    $eDate = Utils::get('eDate', $_GET);

    if (empty($eDate) && empty($sDate)) {
        $eDate = date('Y-m-d');
        $sDate = date('Y-m-d', strtotime($eDate . ' -10 day'));
    }

    // 회원 가입 수
    $member_statics = Container::instance()->resolve(MemberService::class)->get_admin_main_statics($sDate, $eDate);

    // 견적 의뢰 수
    $quotation_statics = Container::instance()->resolve(QuotationService::class)->get_admin_main_statics($sDate, $eDate);

    // 휴대전화 인증
    $otp_statics = Container::instance()->resolve(OtpService::class)->get_admin_main_statics($sDate, $eDate);

    // 문의
    $qna_statics = Container::instance()->resolve(QnaService::class)->get_admin_main_statics($sDate, $eDate);

    // Insert Log
    Utils::add_admin_log("대시보드 조회 || 조회기간 : {$sDate} ~ {$eDate}");
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>대시보드</h2>
    <div class="panel-actions">
        <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
    </div>
</header>

<div class="panel-body  col-md-10 " style="display: block;">
    <form class="form-horizontal" id="form_proccess" action="<?= $_SERVER['PHP_SELF']?>" method="get">
        <div class="form-group col-md-12">
            <label class="col-md-1 control-label" style="line-height: 30px;">기간</label>
            <div class="input-daterange input-group "  data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:600px;">
                <span class="input-group-addon" style="border-width:1px;">
                    <i class="fa fa-calendar"></i>
                </span>
                <input type="text" readonly="" class="form-control" name="sDate"   value="<?=$sDate?>" id="sDate" placeholder="시작일자" >
                <span class="input-group-addon"> ~ </span>
                <input type="text" readonly="" class="form-control" name="eDate"  value="<?=$eDate?>" id="eDate" placeholder="종료일자" >
            </div>
            <div style=" float:left;margin-top:10px;">
                <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fa fa-search"></i> 검색하기</button>
                <a href="/cdxmanage/main" class="btn btn-default"><i class="fa fa-refresh"></i> 검색 초기화</a>
            </div>
        </div>
    </form>
</div>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-body">
            <div class="panel-body  col-md-12 " style="display: block;">
                <div class="col-lg-3 main-chart">
                    <h5><i class="fa fas fa-user-circle"></i> 회원 가입 수</h5>
                    <table class="table table-hover table-response">
                        <thead>
                            <tr style="background-color:#929292;line-height:50px;color:#fff;">
                                <th>날짜</th>
                                <th>회원 가입</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($member_statics)): ?>
                                <?php foreach ($member_statics as $item): ?>
                                    <tr>
                                        <td><?php echo $item['hh']; ?></td>
                                        <td><?php echo number_format($item['cnt']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr>
                                <th>기간합계</th>
                                <td><?php echo number_format(array_sum(array_column($member_statics, 'cnt'))); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-3 main-chart">
                    <h5><i class="fa fa-external-link-alt"></i>  견적 의뢰 수</h5>
                    <table class="table table-hover table-response">
                        <thead>
                            <tr style="background-color:#929292;line-height:50px;color:#fff;">
                                <th>날짜</th>
                                <th>최초 의뢰</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quotation_statics as $item): ?>
                                <tr>
                                    <td><?php echo $item['hh']?></td>
                                    <td><?php echo number_format($item['cnt']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>기간합계</th>
                                <td><?php echo number_format(array_sum(array_column($quotation_statics, 'cnt'))); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-3 main-chart">
                    <h5><i class="fa fas fa-phone"></i> 휴대전화 인증</h5>
                    <table class="table table-hover table-response">
                        <thead>
                            <tr style="background-color:#929292;line-height:50px;color:#fff;">
                                <th>날짜</th>
                                <th>인증</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($otp_statics as $item): ?>
                                <tr>
                                    <td><?php echo $item['hh']; ?></td>
                                    <td><?php echo number_format($item['cnt']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>기간합계</th>
                                <td><?php echo number_format(array_sum(array_column($otp_statics, 'cnt'))); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-3 main-chart">
                    <h5><i class="fa fas fa-question-circle"></i> 문의 </h5>
                    <table class="table table-hover table-response">
                        <thead>
                            <tr style="background-color:#929292;line-height:50px;color:#fff;">
                                <th>날짜</th>
                                <th>문의</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($qna_statics as $item): ?>
                                <tr>
                                    <td><?php echo $item['hh']; ?></td>
                                    <td><?php echo number_format($item['cnt']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>기간합계</th>
                                <td><?php echo number_format(array_sum(array_column($qna_statics, 'cnt'))); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/footer.php'); ?>
