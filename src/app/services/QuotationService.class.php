<?php

class QuotationService
{
    private $quotationRepository;
    private $quotationPartnerRepository;
    private $storageRepository;
    private $portfolioService;
    private $partnerService;
    private $adminLoggerService;
    private $sendService;
    private $encryptService;
    private $managers;

    public function __construct(
        Config                     $config,
        QuotationRepository        $quotationRepository,
        QuotationPartnerRepository $quotationPartnerRepository,
        StorageRepository          $storageRepository,
        PortfolioService           $portfolioService,
        PartnerService             $partnerService,
        AdminLoggerService         $adminLoggerService,
        SendService                $sendService,
        EncryptService             $encryptService
    )
    {
        $this->quotationRepository = $quotationRepository;
        $this->quotationPartnerRepository = $quotationPartnerRepository;
        $this->storageRepository = $storageRepository;
        $this->portfolioService = $portfolioService;
        $this->partnerService = $partnerService;
        $this->adminLoggerService = $adminLoggerService;
        $this->sendService = $sendService;
        $this->encryptService = $encryptService;
        $this->managers = $config->get('qna_manager', []);
    }

    public function save($params, $files)
    {
        if (Utils::get('seq', $params) && !$this->quotationRepository->has(Utils::get('seq', $params))) {
            throw new Exception('해당 견적 상담 정보를 찾을 수 없습니다.');
        }

        // 이름
        if (!Utils::get('name', $params)) {
            throw new Exception('이름을 입력해 주세요.');
        }

        // 휴대폰 유효성 검사
        $phone = Validator::phone(Utils::get('phone', $params));

        // 이메일
        if (!Utils::get('email', $params)) {
            throw new Exception('이메일을 입력해 주세요.');
        }

        // 내용
        if (!Utils::get('content', $params)) {
            throw new Exception('문의 내용을 입력해 주세요.');
        }

        // 파일 유효성 검사
        if (Utils::get('file', $files)) {
            foreach (Utils::get('files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        // 솔루션
        if (!Utils::get('solution', $params)) {
            throw new Exception('솔루션을 선택해 주세요.');
        }
        if (Utils::get('solution', $params) == '기타' && !Utils::get('solution_etc', $params)) {
            throw new Exception('솔루션 기타 항목의 텍스트를 입력해 주세요.');
        }

        // 업종
        if (!Utils::get('industry', $params)) {
            throw new Exception('업종을 선택해 주세요.');
        }
        if (Utils::get('industry', $params) == '기타' && !Utils::get('industry_etc', $params)) {
            throw new Exception('업종 기타 항목의 텍스트를 입력해 주세요.');
        }

        // 구매 단계
        if (!Utils::get('stages', $params)) {
            throw new Exception('구매 단계를 선택해 주세요.');
        }
        if (Utils::get('stages', $params) == '기타' && !Utils::get('stages_etc', $params)) {
            throw new Exception('구매 단계의 기타 항목의 텍스트를 입력해 주세요.');
        }

        // 설치 예산
        if (!Utils::get('price', $params)) {
            throw new Exception('설치 예산을 선택해 주세요.');
        }
        if (Utils::get('price', $params) == '기타' && !Utils::get('price_etc', $params)) {
            throw new Exception('설치 예산의 기타 항목의 텍스트를 입력해 주세요.');
        }

        // 설치 지역
        if (!Utils::get('area', $params)) {
            throw new Exception('설치 지역을 선택해 주세요.');
        }
        if (Utils::get('area', $params) == '기타' && !Utils::get('area_etc', $params)) {
            throw new Exception('설치 지역 기타 항목의 텍스트를 입력해 주세요.');
        }

        // 설치 일정
        if (!Utils::get('period', $params)) {
            throw new Exception('설치 일정을 선택해 주세요.');
        }
        if (Utils::get('period', $params) == '기타' && !Utils::get('period_etc', $params)) {
            throw new Exception('설치 일정 기타 항목의 텍스트를 입력해 주세요.');
        }

        $data = [
            'author'            => Session::get('tm_seq', 0),
            'name'              => $this->encryptService->encode(Utils::get('name', $params)),
            'phone'             => $this->encryptService->encode($phone),
            'email'             => $this->encryptService->encode(Utils::get('email', $params)),
            'company'           => Utils::get('company', $params),
            'content'           => Utils::get('content', $params),
            'portfolio'         => (intVal(Utils::get('portfolio', $params)) ?: null),
            'partner'           => (intVal(Utils::get('partner', $params)) ?: null),
            'agreement_privacy' => (Utils::get('agreement_privacy', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'agreement_provide' => (Utils::get('agreement_provide', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'solution'          => Utils::get('solution', $params),
            'solution_etc'      => Utils::get('solution_etc', $params),
            'industry'          => Utils::get('industry', $params),
            'industry_etc'      => Utils::get('industry_etc', $params),
            'stages'            => Utils::get('stages', $params),
            'stages_etc'        => Utils::get('stages_etc', $params),
            'price'             => Utils::get('price', $params),
            'price_etc'         => Utils::get('price_etc', $params),
            'area'              => Utils::get('area', $params),
            'area_etc'          => Utils::get('area_etc', $params),
            'period'            => Utils::get('period', $params),
            'period_etc'        => Utils::get('period_etc', $params),
            'created'           => $this->quotationRepository->call('now'),
        ];

        $uploaded = [];
        if (Utils::get('file', $files)) {
            foreach (Utils::get('file', $files) as $file) {
                $uploaded[] = [
                    'path' => $this->storageRepository->upload('quotation', $file),
                    'name' => $file['name'],
                ];
            }
        }


        if (!empty($uploaded)) {
            $data['files'] = serialize($uploaded);
        }

        $result = $this->quotationRepository->insert($data);

        if ($result) {
            if (!empty($this->managers)) {
                foreach ($this->managers as $manager_phone) {
                    $this->sendService->send_sms('[' . Utils::get_site_name() . '] ' . Utils::get('name', $params) . '고객님으로부터 견적 상담 문의가 등록되었습니다.', $manager_phone, '', '', '', '', '', '', '', 4);
                }
            }

            $this->sendService->send_sms('[' . Utils::get_site_name() . '] 고객님께서 작성하신 견적상담 신청이 등록되었습니다. 빠른 시일내에 답변 드리도록 하겠습니다.', Utils::get('phone', $params), '', '', '', '', '', '', '', 5);
        }

        return $result;
    }

    public function get_data($id)
    {
        $data = $this->quotationRepository->get($id);

        if (empty($data)) {
            throw new Exception('해당 견적상담 정보를 찾을 수 없습니다.');
        }

        $data['name'] = $this->encryptService->decode($data['name']);
        $data['phone'] = Utils::get_phone($this->encryptService->decode($data['phone']));
        $data['email'] = $this->encryptService->decode($data['email']);
        $data['files'] = Utils::get('files', $data, []);

        if (Utils::get('portfolio', $data)) {
            $portfolio = $this->portfolioService->get_data(Utils::get('portfolio', $data));
            $data['portfolio_title'] = Utils::get('title', $portfolio);
        }

        if (Utils::get('partner', $data)) {
            $partner = $this->partnerService->get_data(Utils::get('partner', $data));
            $data['partner_name'] = Utils::get('tp_name', $partner);
        }

        $data['partners'] = $this->quotationPartnerRepository->search($id);

        return $data;
    }

    public function get_user_statics($id)
    {
        return [
            'total'     => $this->quotationRepository->search(['author' => $id, 'secret' => 'Y'], 1)[1],
            'new'       => $this->quotationRepository->search(['author' => $id, 'status' => 'new', 'secret' => 'Y'], 1)[1],
        ];
    }

    public function get_partner_count($id)
    {
        $result = $this->quotationRepository->get_partner_count(['author' => $id]);

        return $result;
    }

    public function get_complete_count($id)
    {
        $result = $this->quotationRepository->get_complete_count(['author' => $id]);

        return $result;
    }

    public function search($params, $paging)
    {
        if (in_array($params['search_category'], ['name', 'phone', 'email'])) {
            $params['search'] = $this->encryptService->encode($params['search']);
        }

        $result = $this->quotationRepository->search($params, $paging);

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

    public function partner_search($params, $paging)
    {
        $result = $this->quotationRepository->partner_search($params, $paging);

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

    public function quotation_search($params, $paging)
    {
        $result = $this->quotationRepository->quotation_search($params, $paging);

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
            $result = $this->quotationRepository->update_status($data);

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

        if (!$this->quotationRepository->has(Utils::get('seq', $params))) {
            throw new Exception('해당 견적 상담 정보를 찾을 수 없습니다.');
        }

        $data = [
            'portfolio'    => (intVal(Utils::get('portfolio', $params)) ?: null),
            'partner'      => (intVal(Utils::get('partner', $params)) ?: null),
            'solution'     => Utils::get('solution', $params),
            'solution_etc' => Utils::get('solution_etc', $params),
            'industry'     => Utils::get('industry', $params),
            'industry_etc' => Utils::get('industry_etc', $params),
            'stages'       => Utils::get('stages', $params),
            'stages_etc'   => Utils::get('stages_etc', $params),
            'price'        => Utils::get('price', $params),
            'price_etc'    => Utils::get('price_etc', $params),
            'area'         => Utils::get('area', $params),
            'area_etc'     => Utils::get('area_etc', $params),
            'period'       => Utils::get('period', $params),
            'period_etc'   => Utils::get('period_etc', $params),
        ];

        if (Utils::get('modify', $params) == 'details') {
            // 파일 유효성 검사
            if (Utils::get('file', $files)) {
                foreach (Utils::get('files', $files) as $file) {
                    $this->storageRepository->validate($file);
                }
            }

            // 휴대폰 유효성 검사
            $phone = Validator::phone(Utils::get('phone', $params));

            $data = [
                'name'              => $this->encryptService->encode(Utils::get('name', $params)),
                'phone'             => $this->encryptService->encode($phone),
                'email'             => $this->encryptService->encode(Utils::get('email', $params)),
                'company'           => Utils::get('company', $params),
                'content'           => Utils::get('content', $params),
                'agreement_privacy' => (Utils::get('agreement_privacy', $params, 'N') == 'Y' ? 'Y' : 'N'),
                'agreement_provide' => (Utils::get('agreement_provide', $params, 'N') == 'Y' ? 'Y' : 'N'),
            ];

            $uploaded = [];
            if (Utils::get('file', $files)) {
                foreach (Utils::get('file', $files) as $file) {
                    $uploaded[] = [
                        'path' => $this->storageRepository->upload('quotation', $file),
                        'name' => $file['name'],
                    ];
                }
            }

            $tmp_data = $this->get_data(Utils::get('seq', $params));
            $files = Utils::get('files', $tmp_data, []);

            if (Utils::get('del_file', $params)) {
                $files = array_values(array_filter($files, function ($item) use ($params) {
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

            $data['files'] = serialize($files);
        }

        DataBase::startTransaction();
        try {
            $result = $this->quotationRepository->update($data, Utils::get('seq', $params));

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

    public function save_answer($params)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        if (!Utils::get('answer', $params)) {
            throw new Exception('답변 내용을 입력해 주세요.');
        }

        $data = $this->get_data(Utils::get('seq', $params));
        if (empty($data)) {
            throw new Exception('해당 견적상담 정보를 확인할 수 없습니다.');
        }

        $answer_data = [
            'manager'  => Utils::get_current_admin('id'),
            'status' => 'I',
            'answer' => Utils::get('answer', $params),
        ];

        if (!Utils::get('prevent_send', $params)) {
            $answer_data['answered'] = $this->quotationRepository->call('now');
        }

        DataBase::startTransaction();
        try {
            $result = $this->quotationRepository->update($answer_data, $params['seq']);

            if ($result) {
                if (!Utils::get('prevent_send', $params)) {
                    // SEND MAIL
                    if (Utils::get('email', $data)) {
                        $this->sendService->send_admin_mail(
                            $data['email'],
                            1,
                            '[하이디플] 남겨주신 견적상담의 답변 전달드립니다.',
                            $this->sendService->get_template_answer_quotation(
                                Utils::get('name', $data),
                                Utils::get_date('created', $data, 'Y.m.d (H:i)'),
                                $params['answer']
                            )
                        );
                    }

                    // SEND SMS
                    if (Utils::get('phone', $data)) {
                        $this->sendService->send_sms('[' . Utils::get_site_name() . '] 고객님께서 등록하신 견적상담 내용에 대한 답변 메일이 발송되었습니다. 등록하신 이메일을 확인해 주세요.', $data['phone'], '', '', '', '', '', '', '', 6);
                    }
                }

                $this->quotationRepository->update(
                    [
                        'send' => 'Y',
                    ],
                    Utils::get('seq', $params)
                );

                $this->adminLoggerService->add("견적상담 답변 || 답변 견적상담 : {$result}");
                DataBase::commit();

                return true;
            }

            throw new Exception('처리 중 오류가 발생했습니다.');
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }

    public function save_partner_content($params, $files)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        if (!Utils::get('content', $params)) {
            throw new Exception('전달 내용을 입력해 주세요.');
        }

        $data = $this->get_data(Utils::get('seq', $params));
        if (empty($data)) {
            throw new Exception('해당 견적상담 정보를 확인할 수 없습니다.');
        }

        if (Utils::get('admin_files', $files)) {
            foreach (Utils::get('admin_files', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        $partner_data = [
            'partner_title' => Utils::get('title', $params),
            'partner_content' => Utils::get('content', $params),
            'partner_files'   => serialize(Utils::get('files', $params, [])),
        ];

        $uploaded = array_values(Utils::get('admin_files', $params, []));
        if (Utils::get('admin_files', $files)) {
            foreach (Utils::get('admin_files', $files) as $file) {
                $uploaded[] = [
                    'path' => $this->storageRepository->upload('quotation_admin', $file),
                    'name' => $file['name'],
                ];
            }
        }

        DataBase::startTransaction();

        try {
            if (!empty($uploaded)) {
                $partner_data['admin_files'] = serialize($uploaded);
            } else {
                $this->quotationRepository->update(array('admin_files' => null), Utils::get('seq', $params));
            }

            $result = $this->quotationRepository->update($partner_data, Utils::get('seq', $params));

            if ($result) {
                $this->adminLoggerService->add("견적상담 파트너스 전달 내용 저장 || 파트너스 전달 내용 저장 견적상담 : {$result}");
                DataBase::commit();

                return true;
            }

            throw new Exception('처리 중 오류가 발생했습니다.');
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }

    public function send_partner($params)
    {
        if (!Utils::get('quotation', $params) || !Utils::get('partner', $params)) {
            throw new Exception('파트너스를 선택해 주세요.');
        }

        $quotation = $this->get_data(Utils::get('quotation', $params));

        if (empty($quotation)) {
            throw new Exception('해당 견적상담 정보를 찾을 수 없습니다.');
        }

        $partner = $this->partnerService->get_data(Utils::get('partner', $params));
        if (empty($partner)) {
            throw new Exception('해당 파트너스 정보를 찾을 수 없습니다.');
        }

        DataBase::startTransaction();
        try {
            $connection = null;

            if (Utils::get('seq', $params)) {
                $connection = $this->quotationPartnerRepository->get(Utils::get('seq', $params));

                if (empty($connection)) {
                    throw new Exception('해당 파트너스 연결 정보를 찾을 수 없습니다.');
                }
            } else {
                $result = $this->quotationPartnerRepository->insert(
                    [
                        'author'      => Utils::get_current_admin('id'),
                        'quotation'   => Utils::get('quotation', $params),
                        'partner'     => Utils::get('partner', $params),
                        'title'       => Utils::get('partner_title', $quotation),
                        'content'     => Utils::get('partner_content', $quotation),
                        'files'       => serialize(Utils::get('partner_files', $quotation, [])),
                        'admin_files' => serialize(Utils::get('admin_files', $quotation, [])),
                        'send_to'     => serialize(Utils::get('send_to', $params, [])),
                        'status'      => 'Y',
                        'created'     => $this->quotationPartnerRepository->call('now'),
                    ]
                );

                if ($result) {
                    $connection = $this->quotationPartnerRepository->get($result);
                }
            }

            if ($connection) {
                $send_target_email = [];
                $send_target_phone = [];

                if (Utils::get('send_to', $params, [])) {
                    foreach (Utils::get('send_to', $params, []) as $item) {
                        if ($item == 'owner') {
                            if (Utils::get('tm_email', $partner)) {
                                $send_target_email[] = Utils::get('tm_email', $partner);
                            }

                            if (Utils::get('tm_phone', $partner)) {
                                $send_target_phone[] = Utils::get('tm_phone', $partner);
                            }
                        } else {
                            $tmp_manager = $this->partnerService->get_manager($item);

                            if ($tmp_manager) {
                                if (Utils::get('to_email', $tmp_manager)) {
                                    $send_target_email[] = Utils::get('to_email', $tmp_manager);
                                }

                                if (Utils::get('to_phone', $tmp_manager)) {
                                    $send_target_phone[] = Utils::get('to_phone', $tmp_manager);
                                } else {
                                    throw new Exception('해당 구성원 휴대폰 번호를 확인 해주세요.');
                                }
                            }
                        }
                    }
                }

                // 파트너스 EMAIL 전송
                if (!empty($send_target_email)) {
                    $files = [];

                    if (is_array(Utils::get('partner_files', $quotation)) && Utils::get('partner_files', $quotation)) {
                        foreach (Utils::get('partner_files', $quotation) as $idx) {
                            if (Utils::get($idx, Utils::get('files', $quotation, []))) {
                                $files[] = Utils::get($idx, Utils::get('files', $quotation, []));
                            }
                        }
                    }

                    if (is_array(Utils::get('admin_files', $quotation)) && Utils::get('admin_files', $quotation)) {
                        foreach (Utils::get('admin_files', $quotation) as $row) {
                            $files[] = $row;
                        }
                    }

                    foreach ($send_target_email as $tmp_email) {
                        if (!empty($tmp_email)) {
                            $this->sendService->send_admin_mail(
                                $tmp_email,
                                2,
                                '[하이디플] 고객 연결과 정보 전달드립니다.',
                                $this->sendService->get_template_connect_partner(
                                    $quotation
                                ),
                                $files
                            );
                        }
                    }

                }

                // 담당 매니져 SMS 전송
                if (!empty($send_target_phone)) {
                    foreach ($send_target_phone as $tmp_phone) {
                        if (!empty($tmp_phone)) {
                            $partner_msg  = '[하이디플]' . PHP_EOL;
                            $partner_msg .= '매니저로부터 ' . Utils::get('name', $quotation) . '고객님의' . PHP_EOL;
                            $partner_msg .= '견적 문의가 전달되었습니다.' . PHP_EOL;
                            $partner_msg .= PHP_EOL;
                            $partner_msg .= '상세 내용 확인 후' . PHP_EOL;
                            $partner_msg .= '견적 상담을 진행해 주시기 바랍니다.' . PHP_EOL;
                            $partner_msg .= PHP_EOL;
                            $partner_msg .= '▶ 견적 문의 바로 가기' . PHP_EOL;
                            $partner_msg .= 'https://' . $_SERVER['HTTP_HOST'] . '/consult' . Utils::get('id', $connection) . PHP_EOL;

                            $this->sendService->send_sms($partner_msg, $tmp_phone, '', '', '', '', '', '', '', 7);
                        }
                    }
                }

                // 고객 SMS 전송
                if (Utils::get('phone', $quotation)) {
                    $customer_msg  = '[하이디플]' . PHP_EOL;
                    $customer_msg .= '고객님의 요건에 가장 적합한' . PHP_EOL;
                    $customer_msg .=  Utils::get('tp_name', $partner) . ' 파트너를 연결해 드리려고 합니다' . PHP_EOL;
                    $customer_msg .= PHP_EOL;
                    $customer_msg .= '전문 파트너 담당자를 통해' . PHP_EOL;
                    $customer_msg .= '빠른 시일 내에 연락드리겠습니다.' . PHP_EOL;
                    $customer_msg .= PHP_EOL;
                    $customer_msg .= '▶ 파트너 정보 바로가기' . PHP_EOL;
                    $customer_msg .= 'https://' . $_SERVER['HTTP_HOST'] . '/partner' . Utils::get('partner', $connection) . PHP_EOL;

                    $this->sendService->send_sms($customer_msg, Utils::get('phone', $quotation), '', '', '', '', '', '', '', 8);
                }

                $this->quotationPartnerRepository->update(
                    [
                        'sended' => $this->quotationPartnerRepository->call('now'),
                    ],
                    Utils::get('id', $connection)
                );

                $this->adminLoggerService->add('견적상담 파트너스 연결  || 파트너스 연결 견적상담 : ' . Utils::get('id', $quotation));
                DataBase::commit();

                return true;
            }
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function delete_partner($params)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        if (Utils::get('seq', $params)) {
            $connection = $this->quotationPartnerRepository->get(Utils::get('seq', $params));

            if (empty($connection)) {
                throw new Exception('해당 파트너스 연결 정보를 찾을 수 없습니다.');
            }
        }

        $result = $this->quotationPartnerRepository->delete(Utils::get('seq', $params));

        if ($result) {
            $this->adminLoggerService->add('견적상담 파트너스 연결 삭제  || 파트너스 연결 삭제 견적상담 : ' . Utils::get('quotation', $connection));
            return true;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function get_admin_main_statics($start, $end)
    {
        $result = $this->quotationRepository->get_statics_by_period($start, $end);

        return $result;
    }
}
