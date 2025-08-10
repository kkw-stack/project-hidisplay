<?php
Utils::check_admin_permission('event');

$data = array();

try {
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');
    $type = (empty($seq) ? '등록' : '수정');

    if (!empty($seq)) {
        $data = Container::instance()->resolve(EventService::class)->get_data($seq);

        if (empty($data)) {
            throw new Exception('잘못된 접근입니다.');
        }

        Utils::add_admin_log("이벤트 상세조회 || 조회이벤트 : {$seq}");
    }
} catch (Exception $e) {
    page_move('/cdxmanage/event', $e->getMessage());
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    th {
        background: #eee;
    }

    .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio] {
        vertical-align: middle;
    }

    label {
        vertical-align: sub;
    }

    .fa-warning {
        color: #ff9900;
    }
</style>

<header class="page-header">
    <h2>🎉 이벤트 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>
            <li><span>이벤트 상세</span></li>
        </ol>
    </div>
</header>

<div class="row ">
    <section class="panel col-sm-12">
        <div class="panel-heading">
            <h2 class="panel-title"></h2>
            <div class="panel-actions">
                <button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">이벤트 <?php echo $type; ?></h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php echo $seq; ?>" />

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">이벤트명<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: center !important;">
                            <input type="text" id="te_title" name="te_title" value="<?php echo Utils::get('te_title', $data); ?>" class="form-control">
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">썸네일<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <?php if (!empty(Utils::get('te_thumbnail', $data))): ?>
                                <input type="hidden" name="te_thumbnail" value="<?php Utils::the('te_thumbnail', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php echo Utils::get('te_thumbnail', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>

                            <p style="padding:10px;">
                                <input type="file" name="te_thumbnail" id="te_thumbnail" class="form-control" style="width:300px;" />
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 권장사이즈 957 x 714</p>
                            </p>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">이벤트 시작일<span class="required">*</span></th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" class="form-control" name="te_sdate" value="<?php echo (Utils::get('te_sdate', $data) ? substr($data['te_sdate'], 0, 10) : date('Y-m-d')); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>
                        </td>

                        <th class="col-sm-1" style="text-align: center !important;">이벤트 종료일</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" class="form-control" name="te_edate" value="<?php echo (Utils::get('te_edate', $data) ? substr($data['te_edate'], 0, 10) : date('Y-m-d')); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">내용<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <textarea id="te_content" name="te_content" style="height:200px; width:100%"><?php echo Utils::get('te_content', $data); ?></textarea>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" class="form-control" name="regdate" value="<?php echo (Utils::get('regdate', $data) ? Utils::the_date('regdate', $data, 'Y-m-d') : date('Y-m-d')); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                        </td>
                        <th class="col-sm-1" style="text-align: center !important;">노출</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <span class="radio-box">
                                <input type="radio" name="te_show" id="te_show1" value="Y" <?php Utils::checked(Utils::get('te_show', $data, 'Y') != 'N', true); ?> />
                                <label for="te_show1"><em></em>노출</label>
                                <input type="radio" name="te_show" id="te_show2" value="N" <?php Utils::checked(Utils::get('te_show', $data, 'Y'), 'N'); ?> />
                                <label for="te_show2"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button type="submit" class="btn btn-primary"><i class="fas fa fa-save"></i>
                            <?php echo $type; ?> 하기
                        </button>
                        <button type="button" class="btn btn-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    CKEDITOR.config.allowedContent = true;
    CKEDITOR.replace('te_content', {
        height: 500,
    });

    $('.btn-go-list').click(function () {
        history.back();
    });

    $('#view_form').on('submit', function () {
        var $form = $(this);
        var is_create = !$('[name="seq"]', $form).val();
        var data = new FormData(this);
        data.append('te_content', CKEDITOR.instances['te_content'].getData());

        $.ajax({
            url: '/cdxmanage/event/proc/save',
            type: 'post',
            data: data,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (res) {
                alert(res.msg);

                if (res.code) {
                    if (is_create) {
                        history.back();
                    } else {
                        location.reload();
                    }
                }
            },
            error: function (xhr, errorName, error) {
                alert('에러입니다.' + xhr.statusText);
            },
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
