<?php
Utils::check_admin_permission('news');

$list_url = '/cdxmanage/news' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

try {
    $data = array();
    $category = Container::instance()->resolve(CategoryService::class)->search('N');
    $industry = Container::instance()->resolve(CategoryService::class)->search('I');
    $solutions = Container::instance()->resolve(CategoryService::class)->search('S');

    if (Utils::get('seq', $_GET)) {
        $data = Container::instance()->resolve(NewsService::class)->get_data($_GET['seq']);

        Utils::add_admin_log("D 이야기 상세조회 || 조회 D 이야기 : {$data['id']}");
    }
} catch (Exception $e) {
    Utils::page_move($list_url, $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    .news_item {
        display: none;
    }
</style>

<header class="page-header">
    <h2><i class="fas fa fa-external-link-alt"></i> D 이야기 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>D 이야기 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel col-sm-12">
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
                        <td class="col-sm-5">
                            <span class="radio-box">
                                <input type="radio" id="show_y" name="show" value="Y" <?php Utils::the_checked('is_show', $data, 'Y', 'Y'); ?> />
                                <label for="show_y"><em></em>노출</label>
                                <input type="radio" id="show_n" name="show" value="N" <?php Utils::the_checked('is_show', $data, 'Y', 'N'); ?> />
                                <label for="show_n"><em></em>숨김</label>
                            </span>
                        </td>
                    </tr>
                </table>

                <h4>기본 정보</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">카테고리<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <select name="type" style="min-width: 150px;">
                                <option value="S" <?php Utils::the_selected('type', $data, 'S', 'S'); ?>>기획기사</option>
                                <option value="N" <?php Utils::the_selected('type', $data, 'S', 'N'); ?>>뉴스기사</option>
                            </select>

                            <select name="category" class="news_item" style="min-width: 150px;">
                                <option value="">카테고리 선택</option>
                                <?php if (!empty($category)): ?>
                                    <?php foreach ($category as $item): ?>
                                        <option value="<?php Utils::the('id', $item); ?>" <?php Utils::the_selected('category', $data, null, Utils::get('id', $item)); ?>>ㅇ
                                            <?php Utils::the_escape('name', $item); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">제목<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <input type="text" name="title" class="form-control" value="<?php Utils::the_escape('title', $data); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">업종<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <select class="search_box" name="industry" style="min-width: 150px;">
                                <option value="">업종 선택</option>
                                <?php if (!empty($industry)): ?>
                                    <?php foreach ($industry as $item): ?>
                                        <option value="<?php Utils::the('id', $item); ?>" <?php Utils::the_selected('industry', $data, null, Utils::get('id', $item)); ?>>
                                            <?php Utils::the_escape('name', $item); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">솔루션<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <select class="search_box" name="solution" style="min-width: 150px;">
                                <option value="">솔루션 선택</option>
                                <?php if (!empty($solutions)): ?>
                                    <?php foreach ($solutions as $item): ?>
                                        <option value="<?php Utils::the('id', $item); ?>" <?php Utils::the_selected('solution', $data, null, Utils::get('id', $item)); ?>>
                                            <?php Utils::the_escape('name', $item); ?>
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
                    <tr class="news_item">
                        <th class="col-sm-1 center">원문 URL</th>
                        <td class="col-sm-2 center">
                            <input type="text" name="link" class="form-control" value="<?php Utils::the_escape('link', $data); ?>" />
                        </td>
                    </tr>
                    <tr class="news_item">
                        <th class="col-sm-1 center">출처</th>
                        <td class="col-sm-2 center">
                            <input type="text" name="source" class="form-control" value="<?php Utils::the_escape('source', $data); ?>" />
                        </td>
                    </tr>
                </table>

                <h4>D 이야기 내용</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">썸네일<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <?php if (Utils::get('thumbnail', $data)): ?>
                                <input type="hidden" name="thumbnail" value="<?php Utils::the('thumbnail', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('thumbnail', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>

                            <p style="padding:10px;">
                                <input type="file" name="thumbnail" class="form-control" style="width:300px;" accept="image/*" />
                            </p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 최적사이즈 696 x 522</p>
                        </td>
                    </tr>
                    <tr class="special_item">
                        <th class="col-sm-1 center">메인 큰 사이즈 썸네일<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <?php if (Utils::get('thumbnail_main', $data)): ?>
                                <input type="hidden" name="thumbnail_main" value="<?php Utils::the('thumbnail_main', $data); ?>" />
                                <p style="padding:10px;">
                                    <img src="<?php Utils::the('thumbnail_main', $data); ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg" />
                                </p>
                            <?php endif; ?>

                            <p style="padding:10px;">
                                <input type="file" name="thumbnail_main" class="form-control" style="width:300px;" accept="image/*" />
                            </p>
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 최적사이즈 732 x 549</p>
                        </td>
                    </tr>
                    <tr class="special_item">
                        <th class="col-sm-1 center"> 내용<span class="required">*</span></th>
                        <td class="col-sm-5">
                            <textarea id="content" name="content" style="height:200px; width:100%"><?php Utils::the('content', $data); ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">등록일</th>
                        <td class="col-sm-5">
                            <div class="form-group">
                                <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:20%;">
                                    <span class="input-group-addon" style="border-width:1px;">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" name="regdate" class="form-control" value="<?php Utils::the_date('regdate', $data, 'Y-m-d'); ?>" placeholder="작성일자" readonly />
                                </div>
                            </div>
                            <!-- <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</p> -->
                            <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</p>
                        </td>
                    </tr>
                </table>

                <h4>SEO 메타</h4>
                <table class="table table-bordered table-hover">
                    <tr>
                        <th class="col-sm-1 center">타이틀</th>
                        <td class="col-sm-5">
                            <input type="text" name="seo_title" class="form-control" value="<?php Utils::the_escape('seo_title', $data); ?>" />
                        </td>
                    </tr>
                    <tr class="link_area">
                        <th class="col-sm-1 center">디스크립션</th>
                        <td class="col-sm-5">
                            <textarea id="seo_description" name="seo_description" style="height:200px; width:100%"><?php Utils::the_escape('seo_description', $data); ?></textarea>
                        </td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> 저장하기</button>
                        <a href="<?php echo $list_url; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로 </a>
                    </div>
                </div>
            </form>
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
        $('#view_form').on('change', 'select, input, textarea', function (e) {
            changed = true;
        });
    });
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });

    // SELECT2 INIT
    $('.search_box').select2();

    $('#view_form [name="solution"]').on('change', function () {
        try {
            var $this = $(this);
            var solution = $this.val();

            if (solution == '') {
                $('input[name=solution_description]').attr('value', '');
                return false;
            }

            JT.sender.post('/cdxmanage/news/proc/selected', { solution: solution, }, function (res) {
                if (res.code) {
                    $('input[name=solution_description]').attr('value',res.description);
                }
            });
        } catch (e) {
            alert(e.message);
        }

        return false;
    });

    $(function () {
        $('[name="type"]').trigger('change');
        changed = false;
    });

    $('[name="type"]').on('change', function () {
        if ($(this).val() == 'N') {
            $('.news_item').show();
            $('.special_item').hide();
        } else {
            $('.news_item').hide();
            $('.special_item').show();
        }
    });

    $('#view_form').on('submit', function () {
        try {
            var $form = $(this);
            var data = new FormData(this);
            data.set('content', CKEDITOR.instances['content'].getData());

            if (!data.get('title')) {
                throw Error('제목을 입력해 주세요.');
            }

            if (!data.get('industry')) {
                throw Error('업종을 선택해 주세요.');
            }

            if (!data.get('solution')) {
                throw Error('솔루션을 선택해 주세요.');
            }

            if (data.get('type') == 'N') {
                if (!data.get('category')) {
                    throw Error('카테고리를 선택해 주세요.');
                }

                if (!data.get('link')) {
                    throw Error('원문 URL을 입력해 주세요.');
                }

                if (!data.get('source')) {
                    throw Error('출처를 입력해 주세요.');
                }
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

            JT.sender.post('/cdxmanage/news/proc/save', data, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = false;

                    if (data.get('seq')) {
                        location.reload();
                    } else {
                        location.href = '/cdxmanage/news';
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
