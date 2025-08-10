<?php
Container::instance()->resolve(AdminAuthService::class)->remove_admin_session();
Utils::page_move('/cdxmanage/login', '로그아웃되었습니다.');
