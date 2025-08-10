<?php
Utils::check_admin_permission('banner');

try {
    $data = array();
    $type = '등록';
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');
    $list_url = '/cdxmanage/banner' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

    if (Utils::get('seq', $_GET)) {
        $type = '수정';
        $data = Container::instance()->resolve(BannerService::class)->get_data($_GET['seq']);

        if (empty($data) || Utils::get('status', $data) != 'Y') {
            throw new Exception('해당 배너 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("배너 상세조회 || 조회 배너 : {$data['id']}");
    }
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/banner', $e->getMessage());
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
    <h2>🖼️ 메인 비주얼 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>
            <li><span>메인 비주얼 상세</span></li>
        </ol>
    </div>
</header>

<div class="row ">
    <section class="panel col-sm-10">
        <div class="panel-heading">
            <h2 class="panel-title">
                <?php echo $type; ?>
            </h2>
            <div class="panel-actions">
                <button class="btn btn-xs btn-go-list btn-primary" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1 center">노출</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <span class="radio-box">
                                <input type="radio" name="show" id="show1" value="Y" <?php Utils::the_checked('is_show', $data, 'Y', 'Y'); ?> />
                                <label for="show1"><em></em>노출</label>
                                <input type="radio" name="show" id="show2" value="N" <?php Utils::the_checked('is_show', $data, 'Y', 'N'); ?> />
                                <label for="show2"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1 center">WEB<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <span class="radio-box">
                                <input type="radio" name="type_pc" class="type_pc_tab" value="I" <?php Utils::the_checked('type_pc', $data, 'I', 'I'); ?> /> 이미지
                                <input type="radio" name="type_pc" class="type_pc_tab" value="V" <?php Utils::the_checked('type_pc', $data, 'I', 'V'); ?> /> 영상
                            </span>
                            <div class="video_pc" style="<?php echo (Utils::get('type_pc', $data) == 'I' || Utils::get('type_pc', $data) == '' ? 'display:none;' : ''); ?>">
                                <input type="url" name="video_pc" class="form-control" style="max-width:50%;" value="<?php Utils::the('video_pc', $data); ?>" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> VIMEO 링크를 입력해 주세요.</p>
                            </div>
                            <div class="image_pc">
                                <?php if (Utils::get('thumbnail_pc', $data)): ?>
                                        <input type="hidden" name="thumbnail_pc" value="<?php Utils::the('thumbnail_pc', $data); ?>" />
                                        <p style="padding:10px;">
                                            <?php if (strpos($data['thumbnail_pc'], '.mp4') !== false): ?>
                                                <video width="100" autoplay loop muted>
                                                    <source src="<?php Utils::the('thumbnail_pc', $data); ?>" type="video/mp4" />
                                                </video>
                                            <?php else: ?>
                                                <img src="<?php Utils::the('thumbnail_pc', $data); ?>" class="onHonverImg" style="width:100px;cursor:pointer" alt="" />
                                            <?php endif; ?>
                                        </p>
                                <?php endif; ?>

                                <p style="padding:10px;">
                                    <input type="file" name="thumbnail_pc" id="thumbnail_pc" class="form-control" style="width:300px;" />
                                    <b class="video_pc" style="<?php echo (Utils::get('type_pc', $data) == 'I' || Utils::get('type_pc', $data) == '' ? 'display:none;' : ''); ?>">
                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 영상이 로드 되기 전에 표시할 이미지를 등록해 주세요.</p>
                                    </b>
                                </p>
                            </div>

                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> <?php echo ini_get('upload_max_filesize') ?>이하의 파일만 업로드 가능합니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 1903 x 954</p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">WEB - 타이틀</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="title_pc">
                                <textarea calss="form-control" name="title_pc" rows="4" cols="100"><?php Utils::the('title_pc', $data); ?></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">WEB - 서브 타이틀</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="sub_title_pc">
                                <textarea calss="form-control" name="sub_title_pc" rows="4" cols="100"><?php Utils::the('sub_title_pc', $data); ?></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr class= "link_pc" style="<?php echo (Utils::get('type_pc', $data) == 'V' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">WEB - 링크(URL)</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="link_pc">
                                <input type="text" name="link_pc" class="form-control" style="float:left; max-width:50%;" value="<?php Utils::the('link_pc', $data); ?>" />
                                <input type="checkbox" name="link_type_pc" style="vertical-align: middle; margin-left:10px;" value="Y" <?php echo (Utils::get('link_type_pc', $data) == 'Y' ? 'checked' : ''); ?> />
                                 새창
                            </div>
                        </td>
                    </tr>
                    <tr class= "button_name_pc" style="<?php echo (Utils::get('type_pc', $data) == 'V' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">WEB - 버튼명</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="button_name_pc">
                                <input type="text" name="button_name_pc" class="form-control" style="float:left; max-width:50%;" value="<?php Utils::the('button_name_pc', $data); ?>" />
                            </div>
                        </td>
                    </tr>
                    <tr class= "video_pc" style="<?php echo (Utils::get('type_pc', $data) == 'I' || Utils::get('type_pc', $data) == '' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">WEB - 팝업 영상 주소(VIMEO)</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="popup_video_pc">
                                <input type="text" name="popup_video_pc" class="form-control" style="max-width:50%;" value="<?php Utils::the('popup_video_pc', $data); ?>" />
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1 center">MOBILE<span class="required">*</span></th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <span class="radio-box">
                                <input type="radio" name="type_mobile" class="type_mobile_tab" value="I" <?php Utils::the_checked('type_mobile', $data, 'I', 'I'); ?> /> 이미지
                                <input type="radio" name="type_mobile" class="type_mobile_tab" value="V" <?php Utils::the_checked('type_mobile', $data, 'I', 'V'); ?> /> 영상
                            </span>
                            <div class="video_mobile" style="<?php echo (Utils::get('type_mobile', $data) == 'I' || Utils::get('type_mobile', $data) == '' ? 'display:none;' : ''); ?>">
                                <input type="url" name="video_mobile" class="form-control" style="max-width:50%;" value="<?php Utils::the('video_mobile', $data); ?>" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> VIMEO 링크를 입력해 주세요.</p>
                            </div>
                            <div class="image_mobile">
                                <?php if (Utils::get('thumbnail_mobile', $data)): ?>
                                    <input type="hidden" name="thumbnail_mobile" value="<?php Utils::the('thumbnail_mobile', $data); ?>" />
                                    <p style="padding:10px;">
                                        <?php if (strpos(Utils::get('thumbnail_mobile', $data), '.mp4') !== false): ?>
                                            <video width="100" autoplay loop muted>
                                                <source src="<?php Utils::the('thumbnail_mobile', $data); ?>" type="video/mp4" />
                                            </video>
                                        <?php else: ?>
                                            <img src="<?php Utils::the('thumbnail_mobile', $data); ?>" class="onHonverImg" style="width:100px;cursor:pointer" alt="" />
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                <p style="padding:10px;">
                                    <input type="file" name="thumbnail_mobile" id="thumbnail_mobile" class="form-control" style="width:300px;" />

                                    <b  class="video_mobile" style="<?php echo (Utils::get('type_mobile', $data) == 'I' || Utils::get('type_mobile', $data) == '' ? 'display:none;' : ''); ?>">
                                        <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 영상이 로드 되기 전에 표시할 이미지를 등록해 주세요.</p>
                                    </b>
                                </p>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> <?php echo ini_get('upload_max_filesize'); ?>이하의 파일만 업로드 가능합니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 780 x 1688</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지 또는 영상을 등록해 주세요.</p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">MOBILE - 타이틀</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="title_mobile">
                                <textarea calss="form-control" name="title_mobile" rows="4" cols="100"><?php Utils::the('title_mobile', $data); ?></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">MOBILE - 서브 타이틀</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="sub_title_mobile">
                                <textarea calss="form-control" name="sub_title_mobile" rows="4" cols="100"><?php Utils::the('sub_title_mobile', $data); ?></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr class="link_mobile" style="<?php echo (Utils::get('type_mobile', $data) == 'V' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">MOBILE - 링크(URL)</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="link_mobile">
                                <input type="text" name="link_mobile" class="form-control" style="float:left; margin-left:10px; max-width:50%;" value="<?php Utils::the('link_mobile', $data); ?>" />
                                <input type="checkbox" name="link_type_mobile" style="vertical-align: middle; margin-left:10px;" value="Y" <?php echo (Utils::get('link_type_mobile', $data) == 'Y' ? 'checked' : ''); ?> /> 
                                 새창
                            </div>
                        </td>
                    </tr>
                    <tr class="button_name_mobile" style="<?php echo (Utils::get('type_mobile', $data) == 'V' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">MOBILE - 버튼명</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="button_name_mobile">
                                <input type="text" name="button_name_mobile" class="form-control" style="float:left; margin-left:10px; max-width:50%;" value="<?php Utils::the('button_name_mobile', $data); ?>" />
                            </div>
                        </td>
                    </tr>
                    <tr class="video_mobile" style="<?php echo (Utils::get('type_mobile', $data) == 'I' || Utils::get('type_mobile', $data) == '' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">MOBILE - 팝업 영상 주소(VIMEO)</th>
                        <td class="col-sm-5" style="text-align: left !important;">
                            <div class="popup_video_mobile">
                                <input type="text" name="popup_video_mobile" class="form-control" style="max-width:50%;" value="<?php Utils::the('popup_video_mobile', $data); ?>" />
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed;margin-top:10px;">
                    <tr>
                        <th class="col-sm-1 center">등록일</th>
                        <td class="col-sm-5">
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
                    </tr>
                </table>
                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i>
                            <?php echo $type; ?> 하기
                        </button>
                        <button type="button" class="btn btn-default btn-go-list" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로 </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('.type_pc_tab').on('click', function () {
        var type = $(this).val();

        if(type == "I"){
            $(".video_pc").hide();
            $(".link_pc").show();
            $(".button_name_pc").show();
        }
        if(type == "V"){
            $(".video_pc").show();
            $(".link_pc").hide();
            $(".button_name_pc").hide();
        }
    });

    $('.type_mobile_tab').on('click', function () {
        var type = $(this).val();

        if(type == "I"){
            $(".video_mobile").hide();
            $(".link_mobile").show();
            $(".button_name_mobile").show();
        }
        if(type == "V"){
            $(".video_mobile").show();
            $(".link_mobile").hide();
            $(".button_name_mobile").hide();
        }
    });

    $('.btn-go-list').on('click', function () {
        location.href = $(this).data('link') || '/cdxmanage/banner';
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);

        JT.sender.post('/cdxmanage/banner/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;

                if (!data.get('seq')) {
                    location.href = '/cdxmanage/banner';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
