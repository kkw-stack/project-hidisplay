<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}
$query = "select * from tbl_partner where tp_seq  = {$tp_seq}";
$partner_title = _MQ($query);
$type = '등록';
if (!empty($seq)) {
    $type = '수정';
    $query = "select * from tbl_rental where tr_seq = {$seq}";
    $data = _MQ($query);
    print_x($solution_array);
}

?>


<style>
    th {
        background: #eee;
    }

    .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio] {
        vertical-align: middle;
    }

    label {
        vertical-align: sub;
    }

    .fa-warning {
        color: #ff9900;
    }

    .img-wrap {
        height: 150px;
        width: 150px;
        display: inline-block;
        margin: 30px 0;
        padding: 14px;
    }

    .img-wrap img {
        height: 100%;
        width: 100%;
    }

    .img-wrap button {
        margin-top: 10px;
    }
</style>
<section class="body">

    <!-- start: header -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
    <!-- end: header -->

    <div class="inner-wrapper">
        <!-- start: sidebar -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
        <!-- end: sidebar -->

        <section role="main" class="content-body">
            <header class="page-header">
                <h2><?= $partner_title['tp_name'] ?> 렌탈 상품</h2>

                <div class="right-wrapper pull-right">
                    <ol class="breadcrumbs">
                        <li>
                            <a href="/cdxmanage/main.php">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>

                        <li><span>파트너 관리</span></li>
                    </ol>
                </div>
            </header>
            <!-- start: page -->
            <div class="row ">
                <section class="panel col-sm-10">
                    <div class="panel-heading">
                        <h2 class="panel-title"></h2>
                        <div class="panel-actions">
                            <button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i> 목록으로</button>
                            <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>

                        </div>

                        <h2 class="panel-title"><?= $type ?></h2>
                    </div>
                    <div class="panel-body">
                        <form name="view_form" id="view_form" method="post" enctype="multipart/form-data">
                            <input type="hidden" name='seq' value="<?= $seq ?>">
                            <input type="hidden" name='tp_seq' value="<?= $tp_seq ?>">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 타이틀</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tr_title" value="<?= $data['tr_title'] ?>" class="form-control">
                                    </td>
                                    <!-- <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2"  style="text-align: center !important;">
                                    </td> -->
                                    <th class="col-sm-1" style="text-align: center !important;"></th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="hidden" name="tp_sub_title" value="" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">최소 대여기간(일)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_minimum_rental" value="<?= $data['tr_minimum_rental'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">가능 지역</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                         <select name="tr_location">
                                            <? foreach ($config['location'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_location'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일 이미지<br>(16:9 사이즈 이미지로 첨부해 주세요)</th>
                                    <td class="col-sm-2" style="text-align: left !important;">

                                        <? if (!empty($data['tr_thumbnail'])) { ?>
                                            <p style="padding:10px;">
                                                <img src="<?= $data['tr_thumbnail'] ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <? } ?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tr_thumbnail" class="form-control" value="<?= $data['tr_thumbnail'] ?>">
                                            <input type="file" name="tr_thumbnail" id="tr_thumbnail" class="form-control" style="width:300px;"> <br />
                                            <i class="fa fas fa-warning"></i> 이미지는 <?= $upload_max_filesize ?>MB 이하의 jpg.png 파일만 가능합니다.<br /><br />
                                        </p>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">상세 시안</th>
                                    <td class="col-sm-2" style="text-align: left !important;">

                                        <? if (!empty($data['tr_draft'])) { ?>
                                            <p style="padding:10px;">
                                                <img src="<?= $data['tr_draft'] ?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <? } ?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tr_draft" class="form-control" value="<?= $data['tr_draft'] ?>">
                                            <input type="file" name="tr_draft" id="tr_draft" class="form-control" style="width:300px;"> <br />
                                            <i class="fa fas fa-warning"></i> 이미지는 <?= $upload_max_filesize ?>MB 이하의 jpg.png 파일만 가능합니다.<br /><br />
                                        </p>
                                    </td>
                                </tr>
                                

                              
                            </table>



                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed; margin-top:20px;">

                            <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">대당 금액(원) <span class="add">최소 대여 기간 반영하여 입력</span></th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_amount" value="<?= $data['tr_amount'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">최소 대여 기간(일)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_period" value="<?= $data['tr_period'] ?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">수량</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_cnt" value="<?= $data['tr_cnt'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">설치/회수 비용(원)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_recall_amount" value="<?= $data['tr_recall_amount'] ?>" class="form-control">
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ; margin-top:20px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">지불 조건</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <select name="tr_payment">
                                            <? foreach ($config['payment'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_payment'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed; margin-top:20px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">렌탈 가능 시작일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control" name="tr_s_rental" value="<?= $data['tr_s_rental'] ? substr($data['tr_s_rental'], 0, 10) : date('Y-m-d') ?>" id="tr_s_rental" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">렌탈 가능 종료일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control" name="tr_e_rental" value="<?= $data['tr_e_rental'] ? substr($data['tr_e_rental'], 0, 10) : date('Y-m-d') ?>" id="tr_e_rental" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</span>
                                    </td>
                                            </tr>
                                            <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">렌탈 설치 기간(일)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_install" value="<?= $data['tr_install'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">렌탈 회수 기간(일)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_recall" value="<?= $data['tr_recall'] ?>" class="form-control">
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed; margin-top:20px;">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">기술 지원(설치 후 문제 발생시)</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <select name="tr_support">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_support'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed; margin-top:20px;">

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">상품 유형</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_product_type">
                                            <? foreach ($config['product_type'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_product_type'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">상품 비율</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_product_ratio">
                                            <? foreach ($config['product_ratio'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_product_ratio'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed; margin-top:20px;">

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">디스플레이 Size</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_display_size" value="<?= $data['tr_display_size'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">디스플레이 해상도</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_display_resolution">
                                            <? foreach ($config['display_resolution'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_display_resolution'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">디스플레이 Touch 유무</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_touch_presence">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_touch_presence'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">디스플레이 보호유리</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_protective_glass">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_protective_glass'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">소프트웨어 OS</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                     <input type="text" name="tr_os" value="<?= $data['tr_os'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">소프트웨어 CMS</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_cms">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_cms'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>

                                   
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">컨텐츠</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_content">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_content'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">소비전력(W)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_power_consumption" value="<?= $data['tr_power_consumption'] ?>" class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">무게(KG)</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_weight" value="<?= $data['tr_weight'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">외관(HxVxD, mm)</th>
                                    <td class="col-sm-1" style="text-align: center !important;">
                                        <input type="text" name="tr_appearance" value="<?= $data['tr_appearance'] ?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">입력 단자 USB</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_usb" value="<?= $data['tr_usb'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">입력 단자 HDMI</th>
                                    <td class="col-sm-1" style="text-align: center !important;">
                                        <input type="number" name="tr_hdmi" value="<?= $data['tr_hdmi'] ?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">입력 단자 DP</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="number" name="tr_dp" value="<?= $data['tr_dp'] ?>" class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">입력 단자 VGA</th>
                                    <td class="col-sm-1" style="text-align: center !important;">
                                        <input type="number" name="tr_vga" value="<?= $data['tr_vga'] ?>" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">스피커</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_speaker">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_speaker'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">리모컨</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tr_remote_control">
                                            <? foreach ($config['whether'] as $key => $val) { ?>
                                                <option value="<?= $key ?>" <? if ($data['tr_remote_control'] == $key) { ?>selected<? } ?>><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                            </table>

















                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed;  margin-top:20px; ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker="" data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control" name="regdate" value="<?= $data['regdate'] ? substr($data['regdate'], 0, 10) : date('Y-m-d') ?>" id="regdate" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용 됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력 됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tr_show" id="tr_show1" value="Y" <? if ($data['tr_show'] == "Y" || empty($data)) { ?>checked<? } ?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tr_show" id="tr_show2" value="N" <? if ($data['tr_show'] == "N") { ?>checked<? } ?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn-save"><i class="fas fa fa-save"></i> <?= $type ?> 하기</button>
                                <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 목록으로 </button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>
            var seq = '<?= $seq ?>';
            $('.btn-go-list').click(function() {
                history.back();
            })

            jQuery.viewImage({
                'target': '.onHonverImg'
            });

            // CKEDITOR.replace('tp_content', {
            //     height: 200
            // });

            $('#btn-save').click(function() {
                
                var form = $('#view_form')[0];
                var data = new FormData(form);
                
                fn_ajax("/cdxmanage/proc/proc_rental", data);
            })

            function fn_callBack(data) {
                alert(data.msg);
                if (data.code) {
                    if (seq == '') {
                        history.back();
                    } else {
                        location.reload();
                    }
                }
            }

        </script>