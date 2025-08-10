<?include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php'; ?>
<?php
$query = "select * from tbl_quotation_request where tq_seq = 2";
$rq_data = _MQ($query);

$step =1 ;
?>
    <div id="container" class="container request custom">
        <div id="content">
            <div class="content-header weight">
                <div class="header-wrap">
					<div class="category blind">MY PAGE</div>
                    <h2 class="h2 aside">견적 회신하기</h2>
                    <div class="location">
                        <a href="javascript:void(0)" class="home"><i class="ico home" title="HOME"></i></a>
                        <a href="javascript:void(0)">견적 회신하기</a>
                        <span class="current">맞춤형</span>
                    </div>
                </div>
            </div>
            <div class="content-primary">
                <div class="primary-wrap">

                    <div class="estimate-info-wrap">
                        <div class="title-wrap">
                            <h3 class="title">
                                <span class="fc-red">고객이 귀사의 견적을 기다립니다.</span>
                            </h3>
                            <dl>
                                <dt>견적 요청일시</dt>
                                <dd><?=substr($rq_data['tq_regdate'],0,16)?></dd>
                            </dl>
                        </div>
                        <div class="estimate-check-wrap">

                            <div class="item-list-wrap">
                                <div class="item-list estimate">
                                    <div class="title-wrap">
                                        <h4 class="title">고객 정보</h4>
                                    </div>
                                    <div class="enterprise-info-wrap flex-center">
                                        <div class="img-area">
                                            <img src="https://hanbom.com/@resource/images/common/logo_02.png" alt="한봄스튜디오">
                                        </div>
                                        <h3 class="name">한봄스튜디오</h3>
                                    </div>
                                    <div class="data-list-wrap">
                                        <dl>
                                            <dt>전화번호</dt>
                                            <dd><?=$enc->decrypt($rq_data['tq_cl_phone'])?></dd>
                                        </dl>
                                        <dl>
                                            <dt>이메일</dt>
                                            <dd><?=$enc->decrypt($rq_data['tq_cl_email'])?></dd>
                                        </dl>
                                        <dl>
                                            <dt>업종</dt>
                                            <dd><?=$rq_data['tq_ptn_type1']?>/<?=$rq_data['tq_ptn_type2']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>사업자등록번호</dt>
                                            <dd><?=$rq_data['tq_ptn_business_number']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>대표자명</dt>
                                            <dd><?=$rq_data['tq_ptn_name']?></dd>
                                        </dl>
                                    </div>
                                    <div class="title-wrap">
                                        <h3 class="title">견적요청 정보</h3>
                                    </div>
                                    <div class="data-list-wrap">
                                        <dl>
                                            <dt>요청일시</dt>
                                            <dd>2022.04.05 12:00</dd>
                                        </dl>
                                        <dl>
                                            <dt>문의업종</dt>
                                            <dd><?=$rq_data['tq_type']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>예산</dt>
                                            <dd><?=$rq_data['tq_price']?>만원</dd>
                                        </dl>
                                        <dl>
                                            <dt>설치 주소</dt>
                                            <dd><?=$rq_data['tq_address']?> / <?=$rq_data['tq_address_sub']?></dd>
                                        </dl>
                                        <dl>
                                            <dt>형태</dt>
                                            <dd><?if($rq_data['tq_order_type']==1){?>구매<?}else{?>렌탈<?}?></dd>
                                        </dl>
                                        <dl>
                                            <dt>설치희망</dt>
                                            <dd><?=substr($rq_data['tq_date'],0,10)?></dd>
                                        </dl>
                                        <dl>
                                            <dt>견적희망</dt>
                                            <dd><?=substr($rq_data['tq_cl_date'],0,10)?></dd>
                                        </dl>
                                        <div class="field">
                                            <div class="insert">
                                                    <textarea class="textarea" disabled><?=$rq_data['tq_content']?></textarea>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <div class="insert">
                                                <div class="input-wrap with-btn">
                                                    <input type="text" class="input-text medium" value="첨부파일명pdf" disabled>
                                                    <button class="btn dark medium">다운로드</button>
                                                </div>
                                            </div>
                                            <div class="insert">
                                                <div class="input-wrap with-btn">
                                                    <input type="text" class="input-text medium" value="첨부파일명pdf" disabled>
                                                    <button class="btn dark medium">다운로드</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item-list-wrap">

                                <div class="item-list estimate">
                                    <div class="title-wrap">
                                        <h4 class="title">견적 입력</h4>
                                    </div>
                                    <div class="contract-form-wrap">
                                        <div class="field">
                                            <span class="label">총견적</span>
                                            <div class="insert">
                                                <div class="input-wrap with-text">
                                                    <input type="number" class="input-text small ta-r">
                                                    <span class="text">원</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">부가세</span>
                                            <div class="insert">
                                                <div class="select-group">
                                                    <input type="radio" id="taxInc" name="tax" checked>
                                                    <label for="taxInc" class="btn medium light">포함</label>
                                                    <input type="radio" id="taxApart" name="tax">
                                                    <label for="taxApart" class="btn medium light">별도</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">상세 견적서</span>
                                            <div class="insert">
                                                <div class="file-wrap">
                                                    <div class="file-upload">
                                                        <div class="file-input">
                                                            <button type="button" class="btn medium dark">파일찾기</button>
                                                            <input type="file" name="file01" class="file-hidden"
                                                                   onchange="javascript: document.getElementById('fileName').value = this.value">
                                                        </div>
                                                        <input type="text" id="fileName" class="file-text" readonly="" placeholder="10MB이하 PDF파일 업로드 가능">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="field">
                                            <span class="label">추가 회신 내용</span>
                                            <div class="insert">
                                                <textarea class="textarea"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-area">
                                    <button class="btn dark large full">견적 전달</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- // #content -->
    </div><!-- // #container -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>