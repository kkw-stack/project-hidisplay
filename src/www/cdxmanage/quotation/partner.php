<?php
Utils::check_admin_permission('quotation');

$data = [];
$list_link = '/cdxmanage/quotation' . Utils::get_querystring('?', array_merge($_GET, ['seq' => null]));
$view_link = '/cdxmanage/quotation/view' . Utils::get_querystring('?', $_GET);

try {
    $type = '등록';
    $seq = (!empty($_GET['seq']) ? $_GET['seq'] : '');

    $arr_status = [
        'N' => '미완료',
        'I' => '처리중',
        'C' => '처리완료',
    ];

    if (Utils::get('seq', $_GET)) {
        $type = '답변등록';
        $data = Container::instance()->resolve(QuotationService::class)->get_data($_GET['seq']);

        if (empty($data)) {
            throw new Exception('잘못된 접근입니다.');
        }

        Utils::add_admin_log("견적상담 상세조회 || 조회 견적상담 : {$data['id']}");
    }

    $partners = Utils::get(0, Container::instance()->resolve(PartnerService::class)->search([], null), []);
} catch (Exception $e) {
    Utils::page_move($list_link, $e->getMessage());
}

$default_msg = implode(
    PHP_EOL . PHP_EOL,
    [
        '1. 설치 지역 : ',
        '2. 활용 용도 : ',
        '3. 디스플레이 형태 및 수량 : ',
        '4. 예산범위 : ',
        '5. 시공일정 : ',
    ]
);

function partner_select_view($seq, $partners = [], $idx = 0, $data = [])
{
    //$test = Container::instance()->resolve(PartnerService::class)->get_data($data['partner']);
    //print_r($test);
    ?>
    <tr class="partner_item_wrapper">
        <th class="col-sm-1 center" data-name="idx">
            <?php echo $idx; ?>
        </th>
        <td>
            <form class="partner_connect_form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="quotation" value="<?php echo Utils::the('quotation', $data, $seq); ?>"/>
                <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>"/>

                <div>
                    <select class="partner" name="partner" class="form-control" style="width: 300px" <?php echo (Utils::get('send_to', $data, array()) ? 'disabled' : '')?>>
                        <option value="">파트너스 선택</option>
                        <?php if (!empty($partners)): ?>
                            <?php foreach ($partners as $row): ?>
                                <option
                                    value="<?php Utils::the('tp_seq', $row); ?>"
                                    <?php Utils::the_selected('partner', $data, 0, Utils::get('tp_seq', $row)); ?>
                                ><?php Utils::the_escape('tp_name', $row); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                    <?php if (empty(Utils::get('sended', $data))): ?>
                        <button class="btn btn-default btn-sm btn-dark remove_partner">
                            <i class="fa fas fa-trash-o" aria-hidden="true"></i>
                            삭제
                        </button>

                        <button type="submit" class="btn btn-default btn-sm">
                        <i class="fas fa fa-send" aria-hidden="true"></i>
                            SMS 및 메일 발송
                        </button>
                    <?php endif; ?>

                    <?php if (!empty(Utils::get('sended', $data))): ?>
                        <span
                            class="description"><?php Utils::the_date('sended', $data, 'Y.m.d H:i 발송완료'); ?></span>
                    <?php endif; ?>
                </div>

                <?php
                    if (Utils::get('send_to', $data, array())){
                        foreach (Utils::get('send_to', $data, array()) as $row){
                            $manager = Container::instance()->resolve(PartnerService::class)->get_manager($row);
                            $in_charge = Container::instance()->resolve(PartnerService::class)->get_data($data['partner']);
                            
                            if ($row == 'owner') {
                                echo '
                                    <label>
                                        <input type="checkbox" checked="checked" disabled> (담당자) ' 
                                        . (Utils::get_escape('tm_name', $in_charge)  ? Utils::get_escape('tm_name', $in_charge) : '-')  . ', ' 
                                        . (Utils::get_escape('tm_phone', $in_charge) ? Utils::get_escape('tm_phone', $in_charge) : '-') . ', ' 
                                        . (Utils::get_escape('tm_email', $in_charge) ? Utils::get_escape('tm_email', $in_charge) : '-') . '
                                    </label>
                                    <br>
                                ';
                            } else {
                                echo '
                                    <label>
                                        <input type="checkbox" checked="checked" disabled> ' 
                                        . (Utils::get_escape('to_name', $manager)  ? Utils::get_escape('to_name', $manager) : '-')  . ', ' 
                                        . (Utils::get_escape('to_phone', $manager) ? Utils::get_escape('to_phone', $manager) : '-') . ', ' 
                                        . (Utils::get_escape('to_email', $manager) ? Utils::get_escape('to_email', $manager) : '-') . '
                                    </label>
                                    <br>
                                ';
                            }
                        }
                    }else{
                        echo '<div class="sender_list"></div>';
                    }
                ?>
            </form>
        </td>
    </tr>
    <?php
}

?>

<?php Template::load('layout/admin/header.php'); ?>
<style>
    tr {
        height: 50px;
    }

    .partner_connect_form td {
        border: none !important;
    }
</style>

<header class="page-header">
    <h2>📝 견적상담 관리</h2>

    <div class="right-wrapper pull-right">
        <ol class="breadcrumbs">
            <li>
                <a href="/cdxmanage/main">
                    <i class="fa fa-home"></i>
                </a>
            </li>

            <li><span>견적상담 관리</span></li>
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
                            <?php //StatusLabel::the('quotation_status', Utils::get('status', $data, 'W')); ?>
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
                                <a href="/collab/portfolio/portfolio_view?seq=<?php Utils::the('portfolio', $data); ?>"
                                   target="_blank">
                                    <?php Utils::the('portfolio_title', $data); ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <th class="center">제 3자 제공동의</th>
                        <td class="center">동의</td>
                    </tr>
                    <tr>
                        <th class="center">첨부 파일</th>
                        <td style="" colspan="5">
                            <?php if (Utils::get('files', $data, [])): ?>
                                <?php foreach (Utils::get('files', $data, []) as $file): ?>
                                    <p><a href="<?php Utils::the('path', $file); ?>"
                                          download="<?php Utils::the('name', $file); ?>"><?php Utils::the('name', $file); ?></a>
                                    </p>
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
                <form id="partner_form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="seq" value="<?php Utils::the('id', $data); ?>"/>

                    <h4>파트너스 전달 내용</h4>
                    <table class="table table-bordered table-hover">
                        <tbody>
                        <tr>
                            <th class="col-sm-2 center">요청명</th>
                            <td>  
                                <input type="text" name="title" class="form-control" value="<?php Utils::the_escape('partner_title', $data); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-2 center">전달 내용</th>
                            <td>
                                    <textarea
                                        class="noresize"
                                        name="content"
                                        style="width: 100%; height: 200px;"
                                    ><?php Utils::the('partner_content', $data, $default_msg); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-2 center">첨부파일 선택</th>
                            <td>
                                <?php if (Utils::get('files', $data, [])): ?>
                                    <?php foreach (Utils::get('files', $data, []) as $idx => $file): ?>
                                        <p>
                                            <label>
                                                <input
                                                    type="checkbox" name="files[]"
                                                    value="<?php echo $idx; ?>" 
                                                    <?php echo (is_null(Utils::get('partner_files', $data))) ?  'checked' : Utils::checked(in_array($idx, Utils::get('partner_files', $data, [])), true); ?>
                                                />
                                                <span><?php Utils::the('name', $file); ?></span>
                                            </label>
                                        </p>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="col-sm-2 center">관리자 첨부파일 업로드</th>
                            <td>
                                <p class="description">
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i>
                                    첨부 가능 : .jpg .jpeg .gif .png .svg .zip .pdf .ppt .pptx .doc .docx .xls .xlsx .hwp
                                    .hwpx .stp .7z .7Z .heif .heic
                                </p>

                                <input type="file" class="form-control jt-file-upload__hidden" id="field__file" multiple/>

                                <ul class="multiple-file-list <?php echo empty(Utils::get('admin_files', $data)) ? 'jt-file--empty' : '' ?>"
                                    style="color: #c40452;">
                                    <?php if (Utils::get('admin_files', $data, [])): ?>
                                        <?php foreach (Utils::get('admin_files', $data, []) as $idx => $item): ?>
                                            <li class="jt-file-upload__item">
                                                <input type="hidden" name="admin_files[<?php echo $idx; ?>][path]" value="<?php Utils::the('path', $item); ?>"/>
                                                <input type="hidden" name="admin_files[<?php echo $idx; ?>][name]" value="<?php Utils::the('name', $item); ?>"/>
                                                <a href="javascript:void(0);">
                                                    <?php
                                                    $filename = Utils::get('name', $item);
                                                    $file_name = substr($filename, 0, strrpos($filename, "."));
                                                    $file_ext = substr($filename, strrpos($filename, '.') + 1);
                                                    ?>

                                                    <span
                                                        lang="en"><?php echo (mb_strlen($filename, 'utf-8') > 12) ? (mb_substr($file_name, 0, 12, 'utf-8') . '....' . $file_ext) : $filename; ?></span>
                                                    <i class="fa fa-close"></i>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <div class="center" style="margin-bottom: 15px;">
                        <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                    </div>
                </form>

                <h4>파트너스 연결하기</h4>
                <table class="table table-bordered table-hover">
                    <tbody class="partner_wrapper">
                    <?php if (Utils::get('partners', $data, [])): ?>
                        <?php foreach (Utils::get('partners', $data, []) as $idx => $row): ?>
                            <?php partner_select_view(Utils::get('id', $data), $partners, $idx + 1, $row); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: right;">
                            <button type="button" class="btn btn-primary add_partner"><i class="fas fa fa-plus"></i>
                                파트너스 추가
                            </button>
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </div>

    <div class="row center">
        <a href="<?php echo $list_link; ?>" class="btn btn-default"><i class="fas fa fa-list"></i> 목록으로 </a>
        <a href="<?php echo $view_link; ?>" class="btn btn-default"><i class="fas fa fa-edit"></i> 고객 답변으로 이동 </a>
    </div>
</div>


<template id="partner_item" style="display: none;">
    <?php partner_select_view(Utils::get('id', $data), $partners); ?>
</template>

<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    var partners = <?php echo json_encode($partners); ?>;

    // Form Change Event
    var changed = false;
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

    $('.partner').select2();

    $('#partner_form').on('submit', function () {
        var $form = $(this);
        var data = new FormData(this);
        try {
            JT.sender.post('/cdxmanage/quotation/proc/save_partner_content', data, function (res) {
                changed = false;
                alert(res.msg);
            });
        } catch (e) {
            alert(e);
        }

        return false;
    });

    $('.partner_wrapper').on('submit', '.partner_connect_form', function () {
        var $form = $(this);
        var $partner_form = $('#partner_form')[0];
        var data = new FormData(this);
        var partner_data = new FormData($partner_form);

        if ($('[name="send_to[]"]:checked', $form).length === 0) {
            alert("수신자를 선택해주세요.");
            return false;
        }

        if (confirm('자동 저장 후 발송됩니다.')) {
            try {
                JT.sender.post('/cdxmanage/quotation/proc/save_partner_content', partner_data, function (res) {
                    changed = false;

                    if (res.code) {
                        try {
                            JT.sender.post('/cdxmanage/quotation/proc/send_partner', data, function (res) {
                                alert(res.msg);

                                if (res.code && res.sended) {
                                    $form.find('[data-name="sended"]').text(res.sended);
                                    location.reload();
                                }
                            });
                        } catch (e) {
                            alert(e);
                        }
                    }
                });
            } catch (e) {
                alert(e);
                return false;
            }
        }

        return false;
    });

    function resort_partner() {
        $('.partner_wrapper tr.partner_item_wrapper').each(function (idx) {
            $(this).find('[data-name="idx"]').text(idx + 1);
        });

        $('select').select2();
    }

    $('.add_partner').on('click', function () {
        $('.partner_wrapper').append($('#partner_item').html());

        resort_partner();

        return false;
    });

    $('.partner_wrapper').on('click', '.remove_partner', function () {
        $(this).closest('.partner_item_wrapper').remove();
        resort_partner();
        return false;

        /*
        try {
            var $this = $(this);

            if (!$this.data('seq')) {
                throw Error('잘못된 접근입니다.');
            }

            if (confirm('정말로 삭제하시겠습니까?')) {
                JT.sender.post('/cdxmanage/quotation/proc/delete_partner', { seq: $this.data('seq'), }, function (res) {
                    alert(res.msg);

                    if (res.code) {
                        $this.closest('tr.partner_item_wrapper').remove();
                        resort_partner();
                    }
                });
            }
        } catch (e) {
            alert(e.message);
        }

        return false;
        */
    });

    $('.partner_wrapper').on('change', '[name="partner"]', function () {
        var $this = $(this);
        var $target = $this.closest("form.partner_connect_form").find(".sender_list");
        var selected_partner = partners.find(function (item) {
            return item.tp_seq == $this.val();
        });

        if (selected_partner) {
            var $items = [];

            // Add Owner
            $items.push(create_partner_sender_item({
                id: 'owner',
                name: "(담당자) " + (selected_partner?.tm_name || '-'),
                phone: selected_partner.tm_phone,
                email: selected_partner.tm_email,
            }));

            // Add Managers
            if (Array.isArray(selected_partner?.managers) && selected_partner.managers.length > 0) {
                selected_partner.managers.map(item => {
                    $items.push(create_partner_sender_item({
                        id: item.to_seq,
                        name: item.to_name,
                        phone: item.to_phone,
                        email: item.to_email,
                    }));
                });
            }

            $target.html($items);
            console.log({selected_partner, $target, $items});
        }
    });

    // ON INIT
    $(function () {
        if ($("[name='partner']").length > 0) {
            $("[name='partner']").trigger("change");
        }
    });

    function create_partner_sender_item(params) {
        if (typeof params.id === "undefined") {
            return null;
        }

        return $("<div />", {
            class: "checkbox",
            html: [
                $("<label />", {
                    html: [
                        $("<input />", {type: "checkbox", name: "send_to[]", value: params?.id, checked: true,}),
                        [params?.name || "-", params?.phone || "-", params?.email || "-"].join(", "),
                    ],
                }),
            ],
        });
    }

    jt_file_upload();

    // file upload ui
    function jt_file_upload() {
        var $file = $('.jt-file-upload__hidden');
        var $list = $('.multiple-file-list');
        var $item = $('.jt-file-upload__item');

        if (!$file.length) {
            return;
        }

        $file.on('change', function () {
            var files = $file[0].files;
            var extensions = ['jpg', 'jpeg', 'gif', 'png', 'svg', 'zip', 'pdf', 'ppt', 'pptx', 'doc', 'docx', 'xls', 'xlsx', 'hwp', 'hwpx', 'stp', '7z', '7Z', 'heif', 'heic'];

            // 하나라도 통과하지 못하면 중지
            try {
                // max files length check
                if (($list.children().length + files.length) > 10) {
                    throw new Error('첨부파일은 최대 10개 까지 등록이 가능합니다. 개수를 확인해 주세요.');
                }

                Array.from(files).forEach(function (file) {
                    var filesize = (file.size / 1024 / 1024);
                    var fileext = file.name.split('.').pop();

                    if (filesize > 10) {
                        throw new Error('최대 10MB까지 첨부가능합니다.');
                    }

                    if (!extensions.includes(fileext.toLowerCase())) {
                        throw new Error('지원하지 않는 확장자입니다. 아래 첨부가능한 확장자로 업로드해 주시기 바랍니다.');
                    }

                    create_file_items(file);
                });
            } catch (e) {
                alert(e.message);
            } finally {
                $file.val('');
            }
        });

        function create_file_items(file) {
            var filename = file.name;
            var arrName = filename.split('.');
            var ext = arrName.pop();
            var realName = arrName.join('.');
            var dataTransfer = new DataTransfer();
            var showName = (realName.length > 12 ? (realName.substring(0, 12) + '....' + ext) : filename);
            dataTransfer.items.add(file);

            var $button = $(`<li class="jt-file-upload__item">
                                <input type="file" name="admin_files[]" style="display:none;" />
                                <a href="javascript:void(0);">
                                    <span lang="en">${showName}</span>
                                    <i class="fa fa-close"></i>
                                </a>
                            </li>`);
            $button.data('file', file);
            $button.find('input[name="admin_files[]"]')[0].files = dataTransfer.files;

            $list.append($button);

            if ($list.find('jt-file-upload__item').length > 0) {
                $list.removeClass('jt-file--empty');
            }

            $button.on('click', function () {
                delete_file_items(this);
            });
        }

        $item.on('click', function () {
            delete_file_items(this);
        });

        function delete_file_items(item) {
            $(item).closest('li').remove();
        }

        $('.status').change(function () {
            var seq = $('input[name=seq]').val();
            var status = $(this).val();

            if (confirm('처리상태를 변경 하시겠습니까?')) {
                JT.sender.post('/cdxmanage/quotation/proc/update', { seq: seq, status: status, }, function (res) {
                    alert(res.msg);

                    if (res.code) {
                        changed = false;
                        if (!data.get('seq')) {
                            location.href = '/cdxmanage/quotation/partner?seq=' + seq;
                        } else {
                            location.reload();
                        }
                    }
                });
            }

            return false;
        });
    }
</script>

<?php Template::load('layout/admin/footer.php'); ?>
