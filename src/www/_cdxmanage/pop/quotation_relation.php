<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/cdxmanage/include/common.php';
foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}
$query = "select * from tbl_quotation_master where tq_seq = {$tq_seq}";
$data = _MQ($query);


$tq_sel_pseq = $data['tq_sel_pseq'];
$tq_quotation_pseq = $data['tq_quotation_pseq'];
if(!empty($tq_sel_pseq)){
	$query = "select * from tbl_partner where tp_seq in ({$data['tq_sel_pseq']}) and status <> 'N' and tp_show='Y' ";
	$list = _MQ_assoc($query);
}
$modify = 'N';
if(!empty($tq_quotation_pseq)){
    $modify = 'Y';
}
?>
<div class="modal-content">
    <span class="close btn_close">&times;</span>
        <p>파트너 매칭</p>
    <form id="view_form">
    <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed " >
        <input type="hidden" name = 'seq' value="<?=$seq?>">
		<?if(!empty($tq_sel_pseq)){?>
		희망 파트너
        <?foreach($list as $key => $val){?>
        <tr>
            <th class="center">
                <?=$key+1?>
            </th>
            <td>
                <?=$val['tp_name']?>
            </td>
        </tr>
        <?}?>
		<?}?>
	
        <tr>
            <th class="col-sm-1" style="text-align: center !important;">검색</th>
            <td class="col-sm-5"  style="text-align: center !important;">
                <input type="text" id="kwd" name="kwd"  value="<?=$data['mm_id']?>" class="form-control">
            </td>
        </tr>
        <div id="search_area">

        </div>
    </table>
        <div class="hash-wrap">

        </div>
    </form>
    <?if(!$auth){?>
    <div style="text-align: center; margin-top: 10px;">
        <button class="btn btn-success" id="btn_save">등록하기</button>
        <button type="button" class="btn btn-default btn_close">닫기</button>
    </div>
    <?}?>
</div>
<script>
    active_flag=true;
    modify = "<?=$modify?>";
    tp_seq = '<?=$tq_seq?>';
    $('#btn_save').click(function(){
        obj = $('.result-title');
        seq = [];
        $(obj).each(function(i){
            seq[i] = $(this).data('seq');
        })
        if(modify=='Y'){
            title = '정말로 수정하시겠습니까?';
        }else{
            title = '등록하시겠습니까?';
        }
        if(confirm(title)){
            $.ajax({
                url : '/cdxmanage/proc/proc_relation',
                data : {seq:seq,tp_seq:tp_seq},
                type : 'post',
                dataType : 'json',
                success : function(data){
                    alert(data.msg);
                    if(data.code){
                        $('#form_proccess').submit();
                    }
                }
            })
        }
    })
    $('#kwd').keyup(function(){
        obj = $('.result-title');
        seq = [];
        $(obj).each(function(i){
            seq[i] = $(this).data('seq');
        })
        kwd = $(this).val();
        if (typeof this.xhr !== 'undefined') {
            this.xhr.abort();
        }
        this.xhr = $.ajax({
            url : '/cdxmanage/proc/search_partner',
            data : {kwd:kwd,seq:seq},
            dataType : 'html',
            type : 'post',
            success : function(data){
                $('#search_area').html(data);
            }
        })
    })
    $('#kwd').click(function(){
        obj = $('.result-title');
        seq = [];
        $(obj).each(function(i){
            seq[i] = $(this).data('seq');
        })
        kwd = $(this).val();
        if (typeof this.xhr !== 'undefined') {
            this.xhr.abort();
        }
        this.xhr = $.ajax({
            url : '/cdxmanage/proc/search_partner',
            data : {kwd:kwd,seq:seq},
            dataType : 'html',
            type : 'post',
            success : function(data){
                $('#search_area').html(data);
            }
        })
    })
    $(document).on('click','.modal-remove',function(e){
        e.preventDefault();
        seq = $(this).data('seq');
        $('#check_'+seq).prop('checked',false);
        $(this).parent().remove();
    })
    $(document).on('click','.chk-select',function(){
        
        let text = $(this).data('text');
        let seq = $(this).data('seq');
        if($(this).is(':checked')){
            let $html = '<button data-seq="'+seq+'" tabindex="-1"class="btn result-title" type="button">'+text+'<i  data-seq="'+seq+'"    class="glyphicon glyphicon-remove modal-remove"></i> </button>';
            $('.hash-wrap').append($html);
            console.log("asd");
        }else{
            $('.result-title').each(function(e){
                if($(this).data('seq')==seq){
                    $(this).remove();
                };
            });
        }
    });

    $(document).on('click','.btn_close',function(){
        $(document).off('click','.chk-select');
    });

</script>