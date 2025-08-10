<?php
class PopupService
{
    private $popupRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(PopupRepository $popupRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->popupRepository = $popupRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($current_date)
    {
        $result = $this->popupRepository->search_by_current($current_date);

        return $result;
    }

    public function get_search($params, $paging)
    {
        $result = $this->popupRepository->search($params, $paging);

        return $result;
    }

    public function get_list($request, $rpp = 10)
    {
        $page = Utils::get_page($request);
        $paging = ($rpp > 0 ? array(($page - 1) * $rpp, $rpp) : null);
        $params = array();

        if (!empty($request['search_type'])) {
            $params['search_type'] = $request['search_type'];
        }
        if (!empty($request['search'])) {
            $params['search'] = $request['search'];
        }

        list($result, $total_count) = $this->popupRepository->search($params, $paging);

        return array(
            'data'       => $result,
            'pagination' => new Pagination($total_count, $page, $rpp, $params),
        );
    }

    public function get_data($id)
    {
        return $this->popupRepository->get($id);
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array();
        if (!empty($params['seq'])) { // UPDATE
            $data = $this->popupRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('잘못된 접근입니다.');
            }
        }

        if (Utils::get('tp_title', $params)) {
            $data['tp_title'] = $params['tp_title'];
        }

        if (Utils::get('tp_sdate', $params)) {
            $data['tp_sdate'] = $params['tp_sdate'];
        }

        if (Utils::get('tp_edate', $params)) {
            $data['tp_edate'] = $params['tp_edate'] . ' 23:59:59';
        }

        if (Utils::get('regdate', $params)) {
            $data['regdate'] = $params['regdate'];
        }

        if (Utils::get('tp_type', $params)) {
            $data['tp_type'] = $params['tp_type'];
        }

        if (Utils::get('tp_link', $params)) {
            $data['tp_link'] = $params['tp_link'];
        }

        if (Utils::get('tp_show', $params)) {
            $data['tp_show'] = $params['tp_show'];
        }

        /*
        if (Utils::get('tp_content', $params)) {
            $data['tp_content'] = $params['tp_content'];
        }
        */

        if (!empty($files['tp_thumbnail'])) {
            $upload = $this->storageRepository->upload('popup', $files['tp_thumbnail']);

            if ($upload) {
                $data['tp_thumbnail'] = $upload;
            } else {
                throw new Exception('파일 업로드에 실패했습니다');
            }
        }

        if (!empty($params['seq'])) {
            $result = $this->popupRepository->update($data, $params['seq']);
            $this->adminLoggerService->add("팝업 수정 || 수정 팝업 : {$result}");
        } else {
            $result = $this->popupRepository->insert($data);
            $this->adminLoggerService->add("팝업 등록 || 등록 팝업 : {$result}");
        }

        return $result;
    }

    public function validate($params, $files)
    {
        if (empty($params['tp_title'])) {
            throw new Exception('제목은 필수입력입니다.');
        }

        if (empty($params['tp_sdate'])) {
            throw new Exception('시작일자 필수입력입니다.');
        }

        if (empty($params['tp_edate'])) {
            throw new Exception('종료일자 필수입력입니다.');
        }

        /*
        if (empty($params['tp_content'])) {
            throw new Exception('내용은 필수입력입니다.');
        }
        */

        if (empty($params['regdate'])) {
            throw new Exception('등록일은 필수입력입니다.');
        }

        if (empty($files['tp_thumbnail']) && empty($params['seq'])) {
            throw new Exception('썸네일은 필수입력입니다.');
        } elseif (!empty($files['tp_thumbnail'])) {
            $this->storageRepository->validate($files['tp_thumbnail']);
        }

        return true;
    }

    public function remove($params)
    {
        if (!Utils::get('seq', $params))
            throw new Exception('잘못된 접근입니다.');

        $result = $this->popupRepository->delete($params['seq']);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("팝업관리 삭제 || 삭제 팝업관리 : {$result}");
        return $result;
    }

    public function update_show_status($params)
    {
        if (!empty($params['seq_array']) && is_array($params['seq_array']) && !empty($params['tp_show']) && in_array($params['tp_show'], array('Y', 'N'))) {
            $result = $this->popupRepository->update_status($params['tp_show'], $params['seq_array']);

            if ($result) {
                return true;
            }
        } else {
            throw new Exception('잘못된 접근입니다.');
        }

        throw new Exception('처리중 오류가 발생했습니다.');
    }
}
