<?php
Utils::check_admin_permission('popup');

try {
    $type = (Utils::get('seq', $_GET) ? '수정' : '등록');
    $data = array();
    $list_url = '/cdxmanage/popup' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

    if (Utils::get('seq', $_GET)) {
        $data = Container::instance()->resolve(PopupService::class)->get_data($_GET['seq']);

        if (empty($data)) {
            throw new Exception('해당 팝업을 찾을 수 없습니다.');
        }

        Utils::add_admin_log("팝업 상세조회 || 조회팝업 : {$data['tp_seq']}");
    }
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/popup', $e->getMessage());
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
    <h2><i class="fas fa fa-external-link-alt"></i> 팝업 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>회원 상세</span></li>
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
                <button data-link="<?php echo $list_url; ?>" class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data" action="/cdxmanage/proc/bannerProc.php">
                <input type="hidden" name="seq" value="<?php Utils::the('tp_seq', $data); ?>" />

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">제목<span class="required">*</span></th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <input type="text" id="tp_title" name="tp_title" class="form-control" value="<?php Utils::the('tp_title', $data); ?>" />
                        </td>
                        <th class="col-sm-1" style="text-align: center !important;"></th>
                        <td class="col-sm-2" style="text-align: center !important;"></td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">노출 시작</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" id="tp_sdate" name="tp_sdate" class="form-control" placeholder="노출 시작 일자" value="<?php Utils::the_date('tp_sdate', $data, 'Y-m-d'); ?>" readonly />
                                </div>
                            </div>
                        </td>
                        <th class="col-sm-1" style="text-align: center !important;">노출 종료</th>
                        <td class="col-sm-2">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" id="tp_edate" name="tp_edate" class="form-control" value="<?php Utils::the_date('tp_edate', $data, 'Y-m-d'); ?>" placeholder="노출 종료 일자" readonly />
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">타입</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <span class="radio-box">
                                <input type="radio" name="tp_type" id="tp_type1" value="NEW" <?php Utils::the_checked('tp_type', $data, 'NEW', 'NEW'); ?> />
                                <label for="tp_type1"><em></em>새창 링크</label>
                                <input type="radio" name="tp_type" id="tp_type2" value="IN" <?php Utils::the_checked('tp_type', $data, 'NEW', 'IN'); ?> />
                                <label for="tp_type2"><em></em>이동 페이지</label>
                            </span>
                        </td>
                    </tr>
                    <tr id="OUT" class="link_area">
                        <th class="col-sm-1" style="text-align: center !important;">링크</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <input type="text" id="tp_link" name="tp_link" class="form-control" value="<?php Utils::the('tp_link', $data); ?>" />
                        </td>
                    </tr>
                    <?php /* ?>
                    <tr id="IN" class="link_area">
                        <th class="col-sm-1" style="text-align: center !important;"> 내용</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <textarea id="tp_content" name="tp_content" style="height:200px; width:100%"><?php Utils::the('tp_content', $data); ?></textarea>
                        </td>
                    </tr>
                    <?php */ ?>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">썸네일<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <?php if (!empty(Utils::get('tp_thumbnail', $data))): ?>
                                <p style="padding:10px;">
                                    <img src="<?php echo $data['tp_thumbnail']; ?>" alt="" style="width: 100px;cursor: pointer;" class="onHonverImg" />
                                </p>
                            <?php endif; ?>
                            <p style="padding:10px;">
                                <input type="file" id="tp_thumbnail" name="tp_thumbnail" class="form-control" style="width: 300px;" accept="image/*" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 권장사이즈 300 x 210 이미지</p>
                                <!--
                                <i class="fa fas fa-warning"></i> 배너 이미지는<?php echo $upload_max_filesize; ?>이하의  jpg.png 파일만 가능합니다.<br/><br/>
                                <i class="fa fas fa-warning"></i> 플랫폼 메인 배경 이미지 권장 사이즈 1920px * 700px<br />
                                <i class="fa fas fa-warning"></i> CENTER 메인 배경 이미지 권장 사이즈 1920px * 700px<br />
                                <i class="fa fas fa-warning"></i> EXPERT 메인 권장 사이즈 648px * 454px<br />
                                -->
                            </p>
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
                                    <input type="text" id="regdate" name="regdate" class="form-control" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>

                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                        </td>
                        <th class="col-sm-1" style="text-align: center !important;">노출</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <span class="radio-box">
                                <input type="radio" name="tp_show" id="tp_show1" value="Y" <?php Utils::the_checked('tp_show', $data, 'Y', 'Y'); ?> />
                                <label for="tp_show1"><em></em>노출</label>
                                <input type="radio" name="tp_show" id="tp_show2" value="N" <?php Utils::the_checked('tp_show', $data, 'Y', 'N'); ?> />
                                <label for="tp_show2"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btp-save"><i class="fas fa fa-save"></i>
                            <?php echo $type; ?> 하기
                        </button>
                        <button type="button" data-link="<?php echo $list_url; ?>" class="btn btn-default btn-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                    </div>
                </div>
            </form>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    /*
    CKEDITOR.replace('tp_content', {
        height: 200,
    });
    */

    $('.btn-go-list').on('click', function () {
        if ($(this).data('link')) {
            location.href = $(this).data('link');
        } else {
            location.href = '/cdxmanage/popup';
        }

        return false;
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        // data.append('tp_content', CKEDITOR.instances['tp_content'].getData());

        $.ajax({
            url: '/cdxmanage/popup/proc/save',
            type: 'post',
            data: data,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (res) {
                alert(res.msg);

                if (res.code) {
                    if (data.get('seq')) {
                        location.reload();
                    } else {
                        history.back();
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
