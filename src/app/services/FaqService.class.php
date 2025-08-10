<?php
class FaqService
{
    private $faqRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(FaqRepository $faqRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->faqRepository = $faqRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->faqRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        $result = $this->faqRepository->get($id);

        return $result;
    }

    public function save($params)
    {
        $this->validate($params);

        $result = false;
        $data = array(
            'author'   => Utils::get_current_admin('id'),
            'question' => Utils::get('question', $params),
            'answer'   => Utils::get('answer', $params),
            'type'     => Utils::get('type', $params, 1),
            'is_show'  => Utils::get('show', $params, 'N'),
            'regdate'  => Utils::get_date('regdate', $params, 'Y-m-d'),
        );

        DataBase::startTransaction();
        try {
            if (Utils::get('seq', $params)) {
                if (Utils::get('is_show', $data) == 'N' && in_array($params['seq'], array_column($this->search_main(), 'id'))) {
                    throw new Exception('메인 노출 상태로 숨김으로 변경 할 수 없습니다.');
                }

                $result = $this->faqRepository->update($data, Utils::get('seq', $params));
            } else {
                $data['created'] = $this->faqRepository->call('now');
                $result = $this->faqRepository->insert($data);
            }

            if (!$result) {
                throw new Exception('처리 중 오류가 발생했습니다.');
            } else {
                if (Utils::get('seq', $params)) {
                    $this->adminLoggerService->add("FAQ 수정 || 수정 FAQ : {$result}");
                } else {
                    $this->adminLoggerService->add("FAQ 등록 || 등록 FAQ : {$result}");
                }
            }
            DataBase::commit();

            return true;
        } catch (Exception $e) {
            DataBase::rollback();

            throw $e;
        }
    }

    public function update($params)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        $data = array(
            'seq'  => Utils::get('seq', $params),
            'show' => Utils::get('show', $params),
        );

        if (Utils::get('seq', $data) && is_array($data['seq'])) {
            $main_items = array_column($this->search_main(), 'id');

            foreach (Utils::get('seq', $data) as $tmp_seq) {
                if (in_array($tmp_seq, $main_items)) {
                    throw new Exception('메인 노출 상태로 숨김으로 변경 할 수 없습니다.');
                }
            }
        }

        try {
            $result = $this->faqRepository->update_show($data);

            if (!$result) {
                throw new Exception('처리중 오류가 발생했습니다.');
            }
        } catch (Exception $e) {
            throw $e;
        }

        return true;
    }

    public function delete($params)
    {
        if (!Utils::get('seq', $params))
            throw new Exception('잘못된 접근입니다.');

        $result = $this->faqRepository->delete($params['seq']);

        if (!$result) {
            throw new Exception('처리 중 오류가 발생했습니다.');
        }

        $this->adminLoggerService->add("FAQ 삭제 || 삭제 FAQ : {$result}");

        return $result;
    }

    public function validate($params)
    {
        if (!Utils::get('question', $params)) {
            throw new Exception('질문은 필수입력입니다.');
        }

        if (!Utils::get('answer', $params)) {
            throw new Exception('답변은 필수입력입니다.');
        }

        if (Utils::get('seq', $params) && Utils::get('type', $params) == '수정') {
            $data = $this->faqRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 FAQ 정보를 확인할 수 없습니다.');
            }
        }
    }

    public function search_main()
    {
        $result = $this->faqRepository->search_main();

        return $result;
    }

    public function save_main($params)
    {
        if (!Utils::get('faq', $params) || !is_array(Utils::get('faq', $params)) && count(Utils::get('faq', $params)) !== 5) {
            throw new Exception('잘못된 접근입니다.');
        }

        $faq = array_values(array_filter(Utils::get('faq', $params), function ($item) {
            return !empty($item);
        }));

        if (empty($faq) || count($faq) != 5) {
            throw new Exception('메인에 노출될 FAQ를 등록해 주세요.');
        }

        DataBase::startTransaction();
        try {
            $this->faqRepository->clear_main();

            foreach ($faq as $idx => $id) {
                $this->faqRepository->update(
                    array(
                        'main'      => 'Y',
                        'main_sort' => $idx,
                    ),
                    $id
                );
            }
            DataBase::commit();

            return true;
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }
}
