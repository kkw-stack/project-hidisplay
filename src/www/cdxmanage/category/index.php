<?php
if (Utils::get('type', $_GET) == 'N') {
    Utils::check_admin_permission(array('news'));
} else {
    Utils::check_admin_permission(array('portfolio', 'news'));
}

try {
    $type = (in_array(strtoupper(Utils::get('type', $_GET, '')), array('I', 'S', 'N')) ? strtoupper($_GET['type']) : 'I');
    $data = Container::instance()->resolve(CategoryService::class)->search($type);
} catch (Exception $e) {
    echo '<pre>ERROR :: ';
    print_r($e);
    echo '</pre>';
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>📋 카테고리 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>카테고리 관리</span></li>
        </ol>
    </div>
</header>

<div class="row">
    <section class="panel panel-featured col-md-6" style="border:none;">
        <div class="form-group col-md-4">
            <a href="/cdxmanage/category?type=I" class="btn btn-block <?php echo ($type == 'I' ? 'btn-success' : 'btn-default'); ?>">업종</a>
        </div>
        <div class="form-group col-md-4">
            <a href="/cdxmanage/category?type=S" class="btn btn-block <?php echo ($type == 'S' ? 'btn-success' : 'btn-default'); ?>">솔루션</a>
        </div>
        <div class="form-group col-md-4">
            <a href="/cdxmanage/category?type=N" class="btn btn-block <?php echo ($type == 'N' ? 'btn-success' : 'btn-default'); ?>">D 이야기 - 뉴스기사</a>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel panel-featured" style="border:none;">
        <header class="panel-heading">
            <h2 class="panel-title">신규</h2>
        </header>
        <div class="panel-body col-md-12" style="display: block;">
            <form class="form-horizontal" id="form_proccess" method="get">
                <input type="hidden" name="type" value="<?php echo $type; ?>" />

                <div class="form-group col-md-12">
                    <div class="col-md-3">
                        <div class="input-group col-md-12">
                            <input type="text" class="form-control mb-md" name="name" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button tabindex="-1" class="btn btn-primary" type="submit"><i class="fas fa fa-plus"></i> 신규 카테고리 등록</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="row">
    <section class="panel">
        <div class="panel-heading">
            전체 카테고리 : <span style="color:#0d1cfc;font-weight:bold;">
                <?php echo number_format(count($data)); ?>
            </span> 건
        </div>
        <form name="sorted_form" id="sorted_form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="type" value="<?php echo $type; ?>" />

            <div class="panel-body list-draggable">
                <table class="table table-bordered table-striped table-hover mb-none" style="table-layout:fixed">
                    <thead>
                        <tr>
                            <th class="center col-sm-1">순서</th>
                            <?php if ($type == 'S'): ?>
                                <th class="center col-sm-2">카테고리 명</th>
                                <th class="center col-sm-5">키워드</th>
                                <th class="center col-sm-1">연동 설치사례 수</th>
                                <th class="center col-sm-1">연동 D 이야기 수</th>
                            <?php elseif ($type == 'I'): ?>
                                <th class="center col-sm-7">카테고리 명</th>
                                <th class="center col-sm-1">연동 설치사례 수</th>
                                <th class="center col-sm-1">연동 D 이야기 수</th>
                            <?php elseif ($type == 'N'): ?>
                                <th class="center col-sm-1">D 이야기</th>
                                <th class="center col-sm-8">카테고리 명</th>
                                <th class="center col-sm-1">연동 뉴스기사 수</th>
                            <?php endif; ?>
                            <th class="center col-sm-1">관리</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data)): ?>
                            <?php foreach ($data as $idx => $row): ?>
                                <tr>
                                    <td class="center list-draggable-handle">
                                        <i class="fa fa-solid fa-grip-lines"></i>
                                        <input type="hidden" name="sorted_seq[]" value="<?php Utils::the('id', $row); ?>" />
                                    </td>
                                    <?php if ($type == 'N'): ?>
                                        <td class="center">
                                            <span style="font-size:15px; font-weight:bold;">뉴스기사</span>
                                        </td>
                                    <?php endif; ?>
                                    <td>
                                        <input type="text" name="name" class="form-control" value="<?php Utils::the('name', $row); ?>" disabled />
                                    </td>
                                    <?php if ($type == 'S'): ?>
                                        <td>
                                            <?php Utils::the('description', $row); ?>
                                        </td>
                                        <td class="center">
                                            <?php echo number_format(Utils::get('p_count', $row, 0)); ?>
                                        </td>
                                        <td class="center">
                                            <?php echo number_format(Utils::get('n_count', $row, 0)); ?>
                                        </td>
                                    <?php elseif ($type == 'I'): ?>
                                        <td class="center">
                                            <?php echo number_format(Utils::get('p_count', $row, 0)); ?>
                                        </td>
                                        <td class="center">
                                            <?php echo number_format(Utils::get('n_count', $row, 0)); ?>
                                        </td>
                                    <?php elseif ($type == 'N'): ?>
                                        <td class="center">
                                            <?php echo number_format(Utils::get('n_count', $row, 0)); ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="center">
                                        <button type="button" class="btn btn-xs btn-warning btn_update" data-seq="<?php Utils::the('id', $row); ?>" data-type="<?php echo $type; ?>"><i class="fa fas fa-edit"></i> 수정</button>
                                        <button type="button" class="btn btn-xs btn-danger btn_delete" data-seq="<?php Utils::the('id', $row); ?>" data-type="<?php echo $type; ?>" data-interlock="<?php Utils::the('n_count', $row, 0); ?>"><i class="fa fas fa-trash-o"></i> 삭제</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if (!empty($data)): ?>
                    <div class="col-sm-12 col-md-12">
                        <div class="center" style="margin-top:20px;">
                            <button class="btn btn-primary" id="btn_save_faq" type="submit"><i class="fas fa fa-save"></i>저장하기</button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    </section>
</div>

<div id="myModal" class="modal"></div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('#sorted_form').on('submit', function () {
        var data = new FormData(this);

        JT.sender.post('/cdxmanage/category/proc/sort', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;

                if (!data.get('seq')) {
                    location.href = '/cdxmanage/category/?type=' + data.get('type');
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });

    $('.btn_update').on('click', function () {
        var seq = $(this).data('seq');
        var type = $(this).data('type');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        JT.sender.post('/cdxmanage/category/proc/popup', { seq: seq, type: type }, function (res) {
            if (res.code) {
                $('#myModal').html(res.html).show();
            } else {
                alert(res.msg);
            }
        });

        return false;

    });

    $('.btn_delete').on('click', function () {
        var seq = $(this).data('seq');
        var type = $(this).data('type');
        var interlock = $(this).data('interlock');

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (interlock > 0) {
            alert('연동된 뉴스기사의 카테고리 변경 후 삭제 가능합니다.');
            return false;
        }

        if (confirm('정말로 삭제하시겠습니까?')) {
            JT.sender.post('/cdxmanage/category/proc/delete', { seq: seq, type: type, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    location.reload();
                }
            });
        }
        return false;
    });

    $('#form_proccess').on('submit', function () {
        var data = new FormData(this);

        if (!data.get('name')) {
            alert('카테고리명을 입력해주세요.');
            return false;
        }

        JT.sender.post('/cdxmanage/category/proc/create', data, function (res) {
            alert(res.msg);

            if (res.code) {
                location.reload();
            }
        });

        return false;
    });

    $(document).on('click', '.close, .btn_close', function () {
        $('#myModal').hide();
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
