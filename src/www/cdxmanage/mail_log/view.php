<?php
Utils::check_admin_permission('mail_log');

try {
    if (empty($_GET['seq'])) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(MailService::class)->get_data($_GET['seq']);

    if (empty($data)) {
        throw new Exception('잘못된 접근입니다.');
    }

    Utils::add_admin_log("메일 로그 상세조회 || 조회메일 로그 : {$data['tms_seq']}");

    $list_link = '/cdxmanage/mail_log' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/mail_log', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>데이터 관리 > 메일 로그 관리</h2>
</header>

<div class="row ">
    <section class="panel col-sm-10">
        <div class="panel-body">
            <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                <tr>
                    <th class="col-sm-1 center">제목</th>
                    <td class="col-sm-5">
                        <span>
                            <?php Utils::the('tms_title', $data); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">수신인</th>
                    <td class="col-sm-5">
                        <span><?php Utils::the('tms_email', $data); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">일시</th>
                    <td class="col-sm-5">
                        <span>
                            <?php Utils::the('tms_regdate', $data); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">내용</th>
                    <td class="col-sm-5">
                        <span><?php Utils::the('tms_content', $data); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">수신여부</th>
                    <td class="col-sm-5">
                        <span>
                            <?php Utils::the('tms_status', $data); ?>
                        </span>
                    </td>
                </tr>
                <?php if (Utils::get('tms_status', $data) == 'ERR'): ?>
                    <tr>
                        <th class="col-sm-1 center">에러내용</th>
                        <td class="col-sm-5">
                            <span>
                                <?php Utils::the('tms_message', $data); ?>
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th class="col-sm-1 center"> 수신로그</th>
                    <td class="col-sm-5">
                        <span>
                            <textarea class="form-control" style="height:100px;" readonly><?php Utils::the('tms_log', $data); ?></textarea>
                        </span>
                    </td>
                </tr>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="center" style="margin-top:20px;">
                    <a href="<?php echo $list_link; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로</a>
                </div>
            </div>
    </section>
</div>

<?php Template::load('layout/admin/footer.php'); ?>
