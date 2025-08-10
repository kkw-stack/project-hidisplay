<?php
class EventMustadService
{
    private $eventMustadRepository;
    private $withDrawRepository;
    private $encryptService;

    public function __construct(EventMustadRepository $eventMustadRepository, WithDrawRepository $withDrawRepository, EncryptService $encryptService)
    {
        $this->eventMustadRepository = $eventMustadRepository;
        $this->withDrawRepository = $withDrawRepository;
        $this->encryptService = $encryptService;
    }

    public function search($params, $paging)
    {
        $result = $this->eventMustadRepository->search($params, $paging);
 
        if (Utils::get(0, $result, array())) {
            $result[0] = array_map(function ($data) {
                if ($data['tm_isDel'] == 'TRUE') {
                    $tmp_data = $this->withDrawRepository->get($data['tm_seq']);
    
                    if (!empty($tmp_data)) {
                        $data['tm_email'] = $tmp_data['tm_email'];
                        $data['tm_phone'] = $tmp_data['tm_phone'];
                    }
                }

                $data['tm_email'] = $this->encryptService->decode($data['tm_email']);
                $data['tm_phone'] = $this->encryptService->decode($data['tm_phone']);

                return $data;
            }, $result[0]);
        }

        return $result;
    }
}
