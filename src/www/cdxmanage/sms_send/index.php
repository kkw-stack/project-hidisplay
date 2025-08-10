<?php
Utils::check_admin_permission('sms_send');
?>

<?php Template::load('layout/admin/header.php'); ?>

<header class="page-header">
    <h2>📲 SMS 직접 발송</h2>
</header>

<!-- start: page -->
<div class="row ">
    <section class="panel panel-featured" style="border:none;">
        <header class="panel-heading">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle=""></a>
            </div>
            <h2 class="panel-title">SMS 직접 발송 입력</h2>
        </header>
        <div id="view_form" class="panel-body col-md-12" style="display: block;">
            <form>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th class="col-sm-1 center">수신 번호</th>
                            <td class="col-sm-5">
                                <p class="description">
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 다수의 번호 입력 시 줄바꿈으로 구분합니다.<br />
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 중복된 번호는 1개만 반영됩니다.
                                </p>

                                <div style="display: flex; gap: 4px; align-items: end;">
                                    <textarea rows="5" class="form-control add-number-input"></textarea>
                                    <input type="hidden" class="add-number-input-hidden" disabled="">
                                    <button type="button" class="btn btn-primary add-number-button" style="white-space: nowrap;"><i class="fas fa fa-plus"></i> 추가하기</button>
                                </div>

                                
                                <div style="border-top: 1px solid #ddd; padding-top: 10px; margin-top: 15px;">
                                    <p>추가된 번호 : <span class="add-number-count" style="color:#0d1cfc;font-weight:bold;">0</span> 개</p>
                                    <div class="add-number" style="display: flex; gap: 4px; align-items: end; justify-content: space-between;">
                                        <div class="number-list">
                                        </div>
                                        <button type="button" class="btn btn-default all-delete-number-button" style="white-space: nowrap; display: none"><i class="fas fa fa-close"></i> 전체 삭제</button>
                                    </div>
                                </div>
                            </td>
                            <th class="col-sm-1 center">내용 입력</th>
                            <td class="col-sm-5" style="vertical-align: baseline;">
                                <p class="description">
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 글자 수 45자 초과 또는 90byte 초과시 LMS로 발송됩니다.<br />
                                    <i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> Enter로 줄바꿈을 실행합니다.
                                </p>
                                <textarea rows="5" class="form-control form-count-field"></textarea>
                                <p class="form-count-label" style="text-align: right">0/45자 (0/90byte)</p>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="col-sm-12 col-md-12">
                    <div class="center">
                        <button type="button" class="btn btn-primary send-sms"><i class="fa fas fa-send"></i> SMS 발송</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>


<?php Template::load('layout/admin/scripts.php'); ?>

<script>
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

    // 번호 추가 및 삭제
    const $addInput     = $('.add-number-input');
    const $hiddenInput  = $('.add-number-input-hidden');
    let $numberList = [];

    $('.add-number-button').on('click', function(e) {
        const $addInputVal = $addInput.val();

        // 유효성 검사
        var phone_filter = /^010-?([0-9]{3,4})-?([0-9]{4})$/;
        var phone_errer = 0;
        $addInputVal.split('\n').forEach(function(number) {
            if (!phone_filter.test(number)) {
                phone_errer++;
                
            }
        });

        if (phone_errer) {
                alert('올바른 번호를 입력해 주세요.');
                return false;
            }

        if ($addInputVal !== '') {
            // list reset
            $('.number-list').empty();

            // list 번호 추가
            $addInputVal.match('\n') ? $addInputVal.split('\n').forEach(value => $numberList.push(value)) : $numberList.push($addInputVal);
            
            // 빈 값 제거
            $numberList = $numberList.filter(value => value !== '');

            // 특수문자 제거
            $numberList.map((item, index) => {
                item = item.replace(/[^0-9]/g, '');
                $numberList.splice(index, 1, item)
            })

            // 중복 체크
            let $numberDup = $numberList;
            $numberList = Array.from(new Set($numberList));
            
            if ( $numberDup.length !== $numberList.length ) {
                let $dup = $numberDup.filter((el, index) => $numberDup.indexOf(el) !== index);
                $dup = Array.from(new Set($dup));

                alert(`${$dup.join('\n')}\n중복번호는 1개만 등록 됩니다.`);
            }

            // 하이픈 추가
            $numberList.map((item, index) => {
                item = item.replace(/^(\d{2,3})(\d{3,4})(\d{4})$/, `$1-$2-$3`);
                $numberList.splice(index, 1, item)
            })

            // item 생성
            $numberList.forEach(value => {
                $('.number-list').append(
                    `<div class="number-item" style="color: #c40452; padding-right: 10px; display: inline-block;">
                        <span style="font-size: 15px; white-space: nowrap;">${value}</span>
                        <button type="button" class="delete-number-button" style="border: none; background: none; padding: 0">
                            <i style="padding-left: 2px;" class="fas fa fa-close"></i>
                        </button>
                    </div>`
                );
            });

            // item count 
            $('.add-number-count').text($('.number-item').length);

            // all delete button 추가
            $('.all-delete-number-button').css('display', $numberList.length === 0 ? 'none' : 'block');

            // hidden input update
            $hiddenInput.attr('value', $numberList);

            // textarea reset
            $addInput.val('');

            // item 제거
            $('.delete-number-button').on('click', function(e) {
                const $text = $(e.target).closest('.delete-number-button').prev('span').text();
                $numberList = $numberList.filter(value => value !== $text);

                $(e.target).closest('.number-item').remove();

                // item count 
                $('.add-number-count').text($('.number-item').length);

                // all delete button 제거
                $('.all-delete-number-button').css('display', $numberList.length === 0 ? 'none' : 'block');

                // hidden input update
                $hiddenInput.attr('value', $numberList);
            });
        } else {
            alert('최소 1개 이상의 수신 번호를 추가해 주세요.');
        }
    });

    // all delete
    $('.all-delete-number-button').on('click', function() {

        if (confirm('정말로 전체 삭제를 하시겠습니까?')) {
            $('.number-list').empty();
            $('.all-delete-number-button').css('display', 'none');
            $numberList = [];

            // item count 
            $('.add-number-count').text($('.number-item').length);

            // hidden input update
            $hiddenInput.attr('value', '');
        }              
    });

    // send
    $('.send-sms').on('click', function(){
        const $this = $(this);
        const $hiddenInput  = $('.add-number-input-hidden');
        const $content      = $('.form-count-field');

        if( $('.number-item').length == 0 ){

            alert('최소 1개 이상의 수신 번호를 추가해 주세요.')
            return false;

        } else if( $content.val() == '' ){

            alert('입력된 내용이 없습니다. 내용을 입력해 주세요.')
            return false;

        } else {

            if (confirm('입력하신 수신 번호로 문자를 발송하시겠습니까?')) {

                if ($hiddenInput.val()) {
                    JT.sender.post('/cdxmanage/sms_send/proc/self_send_sms', {phone: $hiddenInput.val(), content: $content.val(), category: 19}, function (res) {
                        alert(res.msg);

                        if (res.code) {
                            location.href = '/cdxmanage/sms_send';
                        }
                    });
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