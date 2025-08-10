<?php
$data = array();
try {
    if (Utils::get('seq', $_GET)) {
        if (!in_array(Utils::get('seq', $_GET), Session::get('qna', array()))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = Container::instance()->resolve(QnaService::class)->get_data(Utils::get('seq', $_GET));

        if (empty($data)) {
            throw new Exception('해당 문의 정보를 찾을 수 없습니다.');
        }
    }
} catch (Exception $e) {
    Utils::page_move('/collab/support/qna', $e->getMessage());
}

$form_link = '/collab/support/qna' . Utils::get_querystring('?', array('seq' => Utils::get('id', $data)));

$og_title = '문의하기 | 하이디플';
$site_title = '문의하기 | 하이디플';
$og_description = '하이디플에 궁금하신 내용을 문의해 보세요. 빠른 시일 내에 안내해 드리겠습니다.';
$site_description = '하이디플에 궁금하신 내용을 문의해 보세요. 빠른 시일 내에 안내해 드리겠습니다.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article article--qna-complete qna">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">문의완료</h1>
            <p class="article__desc jt-typo--05">문의 등록이 완료되었습니다.</p>
        </div><!-- .wrap -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="wrap-narrow">
            <div class="qna-complete">
                <div class="qna-complete__bundle">
                    <div class="qna-complete__head">
                        <b class="qna-complete__key jt-typo--05"><span>등록정보</span></b>
                        <p class="qna-complete__value">
                            <a href="<?php echo $form_link; ?>" class="jt-btn__underline jt-btn--type-04">
                                <span class="jt-typo--07">수정하기</span>
                                <i class="jt-guide--icon">
                                    <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#888" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i>
                            </a>
                        </p><!-- .qna-complete__value -->
                    </div><!-- .qna-complete__head -->
                    <div class="qna-complete__body">
                        <ul class="qna-complete__list">
                            <li class="qna-complete__item">
                                <b class="qna-complete__item-key jt-typo--06 qna-complete--required">이름</b>
                                <p class="qna-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('name', $data); ?>
                                </p>
                            </li>
                            <li class="qna-complete__item">
                                <b class="qna-complete__item-key jt-typo--06 qna-complete--required">휴대폰 번호</b>
                                <p class="qna-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('phone', $data); ?>
                                </p>
                            </li>
                            <li class="qna-complete__item">
                                <b class="qna-complete__item-key jt-typo--06 qna-complete--required">이메일</b>
                                <p class="qna-complete__item-value jt-typo-en--07" lang="en">
                                    <?php Utils::the_escape('email', $data); ?>
                                </p>
                            </li>
                            <li class="qna-complete__item">
                                <b class="qna-complete__item-key jt-typo--06 qna-complete--required">문의내용</b>
                                <p class="qna-complete__item-value jt-typo-en--07" lang="en">
                                    <?php echo nl2br(Utils::get_escape('content', $data)); ?>
                                </p>
                            </li>
                        </ul><!-- .qna-complete__list -->
                    </div><!-- .qna-complete__body -->
                </div><!-- .qna-complete__bundle -->
            </div><!-- .qna-complete -->

            <div class="qna-complete__control">
                <a href="/" class="jt-btn__basic"><span>메인으로 돌아가기</span></a>
            </div><!-- .qna-complete__control -->
        </div><!-- .wrap-narrow -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php if ( $_SERVER['HTTP_HOST'] == 'hidipl.com' ): ?>
<!-- 전환페이지 설정 -->
<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
    var _nasa={};
    if(window.wcs) _nasa["cnv"] = wcs.cnv("4","1");
</script>
<?php endif; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
