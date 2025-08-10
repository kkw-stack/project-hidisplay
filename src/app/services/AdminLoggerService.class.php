<?php
class AdminLoggerService
{
    private $adminLoggerRepository;

    public function __construct(AdminLoggerRepository $adminLoggerRepository)
    {
        $this->adminLoggerRepository = $adminLoggerRepository;
    }

    public function add($msg, $id = null)
    {
        $this->adminLoggerRepository->insert(
            array(
                'ml_mm_seq'   => ($id !== null ? intVal($id) : Utils::get_current_admin('id')),
                'ml_act_Type' => $msg,
                'ml_act_ip'   => Utils::get_client_ip(),
                'ml_act_date' => $this->adminLoggerRepository->now(),
            )
        );
    }

    public function search($params, $paging)
    {
        $result = $this->adminLoggerRepository->search($params, $paging);

        return $result;
    }
}
