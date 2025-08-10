<?php

    if (empty($site_title)) {
        $site_title = '하이디플 | 디스플레이 간편 견적비교! LED전광판, 사이니지, 키오스크';
    }

    if (empty($og_title)) {
        $og_title = '하이디플 | 상업용 디스플레이 간편 비교!';
    }

    if(empty($site_description)) {
        $site_description = '상업용 디스플레이 견적 비교 플랫폼. 디스플레이 고민은 이제 그만, LED 전광판, 사이니지, 키오스크, 빔프로젝터, 미디어아트를 간편하게 비교하고 최적의 전문업체를 만나보세요.';
    }

    if (empty($og_description)) {
        $og_description = '디스플레이 고민은 이제 그만, 간편하게 비교하세요! LED전광판부터 사이니지, 투명 디스플레이까지!';
    }

    if (empty($og_image)) {
        $og_image = $site_https_link.'/@resource/share.png?v1.0';
    }

    $canonical = sprintf('https://%s/%s', trim($_SERVER['SERVER_NAME'], '/'), trim($_SERVER['REQUEST_URI'], '/'));

    $version = '1.4.03';

    $noindex_pages = [
        '/collab/event/event_list',
        '/collab/event/event_view',
        '/collab/event/mustad_event',
        '/collab/event/newsletter_event',
        '/collab/event/newsletter_event2',
        '/collab/event/open_event',
        '/collab/service/',
    ];
?>
<head>
    <?php if ($_SERVER['SERVER_NAME'] != 'hidipl.com' && !in_array($_SERVER['REQUEST_URI'], $noindex_pages)): ?>
        <meta name="robots" content="noindex,follow" />
    <?php else: ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>

    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta charset="utf-8" />
    <meta name="format-detection" content="telephone=no" />
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <meta name="description" content="<?php echo $site_description; ?>"/>
    <meta name="keywords" content="디스플레이 견적 비교, LED 전광판, 디지털 사이니지, 비디오월, 키오스크, 빔프로젝터, 투명 디스플레이, 투명OLED, 투명LED, 미디어아트, 미디어파사드, 디스플레이 설치, 디스플레이 전문 업체, 상업용 디스플레이, 디스플레이 플랫폼, 하이디플">
    <meta property="og:site_name" content="하이디플 | 디스플레이 간편 견적비교! LED전광판, 사이니지, 키오스크" />
    <meta property="og:title" content="<?php echo $og_title; ?>" />
    <meta property="og:url" content="<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:description" content="<?php echo $og_description; ?>" />
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <meta property="og:image:width" content="800" />
    <meta property="og:image:height" content="400" />

    <!-- content에 자신의 OAuth2.0 클라이언트ID를 넣습니다. -->
    <meta name="google-signin-scope" content="profile email">
    <meta name="google-signin-client_id" content="1082768211065-vbirego610sbk14k5b0a04tnnchmdkcu.apps.googleusercontent.com">
    <meta name="google-site-verification" content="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" />

    <!-- 네이버 서치어드바이저 -->
    <meta name="naver-site-verification" content="4bf992c424daab574a90a1e5217c0a7454c951d4" />

    <!-- TITLE -->
    <title><?php echo $site_title; ?></title>

    <link rel="canonical" href="<?php echo $canonical; ?>" />

    <!-- Preload -->
    <link rel="preload" href="/@resource/fonts/Pretendard/woff2-subset/Pretendard-Regular.subset.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/@resource/fonts/Pretendard/woff2-subset/Pretendard-Medium.subset.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/@resource/fonts/Pretendard/woff2-subset/Pretendard-Bold.subset.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/@resource/fonts/Montserrat/montserrat-v14-latin-500.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/@resource/fonts/Montserrat/montserrat-v14-latin-700.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Favicon -->
    <link rel="icon" href="/@resource/favicon-32x32.png?v1.0" sizes="32x32" />
    <link rel="icon" href="/@resource/favicon-192x192.png?v1.0" sizes="192x192" />
    <link rel="apple-touch-icon" href="/@resource/favicon-180x180.png?v1.0" />
    <meta name="msapplication-TileImage" content="/@resource/favicon-270x270.png" />

    <!-- CSS -->
    <link type="text/css" rel="stylesheet" href="/@resource/css/vendors/datepicker/jquery-ui.min.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/vendors/select/selectric.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/vendors/slider/swiper/swiper-bundle.min.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/vendors/popup/magnific-popup.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/vendors/popup/magnific-popup-motion.css" />

    <link type="text/css" rel="stylesheet" href="/@resource/css/font.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/var.css" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/reset.css" />

    <?php if (
        (
            strpos($_SERVER['REQUEST_URI'], '/collab/member') !== false
            && strpos($_SERVER['REQUEST_URI'], '/collab/member/privacy') === false
            && strpos($_SERVER['REQUEST_URI'], '/collab/member/mail_policy') === false
            && strpos($_SERVER['REQUEST_URI'], '/collab/member/policy') === false
        ) || strpos($_SERVER['REQUEST_URI'], '/collab/parts') !== false
    ) : ?>
    <!-- OLD CSS -->
    <link type="text/css" rel="stylesheet" href="/@resource/css/old.css?v=<?php echo $version; ?>" />
    <?php endif; ?>

    <link type="text/css" rel="stylesheet" href="/@resource/css/jt-strap.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/layout.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/rwd-strap.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/rwd-layout.css?v=<?php echo $version; ?>" />

    <?php if( explode('?', $_SERVER['REQUEST_URI'])[0] === '/' ): ?>
    <link type="text/css" rel="stylesheet" href="/@resource/css/main.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/rwd-main.css?v=<?php echo $version; ?>" />
    <?php else : ?>
    <link type="text/css" rel="stylesheet" href="/@resource/css/event.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/sub.css?v=<?php echo $version; ?>" />
    <link type="text/css" rel="stylesheet" href="/@resource/css/rwd-sub.css?v=<?php echo $version; ?>" />
    <?php endif; ?>

    <!-- JS -->
    <script src="/@resource/js/vendors/browser/browser-selector.js?ver=1.0.1"></script>

    <?php if ( $_SERVER['HTTP_HOST'] == 'hidipl.com' ) { ?>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-F93TPPPMSZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-F93TPPPMSZ');
    </script>

    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-52V9TTF');
    </script>
    <!-- End Google Tag Manager -->
    <?php } ?>

    <?php if (isset($faq_schema) && !empty($faq_schema)): ?>
        <!-- FAQ Schema -->
        <?php echo '<script type="application/ld+json">' . json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>'; ?>
    <?php endif; ?>
</head>
