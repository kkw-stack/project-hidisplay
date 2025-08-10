<?php
$og_title = '비밀번호 찾기';
$site_title = '비밀번호 찾기';
include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; 
?>
    <div id="container" class="container login password">
        <div id="content">
            <div class="content-header">
				<div class="category blind">비밀번호 찾기</div>
                <h2 class="h2 ta-c">비밀번호 찾기</h2>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">
                    <form class="form" id="view_form">
                        <fieldset class="fieldset">
                            <input type="email" class="input-text medium" name="tm_email" placeholder="가입하신 이메일 주소를 입력해주세요.">
                            <div class="btn-area ta-c">
                                <button id="btn-submit" class="btn large dark">임시 비밀번호 발송</button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>
<script>
    var validation = true;
    jQuery(function(){
        // $('.alert-text').hide();
    });


    $('input[name="tm_email"]').keypress(function (e) {
        if (e.which == 13){
            $('#btn-submit').click();  // 실행할 이벤트
        }
    });

    $('#btn-submit').click(function(e){
        e.preventDefault();
        let $target = $('input[name="tm_email"]').val();
        if($target == ""){
            validation = false;
            alert('이메일을 입력해주세요.');
            return false;
        };
        if(!email_check($target)){
            alert("이메일 형식에 맞게 입력해주세요");
            validation=false;
            $("input[name='tm_email']").focus();
            return false;
        }
        if(validation){
            var form = $('#view_form')[0];
            var data = new FormData(form);
            data.append('type',"비밀번호찾기");
            fn_ajax("/collab/member/proc/proc_modify", data);
        }
        
    });

    function fn_callBack(data){
        if(data.code){
            alert(data.msg);
            location.href="/";
        }else {
            alert(data.msg);
        }
    }
</script>
</body>
</html>