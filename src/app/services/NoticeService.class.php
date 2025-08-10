<?php
class NoticeService
{
    private $noticeRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(NoticeRepository $noticeRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->noticeRepository = $noticeRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search_latest($count = 1)
    {
        $result = $this->noticeRepository->search_latest($count);

        return $result;
    }

    public function search($params, $paging)
    {
        $result = $this->noticeRepository->search($params, $paging);

        return $result;
    }

    public function get_next($id)
    {
        return $this->noticeRepository->next($id);
    }

    public function get_prev($id)
    {
        return $this->noticeRepository->prev($id);
    }

    public function get_data($id)
    {
        return $this->noticeRepository->get($id);
    }

    public function save($params, $files = array())
    {
        $this->validate($params, $files);

        $id = Utils::get('seq', $params);
        $result = false;
        $data = array(
            'author'  => Utils::get_current_admin('id'),
            'title'   => Utils::get('title', $params),
            'content' => Utils::get('content', $params),
            'is_show' => Utils::get('show', $params),
            'regdate' => Utils::get_date('regdate', $params, 'Y-m-d'),
        );

        DataBase::startTransaction();
        try {
            if (!empty($id)) {
                $result = $this->noticeRepository->update($data, $id);
                $this->adminLoggerService->add("공지사항 수정 || 수정 공지사항 : {$result}");
            } else {
                $data['created'] = $this->noticeRepository->call('now');
                $result = $this->noticeRepository->insert($data);
                $this->adminLoggerService->add("공지사항 등록 || 등록 공지사항 : {$result}");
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

        $result = $this->noticeRepository->delete($params['seq']);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("공지사항 삭제 || 삭제 공지사항 : {$result}");

        return $result;
    }

    public function validate($params, $files)
    {
        if (!Utils::get('title', $params)) {
            throw new Exception('제목은 필수입력입니다.');
        }

        if (!Utils::get('content', $params)) {
            throw new Exception('내용은 필수입력입니다.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->noticeRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 공지사항 정보를 확인할 수 없습니다.');
            }
        }
    }
}
