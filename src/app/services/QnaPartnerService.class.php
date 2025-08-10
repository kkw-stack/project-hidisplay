<?php

class QnaPartnerService
{
    private $qnaPartnerRepository;
    private $storageRepository;
    private $adminLoggerService;
    private $encryptService;
    private $sendService;
    private $managers;

    public function __construct(
        Config                  $config,
        QnaPartnerRepository    $qnaPartnerRepository,
        StorageRepository       $storageRepository,
        AdminLoggerService      $adminLoggerService,
        EncryptService          $encryptService,
        SendService             $sendService
    )
    {
        $this->qnaPartnerRepository = $qnaPartnerRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
        $this->encryptService = $encryptService;
        $this->sendService = $sendService;
        $this->managers = $config->get('qna_manager', []);
    }

    public function search($params, $paging)
    {
        if (in_array(Utils::get('search_category', $params), ['company', 'name', 'phone', 'email'])) {
            $params['search'] = $this->encryptService->encode($params['search']);
        }

        $result = $this->qnaPartnerRepository->search($params, $paging);

        if (Utils::get(0, $result, [])) {
            $result[0] = array_map(function ($data) {
                $data['company'] = $this->encryptService->decode($data['company']);
                $data['name'] = $this->encryptService->decode($data['name']);
                $data['phone'] = Utils::get_phone($this->encryptService->decode($data['phone']));
                $data['email'] = $this->encryptService->decode($data['email']);

                return $data;
            }, $result[0]);
        }

        return $result;
    }

    public function save($params, $files)
    {
        if (Utils::get('seq', $params) && !$this->qnaPartnerRepository->has(Utils::get('seq', $params))) {
            throw new Exception('해당 파트너 입점문의 정보를 찾을 수 없습니다.');
        }

        // 대표자
        if (!Utils::get('ceo', $params)) {
            throw new Exception('기업정보를 찾을수 없습니다 다시 선택 해주세요.');
        }
        // 기업명
        if (!Utils::get('company', $params)) {
            throw new Exception('기업정보를 찾을수 없습니다 다시 선택 해주세요.');
        }
        // 기업 주소명
        if (!Utils::get('company_address', $params)) {
            throw new Exception('기업정보를 찾을수 없습니다 다시 선택 해주세요.');
        }
        // 사업자번호
        if (!Utils::get('company_number', $params)) {
            throw new Exception('기업정보를 찾을수 없습니다 다시 선택 해주세요.');
        }
        // 업종
        if (!Utils::get('company_industry', $params)) {
            throw new Exception('기업정보를 찾을수 없습니다 다시 선택 해주세요.');
        }

        // 이름
        if (!Utils::get('name', $params)) {
            throw new Exception('이름을 입력해 주세요.');
        }
        // 직책
        if (!Utils::get('position', $params)) {
            throw new Exception('직책을 입력해 주세요.');
        }
        // 이메일
        if (!Utils::get('email', $params)) {
            throw new Exception('이메일을 입력해 주세요.');
        }
        
        // 파일 유효성 검사
        if (Utils::get('company_files', $files)) {
            foreach (Utils::get('company_files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }
        if (Utils::get('company_add_files', $files)) {
            foreach (Utils::get('company_add_files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        // 휴대폰 유효성 검사
        $phone = Validator::phone(Utils::get('phone', $params));

        $data = [
            'author'            => Session::get('tm_seq', 0),
            'company'           => $this->encryptService->encode(Utils::get('company', $params)),
            'company_address'   => $this->encryptService->encode(Utils::get('company_address', $params)),
            'company_number'    => $this->encryptService->encode(str_replace("-", "", Utils::get('company_number', $params))),
            'company_industry'  => $this->encryptService->encode(Utils::get('company_industry', $params)),
            'ceo'               => $this->encryptService->encode(Utils::get('ceo', $params)),    
            'name'              => $this->encryptService->encode(Utils::get('name', $params)),
            'position'          => Utils::get('position', $params),
            'phone'             => $this->encryptService->encode($phone),
            'email'             => $this->encryptService->encode(Utils::get('email', $params)),
            'content'           => Utils::get('content', $params),
            'agreement_privacy' => (Utils::get('agreement_privacy', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'created'           => $this->qnaPartnerRepository->call('now'),
        ];

        // 회사 소개서 업로드
        $uploaded = [];
        if (Utils::get('company_files', $files)) {
            foreach (Utils::get('company_files', $files) as $file) {
                $uploaded[] = [
                    'path' => $this->storageRepository->upload('qna_partner', $file),
                    'name' => $file['name'],
                ];
            }
        }
        if (!empty($uploaded)) {
            $data['company_files'] = serialize($uploaded);
        }

        // 추가 전달 자료 업로드
        $add_uploaded = [];
        if (Utils::get('company_add_files', $files)) {
            foreach (Utils::get('company_add_files', $files) as $file) {
                $add_uploaded[] = [
                    'path' => $this->storageRepository->upload('qna_partner', $file),
                    'name' => $file['name'],
                ];
            }
        }
        if (!empty($add_uploaded)) {
            $data['company_add_files'] = serialize($add_uploaded);
        }

        $result = $this->qnaPartnerRepository->insert($data);

        if ($result) {
            if (!empty($this->managers)) {
                foreach ($this->managers as $manager_phone) {
                    $this->sendService->send_sms('[' . Utils::get_site_name() . '] ' . Utils::get('name', $params) . '고객님으로부터 파트너 입점문의가 등록되었습니다.', $manager_phone, '', '', '', '', '', '', '', 10);
                }
            }

            $this->sendService->send_sms('[' . Utils::get_site_name() . '] 파트너스 입점문의가 등록되었습니다. 당담자 검토 후 빠른 시일내에 답변 드리도록 하겠습니다.', Utils::get('phone', $params), '', '', '', '', '', '', '', 11);
        }

        return $result;
    }

    public function save_answer($params)
    {
        $this->validate($params);

        $id = Utils::get('seq', $params);
        $result = false;
        $data = [
            'manager'  => Utils::get_current_admin('id'),
            'status'   => 'I',
            'answer'   => Utils::get('answer', $params),
            'answered' => $this->qnaPartnerRepository->call('now'),
        ];

        try {
            $result = $this->qnaPartnerRepository->update($data, $id);

            $this->adminLoggerService->add("파트너 입점문의 답변 || 답변 파트너 입점문의 : {$result}");

            if (!$result) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            } 
        } catch (Exception $e) {
            throw $e;
        }

        return $result;
    }

    public function get_data($id)
    {
        $data = $this->qnaPartnerRepository->get($id);

        if (empty($data)) {
            throw new Exception('해당 파트너 입점문의 정보를 찾을 수 없습니다.');
        }

        $data['ceo']                = $this->encryptService->decode($data['ceo']);
        $data['company']            = $this->encryptService->decode($data['company']);
        $data['company_address']    = $this->encryptService->decode($data['company_address']);
        $data['company_number']     = $this->encryptService->decode($data['company_number']);
        $data['company_industry']   = $this->encryptService->decode($data['company_industry']);
        $data['name']               = $this->encryptService->decode($data['name']);
        $data['phone']              = Utils::get_phone($this->encryptService->decode($data['phone']));
        $data['email']              = $this->encryptService->decode($data['email']);
        
        return $data;
    }

    public function update($params)
    {
        if (empty(Utils::get('seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = [
            'seq'    => Utils::get('seq', $params),
            'status' => Utils::get('status', $params),
        ];

        try {
            $result = $this->qnaPartnerRepository->update_status($data);

            if (!$result) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            throw $e;
        }

        return true;
    }

    public function modify($params, $files)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        if (!$this->qnaPartnerRepository->has(Utils::get('seq', $params))) {
            throw new Exception('해당 파트너 입점문의 정보를 찾을 수 없습니다.');
        }

        // 파일 유효성 검사
        if (Utils::get('company_files', $files)) {
            foreach (Utils::get('company_files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        if (Utils::get('company_add_files', $files)) {
            foreach (Utils::get('company_add_files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        // 휴대폰 유효성 검사
        $phone = Validator::phone(Utils::get('phone', $params));

        $data = [
            'company'           => $this->encryptService->encode(Utils::get('company', $params)),
            'company_address'   => $this->encryptService->encode(Utils::get('company_address', $params)),
            'company_number'    => $this->encryptService->encode(str_replace("-", "", Utils::get('company_number', $params))),
            'company_industry'  => $this->encryptService->encode(Utils::get('company_industry', $params)),
            'ceo'               => $this->encryptService->encode(Utils::get('ceo', $params)),    
            'name'              => $this->encryptService->encode(Utils::get('name', $params)),
            'position'          => Utils::get('position', $params),
            'phone'             => $this->encryptService->encode($phone),
            'email'             => $this->encryptService->encode(Utils::get('email', $params)),
            'content'           => Utils::get('content', $params),
        ];

        // 회사 소개서 업로드
        $uploaded = [];
        if (Utils::get('company_files', $files)) {
            foreach (Utils::get('company_files', $files) as $file) {
                $uploaded[] = [
                    'path' => $this->storageRepository->upload('qna_partner', $file),
                    'name' => $file['name'],
                ];
            }
        }
        // 추가 전달 파일 업로드
        $add_uploaded = [];
        if (Utils::get('company_add_files', $files)) {
            foreach (Utils::get('company_add_files', $files) as $file) {
                $add_uploaded[] = [
                    'path' => $this->storageRepository->upload('qna_partner', $file),
                    'name' => $file['name'],
                ];
            }
        }

        $tmp_data = $this->get_data(Utils::get('seq', $params));
        $files = Utils::get('company_files', $tmp_data, []);
        $add_files = Utils::get('company_add_files', $tmp_data, []);

        if (Utils::get('del_file', $params)) {
            $files = array_values(array_filter($files, function ($item) use ($params) {
                if (!in_array(Utils::get('path', $item), Utils::get('del_file', $params))) {
                    return true;
                } else {
                    $this->storageRepository->remove(Utils::get('path', $item));

                    return false;
                }
            }));

            $add_files = array_values(array_filter($add_files, function ($item) use ($params) {
                if (!in_array(Utils::get('path', $item), Utils::get('del_file', $params))) {
                    return true;
                } else {
                    $this->storageRepository->remove(Utils::get('path', $item));

                    return false;
                }
            }));
        }

        if (!empty($uploaded)) {
            $files = array_merge($files, $uploaded);
        }
        if (!empty($add_uploaded)) {
            $add_files = array_merge($add_files, $add_uploaded);
        }

        $data['company_files'] = serialize($files);
        $data['company_add_files'] = serialize($add_files);

        DataBase::startTransaction();
        try {
            $result = $this->qnaPartnerRepository->update($data, Utils::get('seq', $params));

            if (!$result) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            }

            DataBase::commit();

            return true;
        } catch (Exception $e) {
            DataBase::rollback();

            throw $e;
        }     
    }

    public function send_sms($phone)
    {
        $phone = str_replace('-', '', $phone);

        if (!empty($phone)) {
            $msg  = '[' . Utils::get_site_name() . ']' . PHP_EOL;
            $msg .= '등록하신 파트너 입점문의 내용에 대한 답변 메일이 발송 되었습니다.' . PHP_EOL;
            $msg .= '등록하신 이메일을 확인해 주세요.' . PHP_EOL;

            $result = $this->sendService->send_sms($msg, $phone, '', '', '', '', '', '', '', 12);
        }

        if (!$result) {
            throw new Exception('문자 전송중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("파트너 입점문의답변 SMS전송 || SMS전송 파트너 입점문의답변 : {$phone}");

        return true;
    }

    public function send_mail($id)
    {
        $data = $this->get_data($id);

        $content = $this->sendService->get_template_answer_qna_partner($data);
        $result = $this->sendService->send_admin_mail($data['email'], 4, '하이디플 파트너 입점문의 답변 메일입니다.', $content);

        if (!$result) {
            throw new Exception('메일 전송중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("파트너 입점문의답변 메일전송 || 메일전송 파트너 입점문의답변 : {$data['id']}");

        return $data['id'];
    }

    public function validate($params)
    {
        if (!Utils::get('answer', $params)) {
            throw new Exception('답변은 필수입력입니다.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->qnaPartnerRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 파트너 입점문의 정보를 확인할 수 없습니다.');
            }
        }
    }
}
