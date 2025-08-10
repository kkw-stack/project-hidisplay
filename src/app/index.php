<?php
// 페이지 방문 시 항상 로드됨
require_once __DIR__ . '/autoloader.php';

date_default_timezone_set('Asia/Seoul');

// 세션 시작 destroy.php 에서 잠금 처리
if (isset($_SERVER['SERVER_NAME']) && !session_id()) session_start();

// Bind Singleton Dependency
Container::instance()->singleton(DataBase::class, new DataBase(Container::instance()->resolve(Config::class)));
