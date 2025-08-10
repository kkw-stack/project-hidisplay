<?php
$cur_site_array = explode("/", $_SERVER["PHP_SELF"]);
$cur_site = str_replace('.php','',$cur_site_array[2]);
?>
<section class="panel panel-featured col-md-12 " style="border:none;">
    <header class="panel-heading" style="border-bottom: none">
        <h2 class="panel-title">이벤트 목록 </h2>
    </header>
    <div class="panel-body  col-md-12 " style="display: block;">
        <div class=" input-group col-md-12"  >
            <div class="form-group col-md-4">
                <div class="col-md-6">
                    <div class="input-group col-md-12">
                        <select class="form-control mb-md" name="" id="change_event">
                            <option <?if($cur_site=='open_event'){?>selected<?}?> value="open_event" >오픈이벤트</option>
                            <option <?if($cur_site=='event_newsletter'){?>selected<?}?> value="event_newsletter">뉴스레터 이벤트</option>
                            <option <?if($cur_site=='event_mustad'){?>selected<?}?> value="event_mustad">머스타드 이벤트</option>
                            <option <?if($cur_site=='event_newsletter2'){?>selected<?}?> value="event_newsletter2">뉴스레터 이벤트 2</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $('#change_event').change(function(){
                url = $(this).val();
                location.href = "/cdxmanage/"+url;
            })
        </script>