<?php

class QnaService
{
    private $qnaRepository;
    private $storageRepository;
    private $adminLoggerService;
    private $encryptService;
    private $sendService;

    private $managers;

    public function __construct(
        Config             $config,
        QnaRepository      $qnaRepository,
        StorageRepository  $storageRepository,
        AdminLoggerService $adminLoggerService,
        EncryptService     $encryptService,
        SendService        $sendService
    )
    {
        $this->qnaRepository = $qnaRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
        $this->encryptService = $encryptService;
        $this->sendService = $sendService;

        $this->managers = $config->get('qna_manager', []);
    }

    public function create($params)
    {
        if (!Utils::get('name', $params)) {
            throw new Exception('이름을 입력해 주세요.');
        }

        $phone = Validator::phone(Utils::get('phone', $params));

        if (!Utils::get('email', $params)) {
            throw new Exception('이메일을 입력해 주세요.');
        }

        if (!Utils::get('content', $params)) {
            throw new Exception('문의 내용을 입력해 주세요.');
        }

        if (Utils::get('agreement_privacy', $params) != 'Y') {
            throw new Exception('개인정보 수집 및 이용에 동의해 주세요.');
        }

        $data = [
            'author'            => Session::get('tm_seq', 0),
            'name'              => $this->encryptService->encode(Utils::get('name', $params)),
            'phone'             => $this->encryptService->encode($phone),
            'email'             => $this->encryptService->encode(Utils::get('email', $params)),
            'content'           => Utils::get('content', $params),
            'agreement_privacy' => (Utils::get('agreement_privacy', $params) == 'Y' ? 'Y' : 'N'),
            'agreement_provide' => (Utils::get('agreement_provide', $params) == 'Y' ? 'Y' : 'N'),
            'created'           => $this->qnaRepository->call('now'),
        ];

        if (Utils::get('seq', $params)) {
            $result = $this->qnaRepository->update($data, Utils::get('seq', $params));
        } else {
            $result = $this->qnaRepository->insert($data);

            if ($result) {
                if (!empty($this->managers)) {
                    foreach ($this->managers as $phone) {
                        $this->sendService->send_sms('[' . Utils::get_site_name() . '] ' . Utils::get('name', $params) . '고객님으로부터 고객센터 문의가 등록되었습니다.', $phone, '', '', '', '', '', '', '', 1);
                    }
                }
    
                $this->sendService->send_sms('[' . Utils::get_site_name() . '] 고객님께서 작성하신 문의가 등록되었습니다. 빠른시일내에 답변 드리도록 하겠습니다.', Utils::get('phone', $params), '', '', '', '', '', '', '', 2); 
            }
        }
        
        return $result;
    }

    public function save($params)
    {
        $this->validate($params);

        $id = Utils::get('seq', $params);
        $result = false;
        $data = [
            'manager'  => Utils::get_current_admin('id'),
            'handling' => 'I',
            'answer'   => Utils::get('answer', $params),
            'answered' => $this->qnaRepository->call('now'),
        ];

        try {
            $result = $this->qnaRepository->update($data, $id);
            $this->adminLoggerService->add("문의 답변 || 답변 문의 : {$result}");

            if (!$result) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            throw $e;
        }

        return $result;
    }

    public function validate($params)
    {
        if (!Utils::get('answer', $params)) {
            throw new Exception('답변은 필수입력입니다.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->qnaRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 문의 정보를 확인할 수 없습니다.');
            }
        }
    }

    public function update($params)
    {
        if (empty(Utils::get('seq', $params))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = [
            'seq'      => Utils::get('seq', $params),
            'handling' => Utils::get('handling', $params),
        ];

        try {
            $result = $this->qnaRepository->update_handling($data);

            if (!$result) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            throw $e;
        }

        return true;
    }

    public function send($phone)
    {
        $phone = str_replace('-', '', $phone);

        $msg = '[' . Utils::get_site_name() . '] 고객님께서 등록하신 문의 내용에 대한 답변 메일이 발송되었습니다.';

        $result = $this->sendService->send_sms($msg, $phone, '', '', '', '', '', '', '', 3);

        if (!$result) {
            throw new Exception('문자 전송중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("문의답변 SMS전송 || 전송문의답변 : {$phone}");

        return true;
    }

    public function send_mail($id)
    {
        $data = $this->get_data($id);
        // $content = $this->sendService->get_template_answer_qna($data['answer'], $this->encryptService->encode($data['id']));

        $content = $this->sendService->get_template_answer_qna($data);
        $result = $this->sendService->send_admin_mail($data['email'], 3, '하이디플 문의하기 답변 메일입니다.', $content);

        if (!$result) {
            throw new Exception('메일 전송중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("문의답변 메일전송 || 전송문의답변 : {$data['id']}");

        return $data['id'];
    }

    public function get_data($id)
    {
        $result = $this->qnaRepository->get($id);

        $result['name'] = $this->encryptService->decode(($result['name']));
        $result['phone'] = Utils::get_phone($this->encryptService->decode(($result['phone'])));
        $result['email'] = $this->encryptService->decode(($result['email']));

        return $result;
    }

    public function get_admin_main_statics($start, $end)
    {
        $result = $this->qnaRepository->get_statics_by_period($start, $end);

        return $result;
    }

    public function get_user_statics($user_id)
    {
        return [
            'total'     => $this->qnaRepository->search(['author' => $user_id, 'secret' => 'Y'], 1)[1],
            'new'       => $this->qnaRepository->search(['author' => $user_id, 'status' => 'new', 'secret' => 'Y'], 1)[1],
            'complete'  => $this->qnaRepository->search(['author' => $user_id, 'status' => 'complete', 'secret' => 'Y'], 1)[1],
        ];
    }

    public function search($params, $paging)
    {
        if (in_array(Utils::get('search_category', $params), ['name', 'phone', 'email'])) {
            $params['search'] = $this->encryptService->encode($params['search']);
        }

        $result = $this->qnaRepository->search($params, $paging);

        if (Utils::get(0, $result, [])) {
            $result[0] = array_map(function ($data) {
                $data['name'] = $this->encryptService->decode($data['name']);
                $data['phone'] = Utils::get_phone($this->encryptService->decode($data['phone']));
                $data['email'] = $this->encryptService->decode($data['email']);

                return $data;
            }, $result[0]);
        }

        return $result;
    }
}
