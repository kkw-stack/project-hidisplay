<?php
Utils::check_admin_permission('qna_partner');

try {
    $data = array();
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');
    $list_url = '/cdxmanage/qna_partner' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

    if (Utils::get('seq', $_GET)) {
        $data = Container::instance()->resolve(QnaPartnerService::class)->get_data($_GET['seq']);

        Utils::add_admin_log("입점문의 상세조회 || 조회 입점문의 : {$data['id']}");
    }
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/qna_partner', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    .noresize {
        resize: none; /* 사용자 임의 변경 불가 */
    }

    tr {
        height: 50px;
    }
</style>

<header class="page-header">
    <h2>🤝 입점문의 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>입점문의 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title"></h2>
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">
                입점문의 내용
            </h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <input type="hidden" name="phone" value="<?php Utils::the('phone', $data); ?>" />

                <h4>파트너 입점문의 정보</h4>
                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                    <tbody>
                        <tr>
                            <th class="center">이름/직책</th>
                            <td class="center">
                                <?php Utils::the_escape('name', $data); ?>/<?php Utils::the_escape('position', $data); ?>
                            </td>
                            <th class="center">휴대폰 번호</th>
                            <td class="center">
                                <?php Utils::the_escape('phone', $data); ?>
                            </td>
                            <th class="center">이메일</th>
                            <td class="center">
                                <?php Utils::the_escape('email', $data); ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">기업명</th>
                            <td class="center">
                                <?php Utils::the_escape('company', $data, '-'); ?>
                            </td>
                            <th class="center">사업자 등록번호</th>
                            <td class="center">
                                <?php Utils::the_escape('company_number', $data, '-'); ?>
                            </td>
                            <th class="center">대표자명</th>
                            <td class="center">
                                <?php Utils::the_escape('ceo', $data, '-'); ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">업종</th>
                            <td class="center">
                                <?php Utils::the_escape('company_industry', $data, '-'); ?>
                            </td>
                            <th class="center">입점문의 일시</th>
                            <td class="center">
                                <?php Utils::the_date('created', $data, 'Y-m-d (H:i)'); ?>
                            </td>
                            <th class="center">상태</th>
                            <td class="center">
                                <select class="form-control mb-md status">
                                    <?php foreach (StatusLabel::get('qna_partner_status') as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected($data['status'], $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align: center !important;">주소</th>
                            <td style="text-align: center !important;" colspan=5>
                                <?php Utils::the_escape('company_address', $data); ?>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align: center !important;">전달 내용</th>
                            <td style="text-align: center !important; height: 200px; max-height: 300px;" colspan=5>
                                <?php Utils::the_escape('content', $data); ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">회사 소개서</th>
                            <td colspan="5">
                                <?php if (Utils::get('company_files', $data, array())): ?>
                                    <?php foreach (Utils::get('company_files', $data, array()) as $file): ?>
                                        <p><a href="<?php Utils::the('path', $file); ?>" download="<?php Utils::the('name', $file); ?>"><?php Utils::the('name', $file); ?></a></p>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">추가 자료</th>
                            <td colspan="5">
                                <?php if (Utils::get('company_add_files', $data, array())): ?>
                                    <?php foreach (Utils::get('company_add_files', $data, array()) as $file): ?>
                                        <p><a href="<?php Utils::the('path', $file); ?>" download="<?php Utils::the('name', $file); ?>"><?php Utils::the('name', $file); ?></a></p>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align: center !important;">답변 내용</th>
                            <td style="text-align: center !important; height: 200px; max-height: 300px;" colspan=5>
                                <textarea class="noresize" name="answer" style="width: 100%; height: 100%;"><?php Utils::the('answer', $data); ?></textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center" style="margin-top:20px;">
                        <button type="button" class="btn btn-go-list" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로 </button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa fa-save"></i>
                            답변 등록
                        </button>
                        <button id="btn-mail" class="btn btn-default btn_send"><i class="fas fa fa-send"></i> SMS 및 메일 발송</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    // CKEditor INIT
    CKEDITOR.config.allowedContent = true;
    CKEDITOR.replace('answer', {
        height: 200,
    });

    // Form Change Event
    var changed = false;
    CKEDITOR.instances.answer.on('change', function (e) {
        changed = true;
    });
    $(function () {
        $('#view_form').on('change', 'input, textarea', function (e) {
            changed = true;
        });
    });

    $('.btn-go-list').click(function () {
        location.href = $(this).data('link');
        return false;
    });

    $('.btn_send').click(function () {
        var $form = $('#view_form');
        var data = new FormData($form.get(0));
        var seq = data.get('seq');
        var answer = CKEDITOR.instances.answer.getData();

        if (!seq) {
            alert('잘못된 접근입니다.');
            return false;
        }

        if (!answer) {
            alert('답변 내용을 입력해 주세요.');
            return false;
        }

        if (confirm('자동 저장 후 메일 및 SMS가 발송됩니다.')) {
            JT.sender.post('/cdxmanage/qna_partner/proc/save_answer', { seq: seq, answer: answer, }, function (res) {
                if (res.code == false) {
                    alert('자동 저장 과정에서 오류가 발생하였습니다. 관리자에게 문의해주세요.');
                    return false;
                } else {
                    JT.sender.post('/cdxmanage/qna_partner/proc/send_sms', { seq: seq, phone: data.get('phone'), }, function (res) {
                    });

                    JT.sender.post('/cdxmanage/qna_partner/proc/send_mail', { seq: seq, }, function (res) {
                    });

                    alert('SMS 및 메일 발송이 완료되었습니다.');
                    location.reload();
                }
            });
        }

        return false;
    });

    $('.status').change(function () {
        var seq = $('input[name=seq]').val();
        var status = $(this).val();

        if (confirm('처리상태를 변경 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/qna_partner/proc/update', { seq: seq, status: status, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = true;
                    if (!data.get('seq')) {
                        location.href = '/cdxmanage/qna_partner/view?seq=' + seq;
                    } else {
                        location.reload();
                    }
                }
            });
        }

        return false;
    });

    $('#view_form').on('submit', function () {
        var data = new FormData(this);
        data.append('answer', CKEDITOR.instances['answer'].getData());

        JT.sender.post('/cdxmanage/qna_partner/proc/save_answer', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;
                if (!data.get('seq')) {
                    location.href = '/cdxmanage/qna_partner';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });
</script>

<?php Template::load('layout/admin/footer.php'); ?>
