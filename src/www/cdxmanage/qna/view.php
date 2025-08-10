<?php
Utils::check_admin_permission('qna');

try {
    $data = array();
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');
    $list_url = '/cdxmanage/qna' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));

    if (Utils::get('seq', $_GET)) {
        $data = Container::instance()->resolve(QnaService::class)->get_data($_GET['seq']);

        if (empty($data) || Utils::get('status', $data) != 'Y') {
            throw new Exception('해당 문의 정보를 찾을 수 없습니다.');
        }

        Utils::add_admin_log("문의하기 상세조회 || 조회 문의하기 : {$data['id']}");
    }
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/qna', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    .noresize {
        resize: none; /* 사용자 임의 변경 불가 */
    }
</style>

<header class="page-header">
    <h2> 📝 문의하기 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>문의하기 상세</span></li>
        </ol>
    </div>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel">
        <div class="panel-heading">
            <h2 class="panel-title"></h2>
            <div class="panel-actions">
                <button class="btn btn-xs btn-go-list btn-primary" data-link="<?php echo $list_url; ?>"><i class="fas fa fa-list"></i> 목록으로</button>
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">
                문의 내용
            </h2>
        </div>
        <div class="panel-body">
            <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />
                <input type="hidden" name="phone" value="<?php Utils::the('phone', $data); ?>" />

                <h4>문의 정보</h4>
                <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                    <tbody>
                        <tr style="height: 50px;">
                            <th style="text-align: center !important;">이름</th>
                            <td style="text-align: center !important;">
                                <?php Utils::the_escape('name', $data); ?>
                            </td>
                            <th style="text-align: center !important;">핸드폰번호</th>
                            <td style="text-align: center !important;">
                                <a href="#" class="sms-modal-open"><?php Utils::the_escape('phone', $data); ?></a>
                            </td>
                            <th style="text-align: center !important;">이메일</th>
                            <td style="text-align: center !important;">
                                <?php Utils::the_escape('email', $data); ?>
                            </td>
                        </tr>
                        <tr style="height: 50px;">
                            <th style="text-align: center !important;">문의유형</th>
                            <td style="text-align: center !important;">
                                <?php echo (StatusLabel::get('qna_type', Utils::get('type', $data)) ? StatusLabel::get('qna_type', Utils::get('type', $data)) : Utils::the('type', $data)); ?>
                            </td>
                            <th style="text-align: center !important;">문의일시</th>
                            <td style="text-align: center !important;">
                                <?php Utils::the_date('created', $data, 'Y-m-d h:i'); ?>
                            </td>
                            <th style="text-align: center !important;">처리상태</th>
                            <td style="text-align: center !important;">
                                <select class="form-control mb-md select-handling">
                                    <?php foreach (StatusLabel::get('qna_handling') as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected($data['handling'], $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align: center !important;">문의 내용</th>
                            <td style="text-align: center !important; height: 200px; max-height: 300px;" colspan=5>
                                <?php Utils::the_escape('content', $data); ?>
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
                        <button type="button" id="btn-mail" class="btn btn-default btn_send"><i class="fas fa fa-send"></i> SMS 및 메일 발송</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- SMS Modal -->
<div class="sms-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none;">
    <div class="sms-modal-inner" style="background: #fff; padding: 30px; width: 60%; position: absolute; top: 50%; left: calc(50% + 83px); transform: translate(-50%, -50%); border-radius: 5px; z-index: 10;">
        <p style="text-align: center; font-size: 17px;">SMS 직접 발송</p>

        <table class="table table-bordered">
            <tr>
                <th class="col-sm-1 center">수신 번호</th>
                <td class="col-sm-5">
                    <span><?php Utils::the_escape('phone', $data); ?></span>
                </td>
            </tr>
            <tr>
                <th class="col-sm-1 center">내용입력</th>
                <td class="col-sm-5" style="vertical-align: baseline;">
                    <p class="description">
                        <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 글자 수 45자 초과 또는 90byte 초과시 LMS로 발송됩니다.<br />
                        <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> Enter로 줄바꿈을 실행합니다.
                    </p>
                    <textarea rows="5" name="" class="form-control form-count-field"></textarea>
                    <p class="form-count-label" style="text-align: right">0/45자 (0/90byte)</p>
                </td>
            </tr>
        </table>

        <div class="col-sm-12 col-md-12">
            <div class="center">
                <button type="button" class="btn btn-default sms-modal-close">닫기</button>
                <button type="button" class="btn btn-primary send-sms" data-seq= "<?php Utils::the('seq', $_GET)?>" data-phone= "<?php Utils::the('phone', $data)?>"><i class="fa fas fa-send"></i> SMS 발송</button>
            </div>
        </div>
    </div>
    
    <div class="sms-mobdal-overlay" style="background: rgba(0,0,0,0.5); position: absolute; top:0; left:0; width: 100%; height: 100%"></div>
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
    /*
    $(window).on('beforeunload', function () {
        if (changed) {
            return false;
        }
    });
    */

    $('.btn-go-list').click(function () {
        location.href = $(this).data('link');
        return false;
    });

    $('.btn_send').click(async function () {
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
            JT.sender.post('/cdxmanage/qna/proc/save', { seq: seq, answer: answer, }, function (res) {
                if (res.code == false) {
                    alert('자동 저장 과정에서 오류가 발생하였습니다. 관리자에게 문의해주세요.');
                    return false;
                } else {
                    JT.sender.post('/cdxmanage/qna/proc/send_sms', { seq: seq, phone: data.get('phone'), }, function (res) {
                    });
               
                    JT.sender.post('/cdxmanage/qna/proc/send_mail', { seq: seq, }, function (res) {
                    });

                    alert('SMS 및 메일 발송이 완료되었습니다.');
                    location.reload();
                }
            });
        }

        return false;
    });

    $('.select-handling').change(function () {
        var seq = $('input[name=seq]').val();
        var handling = $(this).val();

        if (confirm('처리상태를 변경 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/qna/proc/update', { seq: seq, handling: handling, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = true;
                    if (!data.get('seq')) {
                        location.href = '/cdxmanage/qna/view?seq=' + seq;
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

        JT.sender.post('/cdxmanage/qna/proc/save', data, function (res) {
            alert(res.msg);

            if (res.code) {
                changed = false;
                if (!data.get('seq')) {
                    location.href = '/cdxmanage/qna';
                } else {
                    location.reload();
                }
            }
        });

        return false;
    });

    // sms modal open
    $('.sms-modal-open').on('click', function(e){
        e.preventDefault();
        $('.sms-modal').css('display','block')
    })

    // sms modal close
    $('.sms-modal-close').on('click', function(){
        $('.sms-modal').css('display','none');
        $('.form-count-field').val('');
        $('.form-count-label').text('0/45자 (0/90byte)');
    })

    // Input 글자 수 카운트
    const $characterInput = $('.form-count-field');
    const $characterLabel = $('.form-count-label');
    
    $characterInput.on('input', function(){
        let $characterVal = $characterInput.val();
        let $characterCount = $characterVal.length;
        let $byteCount = 0;

        for (let i=0; i<$characterVal.length; i++) {
            escape($characterVal.charAt(i)).length > 4 ? $byteCount += 2 : $byteCount++;
        }

        $characterLabel.text(`${$characterCount}/45자 (${$byteCount}/90byte)`);
    });

    // sms send
    $('.send-sms').on('click', function(){
        const $this     = $(this);
        const $content  = $('.form-count-field');

        if( $content.val() == '' ){

            alert('입력된 내용이 없습니다. 내용을 입력해 주세요.')
            return false;

        } else {
            
            if (confirm('입력하신 수신 번호로 문자를 발송하시겠습니까?')) {

                if ($this.data('seq')) {
                    JT.sender.post('/cdxmanage/qna/proc/self_send_sms', {phone: $this.data('phone'), content: $content.val(), category: 19}, function (res) {
                        if (res.code) {
                            alert(res.msg);
                            location.href = '/cdxmanage/qna/view?seq=' + $this.data('seq');
                        }
                    });

                    if (res.code) {
                        alert(res.msg);
                        location.href = '/cdxmanage/qna/view?seq=' + $this.data('seq');
                    }
                } else {
                    alert('정보를 찾을수 없습니다. 다시 시도해 주세요.');
                    location.reload();
                }

                return false;

            }     

        }

    })

</script>

<?php Template::load('layout/admin/footer.php'); ?>
