<?php
Utils::check_admin_permission('faq');

$list_url = '/cdxmanage/faq' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    $data = array();
    $type = '등록';
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');

    if (Utils::get('seq', $_GET)) {
        $type = '수정';
        $data = Container::instance()->resolve(FaqService::class)->get_data($_GET['seq']);

        if (empty($data) || Utils::get('status', $data) != 'Y') {
            throw new Exception('해당 FAQ 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("FAQ 상세조회 || 조회 FAQ : {$data['id']}");
    }
} catch (Exception $e) {
    Utils::page_move($list_url, $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> ❓ FAQ 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>FAQ 상세</span></li>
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

                <h4>FAQ 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">질문 명<span class="required">*</span></th>
                            <td class="col-sm-5">
                                <input type="text" name="question" class="form-control" value="<?php Utils::the_escape('question', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">카테고리<span class="required">*</span></th>
                            <td class="col-sm-5"  style="text-align: left !important;">
                                <select name="type">
                                    <?php foreach (StatusLabel::get('faq_type') as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected(Utils::get('type', $data), $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">답변<span class="required">*</span></th>
                            <td class="col-sm-5">
                                <textarea id="answer" name="answer" style="height:200px; width:100%"><?php Utils::the('answer', $data); ?></textarea>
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
                            <th class="col-sm-1 center">노출 여부</th>
                            <td class="col-sm-5">
                                <input type="radio" name="show" id="show_y" value="Y" <?php Utils::the_checked('is_show', $data, 'N', 'Y'); ?> />
                                <label for="show1"><em></em>노출</label>
                                <input type="radio" name="show" id="show_n" value="N" <?php Utils::the_checked('is_show', $data, 'N', 'N'); ?> />
                                <label for="show2"><em></em>숨김</label>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 메인 노출 상태 시 숨김처리가 불가합니다.</p>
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
    CKEDITOR.replace('answer', {
        height: 200,
    });


    // Form Change Event
    var changed = false;
    CKEDITOR.instances.answer.on('change', function (e) {
        changed = true;
    });
    $(function () {
        $('#view_form').on('change', 'input, textarea', function (e) {
            changed = true;
        });
    });
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });

    $('.btn-go-list').click(function () {
        location.href = $(this).data('link');
        return false;
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);

        data.append('answer', CKEDITOR.instances['answer'].getData());

        JT.sender.post('/cdxmanage/faq/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;

                if (!data.get('seq')) {
                    location.href = '/cdxmanage/faq';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
