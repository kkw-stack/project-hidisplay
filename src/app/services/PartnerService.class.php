<?php

class PartnerService
{
    private $partnerRepository;
    private $partnermemberRepository;
    private $partnerMailCountRepository;
    private $partnerDownloadCountRepository;
    private $memberRepository;
    private $portfolioRepository;
    private $storageRepository;
    private $adminLoggerService;
    private $sendService;
    private $encryptService;
    private $addotpRepository;

    public function __construct(
        PartnerRepository               $partnerRepository,
        PartnerMemberRepository         $partnermemberRepository,
        PartnerMailCountRepository      $partnerMailCountRepository,
        PartnerDownloadCountRepository  $partnerDownloadCountRepository,
        MemberRepository                $memberRepository,
        PortfolioRepository             $portfolioRepository,
        StorageRepository               $storageRepository,
        AdminLoggerService              $adminLoggerService,
        SendService                     $sendService,
        EncryptService                  $encryptService,
        AddOtpRepository                $addotpRepository
    )
    {
        $this->partnerRepository = $partnerRepository;
        $this->partnermemberRepository = $partnermemberRepository;
        $this->partnerMailCountRepository = $partnerMailCountRepository;
        $this->partnerDownloadCountRepository = $partnerDownloadCountRepository;
        $this->memberRepository = $memberRepository;
        $this->portfolioRepository = $portfolioRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
        $this->sendService = $sendService;
        $this->encryptService = $encryptService;
        $this->addotpRepository = $addotpRepository;
    }

    public function create($params)
    {
        $email = Validator::email(Utils::get('tm_email', $params));
        $enc_email = $this->encryptService->encode($email);

        $exists = $this->memberRepository->get_by_email($enc_email);

        if (!empty($exists)) {
            throw new Exception("가입되어있는 이메일이 있습니다.");
        }

        DataBase::startTransaction();
        try {
            $partner_id = $this->partnerRepository->insert(
                [
                    'tp_position'      => Utils::get('tm_position', $params),
                    'tp_manage_name'   => Utils::get('tm_name', $params),
                    'tp_manage_phone'  => $this->encryptService->encode(Utils::get('tm_phone', $params)),
                    'tp_manage_email'  => $this->encryptService->encode(Utils::get('tm_email', $params)),
                    'tp_name'          => Utils::get('tp_name', $params),
                    'tp_ceo'           => Utils::get('tp_ceo', $params),
                    'tp_companyNumber' => $this->encryptService->encode(Utils::get('tp_companyNumber', $params)),
                    'tp_tel'           => $this->encryptService->encode(Utils::get('tp_tel', $params)),
                    'tp_project_cnt'   => Utils::get('tp_project_cnt', $params),
                    'tp_sales'         => Utils::get('tp_sales', $params),
                    'regdate'          => $this->partnerRepository->call('now'),
                ]
            );

            $this->memberRepository->insert(
                [
                    'tm_type'       => 'P',
                    'tm_site'       => 1,
                    'tm_email'      => $this->encryptService->encode(Utils::get('tm_email', $params)),
                    'tm_phone'      => $this->encryptService->encode(Utils::get('tm_phone', $params)),
                    'tm_name'       => Utils::get('tm_name', $params),
                    'tm_position'   => Utils::get('tm_position', $params),
                    'tm_refPartner' => $partner_id,
                    'tm_agree1'     => 'Y',
                    'regdate'       => $this->memberRepository->call('now'),
                ]
            );

            $this->adminLoggerService->add("파트너 등록 || 등록 파트너 : {$partner_id}");

            $this->send_mail($partner_id);
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
        DataBase::commit();

        return $partner_id;
    }

    public function send_mail($id)
    {
        $data = $this->get_data($id);

        $content = $this->sendService->get_template_create_partner($data['tm_email'], $this->encryptService->encode($data['tp_seq']));
        $result = $this->sendService->send_admin_mail($data['tm_email'], 5, '하이디플 계정 설정하기', $content);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("파트너 메일전송 || 전송파트너 : {$data['tp_seq']}");

        return $data['tp_seq'];
    }

    public function get_data($id)
    {
        $data = $this->partnerRepository->get($id);

        $data['tm_email'] = $this->encryptService->decode($data['tm_email']);
        $data['tm_phone'] = $this->encryptService->decode($data['tm_phone']);
        $data['tp_tel'] = $this->encryptService->decode($data['tp_tel']);
        $data['tp_manage_phone'] = $this->encryptService->decode($data['tp_manage_phone']);
        $data['tp_security_number'] = $this->encryptService->decode($data['tp_security_number']);
        $data['tp_manage_email'] = $this->encryptService->decode($data['tp_manage_email']);
        $data['tp_companyNumber'] = $this->encryptService->decode($data['tp_companyNumber']);

        return $data;
    }

    public function update($params, $files)
    {   
        if (empty(Utils::get('seq', $params)) || empty(Utils::get('tm_seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        // 비밀번호 초기화
        if (!empty(Utils::get('tm_password', $params))) {
            Validator::password($params['tm_password']);

            if (Utils::get('tm_password', $params) != Utils::get('tm_password_confirm', $params)) {
                throw new Exception('비밀번호가 일치하지 않습니다.');
            }
        }

        /*
        if (count(Utils::get('tp_authentication', $params)) == 0) {
            throw new Exception('OTP 담당자 인증수단의 휴대폰 또는 이메일 최소 1개 이상 선택해 주세요.');
        } elseif (count(Utils::get('tp_authentication', $params)) == 1) {
            $auth_authentication = Utils::get('tp_authentication', $params)[0];
        } else {
            $auth_authentication = 'A';
        }
        */

        // TODO :: 구성원 추가
        if (Utils::get('member', $params)) {
            foreach ($params['member'] as $row) {
                $id = Utils::get('seq', $row);

                /*
                if (count(Utils::get('to_authentication', $row)) == 0) {
                    throw new Exception('OTP 구성원 인증수단의 휴대폰 또는 이메일 최소 1개 이상 선택해 주세요.');
                } elseif (count(Utils::get('to_authentication', $row)) == 1) {
                    $member_authentication = Utils::get('to_authentication', $row)[0];
                } else {
                    $member_authentication = 'A';
                }
                */

                $data = [
                    'to_author'         => Utils::get_current_admin('id'),
                    'to_pseq'           => Utils::get('seq', $params),
                    'to_name'           => Utils::get('name', $row),
                    'to_phone'          => $this->encryptService->encode(Utils::get_phone(Utils::get('phone', $row))),
                    'to_email'          => $this->encryptService->encode(Utils::get('email', $row)),
                    'to_regdate'        => Utils::get_date('regdate', $params, 'Y-m-d'),
                    'to_authentication' => 'A',
                ];

                DataBase::startTransaction();
                try {
                    if (!empty($id)) {
                        $result = $this->addotpRepository->update($data, $id);
                    } else {
                        $overlapping = $this->addotpRepository->get_phone_duplication(Utils::get('seq', $params), $this->encryptService->encode(Utils::get('phone', $row)));

                        if (!empty($overlapping)) {
                            throw new Exception('이미 등록되어있는 전화번호 입니다.');
                        }

                        $data['to_created'] = $this->addotpRepository->call('now');
                        $result = $this->addotpRepository->insert($data);
                    }

                    if (!$result) {
                        throw new Exception('처리 중 오류가 발생했습니다.');
                    }

                    $this->addotpRepository->otp_type_update(Utils::get('tm_seq', $params), Utils::get('seq', $params));
                } catch (Exception $e) {
                    DataBase::rollback();

                    throw $e;
                }

                DataBase::commit();
            }
        }

        $partner_data = [
            'tp_show'               => in_array(Utils::get('tp_show', $params), ['Y', 'N']) ? $params['tp_show'] : 'N',
            'tp_manage_name'        => Utils::get('tm_name', $params),
            'tp_manage_phone'       => $this->encryptService->encode(Utils::get('tm_phone', $params)),
            'tp_security_number'    => $this->encryptService->encode(Utils::get('tp_security_number', $params)),
            'tp_position'           => Utils::get('tm_position', $params),
            'tp_name'               => Utils::get('tp_name', $params),
            'tp_ceo'                => Utils::get('tp_ceo', $params),
            'tp_companyNumber'      => $this->encryptService->encode(Utils::get('tp_companyNumber', $params)),
            'tp_tel'                => $this->encryptService->encode(Utils::get('tp_tel', $params)),
            'tp_project_cnt'        => Utils::get('tp_project_cnt', $params),
            'tp_sales'              => Utils::get('tp_sales', $params),
            'tp_content'            => Utils::get('tp_content', $params),
            'tp_foundation'         => Utils::get('tp_foundation', $params, $this->partnerRepository->call('now')),
            'tp_authentication'     => 'A',
        ];

        // 담당자 정보로 업데이트
        $member_data = [
            'tm_name'     => Utils::get('tm_name', $params),
            'tm_phone'    => $this->encryptService->encode(Utils::get('tm_phone', $params)),
            'tm_position' => Utils::get('tm_position', $params),
        ];

        // 비밀번호 초기화
        if (!empty(Utils::get('tm_password', $params))) {
            $member_data['tm_password'] = $this->encryptService->hash($params['tm_password']);
            $member_data['pass_last_date'] = $this->memberRepository->call('now');
        }

        // 파일 처리
        $files_array = ['tp_thumbnail', 'tp_logo', 'tp_introduction'];

        // 유효성 검사
        foreach ($files_array as $key) {
            if (Utils::get($key, $files)) {
                $this->storageRepository->validate($files[$key]);
            }
        }

        // 회사 소개서 삭제
        if (!empty(Utils::get('introduction', $params))) {
            $partner_data['tp_introduction'] = null;
            $this->storageRepository->remove($params['tp_introduction']);
        }

        // 파일 업로드
        foreach ($files_array as $key) {
            if (Utils::get($key, $files)) {
                if ($key == 'tp_introduction') {
                    $uploaded = [
                        'path' => $this->storageRepository->upload('partner', $files[$key]),
                        'name' => $files[$key]['name'],
                    ];
                } else {
                    $uploaded = $this->storageRepository->upload('partner', $files[$key]);
                }

                if ($uploaded !== false) {
                    if ($key == 'tp_thumbnail') {
                        $this->storageRepository->crop($uploaded, 'partner_thumbnail');
                    }
                    if ($key == 'tp_logo') {
                        $this->storageRepository->crop($uploaded, 'partner_logo');
                    }
                    if ($key == 'tp_introduction') {
                        $this->storageRepository->crop($uploaded[0]['path'], 'partner_introduction');

                        $uploaded = serialize($uploaded);
                    }

                    $partner_data[$key] = $uploaded;
                }
            }
        }
        
        // 파트너 및 회원 데이터 업데이트
        DataBase::startTransaction();
        try {
            $this->partnerRepository->update($partner_data, $params['seq']);
            $this->memberRepository->update($member_data, $params['tm_seq']);
        } catch (Exception $e) {
            // 업로드한 파일 삭제
            foreach ($files_array as $key) {
                if (Utils::get($key, $partner_data)) {
                    $this->storageRepository->remove($partner_data[$key]);
                }
            }

            DataBase::rollback();
            throw $e;
        }
        DataBase::commit();

        // 기존 업로드된 파일 삭제
        foreach ($files_array as $key) {
            if (Utils::get($key, $files) && Utils::get($key, $params)) {
                $this->storageRepository->remove($params[$key]);
            }
        }

        $this->adminLoggerService->add("파트너 수정 || 수정 파트너 : {$params['seq']}");

        return true;
    }

    public function remove($id)
    {
        try {
            DataBase::startTransaction();

            if (!$this->partnerRepository->delete($id)) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            }

            if (!$this->memberRepository->delete_by_partner($id)) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }

            if (!$this->portfolioRepository->delete_by_partner($id)) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }

            $this->adminLoggerService->add("파트너 삭제 || 삭제 파트너 : {$id}");

            DataBase::commit();

            return $id;
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }

    public function partner_member_remove($id, $member, $partner)
    {
        try {
            DataBase::startTransaction();
            
            if (!$this->addotpRepository->delete($id)) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            }

            if (!empty($member) && !empty($partner)) {
                $this->addotpRepository->otp_type_update($member, $partner);
            }

            DataBase::commit();

            return true;
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }

    public function get_active_partner_names()
    {
        return array_column(
            $this->partnerRepository->search([
                'show' => 'Y',
            ], null)[0], 'tp_name'
        );
    }

    public function search($params = [], $paging)
    {
        $result = $this->partnerRepository->search($params, $paging);

        $result[0] = array_map(function ($item) {
            $item['tm_email'] = $this->encryptService->decode($item['tm_email']);
            $item['tm_phone'] = $this->encryptService->decode($item['tm_phone']);
            $item['tp_tel'] = $this->encryptService->decode($item['tp_tel']);
            $item['tp_manage_phone'] = $this->encryptService->decode($item['tp_manage_phone']);
            $item['tp_manage_email'] = $this->encryptService->decode($item['tp_manage_email']);
            $item['tp_companyNumber'] = $this->encryptService->decode($item['tp_companyNumber']);
            $item['managers'] = $this->get_partner_member_data($item['tp_seq'])[0];

            return $item;
        }, $result[0]);

        return $result;
    }

    public function get_partner_member_data($id)
    {
        $data = $this->addotpRepository->get_partner_member($id);

        $data[0] = array_map(function ($item) {
            $item['to_phone'] = $this->encryptService->decode($item['to_phone']);
            $item['to_email'] = $this->encryptService->decode($item['to_email']);
        return $item;
        }, $data[0]);

        if (empty($data)) {
            throw new Exception('파트너스 정보를 찾을 수 없습니다.');
        }

        return $data;
    }

    public function get_manager($id)
    {
        $data = $this->addotpRepository->get($id);

        if (!empty($data['to_phone']) && !empty($data['to_email'])) {
            $data['to_phone'] = $this->encryptService->decode($data['to_phone']);
            $data['to_email'] = $this->encryptService->decode($data['to_email']);
        }
        
        return $data;
    }

    public function get_click_data($params)
    {
        return $this->partnerRepository->get_click($params);
    }

    public function get_click_save($params)
    {
        if (empty(Utils::get('partner', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $partner = $this->partnerRepository->get(Utils::get('partner', $params));
        $email = $this->encryptService->decode(Utils::get('tm_email', $partner));

        $data = [
            'author'    => Session::get('tm_seq', 0),
            'partner'   => Utils::get('partner', $params),
            'email'     => Utils::get('tm_email', $partner),
            'created'   => $this->partnerMailCountRepository->call('now'),
        ];

        $result = $this->partnerMailCountRepository->insert($data);

        if (!$result) { 
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        return $email;
    }

    public function get_click_count($params)
    {
        if (empty(Utils::get('seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $count = $this->partnerMailCountRepository->count($params);

        return $count;
    }

    public function get_download_save($params)
    {
        if (empty(Utils::get('seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $partner = $this->partnerRepository->get(Utils::get('seq', $params));

        $data = [
            'author'    => Session::get('tm_seq', 0),
            'partner'   => Utils::get('tp_seq', $partner),
            'company'   => Utils::get('tp_name', $partner),
            'created'   => $this->partnerDownloadCountRepository->call('now'),
        ];

        $result = $this->partnerDownloadCountRepository->insert($data);

        if (!$result) { 
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        return true;
    }

    public function get_download_count($params)
    {
        if (empty(Utils::get('seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $count = $this->partnerDownloadCountRepository->count($params);

        return $count;
    }

    public function partner_otp_update($params)
    {
        $id = Utils::get('seq', $params);

        if (empty($id)) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = [
            'to_authentication' => Utils::get('authentication', $params),
        ];

        try {
            $result = $this->addotpRepository->update($data, $id);

            if (!$result) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            throw $e;
        }

        return true;
    }
}