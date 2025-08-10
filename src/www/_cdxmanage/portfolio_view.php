<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php';
if (!admin_auth_check($config['site_auth']['partner'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
    page_back('접근 권한이 없습니다.');
    exit;
}
foreach ($_REQUEST as $key => $value) {
    ${$key} = $value;
}

$type = '등록';
if (!empty($seq)) {
    $type = '수정';
    $query = "select * from tbl_portfolio where tp_seq = {$seq} and status = 'Y' ";
    $data = _MQ($query);

    if (empty($data)) {
        page_back('잘못된 접근입니다.');
    }

    $solution_array = explode(',', $data['tp_solution']);
    // print_x($solution_array);

    $query = "INSERT INTO tbl_manage_log SET
					ml_mm_seq=?,
					ml_act_Type='설치 사례 상세조회 || 조회 설치 사례 : " . $seq . " ',
					ml_act_ip=?,
					ml_act_date=now()";
    @$ps = pdo_query($db, $query, array($admin_idx, $my_ip));

}
if (empty($tp_seq)) {
    $tp_seq = $data['tp_partner_seq'];
}
$query = "select * from tbl_partner where tp_seq  = {$tp_seq}";
$partner_title = _MQ($query);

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
                <h2><?= $partner_title['tp_name'] ?> 설치 사례</h2>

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
                            <button class="btn btn-xs btn-go-list btn-primary"><i class="fas fa fa-list"></i>
                                목록으로
                            </button>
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
                                    <th class="col-sm-1" style="text-align: center !important;">제목</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <input type="text" name="tp_title" value="<?= $data['tp_title'] ?>"
                                               class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">추천</th>
                                    <td class="col-sm-2" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tp_recommend" id="tp_recommend1" value="Y"
                                                   <? if ($data['tp_recommend'] == "Y" || empty($data['tp_recommend'])){ ?>checked
                                            <? } ?>>
                                            <label for="tp_recommend1"><em></em>추천</label>
                                            <input type="radio" name="tp_recommend" id="tp_recommend2" value="N"
                                                   <? if ($data['tp_recommend'] == "N"){ ?>checked
                                            <? } ?>>
                                            <label for="tp_recommend2"><em></em>추천안함</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">고객사</th>
                                    <td class="col-sm-5" style="text-align: center !important;">
                                        <input type="text" name="tp_client" value="<?= $data['tp_client'] ?>"
                                               class="form-control">
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">설치지역</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <input type="text" name="tp_address" value="<?= $data['tp_address'] ?>"
                                               class="form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">업종</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <select name="tp_business">
                                            <option>업종 선택</option>
                                            <? foreach ($config['tp_business'] as $key => $val) { ?>
                                                <option <? if ($data['tp_business'] == $key){ ?>selected<? } ?>
                                                        value="<?= $key ?>"><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">기술</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <select name="tp_skill">
                                            <option>기술 선택</option>
                                            <? foreach ($config['tp_skill'] as $key => $val) { ?>
                                                <option <? if ($data['tp_skill'] == $key){ ?>selected<? } ?>
                                                        value="<?= $key ?>"><?= $val ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">공사기간</th>
                                    <td class="col-sm-5">
                                        <input type="text" name="tp_rental_date" value="<?= $data['tp_rental_date'] ?>"
                                               placeholder="공사기간"> 일
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">렌탈여부</th>
                                    <td class="col-sm-5" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tp_rental_type" id="tp_rental_type1" value="1"
                                                   <? if ($data['tp_rental_type'] == "1" || empty($data['tp_rental_type'])){ ?>checked
                                            <? } ?>>
                                            <label for="tp_rental_type1"><em></em>가능</label>
                                            <input type="radio" name="tp_rental_type" id="tp_rental_type2" value="2"
                                                   <? if ($data['tp_rental_type'] == "2"){ ?>checked
                                            <? } ?>>
                                            <label for="tp_rental_type2"><em></em>불가</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출</th>
                                    <td class="col-sm-5" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tp_show" id="tp_show1" value="Y"
                                                   <? if ($data['tp_show'] == "Y" || empty($data['tp_show'])){ ?>checked
                                            <? } ?>>
                                            <label for="tp_show1"><em></em>노출</label>
                                            <input type="radio" name="tp_show" id="tp_show2" value="N"
                                                   <? if ($data['tp_show'] == "N"){ ?>checked
                                            <? } ?>>
                                            <label for="tp_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 노출</th>
                                    <td class="col-sm-5" style="text-align: center !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tp_show_main" id="tp_show_main1" value="Y"
                                                   <? if ($data['tp_show_main'] == "Y" || empty($data['tp_show_main'])){ ?>checked
                                            <? } ?>>
                                            <label for="tp_show_main1"><em></em>노출</label>
                                            <input type="radio" name="tp_show_main" id="tp_show_main2" value="N"
                                                   <? if ($data['tp_show_main'] == "N"){ ?>checked
                                            <? } ?>>
                                            <label for="tp_show_main2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-bordered   table-hover mb-none"
                                   style="table-layout:fixed;margin-top:10px;">

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">고객의 의뢰 배경과 요청 사항
                                    </th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <textarea id="tp_content" name="tp_content" rows="4"
                                                  cols="100"><?= $data['tp_content'] ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">파트너사가 프로젝트에 담은 전문성</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <textarea id="tp_content2" name="tp_content2" rows="4"
                                                  cols="100"><?= $data['tp_content2'] ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">썸네일</th>
                                    <td class="col-sm-5" style="text-align: left !important;">

                                        <? if (!empty($data['tp_thumbnail'])) { ?>
                                            <p style="padding:10px;">
                                                <img src="<?= $data['tp_thumbnail'] ?>" alt=""
                                                     style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <? } ?>
                                        <p style="padding:10px;">
                                            <input type="hidden" name="hidden_tp_thumbnail" class="form-control"
                                                   value="<?= $data['tp_thumbnail'] ?>">
                                            <input type="file" name="tp_thumbnail" id="tp_thumbnail"
                                                   class="form-control" style="width:300px;"> <br/>
                                            <i class="fa fas fa-warning">360 X 480 해상도로 입력해주세요.</i>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">이미지</th>
                                    <td class="col-sm-11" style="text-align: left !important; ">
                                        <p style="padding:10px;">
                                            <input type="file" multiple="multiple" name="tp_image[]" id="tp_image"
                                                   class="form-control"
                                                   style="width:300px;">
                                        </p>
                                        <i class="fa fa-warning"></i> <?= ini_get("upload_max_filesize") ?>이하의 파일만 업로드
                                        가능합니다.<br/>
                                        <i class="fa fa-warning"></i> 350*412 사이즈를 업로드 하세요.
                                        <? $image_array = json_decode($data['tp_image'], 'true'); ?>
                                        <div class="col-md-12 preview-wrap" id="attZone"
                                             style="text-align: left !important; padding-bottom: 40px;overflow:auto;cursor: pointer;border: 2px solid #D5D5D5;">
                                            <? if (!empty($image_array)) { ?>
                                                <? foreach ($image_array as $key => $val) { ?>
                                                    <div class="img-wrap center">
                                                        <input type="hidden" name="image_sort_update[]" class="sort"
                                                               value=<?= $key ?>>
                                                        <input type="hidden" name="image_check[]" value="<?= $key ?>">
                                                        <img src="<?= $val ?>" width="100" class="onHonverImg">
                                                        <button tabindex="-1" data-seq="<?= $key ?>"
                                                                data-delfile='<?= $key ?>'
                                                                class="btn btn-danger btn_delFile" type="button">삭제
                                                        </button>
                                                    </div>
                                                <? } ?>
                                            <? } ?>
                                        </div>
                                    </td>
                                </tr>
                                <!--                                <tr>-->
                                <!--                                    <th class="col-sm-1" style="text-align: center !important;">이미지</th>-->
                                <!--                                    <td class="col-sm-4" style="text-align: left !important;">-->
                                <!--                                        <p style="padding:10px;">-->
                                <!--                                            <input type="file" multiple="multiple" name="tp_image[]" id="tp_image"-->
                                <!--                                                class="form-control" style="width:50%"> <br />-->
                                <!--                                            <i class="fa fas fa-warning"> 멀티업로드가 가능합니다.</i><br />-->
                                <!--                                            <i class="fa fas fa-warning"> 1200 X 600 해상도로 입력해주세요. 3장 이상 등록 바랍니다.</i>-->
                                <!--                                        </p>-->
                                <!--                                        --><? //$image_array = json_decode($data['tp_image'],'true'); ?>
                                <!--                                        <div class="col-md-12 preview-wrap" id="sortable"-->
                                <!--                                            style="text-align: left !important; padding-bottom: 40px;">-->
                                <!--                                            --><? //if(!empty($image_array)){?>
                                <!--                                            --><? //foreach ($image_array as $key => $val){?>
                                <!--                                            <div class="img-wrap center">-->
                                <!--                                                <img src="-->
                                <? //=$val?><!--" width="100" class="onHonverImg">-->
                                <!--                                                <button tabindex="-1" data-seq="-->
                                <? //=$key?><!--"-->
                                <!--                                                    class="btn btn-danger btn-privew-del" type="button">삭제</button>-->
                                <!--                                            </div>-->
                                <!--                                            --><? //}?>
                                <!--                                            --><? //}?>
                                <!--                                        </div>-->
                                <!--                                    </td>-->
                                <!--                                </tr>-->
                            </table>
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">등록일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker=""
                                                 data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control" name="regdate"
                                                       value="<?= $data['regdate'] ? substr($data['regdate'], 0, 10) : date('Y-m-d') ?>"
                                                       id="regdate" placeholder="작성일자">

                                            </div>
                                        </div>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                                                         style="color:#ff3300;"
                                                                                         aria-hidden="true"></i> 노출 되지 않으며, 정렬 기준으로 사용
                                            됩니다.</span><br>
                                        <span style="font-size:12px;padding-top:3px;"><i class="fa fa-warning fas"
                                                                                         style="color:#ff3300;"
                                                                                         aria-hidden="true"></i> 입력하지 않으면, 오늘 날짜로 입력
                                            됩니다.</span>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">완성일</th>
                                    <td class="col-sm-2">
                                        <div class="form-group">
                                            <div class="input-daterange input-group " data-plugin-datepicker=""
                                                 data-date-format="yyyy-mm-dd" style="max-width:50%;">
                                                <span class="input-group-addon" style="border-width:1px;">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                </span>
                                                <input type="text" readonly="" class="form-control"
                                                       name="tp_complete_date"
                                                       value="<?= substr($data['tp_complete_date'], 0, 10) ?>"
                                                       id="tp_complete_date" placeholder="작성일자">

                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn-save"><i
                                            class="fas fa fa-save"></i> <?= $type ?>
                                    하기
                                </button>
                                <button class="btn btn-go-list"><i class="fas fa fa-list"></i> 목록으로</button>
                            </div>
                        </div>
                </section>
            </div>

        </section>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
        <script>


            $('#attZone').sortable({
                helper: "clone",
                stop: function (e, ui) {
                    set_sort()
                }
            });

            var seq = '<?=$seq?>';

            function set_sort(key = '') {
                $('.img-wrap').each(function (i) {
                    $(this).children('.sort').val(i);
                })

                $('.img-wrap [name="image_sort[]"]').each(function (i) {
                    if(key<$(this).val() && key != '') {
                        $(this).val($(this).val() - 1);
                    }
                })

            }

            $('.btn-go-list').click(function () {
                history.back();
            })

            jQuery.viewImage({
                'target': '.onHonverImg'
            });

            CKEDITOR.replace('tp_content', {
                height: 200
            });
            CKEDITOR.replace('tp_content2', {
                height: 200
            });
            $('#btn-save').click(function () {
                var tp_content = CKEDITOR.instances['tp_content'].getData();
                var tp_content2 = CKEDITOR.instances['tp_content2'].getData();
                var form = $('#view_form')[0];
                var data = new FormData(form);
                data.append('tp_content', tp_content);
                data.append('tp_content2', tp_content2);
                fn_ajax("/cdxmanage/proc/proc_portfolio", data);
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

            $('.btn-privew-del').click(function () {
                if (confirm('정말로 삭제하시겠습니까?')) {
                    index = $(this).data('seq');
                    $.ajax({
                        url: '/cdxmanage/proc/delete_portfolio_multi_img',
                        data: {
                            seq: seq,
                            index: index
                        },
                        dataType: 'json',
                        type: 'post',
                        success: function (data) {
                            alert(data.msg);
                            if (data.code) {
                                location.reload();
                            }
                        }
                    })
                }
            })


            var btnAtt = document.getElementById('tp_image');
            var sel_files = [];
            var image_count = 0;
            var image_add_count = 0;
            $('#tp_image').change(function (e) {
                var ext = $(this).val().split('.').pop().toLowerCase();
                if ($.inArray(ext, ['gif', 'jpg', 'jpeg', 'png']) == -1) {
                    alert("사진 파일만 등록 가능합니다");
                    return false;
                }

                var files = e.target.files;
                var fileArr = Array.prototype.slice.call(files)
                all_cnt = fileArr.length;
                be_cnt = $('#attZone').children('div').length;
                total_cnt = all_cnt * 1 + be_cnt * 1;
                image_count = be_cnt;
                for (f of fileArr) {
                    if (total_cnt > 5) {
                        alert('이미지는 최대 5개 첨부가능합니다.');
                        break;
                    }
                    imageLoader(f);
                }

                dt = new DataTransfer();
                for (f in sel_files) {

                    var file = sel_files[f];
                    dt.items.add(file);
                }
                btnAtt.files = dt.files;

                $('#attZone').sortable({
                    helper: "clone",
                    stop: function (e, ui) {
                        set_sort()
                    }
                });
            })

            imageLoader = function (file) {
                sel_files.push(file);
                var reader = new FileReader();
                reader.onload = function (ee) {
                    $('#attZone').append(makeDiv(ee.target.result, file));
                }
                reader.readAsDataURL(file);
            }

            makeDiv = function (img, file) {
                html = '<div class="img-wrap center" data-type="insert">\n' +
                    ' <img src="' + img + '" width="100" class="onHonverImg">\n' +
                    ' <input type="hidden" name="image_sort_insert[]" class="sort" value="' + image_count + '">\n' +
                    ' <input type="hidden" name="image_sort[]"  value="' + image_add_count + '">\n' +
                    '  <button tabindex="-1" data-delfile="' + file.name + '"' +
                    '  class="btn btn-danger btn_delFile" type="button">삭제</button>\n' +
                    '  </div>';
                image_count++;
                image_add_count++;
                return html
            }

            $(document).on('click', '.btn_delFile', function () {
                delFile = $(this).data('delfile');
                for (var i = 0; i < sel_files.length; i++) {
                    if (delFile == sel_files[i].name) {
                        sel_files.splice(i, 1);
                    }
                }
                dt = new DataTransfer();
                for (f in sel_files) {
                    var file = sel_files[f];
                    dt.items.add(file);
                }
                btnAtt.files = dt.files;
                $('[data-delfile="' + delFile + '"]').parent().remove();
                $('[data-delfilepop="' + delFile + '"]').remove();
                key = '';
                if($(this).siblings('[name="image_sort[]"]').length){
                    key = $(this).siblings('[name="image_sort[]"]').val();
                    image_add_count--;
                }
                set_sort(key);
            });

        </script>