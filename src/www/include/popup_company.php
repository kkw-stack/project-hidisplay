<div class="jt-popup__overlay <?php echo ( Utils::get('tm_type', Session::get('member_info', [])) == 'P' ) ? 'jt-popup__company--partner' : '' ?>" id="jt-popup__company">
    <div class="jt-popup__container">
        <div class="jt-popup__title">
            <b class="jt-typo--03">기업정보 조회</b>
            <a class="jt-popup__close" href="#">
                <span class="sr-only">닫기</span>
                <i class="jt-guide--icon">
                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 2L2.30152 31.6985" stroke="#bbb" stroke-width="2" />
                        <path d="M2 2L31.6985 31.6985" stroke="#bbb" stroke-width="2" />
                    </svg>
                </i>
            </a><!-- .jt-popup__close -->
        </div><!-- .popup_title -->
        <div class="jt-popup__content-container">
            <div class="jt-nicescroll">
                <div class="jt-nicescroll__content">

                    <h2 class="jt-form__title jt-typo--04">정보 입력</h2>
                    <div class="jt-form__wrap">
                        <div class="jt-form__data">
                            <label class="jt-form__label jt-typo--06" for="field__name">항목 선택</label>
                            <div class="jt-form__field-wrap">
                                <div class="jt-radiobox__list">
                                    <div class="jt-radiobox">
                                        <label>
                                            <input type="radio" name="jt-company--type" value="1" checked>
                                            <span class="jt-typo-en--07" lang="en">상호/법인명</span>
                                        </label>
                                    </div><!-- .jt-radiobox -->
                                    <div class="jt-radiobox">
                                        <label>
                                            <input type="radio" name="jt-company--type" value="2">
                                            <span class="jt-typo-en--07" lang="en">사업자번호</span>
                                        </label>
                                    </div><!-- .jt-radiobox -->
                                </div><!-- .jt-radiobox__list -->
                            </div><!-- .jt-form__field-wrap -->
                        </div><!-- .jt-form__data -->
                        <div class="jt-form__data">
                            <label class="jt-form__label jt-typo--06" for="jt-company--kwd">상호/법인명</label>
                            <div class="jt-form__field-wrap jt-form--full">
                                <div class="jt-company">
                                    <input type="search" inputmode="text" name="jt-company--kwd" id="jt-company--kwd" class="jt-form__field jt-typo--07" placeholder="상호/법인명을 입력해 주세요.">
                                    <button class="jt-company__search">
                                        <i class="jt-guide--icon">
                                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                                <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10"></path>
                                            </svg>
                                        </i>
                                    </button><!-- .jt-company__search -->
                                </div><!-- .jt-company -->
                            </div><!-- .jt-form__field-wrap -->
                        </div><!-- .jt-form__data -->
                    </div><!-- .jt-form__wrap -->

                    <ul class="jt-company--explain">
                        <li class="jt-typo--07" >상호/법인명, 대표자명, 사업자번호 항목 중 선택하여 검색하실 수 있습니다.</li>
                        <li class="jt-typo--07">주식회사의 경우 ‘(주)’ 구분 없이 회사명만 입력해도 조회가 가능하며, 조회 결과가 없을 경우 한글 또는 영문으로 조회해 주시기 바랍니다.</li>
                    </ul><!-- .jt-company--explain -->

                    <h2 class="jt-form__title jt-typo--04 jt-company--scroll">해당 회사를 선택해 주세요</h2>

                    <div class="jt-company__data">
                        <ul class="jt-company__head">
                            <li><span class="jt-typo--08">상호/법인명</span></li>
                            <li><span class="jt-typo--08">대표자명</span></li>
                            <li><span class="jt-typo--08">사업자 번호</span></li>
                            <li><span class="jt-typo--08">회사 주소</span></li>
                        </ul><!-- .jt-company__head -->
                        <ul class="jt-company__body"></ul>
                    </div><!-- .jt-company__data -->

                    <div class="jt-company__self">
                        <div class="jt-checkbox">
                            <label>
                                <input type="checkbox">
                                <span class="jt-typo--07">직접 입력하기</span>
                            </label>
                        </div><!-- .jt-checkbox -->
                        <div class="jt-company__self-data">
                            <div class="jt-form__wrap">
                                <div class="jt-form__data jt-form--required">
                                    <label class="jt-form__label jt-typo--06" for="jt-company--korentrnm">기업명</label>
                                    <div class="jt-form__field-wrap jt-form--full">
                                        <input type="text" inputmode="text" id="jt-company--korentrnm" class="jt-form__field jt-typo--07" placeholder="기업명을 입력해 주세요.">
                                        <p class="jt-form__explain jt-typo--10">기업명을 입력해 주세요.</p>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__data -->
                                
                                <div class="jt-form__data jt-form--required">
                                    <label class="jt-form__label jt-typo--06" for="jt-company--bizno">사업자등록번호</label>
                                    <div class="jt-form__field-wrap jt-form--full">
                                        <input type="text" inputmode="text" id="jt-company--bizno" class="jt-form__field jt-typo--07" placeholder="사업자등록번호를 입력해 주세요.">
                                        <p class="jt-form__explain jt-typo--10">사업자등록번호를 입력해 주세요.</p>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__data -->

                                <div class="jt-form__data jt-form--required">
                                    <label class="jt-form__label jt-typo--06" for="jt-company--korreprnm">대표자명</label>
                                    <div class="jt-form__field-wrap jt-form--full">
                                        <input type="text" inputmode="text" id="jt-company--korreprnm" class="jt-form__field jt-typo--07" placeholder="대표자명을 입력해 주세요.">
                                        <p class="jt-form__explain jt-typo--10">대표자명을 입력해 주세요.</p>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__data -->

                                <div class="jt-form__data jt-form--required">
                                    <label class="jt-form__label jt-typo--06" for="jt-company--korIdscdnm">업종</label>
                                    <div class="jt-form__field-wrap jt-form--full">
                                        <input type="text" inputmode="text" id="jt-company--korIdscdnm" class="jt-form__field jt-typo--07" placeholder="업종을 입력해 주세요.">
                                        <p class="jt-form__explain jt-typo--10">업종을 입력해 주세요.</p>
                                    </div><!-- .jt-form__field-wrap -->
                                </div><!-- .jt-form__data -->

                                <?php if( Utils::get('tm_type', Session::get('member_info', [])) == 'P' ) : ?>
                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="jt-company--foundation">설립일</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="date" id="jt-company--foundation" class="jt-form__field jt-datepicker jt-typo--07" placeholder='설립일을 입력해 주세요.' data-placeholder='설립일을 입력해 주세요.' required>
                                            <p class="jt-form__explain jt-typo--10">설립일을 입력해 주세요.</p>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->

                                    <div class="jt-form__data jt-form--required">
                                        <label class="jt-form__label jt-typo--06" for="jt-company--tel">입체 전화번호</label>
                                        <div class="jt-form__field-wrap jt-form--full">
                                            <input type="text" inputmode="tel" id="jt-company--tel" class="jt-form__field jt-typo--07" placeholder="입체 전화번호를 입력해 주세요.">
                                            <p class="jt-form__explain jt-typo--10">입체 전화번호를 입력해 주세요.</p>
                                        </div><!-- .jt-form__field-wrap -->
                                    </div><!-- .jt-form__data -->
                                <?php endif; ?>
                            </div><!-- .jt-form__wrap -->
                        </div><!-- .jt-company__self-data -->
                    </div><!-- .jt-company__self -->

                </div><!-- .jt-nicescroll__content -->
            </div><!-- .jt-nicescroll -->
        </div><!-- .jt-popup__content-container -->
        <div class="jt-popup__btn-wrap">
            <a href="javascript:JT.globals.popup('jt-popup__company', true);" class="jt-popup__action jt-popup__action--primary"><span class="jt-typo--07">확인</span></a>
        </div><!-- .jt-popup__btn-wrap -->
    </div><!-- .jt-popup__container -->
</div><!-- .jt-popup__overlay -->