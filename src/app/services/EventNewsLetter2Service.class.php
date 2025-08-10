<?php
class EventNewsLetter2Service
{
    private $eventNewsletter2Repository;
    private $withDrawRepository;
    private $encryptService;

    public function __construct(EventNewsLetter2Repository $eventNewsletter2Repository, WithDrawRepository $withDrawRepository, EncryptService $encryptService)
    {
        $this->eventNewsletter2Repository = $eventNewsletter2Repository;
        $this->withDrawRepository = $withDrawRepository;
        $this->encryptService = $encryptService;
    }

    public function search($params, $paging)
    {
        $result = $this->eventNewsletter2Repository->search($params, $paging);

        if (Utils::get(0, $result, array())) {
            $result[0] = array_map(function ($data) {
                $data['ten_email'] = $this->encryptService->decode($data['ten_email']);
                $data['ten_phone'] = $this->encryptService->decode($data['ten_phone']);

                return $data;
            }, $result[0]);
        }


        return $result;
    }
}
