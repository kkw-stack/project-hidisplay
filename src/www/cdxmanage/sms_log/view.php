<?php
Utils::check_admin_permission('sms_log');

try {
    if (empty($_GET['seq'])) {
        throw new Exception('잘못된 접근입니다.');
    }

    $data = Container::instance()->resolve(SmsService::class)->get_data($_GET['seq']);

    if (empty($data)) {
        throw new Exception('잘못된 접근입니다.');
    }

    Utils::add_admin_log("SMS 로그 상세조회 || 조회SMS 로그 : {$data['id']}");

    $list_link = '/cdxmanage/sms_log' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/sms_log', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>📮 SMS 로그 관리</h2>
</header>

<div class="row ">
    <section class="panel col-sm-10">
        <div class="panel-body">
            <table class="table table-bordered table-hover mb-none" style="table-layout:fixed">
                <tr>
                    <th class="col-sm-1 center">유형</th>
                    <td class="col-sm-5">
                        <span>
                        <?php echo (!empty($data['category']) ? StatusLabel::get('sms_log_type', $data['category']) : '-'); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">수신 번호</th>
                    <td class="col-sm-5">
                        <a href="#" class="sms-modal-open"><span><?php Utils::the('phone', $data); ?></span></a>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">발송 문자 종류</th>
                    <td class="col-sm-5">
                        <span>
                            <?php echo (!empty($data['type']) ? $data['type'] : '-'); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">내용</th>
                    <td class="col-sm-5">
                        <span><?php echo nl2br(Utils::get('content', $data)); ?></span>
                    </td>
                </tr>
                <tr>
                    <th class="col-sm-1 center">수신여부</th>
                    <td class="col-sm-5">
                        <span>
                            <?php Utils::the('result', $data); ?>
                        </span>
                    </td>
                </tr>
                <?php if (Utils::get('result', $data) == 'ERR'): ?>
                    <tr>
                        <th class="col-sm-1 center">에러내용</th>
                        <td class="col-sm-5">
                            <span>
                                <?php Utils::the('message', $data); ?>
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>

            <div class="col-sm-12 col-md-12">
                <div class="center" style="margin-top:20px;">
                    <a href="<?php echo $list_link; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로</a>
                </div>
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
                    <span><?php Utils::the('phone', $data); ?></span>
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
                    JT.sender.post('/cdxmanage/sms_log/proc/self_send_sms', {phone: $this.data('phone'), content: $content.val(), category: 19}, function (res) {
                        if (res.code) {
                            alert(res.msg);
                            location.href = '/cdxmanage/sms_log/view?seq=' + $this.data('seq');
                        }
                    });

                    if (res.code) {
                        alert(res.msg);
                        location.href = '/cdxmanage/sms_log/view?seq=' + $this.data('seq');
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
