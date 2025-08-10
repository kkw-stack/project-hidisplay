<?php
Utils::check_admin_permission('partner');

try {
    if (!Utils::get('seq', $_GET)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(PartnerService::class)->get_data($_GET['seq']);
    
    $mail_click_count = Container::instance()->resolve(PartnerService::class)->get_click_count(array ('seq' => Utils::get('tp_seq', $data)));

    $introduction = Utils::get('tp_introduction', $data);

    list($partner_member_data, $total_count) = Container::instance()->resolve(PartnerService::class)->get_partner_member_data($_GET['seq']);

    Utils::add_admin_log("파트너 상세조회 || 조회파트너 : {$data['tp_seq']}");

    $list_link = '/cdxmanage/partner' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/partner', $e->getMessage());
}

function render_partner_member_item($key = 0, $data = array())
{
?>
    <tr class="partner_member_item">
        <input type="hidden" name="member[<?php echo $key; ?>][seq]" data-name="partner_member_seq" value="<?php Utils::the('to_seq', $data); ?>" />

        <td>
            <input type="text" name="member[<?php echo $key; ?>][name]" data-name="name" class="form-control" value="<?php Utils::the_escape('to_name', $data); ?>" />
        </td>
        <td>
            <input type="text" name="member[<?php echo $key; ?>][phone]" data-name="phone" class="form-control auto_hyphen" maxlength="13" value="<?php Utils::the_phone(Utils::get_escape('to_phone', $data)); ?>" />
        </td>
        <td>
            <input type="text" name="member[<?php echo $key; ?>][email]" data-name="email" class="form-control" value="<?php Utils::the_escape('to_email', $data); ?>" />
        </td>
        <?php /* ?>
        <td>
            <input type="checkbox" name="member[<?php echo $key; ?>][to_authentication][]" data-name="p_authentication" value="P" <?php echo (Utils::get('to_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('to_authentication', $data, 'A', 'P')); ?> />
            <label for="p_authentication"><em></em>휴대폰</label>

            <input type="checkbox" name="member[<?php echo $key; ?>][to_authentication][]" data-name="e_authentication" value="E" <?php echo (Utils::get('to_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('to_authentication', $data, 'A', 'E')); ?> />
            <label for="e_authentication"><em></em>이메일</label>
        </td>
        <?php */ ?>
        <td style="text-align: center;">
            <button type="button" class="btn btn-dark btn_remove_item" data-seq="<?php Utils::the('to_seq', $data); ?>" data-mem="<?php Utils::the('tm_seq', $data); ?>" data-pseq="<?php Utils::the('to_pseq', $data); ?>">
                <i class="fa fas fa-trash-o"></i> 삭제
            </button>
        </td>
    </tr>
<?php } ?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>🧑‍🤝‍🧑 파트너스 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>파트너스 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title">수정</h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php echo Utils::the('tp_seq', $data); ?>" />
                <input type="hidden" name="tm_seq" value="<?php Utils::the('tm_seq', $data); ?>" />
                <input type="hidden" name="introduction" value="" />

                <h4>표시</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">노출 여부</th>
                            <td class="col-sm-5">
                                <span class="radio-box">
                                    <input type="radio" name="tp_show" id="tp_show_y" value="Y" <?php Utils::the_checked('tp_show', $data, 'N', 'Y'); ?> />
                                    <label for="tp_show_y"><em></em>노출</label>

                                    <input type="radio" name="tp_show" id="tp_show_n" value="N" <?php Utils::the_checked('tp_show', $data, 'N', 'N'); ?> />
                                    <label for="tp_show_n"><em></em>숨김</label>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <h4>계정 정보(담당자)</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">담당자 이름</th>
                            <td class="col-sm-5">
                                <input type="text" name="tm_name" class="form-control" maxlength="13" value="<?php Utils::the_escape('tm_name', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">담당자 연락처</th>
                            <td class="col-sm-5">
                                <input type="text" name="tm_phone" class="form-control" maxlength="13" value="<?php Utils::the_escape('tm_phone', $data); ?>" />
                            </td>
                        </tr>
                        <tr >
                            <th class="col-sm-1 center">안심번호</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_security_number" class="form-control" value="<?php Utils::the_escape('tp_security_number', $data); ?>" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 안심번호 서비스 업체에서 제공해주는 관리자 페이지에서 안심번호를 매핑할 수 있습니다.</p>
                            </td>
                        </tr>
                        <tr >
                            <th class="col-sm-1 center">담당자 직책</th>
                            <td class="col-sm-5">
                                <input type="text" name="tm_position" class="form-control" value="<?php Utils::the_escape('tm_position', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center" style="background-color:#666666; color:#fff;">담당자 이메일(ID)<b style="color:red;">*</b></th>
                            <td class="col-sm-5">
                                <p>
                                    <?php Utils::the_escape('tm_email', $data); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">비밀번호 변경</th>
                            <td class="col-sm-5">
                                <input type="password" name="tm_password" class="form-control" autocomplete="new-password" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 비밀번호 수정시에만 입력해주세요.</p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 비밀번호는 영문(대/소문자), 숫자, 특수문자 3가지 조합 8자리 이상입력해주세요.</p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">비밀번호 확인</th>
                            <td class="col-sm-5">
                                <input type="password" name="tm_password_confirm" class="form-control" />

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 비밀번호 수정시에만 입력해주세요.</p>
                            </td>
                        </tr>
                        <?php /* ?>
                        <tr>
                            <th class="col-sm-1 center">OTP 담당자 인증수단</th>
                            <td class="col-sm-5">
                                <span class="radio-box">
                                    <input type="checkbox" name="tp_authentication[]" value="P" <?php echo (Utils::get('tp_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('tp_authentication', $data, 'A', 'P')); ?> />
                                    <label for="tp_authentication"><em></em>휴대폰</label>

                                    <input type="checkbox" name="tp_authentication[]" value="E" <?php echo (Utils::get('tp_authentication', $data) == 'A' ? 'checked' : Utils::the_checked('tp_authentication', $data, 'A', 'E')); ?> />
                                    <label for="tp_authentication"><em></em>이메일</label>
                                </span>
                            </td>
                        </tr>
                        <?php */ ?>
                    </tbody>
                </table>

                <h4>견적상담 파트너스 연결 구성원 추가</h4>
                <div class="list-draggable">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="col-sm-1 center">이름</th>
                                <th class="col-sm-2 center">휴대폰 번호</th>
                                <th class="col-sm-2 center">이메일</th>
                                <!--<th class="col-sm-2 center">OTP 인증수단</th>-->
                                <th class="col-sm-1 center">관리</th>
                            </tr>
                        </thead>
                        <tbody id="partner_member_wrapper">
                            <?php if (!empty($partner_member_data)): ?>
                                <?php foreach ($partner_member_data as $key => $row): ?>
                                    <?php $row['tm_seq'] = $data['tm_seq']; ?>

                                    <?php render_partner_member_item($key, $row); ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td style="text-align: right;" colspan="5">
                                    <button type="button" class="btn btn-primary btn_add_partner_member"><i class="fas fa fa-plus"></i> 구성원 추가</button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <h4>파트너스 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">파트너스 명</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_name" class="form-control" value="<?php Utils::the_escape('tp_name', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">대표자</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_ceo" class="form-control" value="<?php Utils::the_escape('tp_ceo', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">사업자 등록 번호</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_companyNumber" class="form-control" value="<?php Utils::the_escape('tp_companyNumber', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">회사 전화번호</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_tel" class="form-control" maxlength="13" value="<?php Utils::the_escape('tp_tel', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">프로젝트 수 (3년 평균) : 건</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_project_cnt" class="form-control" value="<?php Utils::the_escape('tp_project_cnt', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">매출 (3년 평균) :억원</th>
                            <td class="col-sm-5">
                                <input type="text" name="tp_sales" class="form-control" value="<?php Utils::the_escape('tp_sales', $data); ?>" />
                            </td>
                        </tr>
                    </tbody>
                </table>


                <h4>상세 정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">로고 이미지(기본)</th>
                            <td class="col-sm-5">
                                <?php if (!empty(Utils::get('tp_logo', $data))): ?>
                                    <input type="hidden" name="tp_logo" class="form-control" value="<?php Utils::the('tp_logo', $data); ?>" />
                                    <p style="padding:10px;">
                                        <img src="<?php echo $data['tp_logo']; ?>" class="onHonverImg" alt="" style="width:100px;cursor:pointer" />
                                    </p>
                                <?php endif; ?>
                                <p style="padding:10px;">
                                    <input type="file" name="tp_logo" id="tp_logo" class="form-control" style="width:300px;" accept="image/*" />
                                </p>

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 328 x 100</p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지 확장자 png 등록 권장</p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">로고 이미지(설치사례)</th>
                            <td class="col-sm-5">
                                <?php if (!empty(Utils::get('tp_thumbnail', $data))): ?>
                                    <input type="hidden" name="tp_thumbnail" class="form-control" value="<?php Utils::the('tp_thumbnail', $data); ?>" />
                                    <p style="padding:10px;">
                                        <img src="<?php echo $data['tp_thumbnail']; ?>" class="onHonverImg" alt="" style="width:100px;cursor:pointer" />
                                    </p>
                                <?php endif; ?>

                                <p style="padding:10px;">
                                    <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="form-control" style="width:300px;" accept="image/*" />
                                </p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 64 x 64</p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지 확장자 png 등록 권장</p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">회사 소개서 첨부</th>
                            <td class="col-sm-5">
                                <p style="padding:10px;">
                                    <input type="file" name="tp_introduction" id="tp_introduction" class="form-control" style="width:300px;" accept=".pdf" />
                                </p>

                                <?php if (!empty(Utils::get('tp_introduction', $data))): ?>
                                    <?php
                                    $filename = Utils::get('name', $introduction);
                                    $file_name = substr($filename, 0, strrpos($filename, '.'));
                                    $file_ext = substr($filename, strrpos($filename, '.') + 1);
                                    ?>

                                    <input type="hidden" name="tp_introduction" class="form-control jt-file-upload__hidden" value="<?php Utils::the('path', $introduction); ?>" />

                                    <p style="padding:10px;" class="jt-file-upload__item">
                                        <a href="<?php Utils::the('path', $introduction); ?>" download="<?php Utils::the('name', $introduction); ?>">
                                            <span lang="en">
                                                <?php echo (mb_strlen($filename, 'utf-8') > 12) ? (mb_substr($file_name, 0, 12, 'utf-8') . '....' . $file_ext) : $filename; ?>
                                            </span>
                                        </a>

                                        <a href="javascript:void(0);" class="btn_upload__remove">
                                            <i class="fa fa-close"></i>
                                        </a>
                                    </p>
                                <?php endif; ?>

                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> PDF 파일 등록</p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 용량 10MB 미만 등록 권장</p>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-1 center">소개</th>
                            <td class="col-sm-5">
                                <textarea id="tp_content" name="tp_content" rows="4" cols="100"><?php Utils::the('tp_content', $data); ?></textarea>
                            </td>
                        </tr>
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
                            <th class="col-sm-1 center">설립일</th>
                            <td class="col-sm-5">
                                <div class="form-group">
                                    <div class="input-daterange input-group" data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:25%;">
                                        <span class="input-group-addon" style="border-width:1px;">
                                            <i class="fa fa-calendar" aria-hidden="true"></i>
                                        </span>
                                        <input type="text" class="form-control" name="tp_foundation" value="<?php Utils::the_date('tp_foundation', $data, 'Y-m-d'); ?>" placeholder="창립일" readonly />
                                    </div>
                                </div>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <h4>이메일 클릭 수 카운트</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">타이틀</th>
                                <td class="col-sm-5">
                                    <span class="radio-box">
                                        <input type="radio" name="count-date" id="count-date__all" value="all" checked />
                                        <label for="count-date__all"><em></em>모든기간</label>

                                        <input type="radio" name="count-date" id="count-date__picker" value="date"/>
                                        <label for="count-date__picker"><em></em>날짜선택</label>
                                    </span>
                                    <div class="form-group" style="vertical-align:middle; display:none;">
                                        <!-- 시작일 -->
                                        <span class="input-daterange input-group" data-plugin-datepicker="" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" style="max-width:25%; display: inline-table; vertical-align: middle;">
                                            <span class="input-group-addon" style="border-width:1px;">
                                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                            </span>
                                            <input type="text" class="form-control count-date__start" value="<?php echo date("Y-m-d", mktime(0, 0, 0, intval(date('m')), 1, intval(date('Y'))  )); ?>" placeholder="시작일" readonly />
                                        </span>
                                        <span style="display: inline-block; vertical-align: middle;"> - </span>
                                        <!-- 종료일 -->
                                        <span class="input-daterange input-group" data-plugin-datepicker="" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" style="max-width:25%; display: inline-table; vertical-align: middle;">
                                            <span class="input-group-addon" style="border-width:1px;">
                                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                            </span>
                                            <input type="text" class="form-control count-date__end" value="<?php echo date("Y-m-d");?>" placeholder="종료일" readonly />
                                        <span>
                                    </div>
                                </td>
                            <tr>
                            <th class="col-sm-1 center">이메일 카운트</th>
                                <td class="col-sm-5">
                                    <p class="description">클릭수 : <span class="email-count"><?php echo $mail_click_count; ?></span></p>
                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 전화번호 카운트는 안심번호 서비스 업체에서 제공하는 관리자에서 확인이 가능합니다.</p>
                                </td>
                            </tr>
                        </tr>
                    </tbody>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button type="submit" class="btn btn-primary">저장하기</button>
                        <a href="<?php echo $list_link; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로 </a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<template id="partner_member_item" style="display: none;">
    <?php render_partner_member_item(); ?>
</template>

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

    /*
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });
    */

    function partner_member_item_rename() {
        $('#partner_member_wrapper > tr').each(function (idx) {
            var $this = $(this);

            $this.find('[data-name="partner_member_seq"]').attr('name', 'member[' + idx + '][seq]');
            $this.find('[data-name="name"]').attr('name', 'member[' + idx + '][name]');
            $this.find('[data-name="phone"]').attr('name', 'member[' + idx + '][phone]');
            $this.find('[data-name="email"]').attr('name', 'member[' + idx + '][email]');
            //$this.find('[data-name="p_authentication"]').attr('name', 'member[' + idx + '][to_authentication][]');
            //$this.find('[data-name="e_authentication"]').attr('name', 'member[' + idx + '][to_authentication][]');
        });

        changed = true;
    }


    $('.btn_add_partner_member').on('click', function () {
        var $template = $($('#partner_member_item').html());
        var count = $('#partner_member_wrapper > tr').length;

        $template.find('[data-name="partner_member_seq"]').attr('name', 'member[' + count + '][seq]');
        $template.find('[data-name="name"]').attr('name', 'member[' + count + '][name]');
        $template.find('[data-name="phone"]').attr('name', 'member[' + count + '][phone]');
        $template.find('[data-name="email"]').attr('name', 'member[' + count + '][email]');
        //$template.find('[data-name="p_authentication"]').attr('name', 'member[' + count + '][to_authentication][]');
        //$template.find('[data-name="e_authentication"]').attr('name', 'member[' + count + '][to_authentication][]');

        $('#partner_member_wrapper').append($template);

        return false;
    });

    $('#partner_member_wrapper').on('click', '.btn_remove_item', function () {
        var seq = $(this).data('seq');
        var mem= $(this).data('mem');
        var pseq = $(this).data('pseq');
        
        if (!seq) {
            $(this).closest('.partner_member_item').remove();
            partner_member_item_rename();
            return false;
        }

        if (confirm('저장된 구성원을 정말 삭제 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/partner/proc/remove', { seq: seq, mem: mem, pseq: pseq, }, function (res) {
                if (res.code == false) {
                    alert(res.msg);
                }
            });

            $(this).closest('.partner_member_item').remove();
            partner_member_item_rename();
        }

        return false;
    });

    $(document).on("keyup", ".auto_hyphen", function() { 
        $(this).val($(this).val().replace(/[^0-9]/g, "").replace(/^(\d{2,3})(\d{3,4})(\d{4})$/, `$1-$2-$3`));
    });

    // Form Submit
    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        var null_error  = 0;
        var phone_errer = 0;
        var email_errer = 0;

        var introduction_siez = data.get('tp_introduction')['size'];
        var filesize = (introduction_siez / 1024 / 1024);

        if (filesize > 10) {
            alert('회사 소개서 첨부는 최대 10MB 이하까지 첨부 가능합니다.');
            return false;
        }

        $('#partner_member_wrapper > tr').each(function (key) {
            //var name = data.get('member[' + key + '][name]');
            var phone = data.get('member[' + key + '][phone]');
            var email = data.get('member[' + key + '][email]');
            
            if (!phone || !email) {
                null_error++;
            }

            if (phone) {
                var phone_filter = /^(?:(010-\d{4})|(01[1|6|7|8|9]-\d{3,4}))-(\d{4})$/;

                if (!phone_filter.test(phone)) {
                    phone_errer++;
                }
            }

            if (email) {
                var email_filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;

                if (!email_filter.test(email)) {
                    email_errer++;
                }
            }
        });

        if (null_error) {
            alert('구성원 인원 중 정보(휴대폰 번호, 이메일)를 입력 후 저장 해주세요.');
            return false;
        }
        
        if (phone_errer) {
            alert('구성원 인원 중 휴대폰 번호의 양식에 맞지 않는 인원이 있습니다.');
            return false;
        }

        if (email_errer) {
            alert('구성원 인원 중 이메일의 양식에 맞지 않는 인원이 있습니다.');
            return false;
        }

        if (data.get('tm_password') || data.get('tm_password_confirm')) {
            try {
                JT.validator.password(data.get('tm_password'), data.get('tm_password_confirm'));
            } catch (e) {
                alert(e.message);
                return false;
            }
        }

        data.append('tp_content', CKEDITOR.instances['tp_content'].getData());

        JT.sender.post('/cdxmanage/partner/proc/update', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;
                location.reload();
            }
        });

        return false;
    });

    $('.btn_upload__remove').on('click', function () {
        $(this).closest('.jt-file-upload__item').remove();
        $('input[name=introduction]').val(1);
    });

    // 이메일 조회 기간 변경
    $('[name="count-date"]').on('change', function(){
        var $this    = $(this),
            $date    = $this.parent().siblings('.form-group'),
            checkVal = $('[name="count-date"]:checked').val();

        if( checkVal !== 'all' ) {
            var start = $date.find('.count-date__start').val(),
                end   = $date.find('.count-date__end').val();

            $date.show();

            get_email_count( start, end );
        } else {
            $date.hide();

            get_email_count();
        }
    });

    // 데이트피커 변경
    $('.count-date__start, .count-date__end').on('change', function(){
        var checkVal = $('[name="count-date"]:checked').val();
            start    = $('.count-date__start').val(),
            end      = $('.count-date__end').val();

        if( checkVal !== 'all' && ( start && end ) ) {
            get_email_count( start, end );
        }
    });

    // 이메일 카운트 조회
    function get_email_count( start, end ){
        var $count = $('.email-count'),
            seq = $('input[name="seq"]').val();

        //ajax 처리
        if( !start && !end ){
            // 모든기간 data
            var data = {
                seq: seq
            };
        } else {
            // 특정기간 data
            var data = {
                seq: seq,
                start: start,
                end: end
            };
        }

        JT.sender.post(
            '/cdxmanage/partner/proc/click', 
            data, 
            function ( res ) {
                console.log(res.msg);

                if ( res.code == true ) {
                    // Success
                    if (start > end) {
                        if (res.count == 0) {
                            res.count = '-';
                        }
                    }

                    $count.text(res.count);
                }
            },
            function ( err ) {
                // Error
                console.log( err.msg );
            }
        );
    }
</script>

<?php Template::load('layout/admin/footer.php'); ?>
