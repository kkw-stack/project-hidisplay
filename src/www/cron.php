<?php
if (Utils::is_jt()) {
    require_once __DIR__ . '/../cron-privacy.php';
} else {
    http_response_code(404);

    // 커스텀 404페이지가 필요하다면 여기 추가해주세요!!
    if (file_exists(__DIR__ . '/404.php')) {
        include __DIR__ . '/404.php';
    }
}