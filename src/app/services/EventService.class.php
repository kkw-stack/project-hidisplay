<?php
class EventService
{
    private $eventRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(EventRepository $eventRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->eventRepository = $eventRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->eventRepository->search($params, $paging);

        return $result;
    }

    public function get_next($id)
    {
        return $this->eventRepository->next($id);
    }

    public function get_prev($id)
    {
        return $this->eventRepository->prev($id);
    }

    public function get_data($id)
    {
        return $this->eventRepository->get($id);
    }

    public function save($params, $files = array())
    {
        $this->validate($params, $files);

        $id = Utils::get('seq', $params);
        $result = false;
        $data = array();
        if (Utils::get('te_title', $params)) {
            $data['te_title'] = $params['te_title'];
        }

        if (Utils::get('te_sdate', $params)) {
            $data['te_sdate'] = $params['te_sdate'];
        }

        if (Utils::get('te_edate', $params)) {
            $data['te_edate'] = $params['te_edate'];
        }

        if (Utils::get('te_content', $params)) {
            $data['te_content'] = $params['te_content'];
        }

        if (Utils::get('te_show', $params)) {
            $data['te_show'] = $params['te_show'];
        }

        if (Utils::get('te_main_show', $params)) {
            $data['te_main_show'] = $params['te_main_show'];
        }

        if (Utils::get('regdate', $params)) {
            $data['regdate'] = $params['regdate'];
        }

        if (Utils::get('te_thumbnail', $files)) {
            $uploaded = $this->storageRepository->upload('event', $files['te_thumbnail']);

            if ($uploaded) {
                $data['te_thumbnail'] = $uploaded;

                // 리사이징
                $this->storageRepository->crop($data['te_thumbnail'], 'event_thumbnail');
            }
        }

        if (!empty($id)) {
            $result = $this->eventRepository->update($data, $id);
            $this->adminLoggerService->add("이벤트 수정 || 수정 이벤트 : {$result}");
        } else {
            $result = $this->eventRepository->insert($data);
            $this->adminLoggerService->add("이벤트 등록 || 등록 이벤트 : {$result}");
        }

        return $result;
    }

    public function delete($params)
    {
        if (!Utils::get('seq', $params))
            throw new Exception('잘못된 접근입니다.');

        $result = $this->eventRepository->delete($params['seq']);

        if ($result) {
            $this->adminLoggerService->add("이벤트 삭제 || 삭제 이벤트 : {$result}");
        }

        return $result;
    }

    public function validate($params, $files)
    {
        if (!Utils::get('te_title', $params)) {
            throw new Exception('제목은 필수입력입니다.');
        }

        if (!Utils::get('te_content', $params)) {
            throw new Exception('내용은 필수입력입니다.');
        }

        if (!Utils::get('te_thumbnail', $files) && !Utils::get('seq', $params)) {
            throw new Exception('썸네일은 필수입력입니다.');
        } elseif (Utils::get('te_thumbnail', $files)) {
            $this->storageRepository->validate($files['te_thumbnail']);
        }
    }

}
