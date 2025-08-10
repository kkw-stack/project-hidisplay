<?php
Utils::check_admin_permission('quotation');

$data = array();

try {
    $type = '등록';
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');

    $arr_status = array(
        'N' => '미완료',
        'I' => '처리중',
        'C' => '처리완료',
    );

    if (Utils::get('seq', $_GET)) {
        $type = '답변등록';
        $data = Container::instance()->resolve(QuotationService::class)->get_data($_GET['seq']);

        if (empty($data)) {
            throw new Exception('잘못된 접근입니다.');
        }

        Utils::add_admin_log("견적상담 상세조회 || 조회 견적상담 : {$data['id']}");
    }

    $list_link = '/cdxmanage/quotation' . Utils::get_querystring('?', array_merge($_GET, array('seq' => null)));
    $partner_link = '/cdxmanage/quotation/partner' . Utils::get_querystring('?', $_GET);
} catch (Exception $e) {
    Utils::page_move('/cdxmanage/quotation', $e->getMessage());
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    tr {
        height: 50px;
    }

</style>

<header class="page-header">
    <h2>📝 견적상담 상세</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>견적상담 상세</span></li>
        </ol>
    </div>
</header>

<div id="view_form">
    <div class="row ">
        <section class="panel">
            <div class="panel-heading">
                <h2 class="panel-title">고객정보</h2>
                <div class="panel-actions">
                    <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
                </div>
            </div>

            <div id="view_form" class="panel-body">
                <h4>상세정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="center">이름</th>
                            <td class="center">
                                <?php Utils::the_escape('name', $data); ?>
                            </td>
                            <th class="center">핸드폰번호</th>
                            <td class="center">
                                <a href="#" class="sms-modal-open"><?php Utils::the_escape('phone', $data); ?></a>
                            </td>
                            <th class="center">이메일</th>
                            <td class="center">
                                <?php Utils::the_escape('email', $data); ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">기업명</th>
                            <td class="center">
                                <?php Utils::the_escape('company', $data); ?>
                            </td>
                            <th class="center">견적상담 일시</th>
                            <td class="center">
                                <?php Utils::the_date('created', $data, 'Y-m-d (H:i)'); ?>
                            </td>
                            <th class="center">처리상태</th>
                            <td class="center">
                                <select class="form-control mb-md status">
                                    <?php foreach (StatusLabel::get('quotation_status') as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected($data['status'], $key); ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">문의 내용</th>
                            <td style="height: 200px; vertical-align: top;" colspan="5">
                                <?php Utils::the_escape('content', $data); ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="center">유입경로</th>
                            <td colspan="3">
                                <?php if (Utils::get('portfolio', $data)): ?>
                                    <div>
                                        설치사례 -
                                        <a href="/collab/portfolio/portfolio_view?seq=<?php Utils::the('portfolio', $data); ?>" target="_blank">
                                            <?php Utils::the('portfolio_title', $data); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('partner', $data)): ?>
                                    <div>
                                        파트너스 -
                                        <a href="/collab/partner/partner_view?seq=<?php Utils::the('partner', $data); ?>" target="_blank">
                                            <?php Utils::the('partner_name', $data); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <th class="center">제 3자 제공동의</th>
                            <td class="center"><?php StatusLabel::the('agreement_provide', Utils::get('agreement_provide', $data, 'Y')); ?></td>
                        </tr>
                        <tr>
                            <th class="center">첨부 파일</th>
                            <td style="" colspan="5">
                                <?php if (Utils::get('files', $data, array())): ?>
                                    <?php foreach (Utils::get('files', $data, array()) as $file): ?>
                                        <p><a href="<?php Utils::the('path', $file); ?>" download="<?php Utils::the('name', $file); ?>"><?php Utils::the('name', $file); ?></a></p>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <h4>기본정보</h4>
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th class="col-sm-2 center">솔루션</th>
                            <td>
                                <?php Utils::the_escape('solution', $data, '-'); ?>
                                <?php echo Utils::get('solution', $data) == '기타' ? '(' . Utils::get_escape('solution_etc', $data) . ')' : ''; ?>
                            </td>
                            <th class="col-sm-2 center">업종</th>
                            <td>
                                <?php Utils::the_escape('industry', $data, '-'); ?>
                                <?php echo Utils::get('industry', $data) == '기타' ? '(' . Utils::get_escape('industry_etc', $data) . ')' : ''; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-2 center">단계</th>
                            <td>
                                <?php Utils::the_escape('stages', $data, '-'); ?>
                                <?php echo Utils::get('stages', $data) == '기타' ? '(' . Utils::get_escape('stages_etc', $data) . ')' : ''; ?>
                            </td>
                            <th class="col-sm-2 center">예산</th>
                            <td>
                                <?php Utils::the_escape('price', $data, '-'); ?>
                                <?php echo Utils::get('price', $data) == '기타' ? '(' . Utils::get_escape('price_etc', $data) . ')' : ''; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-2 center">지역</th>
                            <td>
                                <?php Utils::the_escape('area', $data, '-'); ?>
                                <?php echo Utils::get('area', $data) == '기타' ? '(' . Utils::get_escape('area_etc', $data) . ')' : ''; ?>
                            </td>
                            <th class="col-sm-2 center">일정</th>
                            <td colspan="3">
                                <?php Utils::the_escape('period', $data, '-'); ?>
                                <?php echo Utils::get('period', $data) == '기타' ? '(' . Utils::get_escape('period_etc', $data) . ')' : ''; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="row">
        <section class="panel">
            <div class="panel-body">
                <form id="answer_form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>" />

                    <h4>답변 입력 및 전달</h4>
                    <table class="table table-bordered table-hover">
                        <tbody>
                            <tr>
                                <th class="col-sm-2 center">답변 내용</th>
                                <td>
                                    <textarea class="noresize" name="answer" style="width: 100%; height: 200px;"><?php Utils::the('answer', $data); ?></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="col-sm-12 col-md-12">
                        <div class="center" style="margin:20px;">
                            <button type="button" class="btn btn-primary save_only"><i class="fas fa fa-save"></i> 저장하기 </button>
                            <button type="submit" class="btn btn-default"><i class="fas fa fa-send"></i> SMS 및 메일 발송</button>
                            <?php if (Utils::get('answered', $data)): ?>
                                <span class="description">
                                    <?php Utils::the_date('answered', $data, 'Y.m.d H:i'); ?> 발송완료
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<div class="row center">
    <a href="<?php echo $list_link; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로 </a>

    <?php if (Utils::get('answered', $data)): ?>
        <a href="<?php echo $partner_link; ?>" class="btn btn-default"><i class="fas fa fa-edit"></i> 파트너스 연결로 이동 </a>
    <?php endif; ?>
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
    // Form Change Event
    var changed = false;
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

    $('.status').change(function () {
        var seq = $('input[name=seq]').val();
        var status = $(this).val();

        if (confirm('처리상태를 변경 하시겠습니까?')) {
            JT.sender.post('/cdxmanage/quotation/proc/update', { seq: seq, status: status, }, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = false;
                    if (!data.get('seq')) {
                        location.href = '/cdxmanage/quotation/view?seq=' + seq;
                    } else {
                        location.reload();
                    }
                }
            });
        }

        return false;
    });

    function process(data) {
        try {
            if (!data.get('answer')) {
                throw Error('답변 내용을 작성해 주세요.');
            }

            JT.sender.post('/cdxmanage/quotation/proc/save_answer', data, function (res) {
                alert(res.msg);

                if (res.code) {
                    changed = false;
                    location.reload();
                }
            });
        } catch (e) {
            alert(e.message);
        }

        return false;
    }

    $('.save_only').on('click', function () {
        var data = new FormData($(this).closest('form').get(0));

        data.append('prevent_send', true);

        return process(data);
    });

    $('#answer_form').on('submit', function () {
        var data = new FormData(this);

        if (confirm('답변 내용이 자동저장 후 발송됩니다.')) {
            process(data);
        }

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
                    JT.sender.post('/cdxmanage/quotation/proc/self_send_sms', {phone: $this.data('phone'), content: $content.val(), category: 19}, function (res) {
                        if (res.code) {
                            alert(res.msg);
                            location.href = '/cdxmanage/quotation/view?seq=' + $this.data('seq');
                        }
                    });
                   
                    if (res.code) {
                        alert(res.msg);
                        location.href = '/cdxmanage/quotation/view?seq=' + $this.data('seq');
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
