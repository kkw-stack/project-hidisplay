<?php
Utils::check_admin_permission('parts');

$list_link = '/cdxmanage/parts/detail' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
$data = array();
$type = '등록';

try {
    if (Utils::get('seq', $_GET)) {
        $type = '수정';
        $data = Container::instance()->resolve(PartDetailService::class)->get_data($_GET['seq']);

        if (empty($data)) {
            throw new Exception('해당 부품 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("부품 상세조회 || 조회부품 : {$data['tpi_seq']}");
    }

} catch (Exception $e) {
    Utils::page_move($list_link, $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2><i class="fas fa fa-external-link-alt"></i> 부품 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>부품 관리</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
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
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data" data-link="<?php echo $list_link; ?>">
                <input type="hidden" name="seq" value="<?php Utils::the('seq', $_GET); ?>" />
                <input type="hidden" name="tp_seq" value="<?php Utils::the('tp_seq', $_GET); ?>" />

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                    <tr>
                        <th class="col-sm-1 center">제목<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="text" id="tpi_title" name="tpi_title" class="form-control" value="<?php Utils::the('tpi_title', $data); ?>" />
                        </td>
                        <th class="col-sm-1 center">카테고리<span class="required">*</span></th>
                        <td class="col-sm-2 center">
                            <input type="text" id="tpi_category" name="tpi_category" class="form-control" value="<?php Utils::the('tpi_category', $data); ?>" />
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1 center">썸네일</th>
                        <td class="col-sm-5">
                            <?php if (Utils::get('tpi_image', $data)): ?>
                                <input type="hidden" name="tpi_image" value="<?php Utils::get('tpi_image', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('tpi_image', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>
                            <p style="padding:10px;">
                                <input type="file" name="tpi_image" id="tpi_image" class="form-control" style="width:300px;" accept="image/*" />
                            </p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 권장사이즈 696 x 522 이미지</p>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                    <tr>
                        <th class="col-sm-1 center">등록일</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" id="regdate" name="regdate" class="form-control" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="작성일자" readonly />

                                </div>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                        </td>
                        <th class="col-sm-1 center">노출</th>
                        <td class="col-sm-2 center">
                            <span class="radio-box">
                                <input type="radio" name="tpi_show" id="tpi_show1" value="Y" <?php Utils::the_checked('tpi_show', $data, 'Y', 'Y'); ?> />
                                <label for="tpi_show1"><em></em>노출</label>
                                <input type="radio" name="tpi_show" id="tpi_show2" value="N" <?php Utils::the_checked('tpi_show', $data, 'Y', 'N'); ?> />
                                <label for="tpi_show2"><em></em>숨김</label>
                            </span>
                        </td>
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
    $('.btn-go-list').click(function () {
        location.href = $(this).data('link');
        return false;
    });


    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        var list_link = $(this).data('link');

        JT.sender.post('/cdxmanage/parts/detail/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                if (data.get('seq')) {
                    location.reload();
                } else {
                    location.href = list_link;
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
