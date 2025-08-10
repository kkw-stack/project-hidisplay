<?php
Utils::check_admin_permission();

try {
    if (!Utils::is_post()) {
        throw new Exception('잘못된 접근입니다.');
    }

    $adminAuthService = Container::instance()->resolve(AdminAuthService::class);
    $seq = Utils::get('seq', $_POST);
    $is_view = (Utils::get('type', $_POST) == 'view');
    $type = (!empty($seq) ? '수정' : '등록');

    $configs = $adminAuthService->get_config();

    $data = (!empty($seq) ? $adminAuthService->get_data($seq) : array());
    $data_ip = (!empty($seq) ? $adminAuthService->get_data_ip($seq) : array());
    $data_otp = (!empty($seq) ? $adminAuthService->get_data_otp($seq) : array());

    $menu_cnt = 0;

    ob_start();
    ?>
    <div class="modal-content">
        <span class="close">&times;</span>
        <p>
            <?php echo ($is_view ? "{$data['mm_name']} 권한 보기" : "관리자 계정  {$type}"); ?>
        </p>

        <form id="auth_form">
            <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                <?php if (!$is_view): ?>
                    <input type="hidden" name="seq" value="<?php echo $seq; ?>" />
                    <tr>
                        <th class="col-sm-1 center">아이디</th>
                        <td class="col-sm-2 center">
                            <input type="text" id="mm_id" name="mm_id" value="<?php Utils::the('mm_id', $data); ?>" class="form-control" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">비밀번호</th>
                        <td class="col-sm-2 center">
                            <input type="password" id="mm_pwd" name="mm_pwd" class="form-control" autocomplete='new-password' />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">비밀번호 재입력</th>
                        <td class="col-sm-2 center">
                            <input type="password" id="mm_pwd_confirm" name="mm_pwd_confirm" class="form-control" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">SMS 받을 연락처</th>
                        <td class="col-sm-2 center">
                            <input type="text" name="mm_phone" maxlength="13" value="<?php Utils::the('mm_phone', $data); ?>" class="form-control" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">이름</th>
                        <td class="col-sm-2 center">
                            <input type="text" name="mm_name" value="<?php Utils::the('mm_name', $data); ?>" class="form-control" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1 center">이메일</th>
                        <td class="col-sm-2 center">
                            <input type="email" name="mm_email" value="<?php Utils::the('mm_email', $data); ?>" class="form-control" />
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th class="col-sm-1 center">권한</th>
                    <td class="col-sm-2">
                        <span class="radio-box">
                            <?php foreach ($configs as $key => $menu): ?>
                                <?php
                                $menu_cnt++;
                                $has_permission = $adminAuthService->has_permission(Utils::get('mm_auth_num', $data), $menu);
                                ?>

                                <label style="<?php echo ($is_view && $has_permission ? 'color: green;' : ''); ?>">
                                    <?php if (!$is_view): ?>
                                        <input type="checkbox" name="mm_auth_num[]" value="<?php echo $menu['auth']; ?>" <?php Utils::checked($has_permission, true); ?> />
                                    <?php else: ?>
                                        <?php echo ($has_permission ? '✔' : '✖'); ?>
                                    <?php endif; ?>
                                    <em></em>
                                    <?php echo $menu['name']; ?>
                                </label>
                                <?php echo ($menu_cnt % 3 == 0 ? '<br />' : ''); ?>
                            <?php endforeach; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">접속 IP</th>
                    <td class="col-sm-2">
                        <textarea class="form-control" style="height:100px;" name="mm_ip"><?php echo implode(PHP_EOL, $data_ip); ?></textarea>
                        줄바꿈으로 구분해서 입력해주세요
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">OTP 휴대폰번호</th>
                    <td class="col-sm-2">
                        <textarea class="form-control" style="height:100px;" name="mm_otp"><?php echo implode(PHP_EOL, $data_otp); ?></textarea>
                        줄바꿈으로 구분해서 입력해주세요
                    </td>
                </tr>
            </table>

            <?php if (!$is_view): ?>
                <div style="text-align: center; margin-top: 10px;">
                    <button class="btn btn-success" id="btn_save"><?php echo $type; ?>하기</button>
                    <button type="button" class="btn btn-default btn_close">닫기</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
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
