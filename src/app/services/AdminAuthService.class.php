<?
class AdminAuthService
{
    private $config;
    private $adminLoggerService;
    private $adminAuthRepository;
    private $adminAuthIPRepository;
    private $adminAuthOTPRepository;
    private $otpService;
    private $encryptService;
    private $adminMenu;

    public function __construct(
        Config $config,
        AdminLoggerService $adminLoggerService,
        AdminAuthRepository $adminAuthRepository,
        AdminAuthIPRepository $adminAuthIPRepository,
        AdminAuthOTPRepository $adminAuthOTPRepository,
        OtpService $otpService,
        EncryptService $encryptService
    )
    {
        $this->config = $config->get('admin_menu');
        $this->adminLoggerService = $adminLoggerService;
        $this->adminAuthRepository = $adminAuthRepository;
        $this->adminAuthIPRepository = $adminAuthIPRepository;
        $this->adminAuthOTPRepository = $adminAuthOTPRepository;
        $this->otpService = $otpService;
        $this->encryptService = $encryptService;
    }

    public function create_admin_session($data)
    {
        if (!empty($data)) {
            Session::set(
                'admin_user_info',
                array(
                    'id'        => $data['mm_seq'],
                    'login'     => $data['mm_id'],
                    'name'      => $data['mm_name'],
                    'email'     => $data['mm_email'],
                    'phone'     => $data['mm_phone'],
                    'auth'      => $data['mm_auth_num'],
                    'is_master' => $data['mm_master_yn'] == 'Y',
                )
            );
        }
    }

    public function remove_admin_session()
    {
        Session::remove('admin_user_info');

        $this->adminLoggerService->add('관리자 로그아웃');
    }

    public function login($params)
    {
        if (empty($params['id']) || empty($params['password'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = $this->adminAuthRepository->get_by_id($params['id']);

        if (empty($data)) {
            $this->adminLoggerService->add("없는 계정 || ID : {$params['id']}", 0);
            throw new Exception('일치하는 정보가 없습니다.');
        }

        if ($data['mm_lock'] != 'Y') {
            $this->adminLoggerService->add("잠금된 계정 로그인 || ID : {$params['id']}", $data['mm_seq']);
            throw new Exception('잠금된 계정입니다. 관리자에게 문의해주세요.');
        }

        if ($data['status'] != 'Y') {
            $this->adminLoggerService->add("삭제된 계정 로그인 || ID : {$params['id']}", $data['mm_seq']);
            throw new Exception('삭제된 계정입니다. 관리자에게 문의해주세요.');
        }

        if (!empty(Session::get('last_login_failed'))) {
            $seconds = abs(time() - Session::get('last_login_failed'));

            if ($seconds < 30) {
                throw new Exception(abs(30 - $seconds) . '초 이후 로그인 가능합니다.');
            }
        }

        if ($data['mm_pwd'] != $this->encryptService->hash($params['password'])) {
            if ($data['mm_wrong_cnt'] >= 9 && $data['mm_master_yn'] != 'Y') {
                $this->adminLoggerService->add("계정 잠김 || ID : {$data['mm_id']}", $data['mm_seq']);
                $this->adminAuthRepository->update(
                    array(
                        'mm_lock' => 'N',
                    ), $data['mm_seq']
                );
            } else {
                if ($data['mm_wrong_cnt'] >= 4) {
                    Session::set('last_login_failed', time());
                }

                $this->adminLoggerService->add("계정 비밀번호 틀림 || ID : {$params['id']}");
            }

            $this->adminAuthRepository->update(
                array(
                    'mm_wrong_cnt' => $this->adminAuthRepository->getDB()->inc(1),
                ), $data['mm_seq']
            );


            throw new Exception('일치하는 정보가 없습니다.');
        }

        // 실패 횟수 초기화
        $this->adminAuthRepository->update(
            array(
                'mm_wrong_cnt' => 0,
            ), $data['mm_seq']
        );

        $result = $this->get_data($data['mm_seq']);

        //if (Utils::is_jt()) { // JT 바로 로그인 처리
            $this->create_admin_session($result);
            $this->adminLoggerService->add('관리자 로그인');
        //}

        return $result;
    }

    public function login_with_otp($params)
    {
        if (empty($params['seq']) || empty($params['phone']))
            throw new Exception('잘못된 접근입니다.');

        $data = $this->get_data($params['seq']);

        if (empty($data))
            throw new Exception('일치하는 정보가 없습니다.');

        if ($data['mm_lock'] != 'Y')
            throw new Exception('잠금된 계정입니다. 관리자에게 문의해주세요.');
        if ($data['status'] != 'Y')
            throw new Exception('삭제된 계정입니다. 관리자에게 문의해주세요.');

        if ($data['mm_wrong_cnt'] >= 9 && $data['mm_master_yn'] != 'Y') {
            $this->adminAuthRepository->update(
                array(
                    'mm_lock' => 'N',
                ), $data['mm_seq']
            );
        } else {
            $this->adminAuthRepository->update(
                array(
                    'mm_wrong_cnt' => $this->adminAuthRepository->getDB()->inc(1),
                ), $data['mm_seq']
            );
        }

        if (!in_array($params['phone'], $data['otp_phone'])) {
            $this->adminLoggerService->add("핸드폰 인증 실패 || ID : {$data['mm_id']}", $data['mm_id']);
            throw new Exception('잘못된 접근입니다. 유효한 휴대폰 번호가 아닙니다.');
        }

        $this->otpService->verify($params);

        // 실패 횟수 초기화
        $this->adminAuthRepository->update(
            array(
                'mm_wrong_cnt' => 0,
            ), $data['mm_seq']
        );

        $this->create_admin_session($data);

        $this->adminLoggerService->add('관리자 로그인');

        return $data;
    }

    public function delete_user($params)
    {
        if (empty($params['seq'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        $result = $this->adminAuthRepository->delete($params['seq']);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("관리자 삭제 : {$result}");

        return $result;
    }

    public function lock_user($params)
    {
        if (empty($params['type']) || empty($params['seq'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = array(
            'mm_lock'      => $params['type'],
            'mm_wrong_cnt' => 0,
        );

        $result = $this->adminAuthRepository->update($data, $params['seq']);


        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $type = ($params['type'] == 'Y' ? '잠금 해제' : '잠금 처리');

        $this->adminLoggerService->add("{$type} : {$result}");

        return $result;
    }

    public function save($params)
    {
        $this->validate($params);

        try {
            DataBase::startTransaction();

            $is_master = Utils::get_current_admin('is_master');

            $manager_data = array();

            if ($is_master) {
                if (!empty($params['mm_id'])) {
                    $manager_data['mm_id'] = $params['mm_id'];
                }

                if (!empty($params['mm_name'])) {
                    $manager_data['mm_name'] = $params['mm_name'];
                }

                if (!empty($params['mm_email'])) {
                    $manager_data['mm_email'] = $params['mm_email'];
                }

                if (!empty($params['mm_phone'])) {
                    $manager_data['mm_phone'] = $params['mm_phone'];
                }

                if (empty($params['seq'])) {
                    $manager_data['mm_regdate'] = DataBase::now();
                }

                if (!empty($params['mm_auth_num']) && is_array($params['mm_auth_num'])) {
                    $manager_data['mm_auth_num'] = 0;

                    foreach ($params['mm_auth_num'] as $value) {
                        $manager_data['mm_auth_num'] += $value;
                    }
                }

            }

            if (!empty($params['mm_pwd'])) {
                $manager_data['mm_pwd'] = $this->encryptService->hash($params['mm_pwd']);
                $manager_data['mm_pwd_last_updatedate'] = DataBase::now();
            }

            $user_id = (!empty($params['seq']) ? $this->adminAuthRepository->update($manager_data, $params['seq']) : $this->adminAuthRepository->insert($manager_data));

            if ($is_master) {
                $this->adminAuthIPRepository->delete_by_user($user_id); // 기존 입력된 IP 데이터 삭제
                if (!empty($params['mm_ip'])) {
                    foreach (explode(PHP_EOL, $params['mm_ip']) as $value) {
                        if (empty($value))
                            continue;

                        $this->adminAuthIPRepository->insert(
                            array(
                                'mmi_mm_seq'     => $user_id,
                                'mmi_mm_ip'      => trim($value),
                                'mmi_mm_regdate' => DataBase::now(),
                            )
                        );
                    }
                }

                $this->adminAuthOTPRepository->delete_by_user($user_id); // 기존 입력된 OTP 데이터 삭제
                if (!empty($params['mm_otp'])) {
                    foreach (explode(PHP_EOL, $params['mm_otp']) as $value) {
                        if (empty($value))
                            continue;

                        $this->adminAuthOTPRepository->insert(
                            array(
                                'mmo_mmseq'  => $user_id,
                                'mmo_phone'  => $this->encryptService->encode(trim($value)),
                                'mmo_rgdate' => DataBase::now(),
                            )
                        );
                    }
                }
            }

            DataBase::commit();

            if (!empty($params['seq'])) {
                $this->adminLoggerService->add("관리자 등록 : {$user_id}");
            } else {
                $this->adminLoggerService->add("관리자 수정 : {$user_id}");
            }

            return $user_id;
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }

    }

    public function validate($params)
    {
        $is_master = Utils::get_current_admin('is_master');

        if ($is_master) {
            if (empty($params['seq'])) {
                if (empty($params['mm_id'])) {
                    throw new Exception('아이디를 입력해주세요.');
                }

                if (empty($params['mm_pwd'])) {
                    throw new Exception('비밀번호를 입력해주세요.');
                }
            }

            if (!empty($params['mm_id'])) {
                $data = $this->adminAuthRepository->get_by_id($params['mm_id']);
                if (!empty($data) && Utils::get('seq', $params, 0) != $data['mm_seq']) {
                    throw new Exception('가입되어있는 아이디입니다.');
                }
            }
        } else {
            if (empty($params['seq']) || (Utils::get_current_admin('id') != $params['seq'])) {
                throw new Exception('잘못된 접근입니다.');
            }
        }

        if (!$is_master && empty($params['mm_pwd'])) {
            throw new Exception('비밀번호를 입력해주세요.');
        }

        if ($params['mm_pwd'] != $params['mm_pwd_confirm']) {
            throw new Exception('비밀번호가 서로 다릅니다.');
        }
    }

    public function has_permission($user_auth, $menu)
    {
        return $user_auth & Utils::get('auth', $menu, 0);
    }

    public function get_config()
    {
        return $this->config;
    }

    public function search($params, $paging)
    {
        $result = $this->adminAuthRepository->search($params, $paging);

        return $result;
    }

    public function get_admin_menu()
    {
        $user = Utils::get_current_admin();
        $menus = array_filter($this->config, function ($menu) use ($user) {
            return $user['is_master'] || $user['auth']& $menu['auth'];
        });

        return $menus;
    }

    public function get_data($id)
    {
        $result = $this->adminAuthRepository->get($id);

        if (!empty($result)) {
            $result['allowed_ip'] = $this->get_data_ip($id);
            $result['otp_phone'] = $this->get_data_otp($id);
        }

        return $result;
    }

    public function get_data_ip($id)
    {
        $data = $this->adminAuthIPRepository->get_by_user($id);
        $result = array();

        foreach ($data as $row) {
            $result = array_merge($result, explode(PHP_EOL, $row['mmi_mm_ip']));
        }

        $result = array_unique(array_map('trim', $result));

        return (array) array_values(array_filter($result, function ($item) {
            return !empty($item);
        }));
    }

    public function get_data_otp($id)
    {
        $data = $this->adminAuthOTPRepository->get_by_user($id);
        $result = array();

        foreach ($data as $row) {
            $result[] = $this->encryptService->decode($row['mmo_phone']);
        }
        $result = array_unique(array_map('trim', $result));

        return (array) array_values(array_filter($result, function ($item) {
            return !empty($item);
        }));
    }
}
