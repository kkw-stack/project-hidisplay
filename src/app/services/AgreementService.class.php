<?php
class AgreementService
{
    private $agreementRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(AgreementRepository $agreementRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->agreementRepository = $agreementRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->agreementRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        return $this->agreementRepository->get($id);
    }

    public function save($params, $files = array())
    {
        if (empty(Utils::get_current_admin('id')))
            throw new Exception('잘못된 접근입니다.');

        $this->validate($params, $files);

        $id = Utils::get('seq', $params);
        $result = false;
        $data = array(
            'author'    => Utils::get_current_admin('id'),
            'version'   => Utils::get('version', $params),
            'content'   => Utils::get('content', $params),
            'type'      => Utils::get('type', $params),
            'is_show'   => Utils::get('show', $params),
            'regdate'   => Utils::get_date('regdate', $params, 'Y-m-d'),
        );

        DataBase::startTransaction();
        try {
            if (!empty($id)) {
                $result = $this->agreementRepository->update($data, $id);
                $this->adminLoggerService->add("약관 수정 || 수정 약관 : {$result}");
            } else {
                $data['created'] = $this->agreementRepository->call('now');
                $result = $this->agreementRepository->insert($data);
                $this->adminLoggerService->add("약관 등록 || 등록 약관 : {$result}");
            }

            if (!$result) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            DataBase::rollback();

            throw $e;
        }
        DataBase::commit();

        return $result;
    }

    public function delete($params)
    {
        if (!Utils::get('seq', $params))
            throw new Exception('잘못된 접근입니다.');

        $result = $this->agreementRepository->delete($params['seq']);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("약관 삭제 || 삭제 약관 : {$result}");

        return $result;
    }

    public function validate($params, $files)
    {
        if (!Utils::get('version', $params)) {
            throw new Exception('버전은 필수입력입니다.');
        }

        if (!Utils::get('content', $params)) {
            throw new Exception('내용은 필수입력입니다.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->agreementRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 약관 정보를 확인할 수 없습니다.');
            }
        }
    }
}
