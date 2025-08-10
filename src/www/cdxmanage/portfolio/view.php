<?php
Utils::check_admin_permission('portfolio');

$data = array();

try {
    if (Utils::get('seq', $_GET)) {
        $data = Container::instance()->resolve(PortfolioService::class)->get_data($_GET['seq']);

        if (empty($data) || Utils::get('status', $data) != 'Y') {
            throw new Exception('해당 설치사례 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("설치사례 상세조회 || 조회설치 사례 : {$data['id']}");
    }

    // 파트너 리스트
    list($partners) = Container::instance()->resolve(PartnerService::class)->search(null, null);

    // 업종 리스트
    $businesses = Container::instance()->resolve(CategoryService::class)->search('I');

    // 솔루션 리스트
    $solutions = Container::instance()->resolve(CategoryService::class)->search('S');
    $solutions_data = Container::instance()->resolve(CategoryService::class)->get_data('S', $data['solution']);
} catch (Exception $e) {
    echo '<pre>';
    print_r($e);
    echo '</pre>';
    exit;
    // Utils::page_move('/cdxmanage/portfolio', $e->getMessage());
}

function render_slide_item($idx = 0, $data = array())
{
    ?>
    <tr class="slider_items">
        <td class="col-sm-1 center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></td>
        <td>
            <table class="table table-hover">
                <tbody>
                    <tr>
                        <th class="col-sm-1 center">타입</th>
                        <td>
                            <div class="form-group">
                                <label>
                                    <input type="radio" name="slide[<?php echo $idx; ?>][type]" data-name="type" value="I" <?php Utils::the_checked('type', $data, 'I', 'I'); ?> />
                                    <span>이미지</span>
                                </label>
                                <label>
                                    <input type="radio" name="slide[<?php echo $idx; ?>][type]" data-name="type" value="V" <?php Utils::the_checked('type', $data, 'I', 'V'); ?> />
                                    <span>영상</span>
                                </label>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <button type="button" class="btn btn-danger btn_remove_item">삭제</button>
                        </td>
                    </tr>
                    <tr style="<?php echo (Utils::get('type', $data, 'I') == 'I' ? 'display:none;' : ''); ?>">
                        <th class="col-sm-1 center">영상<span class="required">*</span></th>
                        <td colspan="2">
                            <div class="form-group">
                                <p class="col-sm-12">
                                    <input type="url" name="slide[<?php echo $idx; ?>][video]" data-name="video" id="tp_thumbnail" class="form-control" value="<?php Utils::the_escape('video', $data); ?>" />
                                </p>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> vimeo 링크를 입력해 주세요.</p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">이미지</th>
                        <td colspan="2">
                            <?php if (Utils::get('image', $data) || 1): ?>
                                <p class="col-sm-12">
                                    <input type="hidden" name="slide[<?php echo $idx; ?>][image]" data-name="image" value="<?php Utils::the('image', $data); ?>" />
                                    <img src="<?php Utils::the('image', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>
                            <p class="col-sm-12">
                                <input type="file" name="slide[<?php echo $idx; ?>]" data-name="slide" class="form-control" />
                            </p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 최적사이즈 Auto x 699</p>
                                <p class="description">
                                    <b style="<?php echo (Utils::get('type', $data, 'I') == 'I' ? 'display:none;' : ''); ?>">
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 영상이 로드 되기 전에 표시할 이미지를 등록해 주세요.
                                </b>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">alt 태그</th>
                        <td class="form-group" colspan="2">
                            <input type="text" name="slide[<?php echo $idx; ?>][alt_tag]" data-name="alt_tag" class="form-control" value="<?php Utils::the_escape('alt_tag', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지가 정상적으로 로드되지 않을 경우 alt태그의 내용이 노출됩니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> alt 태그 미입력 시 '설치사례 명-00(번호)로 자동 반영 및 카운트됩니다.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
<?php } ?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>💶 설치사례 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>설치사례 상세</span></li>
        </ol>
    </div>
</header>

<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title">수정</h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <input type="hidden" name="main" value="<?php Utils::the('main', $data); ?>" />
                <input type="hidden" name="recommend" value="<?php Utils::the('recommend', $data); ?>" />

                <h4>표시</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">노출 여부</th>
                        <td>
                            <span class="radio-box">
                                <input type="radio" name="show" id="tp_show_y" value="Y" <?php Utils::the_checked('is_show', $data, 'Y', 'Y'); ?> />
                                <label for="tp_show_y"><em></em>노출</label>
                                <input type="radio" name="show" id="tp_show_n" value="N" <?php Utils::the_checked('is_show', $data, 'Y', 'N'); ?> />
                                <label for="tp_show_n"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <h4>설치사례 정보</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">제목<span class="required">*</span></th>
                        <td class="col-sm-12">
                            <input type="text" name="title" class="form-control" value="<?php Utils::the_escape('title', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">설치 파트너스<span class="required">*</span></th>
                        <td>
                            <select name="author" class="form-control">
                                <option value="">파트너스 선택</option>
                                <?php if (!empty($partners)): ?>
                                    <?php foreach ($partners as $row): ?>
                                        <option value="<?php Utils::the('tp_seq', $row); ?>" <?php Utils::the_selected('author', $data, Utils::get('tp_seq', $_GET), Utils::get('tp_seq', $row)); ?>>
                                            <?php Utils::the_escape('tp_name', $row); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">고객사<span class="required">*</span></th>
                        <td>
                            <input type="text" name="client" class="form-control" value="<?php Utils::the_escape('client', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">설치지역<span class="required">*</span></th>
                        <td>
                            <input type="text" name="area" class="form-control" value="<?php Utils::the_escape('area', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">업종<span class="required">*</span></th>
                        <td>
                            <select name="industry" class="form-control">
                                <option value="">업종 선택</option>
                                <?php if (!empty($businesses)): ?>
                                    <?php foreach ($businesses as $row): ?>
                                        <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('industry', $data, '', Utils::get('id', $row)); ?>>
                                            <?php Utils::the_escape('name', $row); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">솔루션<span class="required">*</span></th>
                        <td>
                            <select name="solution" class="form-control">
                                <option value="">솔루션 선택</option>
                                <?php if (!empty($solutions)): ?>
                                    <?php foreach ($solutions as $row): ?>
                                        <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('solution', $data, '', Utils::get('id', $row)); ?>>
                                            <?php Utils::the_escape('name', $row); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <br /><br />
                            키워드 입력 ▼
                            <input type="text" name="solution_description" class="form-control" value="<?php Utils::the_escape('solution_description', $data); ?>" />

                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 해당 콘텐츠의 키워드를 등록합니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 솔루션 선택 시 카테고리 관리에 등록되어 있는 키워드가 자동 반영됩니다. (띄어쓰기, 오탈자, 대소문자 통일 위한 디폴트 값)</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 여러개의 키워드 등록 시 쉼표(,)로 구분해 입력해주시기 바랍니다.</p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">규모<span class="required">*</span></th>
                        <td>
                            <span class="radio-box">
                                <input type="radio" name="scale" id="scale_e" value="E" <?php Utils::the_checked('scale', $data, 'E', 'E'); ?> />
                                <label for="scale_e"><em></em>엔터프라이즈</label>
                                <input type="radio" name="scale" id="scale_b" value="B" <?php Utils::the_checked('scale', $data, 'E', 'B'); ?> />
                                <label for="scale_b"><em></em>소규모 비즈니스</label>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">완성일</th>
                        <td>
                            <div class="form-group">
                                <div class="col-sm-2">
                                    <div class="input-daterange input-group" data-plugin-datepicker="" data-date-format="yyyy-mm-dd">
                                        <span class="input-group-addon" style="border-width:1px;">
                                            <i class="fa fa-calendar" aria-hidden="true"></i>
                                        </span>
                                        <input type="text" id="complete" name="complete" class="form-control" value="<?php Utils::the_date('complete', $data, 'Y-m-d'); ?>" placeholder="작성일자" readonly />
                                    </div>
                                </div>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력됩니다.</p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">공사기간</th>
                        <td>
                            <div class="form-group">
                                <div class="input-group col-sm-1">
                                    <input type="number" name="period" class="form-control" value="<?php Utils::the_escape('period', $data); ?>" placeholder="공사기간" />
                                    <span class="input-group-addon" style="background-color: #fff; border: none;">일</span>
                                </div>
                                <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 공사기간 데이터를 활용하기 위해 '일' 기준으로만 입력이 가능합니다. 예) 1년 6개월 -> 547일</p>
                            </div>
                        </td>
                    </tr>
                </table>

                <h4>설치사례 슬라이드<span class="required">*</span></h4>
                <div class="list-draggable">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="col-sm-1 center">순서</th>
                                <th class="col-sm-11 center">슬라이드</th>
                            </tr>
                        </thead>
                        <tbody id="slide_wrapper">
                            <?php foreach (Utils::get('slide', $data, array()) as $idx => $slide): ?>
                                <?php render_slide_item($idx, $slide); ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td style="text-align: right;" colspan="2">
                                    <button type="button" class="btn btn-primary btn_add_slide">슬라이드 추가</button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <h4>설치사례 내용</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">썸네일<span class="required">*</span></th>
                        <td>
                            <?php if (Utils::get('thumbnail', $data)): ?>
                                <input type="hidden" name="thumbnail" value="<?php Utils::the('thumbnail', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('thumbnail', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>

                            <p style="padding:10px;">
                                <input type="file" name="thumbnail" id="thumbnail" class="form-control" style="width:300px;" />
                            </p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 최적사이즈 696 x 522</p>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">소개<span class="required">*</span></th>
                        <td>
                            <textarea id="content" name="content" rows="4" cols="100"><?php Utils::the('content', $data); ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">등록일</th>
                        <td>
                            <div class="form-group col-sm-2">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" id="regdate" name="regdate" class="form-control" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용됩니다.</p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력됩니다.</p>
                        </td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        <a href="/cdxmanage/portfolio<?php echo Utils::get_querystring('?', array_merge($_GET, array('seq' => null))); ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로</a>
                    </div>
                </div>
            </form>
    </section>
</div>

<template id="slide_item" style="display: none;">
    <?php render_slide_item(); ?>
</template>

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
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });

    // SELECT2 INIT
    $('select').select2();

    $('#view_form [name="solution"]').on('change', function () {
        try {
            var $this = $(this);
            var solution = $this.val();

            if (solution == '') {
                $('input[name=solution_description]').attr('value', '');
                return false;
            }

            JT.sender.post('/cdxmanage/portfolio/proc/selected', { solution: solution, }, function (res) {
                if (res.code) {
                    $('input[name=solution_description]').attr('value',res.description);
                }
            });
        } catch (e) {
            alert(e.message);
        }

        return false;
    });

    function slide_item_rename() {
        $('#slide_wrapper > tr').each(function (idx) {
            var $this = $(this);

            $this.find('[data-name="type"]').attr('name', 'slide[' + idx + '][type]');
            $this.find('[data-name="image"]').attr('name', 'slide[' + idx + '][image]');
            $this.find('[data-name="alt_tag"]').attr('name', 'slide[' + idx + '][alt_tag]');
            $this.find('[data-name="video"]').attr('name', 'slide[' + idx + '][video]');
            $this.find('[data-name="slide"]').attr('name', 'slide[' + idx + ']');
        });

        changed = true;
    }

    $('.list-draggable').on('sortupdate', slide_item_rename);
    $('.btn_add_slide').on('click', function () {
        var $template = $($('#slide_item').html());
        var count = $('#slide_wrapper > tr').length;

        $template.find('[data-name="type"]').attr('name', 'slide[' + count + '][type]');
        $template.find('[data-name="image"]').attr('name', 'slide[' + count + '][image]');
        $template.find('[data-name="alt_tag"]').attr('name', 'slide[' + count + '][alt_tag]');
        $template.find('[data-name="video"]').attr('name', 'slide[' + count + '][video]');
        $template.find('[data-name="slide"]').attr('name', 'slide[' + count + ']');

        $('#slide_wrapper').append($template);

        return false;
    });

    $('#slide_wrapper').on('click', '.btn_remove_item', function () {
        $(this).closest('.slider_items').remove();
        slide_item_rename();
        return false;
    });

    $('#slide_wrapper').on('change', '[data-name="type"]', function () {
        var $this = $(this);
        var $wrapper = $this.closest('.slider_items');

        if ($this.val() == 'V') {
            $this.closest('.slider_items').find('[data-name="video"]').closest('tr').show();
            $this.closest('.slider_items').find('.fa-warning').closest('b').show();
        } else {
            $this.closest('.slider_items').find('[data-name="video"]').closest('tr').hide();
            $this.closest('.slider_items').find('.fa-warning').closest('b').hide();
        }
    });

    $('#view_form').on('submit', function () {
        try {
            var data = new FormData(this);
            data.append('content', CKEDITOR.instances['content'].getData());

            if (!data.get('title')) {
                throw Error('설치사례 명을 입력해 주세요.');
            }

            if (!data.get('author')) {
                throw Error('설치 파트너스가 지정되지 않았습니다.');
            }

            if (!data.get('client')) {
                throw Error('고객사를 입력해 주세요.');
            }

            if (!data.get('area')) {
                throw Error('설치지역을 입력해 주세요.');
            }

            if (!data.get('industry')) {
                throw Error('업종을 선택해 주세요.');
            }

            if (!data.get('solution')) {
                throw Error('솔루션을 선택해 주세요.');
            }

            if (data.get('show') == 'N') {
                if (data.get('main') == 'Y') {
                    alert('메인 노출 상태로 숨김으로 변경 할 수 없습니다.');
                    return false;
                }

                if (data.get('recommend') == 'Y') {
                    alert('추천 노출 상태로 숨김으로 변경 할 수 없습니다.');
                    return false;
                }
            }

            JT.sender.post('/cdxmanage/portfolio/proc/save', data, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = false;

                    if (data.get('seq')) {
                        location.reload();
                    } else {
                        location.href = '/cdxmanage/portfolio';
                    }
                }
            });

        } catch (e) {
            alert(e.message);
        }

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
