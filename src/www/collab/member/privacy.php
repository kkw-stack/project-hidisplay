<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$partner_names = [];

try {
    list($data, $total_count) = Container::instance()->resolve(AgreementService::class)->search(
        array(
            'type' => 2,
            'show' => 'Y',
        ),
        null
    );

    $version = Utils::get('version', $_GET);
    $current_policy = Utils::get(0, $data);

    if (array_search($version, array_column($data, 'version'))) {
        $current_policy = Utils::get(array_search($version, array_column($data, 'version')), $data, Utils::get(0, $data));
    }

    try {
        $partner_names = Container::instance()->resolve(PartnerService::class)->get_active_partner_names();
    } catch (Exception $e) {
        $partner_names = [];
    }
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
    }
}

$og_title = '개인정보 처리방침 | 하이디플';
$site_title = '개인정보 처리방침 | 하이디플';
$og_description = '하이디플의 개인정보 처리방침 입니다.';
$site_description = '하이디플의 개인정보 처리방침 입니다.';


include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article policy">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">개인정보 처리방침</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="article-section">
            <div class="wrap-narrow">
                <div class="policy__content">
                    <div class="policy-body jt-editor">
                        <?php echo str_replace('[PARTNER_NAMES]', (!empty($partner_names) ? implode(', ', $partner_names) : '-'), Utils::get('content', $current_policy)); ?>
                    </div>

                    <form id="frm_version" class="jt-selectric__wrap">
                        <select name="version" class="jt-selectric">
                            <?php foreach ($data as $row): ?>
                                <option <?php Utils::the_selected('version', $current_policy, 0, Utils::get('version', $row)); ?> value="<?php Utils::the('version', $row); ?>">
                                    <?php Utils::the('version', $row); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div><!-- .sitemap__content -->
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

<script>
    $('#frm_version [name="version"]').on('change', function () {
        $(this).closest('form').trigger('submit');
    });
</script>

</body>

</html>
