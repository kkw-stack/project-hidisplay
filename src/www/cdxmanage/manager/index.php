<?php
$data = Container::instance()->resolve(AdminAuthService::class)->get_data(Utils::get_current_admin('id'));
$is_master = Utils::get_current_admin('is_master');
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>내정보 수정</h2>
</header>

<div class="row ">
    <section class="panel">
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php echo Utils::get_current_admin('id'); ?>" />
                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed ">
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">아이디</th>
                        <td class="col-sm-5" style="text-align: left !important; ">
                            <input type="text" id="mm_id" name="mm_id" class="form-control" value="<?php Utils::the('mm_id', $data); ?>" disabled />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">이름</th>
                        <td class="col-sm-5" style="text-align: center !important;">
                            <input type="text" name="mm_name" class="form-control" value="<?php Utils::the('mm_name', $data); ?>" <?php Utils::disabled($is_master, false); ?> />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">이메일</th>
                        <td class="col-sm-5" style="text-align: center !important;">
                            <input type="email" name="mm_email" class="form-control" value="<?php Utils::the('mm_email', $data); ?>" <?php Utils::disabled($is_master, false); ?> />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">SMS 받을 연락처</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <input type="text" name="mm_phone" maxlength="13" class="form-control" value="<?php Utils::the('mm_phone', $data); ?>" <?php Utils::disabled($is_master, false); ?> />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">비밀번호</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <input type="password" id="mm_pwd" name="mm_pwd" class="form-control" autocomplete="new-password" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">비밀번호 재입력</th>
                        <td class="col-sm-2" style="text-align: center !important;">
                            <input type="password" id="mm_pwd_confirm" name="mm_pwd_confirm" class="form-control" />
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">접속 IP</th>
                        <td class="col-sm-2" style="text-align: left !important;">
                            <textarea class="form-control" style="height:100px;" name="mm_ip" <?php Utils::disabled($is_master, false); ?>><?php echo implode(PHP_EOL, Utils::get('allowed_ip', $data)); ?></textarea>
                            줄바꿈으로 구분해서 입력해주세요
                        </td>
                    </tr>
                    <tr>
                        <th class="col-sm-1" style="text-align: center !important;">OTP 휴대폰번호</th>
                        <td class="col-sm-2" style="text-align: left !important;">
                            <textarea class="form-control" style="height:100px;" name="mm_otp" <?php Utils::disabled($is_master, false); ?>><?php echo implode(PHP_EOL, Utils::get('otp_phone', $data)); ?></textarea>
                            줄바꿈으로 구분해서 입력해주세요
                        </td>
                    </tr>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                    </div>
                </div>
            </form>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    $('[name="mm_phone"]').on('change', function (event) {
        $(this).val($(this).val().replace(/[^0-9-]/g, ""));
        var key = event.charCode || event.keyCode || 0;
        $text = $(this);
        if (key !== 8 && key !== 9) {
            if ($text.val().length === 3) {
                $text.val($text.val() + '-');
            }
            if ($text.val().length === 8) {
                $text.val($text.val() + '-');
            }
        }

        return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);

        try {
            if (data.has('mm_email')) {
                JT.validator.email(data.get('mm_email'));
            }

            if (data.get('mm_pwd')) {
                JT.validator.password(data.get('mm_pwd'), data.get('mm_pwd_confirm'));
            }
        } catch (e) {
            alert(e.message);
            return false;
        }

        JT.sender.post('/cdxmanage/manager/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                location.reload();
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
