<?php
Utils::check_admin_permission('news');

$data = array();

try {
    $data = Container::instance()->resolve(NewsService::class)->search_recommend();
    $news = Utils::get(0, Container::instance()->resolve(NewsService::class)->search(array('show' => 'Y'), null), array());
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/news', $e->getMessage());
}

function render_item($data = array(), $news = array())
{
?>
    <tr>
        <td class="col-sm-1 center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></td>
        <td class="col-sm-10">
            <select class="form-control" name="recommend_seq[]">
                <option value="">뉴스기사 선택</option>
                <?php foreach ($news as $item): ?>
                    <?php Utils::the('title', $item); ?>
                    <option value="<?php Utils::the('id', $item); ?>" <?php Utils::the_selected('id', $data, 0, Utils::get('id', $item)); ?>>
                        <?php Utils::the_escape('title', $item); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td class="col-sm-1 center">
            <button type="button" class="btn btn-dark remove_item">삭제하기</button>
        </td>
    </tr>
<?php
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2> 📺 추천 뉴스기사 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>추천 뉴스기사 관리</span></li>
        </ol>
    </div>
</header>

<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title">추천 뉴스기사 관리
                <b style="font-size:12px;">(추천 콘텐츠가 없다면 추천영역은 미노출되고, 최대 18개 까지 등록이 가능합니다.)</b>
            </h2>
        </div>
        <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
            <div class="panel-body list-draggable">
                <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                    <thead>
                        <tr>
                            <th class="col-sm-1 center">순서</th>
                            <th class="col-sm-10 center">추천 뉴스기사</th>
                            <th class="col-sm-1 center">관리</th>
                        </tr>
                    </thead>
                    <tbody id="slide_wrapper">
                        <?php if (!empty($data)): ?>
                            <?php foreach ($data as $row): ?>
                                <?php render_item($row, $news); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td style="text-align: right;" colspan="3">
                                <button type="button" class="btn btn-primary add_item">추가</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<template id="recommend_item" style="display: none;">
    <?php render_item(array(), $news); ?>
</template>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    // SELECT2 INIT
    // $('select').select2();
    $('select').on('change', function () {
        render_select(this);
    });
    $('select').each(function () {
        render_select(this);
    });

    function render_select(target) {
        var name = $(target).attr('name');
        var $selects = $(target).closest('form').find('select[name="' + name + '"]');

        if ($selects.length > 1) {
            var values = $selects.map(function () {
                return $(this).val().toString();
            }).get().filter(val => val);

            $selects.each(function () {
                var $this = $(this);
                $(this).find('option').each(function () {
                    if (this.value) {
                        if (!this.selected) {
                            $(this).prop('disabled', values.indexOf(this.value) >= 0);
                        }
                    }
                });
                setTimeout(function () {
                    $this.select2();
                });
            });
        }
    };

    // INIT SELECT DIABLED
    var names = [];
    $('select').each(function () {
        var name = $(this).attr('name');

        if (names.indexOf(name) < 0) {
            names.push(name);
            $(this).trigger('change');
        }
    });

    // Form Change Event
    var changed = false;
    $(function () {
        $('#view_form').on('change', 'select', function (e) {
            changed = true;
        });
    });
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });

    $('.add_item').on('click', function () {
        var count = $('#slide_wrapper > tr').length;

        if (count >= 18) {
            alert('최대 18개 까지 등록이 가능합니다.');
            return false;
        }

        var $html = $($('#recommend_item').html());
        $('#slide_wrapper').append($html);
        render_select($html.find('select'));
        changed = true;

        return false;
    });

    $('#slide_wrapper').on('click', '.remove_item', function () {
        if (confirm('정말 삭제하시겠습니까?')) {
            $(this).closest('tr').remove();
            changed = true;
        }

        return false;
    });

    $('#view_form').on('submit', function () {
        var $form = $(this);
        var data = new FormData(this);

        try {
            if ($('[name="recommend_seq[]"]', $form).length == 0) {
                JT.sender.post('/cdxmanage/news/proc/sort_delete', null, function (res) {
                    alert(res.msg);

                    if (res.code) {
                        changed = false;
                        location.reload();
                    }
                });

                /*
                $('[name="recommend_seq[]"]', $form).each(function () {
                    if (!$(this).val()) {
                        throw Error('추천 뉴스기사를 등록해 주세요.');
                    }
                });
                */
            } else {
                JT.sender.post('/cdxmanage/news/proc/sort_save', data, function (res) {
                    alert(res.msg);

                    if (res.code) {
                        changed = false;
                        location.reload();
                    }
                });
            }
        } catch (e) {
            alert(e.message);
        }

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
