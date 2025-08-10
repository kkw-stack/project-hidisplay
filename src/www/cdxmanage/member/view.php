<?php
Utils::check_admin_permission('member');

try {
    if (!Utils::get('seq', $_GET)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(MemberService::class)->get_data($_GET['seq']);

    if (empty($data)) {
        throw new Exception('잘못된 접근입니다.');
    }

    Utils::add_admin_log("고객관리 상세조회 || 조회고객 : {$data['tm_seq']} || 조회항목 : 이름,이메일주소,휴대폰번호");

    $list_link = '/cdxmanage/member' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/member', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🙎‍♂️ 고객 관리 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="index.html">
                    <i class="fa fa-home"></i>
                </a>
            </li>
            <li><span>고객 관리 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title" style="font-size:24px;">
                <b><?php Utils::the('tm_name', $data); ?></b>
                <span style="font-size:16px;">
                    <?php Utils::the('tm_email', $data); ?>
                    &nbsp;&nbsp;
                    <?php StatusLabel::the('member_site', Utils::get('tm_site', $data)); ?>
                </span>
            </h2>
            <div class="panel-actions">
                <button class="btn btn-go-list btn-default" data-link="<?php echo $list_link; ?>"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                <tr>
                    <th class="col-sm-1 center">가입 일시</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the_date('regdate', $data, 'Y-m-d H:i:s'); ?></span>
                    </td>
                    <th class="col-sm-1 center">최근 로그인 일시</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the_date('tm_lastLogin', $data, 'Y-m-d H:i:s'); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">마케팅 정보 수신 동의</th>
                    <td class="col-sm-2 center">
                        <h5 style="margin-top:18px; <?php echo (Utils::get('tm_agree2', $data, 'N') == 'N' ? 'color: red;' : ''); ?>">
                            <?php StatusLabel::the('agreement', Utils::get('tm_agree2', $data, 'N')); ?>
                        </h5>
                    </td>
                    <th class="col-sm-1 center">개인정보 제 3자 제공동의(오픈 이벤트)</th>
                    <td class="col-sm-2 center">
                        <h5 style="margin-top:18px; <?php echo (Utils::get('tm_agree3', $data, 'N') == 'N' ? 'color: red;' : ''); ?>">
                            <?php StatusLabel::the('agreement', Utils::get('tm_agree3', $data, 'N')); ?>
                        </h5>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">이름</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_name', $data); ?></span>
                    </td>
                    <th class="col-sm-1 center">휴대전화번호</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_phone', $data); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">이메일</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_email', $data); ?></span>
                    </td>
                    <th class="col-sm-1 center">기업명</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_company_name', $data); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">사업자등록번호</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_business_number', $data); ?></span>
                    </td>
                    <th class="col-sm-1 center">대표자명</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_company_represent_name', $data); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">업종</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_industry', $data); ?></span>
                    </td>
                    <th class="col-sm-1 center">직책</th>
                    <td class="col-sm-2 center">
                        <span><?php Utils::the('tm_position', $data); ?></span>
                    </td>
                </tr>
                <?php if (Utils::get('tm_isDel', $data, 'FALSE') == 'TRUE'): ?>
                    <tr>
                        <th class="col-sm-1 center">탈퇴사유</th>
                        <td class="col-sm-5" colspan="3" style="text-align: left !important; ">
                            <p style="color: red"><?php Utils::the_date('tm_withdraw_date', $data, 'Y-m-d H:i:s'); ?></p>
                            <h3><?php Utils::the('tm_withdraw_type', $data); ?></h3>
                            <p><?php echo nl2br(Utils::get('tm_withdraw_memo', $data)); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
$('.btn-go-list').on('click', function () {
    location.href = $(this).data('link');
    return false;
});
</script>

<?php Template::load('layout/admin/footer.php'); ?>
