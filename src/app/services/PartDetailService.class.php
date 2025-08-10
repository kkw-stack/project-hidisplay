<?php
class PartDetailService
{
    private $partDetailRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(PartDetailRepository $partDetailRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->partDetailRepository = $partDetailRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    /*
    public function search($params, $rpp)
    {
        if (!Utils::get('tp_seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        $page = max(1, Utils::get('page', $params, 1));
        $paging = ($rpp > 0 ? array(($page - 1) * $rpp, $rpp) : null);
        list($result, $total_count) = $this->partDetailRepository->search($params, $paging);

        return array(
            'data'       => $result,
            'pagination' => new Pagination($total_count, $page, $rpp, $params),
        );
    }
    */

    public function search($params, $paging)
    {
        $result = $this->partDetailRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        $result = $this->partDetailRepository->get($id);

        return $result;
    }

    public function remove($id) {
        $result = $this->partDetailRepository->delete($id);

        $this->adminLoggerService->add("부품 삭제 || 삭제 부품 : {$result}");

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'tpi_tpseq'    => Utils::get('tp_seq', $params),
            'tpi_category' => Utils::get('tpi_category', $params),
            'tpi_title'    => Utils::get('tpi_title', $params),
            'regdate'      => Utils::get('regdate', $params),
            'tpi_show'     => Utils::get('tpi_show', $params),
        );

        if (!empty($files)) {
            foreach ($files as $key => $file) {
                $this->storageRepository->validate($file);
            }

            foreach ($files as $key => $file) {
                $uploaded = $this->storageRepository->upload('parts', $file);

                if ($uploaded !== false) {
                    $data['tpi_image'] = $uploaded;
                }
            }
        }

        if (Utils::get('seq', $params)) {
            $result = $this->partDetailRepository->update($data, $params['seq']);

            if ($result) {
                $this->adminLoggerService->add("부품 수정 || 수정 부품 : {$result}");

                try {
                    if (!empty($files)) {
                        foreach (array_keys($files) as $file_key) {
                            if (Utils::get($file_key, $params)) {
                                $this->storageRepository->remove($params[$file_key]);
                            }
                        }
                    }
                } catch (Exception $e) {
                }

                return true;
            }
        } else {
            $result = $this->partDetailRepository->insert($data);

            if ($result) {
                $this->adminLoggerService->add("부품 등록 || 등록 부품 : {$result}");
                return true;
            }
        }

        try {
            if (!empty($files)) {
                foreach (array_keys($files) as $file_key) {
                    if (Utils::get($file_key, $data)) {
                        $this->storageRepository->remove($data[$file_key]);
                    }
                }
            }
        } catch (Exception $e) {
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params, $files)
    {
        if (!Utils::get('tpi_title', $params)) {
            throw new Exception('제목은 필수입력입니다.');
        }

        if (!Utils::get('tpi_category', $params)) {
            throw new Exception('카테고리는 필수입력입니다.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->partDetailRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 부품 정보를 찾을 수 없습니다.');
            }
        } else {
            /*
            if (!Utils::get('tpi_image', $files)) {
                throw new Exception('이미지는 필수입력입니다.');
            }
            */
        }
    }
}
