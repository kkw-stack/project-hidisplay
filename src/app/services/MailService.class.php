<?php
class MailService
{
    private $sendService;
    private $mailRepository;

    public function __construct(SendService $sendService, MailRepository $mailRepository)
    {
        $this->sendService = $sendService;
        $this->mailRepository = $mailRepository;
    }

    public function search($params, $paging)
    {
        $result = $this->mailRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        return $this->mailRepository->get($id);
    }
}
