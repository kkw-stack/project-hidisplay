<?php
header('Content-Type: text/html; charset=UTF-8');
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';
// echo('<pre>');print_r($_ENV);echo('</pre>');
// echo('<pre>');print_r($_SERVER);echo('</pre>');

//알림메일 데이터
if (Session::get('tm_seq')) {
    $query = "SELECT * FROM tbl_mail_log WHERE ml_tm_seq='" . Session::get('tm_seq') . "' order by ml_regdate desc limit 1";
    $data_mailling = _MQ($query);
}


// $cur_site_array = explode("/", explode('?', $_SERVER['REQUEST_URI'])[0]); // PHP_SELF 경로 이상하게 잡힙니다 확인필요
// $cur_site = str_replace('.php', '', $cur_site_array[3]);

//취소견적 조회
if (Utils::get('tm_type', Session::get('member_info', array())) == 'C') {
    // $query ="SELECT * from tbl_quotation_master where tq_cancel_yn='N' and tq_poll_yn='N' and tq_mseq='{$_SESSION['tm_seq']}' order by tq_regdate limit 1";
    // $data_poll = _MQ($query);
}

$tmp_consult_args = [];

if (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/portfolio') && Utils::get('seq', $_GET)) {
    $tmp_consult_args['portfolio'] = Utils::get('seq', $_GET);
}

if (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/partner') && Utils::get('seq', $_GET)) {
    $tmp_consult_args['partner'] = Utils::get('seq', $_GET);
}
$consult_link = '/collab/consult/consult_form' . Utils::get_querystring('?', $tmp_consult_args);
?><!DOCTYPE html>
<html lang="ko">

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/include/head.php'; ?>

<body class="<?php echo (explode('?', $_SERVER['REQUEST_URI'])[0] === '/') ? 'home' : '' ?> <?php echo (Utils::get('tm_type', Session::get('member_info', [])) === 'P') ? 'is-partner' : '' ?>">

    <?php if ( $_SERVER['HTTP_HOST'] == 'hidipl.com' ): ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-52V9TTF" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
	<?php endif ?>

    <div id="skip">
        <a href="#main">메인 콘텐츠 바로가기</a>
    </div><!-- #skip -->

    <header id="header">
        <div class="header__inner">
            <h1 id="logo">
                <a href="/">
                    <figure class="jt-lazyload">
                        <span class="jt-lazyload__color-preview"></span>
                        <img width="64" height="64" data-unveil="/@resource/images/layout/logo.svg" src="/@resource/images/layout/blank.gif" alt="">
                        <noscript><img src="/@resource/images/layout/logo.svg" alt=""></noscript>
                    </figure><!-- .jt-lazyload -->      
                </a>
            </h1><!-- #logo -->
            <nav class="menu-container">
                <ul>
                    <?php /*
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/service/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/service"><span class="jt-typo--06">서비스 소개</span></a>
                    </li>
                    */ ?>
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/portfolio/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/portfolio/portfolio_custom_list"><span class="jt-typo--06">설치사례</span></a>
                    </li>
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/partner/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/partner/partner_list"><span class="jt-typo--06">파트너스</span></a>
                    </li>
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/newsletter/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/newsletter/newsletter_list"><span class="jt-typo--06">D 이야기</span></a>
                    </li>
                    <?php /*
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/event/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/event/event_list"><span class="jt-typo--06">이벤트</span></a>
                    </li>
                    */ ?>
                    <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/') ? 'menu-current' : ''); ?>">
                        <a href="/collab/support/faq"><span class="jt-typo--06">고객센터</span></a>
                        <ul>
                            <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/faq') ? 'menu-current' : ''); ?>"><a href="/collab/support/faq"><span lang="en" class="jt-typo-en--09">FAQ</span></a></li>
                            <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/qna') ? 'menu-current' : ''); ?>"><a href="/collab/support/qna"><span class="jt-typo--09">문의하기</span></a></li>
                            <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/notice') ? 'menu-current' : ''); ?>"><a href="/collab/support/notice"><span class="jt-typo--09">공지사항</span></a></li>
                        </ul>
                    </li>
                </ul><!-- #menu -->
            </nav><!-- .menu-container -->

            <?php //if (Utils::get('tm_type', Session::get('member_info', [])) != 'P'): ?>
                <div class="header-btns">
                    <?php /*
                    <a href="/collab/partner_inquiry/" class="jt-btn__round jt-btn--type-02 header-btns__inquiry">
                        <span>파트너 입점문의</span>
                    </a>
                    */ ?>
                    <?php if (Utils::get('tm_type', Session::get('member_info', [])) != 'P'): ?>
                        <a href="<?php echo $consult_link; ?>" class="jt-btn__round header-btns__consult">
                            <span>무료 상담하기</span>
                            <i class="jt-guide--icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18.667 16.9637H17.667V16.4053L18.1424 16.1123L18.667 16.9637ZM18.667 20H19.667V21.5629L18.2479 20.908L18.667 20ZM14.3334 17.9999V16.9999H14.553L14.7524 17.0919L14.3334 17.9999ZM21 10.9999C21 7.68626 18.3137 5 15.0001 5V3C19.4183 3 23 6.58169 23 10.9999H21ZM18.1424 16.1123C19.8592 15.0545 21 13.16 21 10.9999H23C23 13.8827 21.4745 16.4083 19.1916 17.8151L18.1424 16.1123ZM17.667 20V16.9637H19.667V20H17.667ZM14.7524 17.0919L19.0861 19.092L18.2479 20.908L13.9143 18.9078L14.7524 17.0919ZM9.00006 16.9999H14.3334V18.9999H9.00006V16.9999ZM3.00014 10.9999C3.00014 14.3136 5.6864 16.9999 9.00006 16.9999V18.9999C4.58182 18.9999 1.00014 15.4182 1.00014 10.9999H3.00014ZM9.00006 5C5.68639 5 3.00014 7.68626 3.00014 10.9999H1.00014C1.00014 6.58169 4.58182 3 9.00006 3V5ZM15.0001 5H9.00006V3H15.0001V5Z" fill="#111111" />
                                    <circle cx="8" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-01" />
                                    <circle cx="12" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-02" />
                                    <circle cx="16" cy="11" r="1" fill="#111111" class="jt-guide--icon-circle-03" />
                                </svg>
                            </i><!-- .jt-guide--icon -->
                        </a><!-- .header-btns__consult -->
                    <?php endif; ?>

                    <?php if (Session::get('member_info')): ?>
                        <a href="javascript:fn_logout(<?php Utils::the('tm_seq', $tmp_member); ?>)" class="jt-btn__round jt-btn--type-02 header-btns__login">
                            <span>로그아웃</span>
                        </a><!-- .header-btns__login -->
                    <?php else: ?>
                        <a href="/collab/member/login" class="jt-btn__round jt-btn--type-02 header-btns__login">
                            <span>로그인 / 회원가입</span>
                        </a><!-- .header-btns__login -->
                    <?php endif; ?>
                </div>
            <?php //endif; ?>
        </div>
        <div id="small-menu-btn">
            <span class="small-menu-btn__line small-menu-btn__line--01"></span>
            <span class="small-menu-btn__line small-menu-btn__line--02"></span>
            <span class="small-menu-btn__line small-menu-btn__line--03"></span>
        </div><!-- #small-menu-btn -->
        <div class="small-menu-overlay"></div>
        <div id="small-menu-container" class="small-menu-container">
            <?php /*
            <div class="small-menu__member">
                <?php if (Session::get('member_info')):
                    $tmp_member = Session::get('member_info'); ?>
                    <a href="#" class="small-menu__member-btn">
                        <i class="jt-guide--icon">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="9" cy="5" r="3" stroke="#888" stroke-width="2" />
                                <path d="M16 17V15C16 12.7909 14.2091 11 12 11H6C3.79086 11 2 12.7909 2 15V17" stroke="#888" stroke-width="2" />
                            </svg>
                        </i>
                        <span class="jt-typo--07">
                            <?php Utils::the('tm_name', $tmp_member); ?>
                        </span>
                        <i class="jt-guide--icon small-menu__member-arrow">
                            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#888" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a>
                    <div class="small-menu__member-bundle">
                        <ul class="small-menu__member-list">
                            <?php if (Utils::get('tm_type', $tmp_member) == 'P'): ?>
                                <li><a href="/collab/member/partner_mypage" lang="en" class="jt-typo-en--07"><span>MY PAGE</span></a></li>
                                <li><a href="/collab/member/partner_modify" class="jt-typo--07"><span>내 정보 수정</span></a></li>
                            <?php else: ?>
                                <li><a href="/collab/member/customer_mypage" lang="en" class="jt-typo-en--07"><span>MY PAGE</span></a></li>
                                <li><a href="/collab/member/customer_modify" class="jt-typo--07"><span>내 정보 수정</span></a></li>
                            <?php endif; ?>
                            <li><a href="/collab/member/my_qna_list" class="jt-typo--07"><span>일반문의</span></a></li>
                            <li><a href="javascript:fn_logout(<?php Utils::the('tm_seq', $tmp_member); ?>)" class="jt-typo--07"><span>로그아웃</span></a></li>
                        </ul><!-- .small-menu__member-list -->
                    </div><!-- .small-menu__member-bundle -->
                <?php else: ?>
                    <a href="/collab/member/login">
                        <i class="jt-guide--icon">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="9" cy="5" r="3" stroke="#888" stroke-width="2" />
                                <path d="M16 17V15C16 12.7909 14.2091 11 12 11H6C3.79086 11 2 12.7909 2 15V17" stroke="#888" stroke-width="2" />
                            </svg>
                        </i>
                        <span class="jt-typo--07">로그인</span>
                    </a>
                    <a href="/collab/member/join_client" class="jt-typo--07">
                        <span>회원가입</span>
                    </a>
                <?php endif; ?>
            </div><!-- .small-menu-member -->
            */ ?>
            <div class="small-menu-container__inner">

                <nav class="small-menu-nav">
                    <ul>
                        <?php /*
                        <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/service/') ? 'menu-current' : ''); ?>">
                            <a href="/collab/service"><span class="jt-typo--04">서비스 소개</span></a>
                        </li>
                        */ ?>
                        <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/portfolio/') ? 'menu-current' : ''); ?>">
                            <a href="/collab/portfolio/portfolio_custom_list"><span class="jt-typo--04">설치사례</span></a>
                        </li>
                        <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/partner/') ? 'menu-current' : ''); ?>">
                            <a href="/collab/partner/partner_list"><span class="jt-typo--04">파트너스</span></a>
                        </li>
                        <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/newsletter/') ? 'menu-current' : ''); ?>">
                            <a href="/collab/newsletter/newsletter_list"><span class="jt-typo--04">D 이야기</span></a>
                        </li>
                        <?php /*
                        <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/event/') ? 'menu-current' : ''); ?>">
                            <a href="/collab/event/event_list"><span class="jt-typo--04">이벤트</span></a>
                        </li>
                        */ ?>
                        <li class="small-menu--has-child <?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/') ? 'menu-current menu-item--open' : ''); ?>">
                            <a href="/collab/support/faq"><span class="jt-typo--04">고객센터</span></a>
                            <ul <?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support') ? 'style="display:block;"' : ''); ?>>
                                <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/faq') ? 'menu-current' : ''); ?>"><a href="/collab/support/faq"><span lang="en" class="jt-typo-en--06">FAQ</span></a></li>
                                <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/qna') ? 'menu-current' : ''); ?>"><a href="/collab/support/qna"><span class="jt-typo--06">문의하기</span></a></li>
                                <li class="<?php echo (Utils::startWith($_SERVER['REQUEST_URI'], '/collab/support/notice') ? 'menu-current' : ''); ?>"><a href="/collab/support/notice"><span class="jt-typo--06">공지사항</span></a></li>
                            </ul>
                        </li>
                    </ul>
                </nav><!-- .small-menu-nav -->
            </div><!-- .small-menu-container__inner -->
            <?php //if (Utils::get('tm_type', Session::get('member_info', [])) != 'P'): ?>
                <div class="small-menu__btns">
                    <?php if (Utils::get('tm_type', Session::get('member_info', [])) != 'P'): ?>
                        <a href="<?php echo $consult_link; ?>" class="small-menu__btns-consult"><span class="jt-typo--05">무료 상담하기</span></a>
                    <?php endif; ?>
                    
                    <?php if (Session::get('member_info')): ?>
                        <a href="javascript:fn_logout(<?php Utils::the('tm_seq', $tmp_member); ?>)" class="small-menu__btns-inquiry"><span class="jt-typo--05">로그아웃</span></a>
                    <?php else: ?>
                        <a href="/collab/member/login" class="small-menu__btns-inquiry"><span class="jt-typo--05">로그인 / 회원가입</span></a>
                    <?php endif; ?>
                </div>
            <?php //endif; ?>
        </div><!-- #small-menu-container -->
    </header><!-- // #header -->

    <main id="main" class="main-container">
