<?php
if (file_exists(__DIR__ . '/../app/index.php')) {
    require_once __DIR__ . '/../app/index.php';
} else {
    throw new Exception('Wrong Approach');
}


// $is_test = true; // 처리 sql 출력 및 데이터 복원
$container = Container::instance();
$db = $container->resolve(DataBase::class);
$encrypt = $container->resolve(EncryptService::class);
$sender = $container->resolve(SendService::class);


//$test = Container::instance()->resolve(PartnerService::class)->encryptService->encode('ksg1210@ds-oa.co.kr');
$testgg = $encrypt->encode('hjw@sysmate.co.kr');
//$testgg = $encrypt->decode('ImvU5F8p3NXP7u1l589TqaKg7TUjCfnDzoEOLhfX8KI=');
echo $testgg;