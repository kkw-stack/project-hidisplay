<?php
Utils::check_admin_permission('agreement');

try {
    $data = array();
    $type = '등록';
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');
    $list_url = '/cdxmanage/agreement' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

    if (Utils::get('seq', $_GET)) {
        $type = '수정';
        $data = Container::instance()->resolve(AgreementService::class)->get_data($_GET['seq']);
        $tab_type = Utils::get('type', $data);
        $tab_title = StatusLabel::get('agreement_tab', Utils::get('type', $data));

        if (empty($data) || Utils::get('status', $data) != 'Y') {
            throw new Exception('해당 약관 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("{$tab_title} 상세조회 || 조회 {$tab_title}");
    }
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/agreement', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>약관 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>약관 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title"></h2>
            <div class="panel-actions">
                <button class="btn btn-xs btn-go-list btn-primary" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>

            <h2 class="panel-title">
                <?php echo $type; ?>
            </h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <input type="hidden" name="type" value="<?php echo $type; ?>" />

                <h4>약관 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">버전<span class="required">*</span></th>
                            <td class="col-sm-5">
                                <input type="text" name="version" class="form-control" value="<?php Utils::the('version', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">내용<span class="required">*</span></th>
                            <td class="col-sm-5">
                                <textarea id="content" name="content" style="height:200px; width:100%;"><?php Utils::the('content', $data); ?></textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <h4>상세 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">등록일</th>
                            <td class="col-sm-5">
                                <div class="form-group">
                                    <div class="input-daterange input-group" data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:25%;">
                                        <span class="input-group-addon" style="border-width:1px;">
                                            <i class="fa fa-calendar" aria-hidden="true"></i>
                                        </span>
                                        <input type="text" class="form-control" name="regdate" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="등록일" readonly />
                                    </div>
                                </div>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">구분</th>
                            <td class="col-sm-5"  style="text-align: left !important;">
                                <span class="radio-box">
                                    <?php foreach (StatusLabel::get('agreement_tab') as $key => $label): ?>
                                        <input type="radio" name="type" id="type<?php echo $key;?>" value="<?php echo $key;?>" <?php Utils::the_checked('type', $data, '1', $key); ?> />
                                        <label for="type<?php echo $key;?>"><em></em><?php echo $label; ?></label>
                                    <?php endforeach; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">노출 여부</th>
                            <td class="col-sm-5">
                                <input type="radio" name="show" id="show1" value="Y" <?php Utils::the_checked('is_show', $data, 'Y', 'Y'); ?> />
                                <label for="show1"><em></em>노출</label>
                                <input type="radio" name="show" id="show2" value="N" <?php Utils::the_checked('is_show', $data, 'Y', 'N'); ?> />
                                <label for="show2"><em></em>숨김</label>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button type="submit" class="btn btn-primary"><i class="fas fa fa-save"></i>
                            <?php echo $type; ?> 하기
                        </button>
                        <button type="button" class="btn btn-go-list" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로 </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    // CKEditor INIT
    CKEDITOR.config.allowedContent = true;
    CKEDITOR.replace('content', {
        height: 200,
    });

    // Form Change Event
    var changed = false;
    CKEDITOR.instances.content.on('change', function (e) {
        changed = true;
    });

    $(function () {
        $('#view_form').on('change', 'input, textarea', function (e) {
            changed = true;
        });
    });

    /*
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });
    */

    $('.btn-go-list').click(function () {
        location.href = $(this).data('link');
        return false;
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        data.append('content', CKEDITOR.instances['content'].getData());

        JT.sender.post('/cdxmanage/agreement/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = true;
                if (!data.get('seq')) {
                    location.href = '/cdxmanage/agreement';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
