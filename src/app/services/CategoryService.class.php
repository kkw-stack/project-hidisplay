<?php
class CategoryService
{
    private $industryRepository;
    private $solutionRepository;
    private $newsCategoryRepository;
    private $adminLoggerService;

    public function __construct(IndustryRepository $industryRepository, SolutionRepository $solutionRepository, NewsCategoryRepository $newsCategoryRepository, AdminLoggerService $adminLoggerService)
    {
        $this->industryRepository = $industryRepository;
        $this->solutionRepository = $solutionRepository;
        $this->newsCategoryRepository = $newsCategoryRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($type)
    {
        if (!in_array($type, array('I', 'S', 'N'))) {
            throw new Exception('잘못된 접근입니다.');
        }

        $result = [];

        if ($type == 'I') {
            $result = $this->industryRepository->search();
        } elseif ($type == 'S') {
            $result = $this->solutionRepository->search();
        } elseif ($type == 'N') {
            $result = $this->newsCategoryRepository->search();
        }

        return $result;
    }

    public function get_description_datas() {
        return $this->solutionRepository->get_description_datas();
    }

    public function get_data($type, $id)
    {
        $result = [];

        if ($type == 'I') {
            $result = $this->industryRepository->get($id);
        } elseif ($type == 'S') {
            $result = $this->solutionRepository->get($id);
        } elseif ($type == 'N') {
            $result = $this->newsCategoryRepository->get($id);
        }

        return $result;
    }

    public function update_sort($params)
    {
        if (!Utils::get('type', $params) || !Utils::get('sorted_seq', $params) || !is_array($params['sorted_seq'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        $type = Utils::get('type', $params);

        if (
            ($type == 'I' && count($params['sorted_seq']) != $this->industryRepository->count($params)) ||
            ($type == 'S' && count($params['sorted_seq']) != $this->solutionRepository->count($params)) ||
            ($type == 'N' && count($params['sorted_seq']) != $this->newsCategoryRepository->count($params))
        ) {
            throw new Exception('잘못된 접근입니다.');
        }

        DataBase::startTransaction();
        try {
            foreach ($params['sorted_seq'] as $idx => $seq) {
                if ($type == 'I') {
                    $this->industryRepository->update(
                        array(
                            'sorted' => count($params['sorted_seq']) - $idx,
                        ),
                        $seq
                    );
                } elseif ($type == 'S') {
                    $this->solutionRepository->update(
                        array(
                            'sorted' => count($params['sorted_seq']) - $idx,
                        ),
                        $seq
                    );
                } elseif ($type == 'N') {
                    $this->newsCategoryRepository->update(
                        array(
                            'sorted' => count($params['sorted_seq']) - $idx,
                        ),
                        $seq
                    );
                }
            }
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
        DataBase::commit();

        return true;
    }

    public function create($params)
    {
        $this->validate($params);

        $type = $params['type'];

        if ($type == 'I') {
            $result = $this->industryRepository->insert(
                array(
                    'name'    => $params['name'],
                    'author'  => Utils::get_current_admin('id'),
                    'sorted'  => $this->industryRepository->get_max_sort(),
                    'created' => $this->industryRepository->call('now'),
                )
            );
        } elseif ($type == 'S') {
            $result = $this->solutionRepository->insert(
                array(
                    'name'    => $params['name'],
                    'author'  => Utils::get_current_admin('id'),
                    'sorted'  => $this->solutionRepository->get_max_sort(),
                    'created' => $this->solutionRepository->call('now'),
                )
            );
        } elseif ($type == 'N') {
            $result = $this->newsCategoryRepository->insert(
                array(
                    'type'    => 'N',
                    'name'    => $params['name'],
                    'author'  => Utils::get_current_admin('id'),
                    'sorted'  => $this->newsCategoryRepository->get_max_sort($params['type']),
                    'created' => $this->newsCategoryRepository->call('now'),
                )
            );
        }

        if ($result) {
            $this->adminLoggerService->add("카테고리 등록 : {$result}");

            return true;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function update($params)
    {
        $this->validate($params);

        $type = $params['type'];

        if ($type == 'I') {
            $result = $this->industryRepository->update(
                array(
                    'name'        => Utils::get('name', $params),
                    //'description' => Utils::get('description', $params),
                ),
                $params['seq']
            );
        } elseif ($type == 'S') {
            $result = $this->solutionRepository->update(
                array(
                    'name'        => Utils::get('name', $params),
                    'description' => Utils::get('description', $params),
                ),
                $params['seq']
            );
        } elseif ($type == 'N') {
            $result = $this->newsCategoryRepository->update(
                array(
                    'name'        => Utils::get('name', $params),
                    //'description' => Utils::get('description', $params),
                ),
                $params['seq']
            );
        }

        if ($result) {
            $this->adminLoggerService->add("카테고리 수정 :: {$result}");
            return true;
        }
        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params)
    {
        if (!Utils::get('type', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }

        if (!Utils::get('name', $params)) {
            throw new Exception('카테고리 이름을 입력해주세요.');
        }

        $type = Utils::get('type', $params);
        if (
            ($type == 'I' && count($params['sorted_seq']) != $this->industryRepository->has_name($params['name'], Utils::get('seq', $params, 0))) ||
            ($type == 'S' && count($params['sorted_seq']) != $this->solutionRepository->has_name($params['name'], Utils::get('seq', $params, 0))) ||
            ($type == 'N' && count($params['sorted_seq']) != $this->newsCategoryRepository->has_name($params['name'], Utils::get('seq', $params, 0)))
        ) {
            throw new Exception('이미 등록된 카테고리 입니다.');
        }

        return true;
    }

    public function delete($params)
    {
        if (!Utils::get('seq', $params) && !in_array(Utils::get('type', $params), ['I', 'S', 'N'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        $type = Utils::get('type', $params);
        if ($type == 'I') {
            $repository = $this->industryRepository;
        } elseif ($type == 'S') {
            $repository = $this->solutionRepository;
        } elseif ($type == 'N') {
            $repository = $this->newsCategoryRepository;
        }

        $data = $repository->get($params['seq']);

        if (intVal(Utils::get('p_count', $data, 0)) > 0) {
            throw new Exception('연동된 설치사례의 카테고리 변경 후 삭제 가능합니다.');
        }

        if (intVal(Utils::get('n_count', $data, 0)) > 0) {
            throw new Exception('연동된 D 이야기의 카테고리 변경 후 삭제 가능합니다.');
        }

        $result = $repository->delete($params['seq']);

        if ($result) {
            $this->adminLoggerService->add("카테고리 삭제 :: {$result}");
            return true;
        }
        throw new Exception('처리 중 오류가 발생했습니다.');
    }
}
