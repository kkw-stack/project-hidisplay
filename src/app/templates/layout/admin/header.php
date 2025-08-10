<!doctype html>
<html class="fixed">

<head>
    <!-- Basic -->
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="/@resource/favi.png" />
    <title>하이디플 | CMS</title>
    <meta name="keywords" content="" />
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- 파비콘 -->
    <!--
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon" />
    <link rel="icon" href="assets/images/icon.png" type="image/x-icon" />
    -->

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <?php // Include Header Style ?>
    <?php include_once Template::get('layout/admin/styles.php'); ?>

    <?php // 20230620 :: 문의, 견적, 회원 리스트에서 복사방지 기능추가 ?>
    <?php if (
        $_SERVER['REQUEST_URI'] === '/cdxmanage/member/' ||
        $_SERVER['REQUEST_URI'] === '/cdxmanage/quotation/' ||
        $_SERVER['REQUEST_URI'] === '/cdxmanage/qna/'
    ) : ?>
    <script>
        document.oncontextmenu = function() { return false; }
        document.onselectstart = function() { return false; }
        document.ondragstart = function() { return false; }
    </script>
    <?php endif; ?>
</head>

<body>
    <section class="body">
        <!-- start: header -->
        <header class="header">
            <div class="logo-container">
                <a href="/cdxmanage/main" class="logo" style="text-decoration: none;margin-top:8px;">
                    <img src="/@resource/images/common/logo_hidipl.svg" alt="ParaSol">
                </a>
                <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
                    <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                </div>
            </div>

            <!-- start: search & user box -->
            <div class="header-right" style="margin-top: 12px;">
                <?php /*
                 <ul class="notifications" style="margin: 5px 0.5vw 0 0; " id="move">
                 <li>
                 <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
                 <i class="fa fa-bell"></i>
                 <span class="badge"><?=$data_header['cnt']?></span>
                 </a>
                 </li>
                 </ul>
                 */?>
                <div id="userbox" class="userbox" style="margin: 0.5vw 17px 0 0;">
                    <a href="#" data-toggle="dropdown">
                        <!-- <figure class="profile-picture">
                            <img src="assets/images/!logged-user.jpg" alt="Joseph Doe" class="img-circle" data-lock-picture="assets/images/!logged-user.jpg" />
                        </figure> -->
                        <div class="profile-info" data-lock-name="John Doe" data-lock-email="www@hanbom.com">
                            <span class="name"><u style="color:#000">
                                    <?php echo Utils::get_current_admin('name'); ?>님
                                </u> 환영합니다.</span>
                            <span class="role">
                                <?php echo Utils::get_current_admin('login'); ?>
                            </span>
                        </div>

                        <i class="fa custom-caret"></i>
                    </a>

                    <div class="dropdown-menu">
                        <ul class="list-unstyled">
                            <li class="divider"></li>
                            <?php if (Utils::get_current_admin('is_master')): ?>
                                <li>
                                    <a role="menuitem" tabindex="-1" href="/cdxmanage/manager/auth">관리자 계정 관리</a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a role="menuitem" tabindex="-1" href="/cdxmanage/manager">내 정보수정</a>
                            </li>
                            <li>
                                <a role="menuitem" tabindex="-1" href="/cdxmanage/login/proc/logout">로그아웃</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- end: search & user box -->
        </header>

        <!-- end: header -->

        <div class="inner-wrapper">
            <!-- start: sidebar -->
            <aside id="sidebar-left" class="sidebar-left">
                <div class="sidebar-header">
                    <div class="sidebar-title" style="color:#abb4be;">MENU</div>
                    <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
                        <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                    </div>
                </div>

                <div class="nano ">
                    <div class="nano-content">
                        <nav id="menu" class="nav-main" role="navigation">
                            <ul class="nav nav-main">
                                <li style="background:#000;color:#fff;">
                                    <p style="padding-left:10px;font-size:12px;">컨텐츠 </p>
                                </li>
                                <li class="nav-active">
                                    <a href="/cdxmanage/main"> 📊️ <span>대시보드</span></a>
                                </li>
                                <hr class="hr" style="height: 2px; margin: 0; background: gray;" />

                                <?php foreach (Container::instance()->resolve(AdminAuthService::class)->get_admin_menu() as $key => $menu): ?>
                                    <?php if ($key == 'portfolio'): ?>
                                        <li class="nav-active">
                                            <a href="/cdxmanage/category">🏷️ <span>카테고리 관리</span></a>
                                        </li>
                                    <?php endif; ?>

                                    <li class="nav-active">
                                        <a href="<?php echo $menu['path']; ?>">
                                            <?php echo $menu['icon']; ?>
                                            <span>
                                                <?php echo $menu['name']; ?>
                                            </span>
                                        </a>
                                    </li>

                                    <?php if ($key == 'news'): ?>
                                        <li class="nav-active">
                                            <a href="/cdxmanage/news/recommend">🌟 <span>추천 뉴스기사 관리</span></a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if ($key == 'portfolio'): ?>
                                        <li class="nav-active">
                                            <a href="/cdxmanage/portfolio/recommend">✨ <span>추천 설치사례 관리</span></a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array($key, ['banner', 'notice', 'member', 'agreement'])): ?>
                                        <hr class="hr" style="height: 2px; margin: 0; background: gray;" />
                                <?php endif; ?>
                                <?php endforeach; ?>
                                <?php /*
                                <li>
                                    <a href="/cdxmanage/poll_response?page=1">🚫<span> 설문 응답 관리</span></a>
                                </li>
                                */ ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </aside>
            <!-- end: sidebar -->

            <section role="main" class="content-body">
