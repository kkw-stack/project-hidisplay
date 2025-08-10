<?php
if (Utils::get('type', $_POST) == 'N') {
    Utils::check_admin_permission(array('news'), true);
} else {
    Utils::check_admin_permission(array('portfolio', 'news'), true);
}

try {
    if (!Utils::is_post() || !Utils::get('seq', $_POST) || !Utils::get('type', $_POST)) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(CategoryService::class)->get_data($_POST['type'], $_POST['seq']);

    ob_start();
    ?>
    <div class="modal-content">
        <span class="close">&times;</span>
        <p>카테고리 수정</p>

        <form id="category_update_form">
            <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
            <input type="hidden" name="type" value="<?php Utils::the('type', $_POST); ?>" />

            <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                <tr>
                    <th class="col-sm-1 center">카테고리 명</th>
                    <td class="col-sm-2 center">
                        <input type="text" name="name" class="form-control" value="<?php Utils::the('name', $data); ?>" />
                    </td>
                </tr>

                <?php if (Utils::get('type', $_POST, 'I') == 'S'): ?>
                    <tr>
                        <th class="col-sm-1 center">키워드</th>
                        <td class="col-sm-2 center">
                            <textarea name="description" class="form-control" rows="5"><?php Utils::the('description', $data); ?></textarea>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>

            <div style="text-align: center; margin-top: 10px;">
                <button class="btn btn-success" id="btn_save">저장하기</button>
                <button type="button" class="btn btn-default btn_close">닫기</button>
            </div>
        </form>
    </div>
    <script>
        $('#category_update_form').on('submit', function () {
            var data = new FormData(this);

            if (!data.get('name')) {
                alert('카테고리 명을 입력해주세요.');
                return false;
            }

            JT.sender.post('/cdxmanage/category/proc/update', data, function (res) {
                alert(res.msg);
            });

            return false;
        });
    </script>
    <?php
    $html = ob_get_clean();

    Utils::send_json(
        array(
            'code' => true,
            'html' => $html,
        )
    );
} catch (Exception $e) {
    Utils::send_json(
        array(
            'code' => false,
            'msg'  => $e->getMessage(),
        )
    );
}
