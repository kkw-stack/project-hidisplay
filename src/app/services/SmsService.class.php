<?php
class SmsService
{
    private $sendService;
    private $smsRepository;

    public function __construct(SendService $sendService, SmsLogRepository $smsRepository)
    {
        $this->sendService = $sendService;
        $this->smsRepository = $smsRepository;
    }

    public function search($params, $paging)
    {
        $result = $this->smsRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        return $this->smsRepository->get($id);
    }

    public function self_send_sms($params)
    {
        $phone = explode(',', $params['phone']);

        foreach ($phone as $item) {
            $result = $this->sendService->send_sms(Utils::get('content', $params), $item, '', '', '', '', '', '', '', Utils::get('category', $params));
        }

        if (empty($result)) {
            throw new Exception('SMS 직접 발송을 실패하였습니다.');
        }

        return true;
    }
}
