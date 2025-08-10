<?php
Utils::check_admin_permission('parts');

try {
    $type = '등록';
    $data = array();

    if (Utils::get('seq', $_GET)) {
        $type = '수정';
        $data = Container::instance()->resolve(PartService::class)->get_data($_GET['seq']);

        if (empty($data)) {
            throw new Exception('해당 부품업체 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("부품업체 상세조회 || 조회부품업체 : {$data['tp_seq']}");
    }
    $list_link = '/cdxmanage/parts' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/parts', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🧑‍🤝‍🧑 부품업체 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>부품업체 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel col-sm-10">
        <div class="panel-heading">
            <h2 class="panel-title">
                <?php echo $type; ?>
            </h2>
            <div class="panel-actions">
                <button class="btn btn-xs btn-go-list btn-primary" data-link="<?php echo $list_link; ?>"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php echo Utils::get('tp_seq', $data); ?>" />

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1 center">부품업체 명<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="text" name="tp_name" class="form-control" value="<?php Utils::the('tp_name', $data); ?>" />
                        </td>
                        <th class="col-sm-1 center">대표자<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="text" name="tp_ceo" class="form-control" value="<?php Utils::the('tp_ceo', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">연락처<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="text" name="tp_phone" class="form-control" value="<?php Utils::the('tp_phone', $data); ?>" />
                        </td>
                        <th class="col-sm-1 center">이메일<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="email" name="tp_email" class="form-control" value="<?php Utils::the('tp_email', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">분야<span class="required">*</span></th>
                        <td class="col-sm-2">
                            <select name="tp_type">
                                <option value="">분야 전체</option>
                                <?php foreach (StatusLabel::get('parts_type') as $key => $val): ?>
                                    <option value="<?php echo $key; ?>" <?php Utils::the_selected('tp_type', $data, '', $key); ?>>
                                        <?php echo $val; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <th class="col-sm-1 center">노출</th>
                        <td class="col-sm-2 center">
                            <span class="radio-box">
                                <input type="radio" name="tp_show" id="tp_show1" value="Y" <?php Utils::the_checked('tp_show', $data, 'Y', 'Y'); ?> />
                                <label for="tp_show1"><em></em>노출</label>
                                <input type="radio" name="tp_show" id="tp_show2" value="N" <?php Utils::the_checked('tp_show', $data, 'Y', 'N'); ?> />
                                <label for="tp_show2"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1 center">위치<span class="required">*</span></th>
                        <td class="col-sm-2">
                            <input type="text" name="tp_address" class="form-control" value="<?php Utils::the('tp_address', $data); ?>" />
                        </td>
                        <th class="col-sm-1 center">상세위치</th>
                        <td class="col-sm-2">
                            <input type="text" name="tp_address_sub" class="form-control" value="<?php Utils::the('tp_address_sub', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">소개<span class="required">*</span></th>
                        <td class="col-sm-5" colspan="3">
                            <textarea id="tp_content" name="tp_content" rows="4" cols="100"><?php Utils::the('tp_content', $data); ?></textarea>
                        </td>
                    </tr>
                    <?php /* ?>
                    <tr>
                        <th class="col-sm-1 center">썸네일<span class="required">*</span></th>
                        <td class="col-sm-5" colspan="3">
                            <?php if (Utils::get('tp_thumbnail', $data)): ?>
                                <input type="hidden" name="tp_thumbnail" class="form-control" value="<?php Utils::the('tp_thumbnail', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('tp_thumbnail', $data); ?>" alt="" class="onHonverImg" style="width:100px;cursor:pointer" />
                                </p>
                            <?php endif; ?>
                            <p style="padding:10px;">
                                <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="form-control" style="width:300px;" accept="image/*">
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 권장사이즈 1920 x 500 이미지</p>
                            </p>
                        </td>
                    </tr>
                    <?php */ ?>
                    <tr>
                        <th class="col-sm-1 center">로고<span class="required">*</span></th>
                        <td class="col-sm-5" colspan="3">
                            <?php if (Utils::get('tp_logo', $data)): ?>
                                <input type="hidden" name="tp_logo" class="form-control" value="<?php Utils::the('tp_logo', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('tp_logo', $data); ?>" class="onHonverImg" alt="" style="width:100px;cursor:pointer" />
                                </p>
                            <?php endif; ?>
                            <p style="padding:10px;">
                                <input type="file" name="tp_logo" id="tp_logo" class="form-control" style="width:300px;" accept="image/*" />
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 권장사이즈 328 x 100 이미지</p>
                            </p>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1 center">등록일</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" name="regdate" class="form-control" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="등록일" readonly />
                                </div>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                        </td>
                        <th class="col-sm-1 center"></th>
                        <td class="col-sm-2"></td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i>
                            <?php echo $type; ?> 하기
                        </button>
                        <button type="button" class="btn btn-go-list" data-link="<?php echo $list_link; ?>"><i class="fas fa fa-list"></i> 목록으로 </button>
                    </div>
                </div>
            </form>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    // CKEditor INIT
    CKEDITOR.config.allowedContent = true;
    CKEDITOR.replace('tp_content', {
        height: 200,
    });

    // Form Change Event
    var changed = false;
    CKEDITOR.instances.tp_content.on('change', function (e) {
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

    $('.btn-go-list').on('click', function () {
        location.href = $(this).data('link');
        return false;
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        data.append('tp_content', CKEDITOR.instances['tp_content'].getData());

        JT.sender.post('/cdxmanage/parts/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;
                if (!data.get('seq')) {
                    location.href = '/cdxmanage/parts';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
