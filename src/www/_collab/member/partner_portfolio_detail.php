<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
//$partner_seq = $_REQUEST['partner_seq'];
//$portfolio_seq = $_REQUEST['portfolio_seq'];
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
@$tm_seq = $_SESSION['tm_seq'];
if(empty($tm_seq)){
    page_move('/collab/member/login','로그인을 해주세요.');
};
$type = "등록";
if(!empty($seq)){
    $query = "select * from tbl_portfolio where tp_seq = {$seq} and tp_partner_seq = {$_SESSION['member_info']['tm_refPartner']}";
    $data = _MQ($query);
    $type = '수정';
    if(empty($data)){
        page_move('/','잘못된접근입니다.');
        exit;
    }
}

?>

<div id="container" class="container my-page modify basic">
    <div id="content">
        <div class="content-header">
            <div class="header-wrap">
                <div class="category blind">MY PAGE</div>
                <h2 class="h2 aside">설치 사례 <?=$type?></h2> <!-- RE : '수정' 텍스트 추가 -->
            </div>
        </div>
        <div class="content-primary">
            <div class="primary-wrap">
                <div class="only-mo-title">
                    <h2 class="h2">설치 사례 <?=$type?></h2>
                </div>
                <form class="form" id="view_form">
                    <input type="hidden" name='seq' value="<?=$seq?>">
                    <fieldset class="fieldset">
                        <div class="field-wrap">
                            <div class="field">
                                <span class="label">제목</span>
                                <div class="insert">
                                    <!-- <textarea class="textarea"  name="tp_title"><?=$data['tp_title']?></textarea> -->
                                    <input type="text" class="input-text medium" name="tp_title" value="<?=$data['tp_title']?>" placeholder="타이틀을 입력해주세요.">
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">설치지역</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="search" class="input-text medium" name="tp_address" id="searchInput" value="<?=$data['tp_address']?>" placeholder="지역을 입력해주세요.">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">고객사</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="search" class="input-text medium" name="tp_client" value="<?=$data['tp_client']?>" id="searchInput" placeholder="">
                                        <button type="button" class="btn search"></button>
                                    </div>
                                </div>
                            </div>
                            <!-- 220629 add -->
                            <div class="field">
                                <span class="label">완성일</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="text" name="tp_complete_date" value="<?=substr($data['tp_complete_date'],0,10)?>" class="input-text medium date ">
                                    </div>
                                </div>
                            </div>
                            <!-- // 220629 add -->
                            <div class="field">
                                <span class="label">공사 기간(일)</span>
                                <div class="insert">
                                    <div class="input-wrap">
                                        <input type="number" name="tp_rental_date" class="input-text medium " value="<?=$data['tp_rental_date']?>">
                                    </div>
                                </div>
                            </div>
                            <div class="field-line additional">
                                <div class="field">
                                    <span class="label">업종<em class="requisite">*</em></span>
                                    <div class="insert">
                                        <select class="select medium" name="tp_business">
                                            <option>업종 선택</option>
                                            <?foreach($config['tp_business'] as $key => $val){?>
                                                <option <?if($data['tp_business']==$key){?>selected<?}?> value="<?=$key?>"><?=$val?></option>
                                            <?}?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="field-line additional">
                                <div class="field">
                                    <span class="label">기술<em class="requisite">*</em></span>
                                    <div class="insert">
                                        <div class="select-area">
                                            <select class="select medium" name="tp_skill">
                                                <option>기술 선택</option>
                                                <?foreach($config['tp_skill'] as $key => $val){?>
                                                    <option <?if($data['tp_skill']==$key){?>selected<?}?> value="<?=$key?>"><?=$val?></option>
                                                <?}?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrap">
                            <div class="field-line">
                                <div class="field">
                                    <span class="label">렌탈여부</span>
                                    <div class="insert">
                                        <div class="select-group">
                                            <input type="radio" id="purchase" name="tp_rental_type" <?if($data['tp_rental_type']=='1' || empty($data) || $data['tp_rental_type']==''){?>checked<?}?> value="1">
                                            <label for="purchase" class="btn medium light">가능</label>
                                            <input type="radio" id="rental" name="tp_rental_type" <?if($data['tp_rental_type']=='2'){?>checked<?}?> value="2">
                                            <label for="rental" class="btn medium light">불가</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="field-line">
                                <div class="field">
                                    <span class="label">설치 사례 노출여부</span>
                                    <div class="insert">
                                        <div class="select-group">
                                            <input type="radio" id="tp_show1" name="tp_show" <?if($data['tp_show']=='Y' || empty($data) || $data['tp_show']==''){?>checked<?}?> value="Y">
                                            <label for="tp_show1" class="btn medium light">공개</label>
                                            <input type="radio" id="tp_show2" name="tp_show" <?if($data['tp_show']=='N'){?>checked<?}?> value="N">
                                            <label for="tp_show2" class="btn medium light">비공개</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="field">
                                </div> -->
                            </div>

                            <div class="field">
                                <span class="label">썸네일</span>
                                <div class="insert">
                                    <div class="file-wrap">
                                        <div class="file-upload">
                                            <div class="file-input">
                                                <button type="button" class="btn medium dark">파일 첨부</button>
                                                <input type="file" name="tp_thumbnail" id="tp_thumbnail" class="file-hidden"
                                                       onchange="javascript: document.getElementById('fileName1').value = this.value">
                                            </div>
                                            <input type="text" id="fileName1" class="file-text" readonly="" placeholder="360x480 해상도로 입력해주세요.">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="field" id="file1_area" <?if(empty($data['tp_thumbnail'])){?>style="display: none"<?}?>>
                                <div class="file-wrap">
                                    <div class="img-area" style="display: inline-block">
                                        <img src="<?=$data['tp_thumbnail']?>" id="file1" width="100" height="100">
                                    </div>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">이미지<em class="notice">1200x600px</em></span>
                                <div class="insert">
                                    <div class="file-wrap">
                                        <div class="file-upload">
                                            <div class="file-input">
                                                <button type="button" class="btn medium dark">파일 첨부</button>
                                                <input type="file" multiple="multiple" id="file_image" name="tp_image[]" class="file-hidden"
                                                       onchange="javascript: document.getElementById('fileName2').value = this.value">
                                            </div>
                                            <input type="text" id="fileName2" class="file-text" readonly="" placeholder="3장 이상 등록해주세요.">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?$image_array = json_decode($data['tp_image'],'true'); ?>
                            <div class="field">
                                <div class="file-wrap image_sortable_wrap" id="attZone" style="border:1px solid #ccc;border-radius:4px;padding:10px;width:100%;overflow:auto;min-height: 300px;">
                                    <?if(!empty($image_array)){?>
                                        <?foreach ($image_array as $key => $val){?>
                                            <div class="img-area image_sortable" style="cursor: pointer">
                                                <input type="hidden" name="image_sort_update[]" class="sort"
                                                       value=<?= $key ?>>
                                                <input type="hidden" name="image_check[]" value="<?=$key?>">
                                                <img src="<?=$val?>" width="100" height="100">
                                                <button tabindex="-1" data-seq="<?=$key?>" data-delfile='<?=$key?>' class="btn-privew-del btn_delFile" type="button">X</button>
                                            </div>
                                        <?}?>
                                    <?}?>
                                </div>
                            </div>
                            <!-- 220627 delete -->
                            <!-- <div class="field">
								<span class="label">문의 내용</span>
								<div class="insert">
									<textarea class="textarea"  name="tp_content" placeholder="300자 이내로 입력해주세요." maxlength="300"><?=$data['tp_content']?></textarea>
								</div>
							</div> -->
                            <!-- // 220627 delete -->
                            <!-- 220627 add -->
                            <div class="field">
                                <span class="label">고객의 의뢰 배경과 요청 사항</span>
                                <div class="insert">
                                    <textarea class="textarea" name="tp_content" placeholder="300자 이내로 입력해주세요." maxlength="300"><?=$data['tp_content']?></textarea>
                                </div>
                            </div>
                            <div class="field">
                                <span class="label">파트너사가 프로젝트에 담은 전문성</span>
                                <div class="insert">
                                    <textarea class="textarea" name="tp_content2" placeholder="300자 이내로 입력해주세요." maxlength="300"><?=$data['tp_content2']?></textarea>
                                </div>
                            </div>
                            <!-- // 220627 add -->
                            <!-- <div class="field">
								<span class="label">소개</span>
								<div class="insert">
									<textarea class="textarea"  name="tp_content" style="height: 500px"><?=$data['tp_content']?></textarea>
								</div>
							</div> -->
                        </div>
                        <div class="btn-area ta-c">
                            <button class="btn large normal" onclick="location.href='/collab/member/partner_portfolio_list?show=<?=$show?>'" id="btn_go_list" type="button">목록으로 돌아가기</button>
                            <button class="btn large dark" id="btn_save" type="button"><?=$type?>하기</button>
                            <button class="btn large light" id="btn_preview" type="button" >미리보기</button> <!-- RE : 미리보기 버튼 추가 -->
                        </div>
                    </fieldset>

                </form>
            </div>
        </div>
    </div><!-- // #content -->
</div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script src="/@resource/js/lib/jquery-ui.js"></script>
<script>

    $('#attZone').sortable({
        helper: "clone",
        stop: function (e, ui) {
            set_sort()
        }
    });
    $('#attZone').disableSelection();

    function set_sort(key = '') {
        $('.img-area.image_sortable').each(function (i) {
            $(this).children('.sort').val(i);
        })

        $('.img-area.image_sortable [name="image_sort[]"]').each(function (i) {
            if(key<$(this).val() && key != '') {
                $(this).val($(this).val() - 1);
            }
        })

    }

    datePicker();
    $('#btn_go_list').click(function() {
        history.back();
    })

    var seq = '<?=$seq?>';
    $('#btn_save').click(function() {
        var form = $('#view_form')[0];
        var data = new FormData(form);
        fn_ajax("/collab/member/proc/proc_portfolio", data);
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

    // $('.btn-privew-del').click(function() {
    //     if (confirm('정말로 삭제하시겠습니까?')) {
    //         index = $(this).data('seq');
    //         $.ajax({
    //             url: '/collab/member/proc/delete_portfolio_multi_img',
    //             data: {
    //                 seq: seq,
    //                 index: index
    //             },
    //             dataType: 'json',
    //             type: 'post',
    //             success: function(data) {
    //                 alert(data.msg);
    //                 if (data.code) {
    //                     location.reload();
    //                 }
    //             }
    //         })
    //     }
    // })


    var file = document.querySelector('#tp_thumbnail');

    file.onchange = function () {
        var fileList = file.files ;
        // 읽기
        var reader = new FileReader();
        reader.readAsDataURL(fileList[0]);

        //로드 한 후
        reader.onload = function  () {
            document.querySelector('#file1').src =  reader.result;
            $('#file1_area').show();
        };

    };

    var btnAtt= document.getElementById('file_image');
    var sel_files =[];
    var image_count = 0;
    var image_add_count = 0;
    $('#file_image').change(function(e){
        var ext = $(this).val().split('.').pop().toLowerCase();
        if($.inArray(ext, ['gif','jpg','jpeg','png']) == -1) {
            alert("사진 파일만 등록 가능합니다");
            return false;
        }

        var files = e.target.files;
        var fileArr = Array.prototype.slice.call(files)
        all_cnt = fileArr.length;
        be_cnt = $('#attZone').children('div').length;
        total_cnt = all_cnt*1+be_cnt*1;
        image_count = be_cnt;
        for(f of fileArr){
            if(total_cnt>5){
                alert('이미지는 최대 5개 첨부가능합니다.');
                break;
            }
            imageLoader(f);
        }

        dt = new DataTransfer();
        for(f in sel_files) {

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

    imageLoader = function(file){
        sel_files.push(file);
        var reader = new FileReader();
        reader.onload = function(ee){
            $('#attZone').append(makeDiv(ee.target.result, file));
            // html_pop = '<div class="swiper-slide" data-delfilepop="'+file.name+'"><img src="'+ee.target.result+'"/></div>';
            // $('#pop1').append(html_pop);
            // $('#pop2').append(html_pop);
        }
        reader.readAsDataURL(file);
    }

    makeDiv = function(img, file){
        // html = '<li>' +
        //     '<img src="'+img+'" alt="">'+file.name+' ' +
        //     '<button class="btn_icon btn_del btn_delFile" type="button" data-delfile='+file.name+'>' +
        //     '<i class="xi-close"><span class="txt">삭제</span></i>' +
        //     '</button>' +
        //     '</li>' +
        //     '';
        html ='<div class="img-area image_sortable" style="display: inline-block">' +
            '<img src="'+img+'" width="100" height="100" >' +
            ' <input type="hidden" name="image_sort_insert[]" class="sort" value="' + image_count + '">\n' +
            ' <input type="hidden" name="image_sort[]"  value="' + image_add_count + '">\n' +
            '<button tabindex="-1"  data-delfile="'+file.name+'" class="btn-privew-del btn_delFile" type="button">X</button>' +
            '</div>';

        image_count++;
        image_add_count++;
        return html
    }

    $(document).on('click','.btn_delFile',function(){
        delFile = $(this).data('delfile');
        for(var i=0 ;i<sel_files.length; i++){
            if(delFile== sel_files[i].name){
                sel_files.splice(i, 1);
            }
        }
        dt = new DataTransfer();
        for(f in sel_files) {
            var file = sel_files[f];
            dt.items.add(file);
        }
        btnAtt.files = dt.files;
        $('[data-delfile="'+delFile+'"]').parent().remove();
        $('[data-delfilepop="'+delFile+'"]').remove();
        key = '';
        if($(this).siblings('[name="image_sort[]"]').length){
            key = $(this).siblings('[name="image_sort[]"]').val();
            image_add_count--;
        }
        set_sort(key);
    });

    $('#btn_preview').click(function(){
        var form = $('#view_form')[0];
        var data = new FormData(form);
        $.ajax({
            url: '/collab/member/proc/proc_portfolio_temp',
            type: "post",
            data: data,
            dataType: "json",
            contentType: false,
            processData: false,
            async: false,
            success: function (data) {
                window.open('/collab/portfolio/portfolio_view_temp?seq='+data.seq);
            },
            error: function (xhr, errorName, error) {
                alert("에러입니다." + xhr.statusText);
            },
        });
    })
</script>