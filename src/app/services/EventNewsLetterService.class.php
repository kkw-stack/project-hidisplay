<?php
class EventNewsLetterService
{
    private $eventNewsletterRepository;
    private $withDrawRepository;
    private $encryptService;

    public function __construct(EventNewsLetterRepository $eventNewsletterRepository, WithDrawRepository $withDrawRepository, EncryptService $encryptService)
    {
        $this->eventNewsletterRepository = $eventNewsletterRepository;
        $this->withDrawRepository = $withDrawRepository;
        $this->encryptService = $encryptService;
    }

    public function search($params, $paging)
    {
        $result = $this->eventNewsletterRepository->search($params, $paging);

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
