<?php
class NewsService
{
    private $newsRepository;
    private $solutionRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(
        NewsRepository $newsRepository,
        SolutionRepository $solutionRepository,
        StorageRepository $storageRepository,
        AdminLoggerService $adminLoggerService
    )
    {
        $this->newsRepository = $newsRepository;
        $this->solutionRepository = $solutionRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->newsRepository->search($params, $paging);

        return $result;
    }

    public function selected($params)
    {
        $result = $this->newsRepository->selected($params);

        return $result;
    }

    public function search_related($params, $rpp = 10)
    {
        $page = Utils::get_page($params, 'related_page');
        $paging = ($rpp > 0 ? array(($page - 1) * $rpp, $rpp) : null);

        $search_params = array_merge($params, array('show' => 'Y', 'type' => 'S'));
        list($result, $total_count) = $this->newsRepository->search($search_params, $paging);

        return array(
            'data'       => $result,
            'pagination' => new Pagination($total_count, $page, $rpp, $params),
        );
    }

    public function get_data($id)
    {
        $result = $this->newsRepository->get($id);

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'is_show'              => Utils::get('show', $params, 'N'),
            'author'               => Utils::get_current_admin('id'),
            'type'                 => Utils::get('type', $params, 'S'),
            'category'             => Utils::get('category', $params, 0),
            'title'                => Utils::get('title', $params),
            'industry'             => Utils::get('industry', $params, 0),
            'solution'             => Utils::get('solution', $params, 0),
            'solution_description' => Utils::get('solution_description', $params),
            'link'                 => Utils::get('link', $params, ''),
            'source'               => Utils::get('source', $params, ''),
            'content'              => Utils::get('content', $params, ''),
            'regdate'              => Utils::get('regdate', $params, date('Y-m-d')),
            'seo_title'            => Utils::get('seo_title', $params, ''),
            'seo_description'      => Utils::get('seo_description', $params, ''),
        );

        if (Utils::get('thumbnail', $files)) {
            $data['thumbnail'] = $this->storageRepository->upload('newscast', $files['thumbnail']);

            // 리사이징
            $this->storageRepository->crop($data['thumbnail'], 'news_main_small');
            $this->storageRepository->crop($data['thumbnail'], 'news_recommend');
            $this->storageRepository->crop($data['thumbnail'], 'news_list');
        }

        if (Utils::get('type', $params) == 'S') {
            if (Utils::get('thumbnail_main', $files)) {
                $data['thumbnail_main'] = $this->storageRepository->upload('newscast', $files['thumbnail_main']);

                $this->storageRepository->crop($data['thumbnail'], 'news_main_big');
            }
        }

        if (Utils::get('seq', $params)) {
            /*
            $description_update = $this->solutionRepository->update(
            array(
            'description' => Utils::get('solution_description', $params),
            ),
            Utils::get('solution', $params)
            );
            if (!$description_update) {
            throw new Exception('유사용어 업데이트에 실패했습니다.');
            }
            */

            $result = $this->newsRepository->update($data, $params['seq']);

            if ($result) {
                if (Utils::get('thumbnail', $files) && Utils::get('thumbnail', $params)) {
                    $this->storageRepository->remove($params['thumbnail']);
                }

                if (Utils::get('thumbnail_main', $files) && Utils::get('thumbnail_main', $params)) {
                    $this->storageRepository->remove($params['thumbnail_main']);
                }

                $this->adminLoggerService->add("D 이야기 수정 || 수정 D 이야기 : {$result}");
                return true;
            }
        } else {
            $data['created'] = $this->newsRepository->call('now');
            /*
            $description_update = $this->solutionRepository->update(
            array(
            'description' => Utils::get('solution_description', $data),
            ),
            Utils::get('solution', $data)
            );
            if (!$description_update) {
            throw new Exception('유사용어 업데이트에 실패했습니다.');
            }
            */

            $result = $this->newsRepository->insert($data);

            if ($result) {
                $this->adminLoggerService->add("D 이야기 등록 || 등록 D 이야기 : {$result}");
                return true;
            }
        }

        if (Utils::get('thumbnail', $data)) {
            $this->storageRepository->remove($data['thumbnail']);
        }

        if (Utils::get('thumbnail_main', $data)) {
            $this->storageRepository->remove($data['thumbnail_main']);
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params, $files)
    {
        if (Utils::get('type', $params, 'S') == 'N' && !Utils::get('category', $params)) {
            throw new Exception('카테고리를 선택해 주세요.');
        }

        if (!Utils::get('title', $params)) {
            throw new Exception('제목을 입력해 주세요.');
        }

        if (!Utils::get('industry', $params)) {
            throw new Exception('업종을 선택해 주세요.');
        }

        if (!Utils::get('solution', $params)) {
            throw new Exception('솔루션을 선택해 주세요.');
        }

        if (Utils::get('type', $params, 'S') == 'N' && !Utils::get('link', $params)) {
            throw new Exception('원문 URL을 입력해 주세요.');
        }

        if (Utils::get('type', $params, 'S') == 'N' && !Utils::get('source', $params)) {
            throw new Exception('출처를 입력해 주세요.');
        }

        if (!Utils::get('seq', $params) && !Utils::get('thumbnail', $files)) {
            throw new Exception('썸네일을 등록해 주세요.');
        }

        if (Utils::get('thumbnail', $files)) {
            $this->storageRepository->validate($files['thumbnail']);
        }

        if (Utils::get('type', $params, 'S') == 'S' && !Utils::get('seq', $params) && !Utils::get('thumbnail_main', $files)) {
            throw new Exception('메인 큰 사이즈 썸네일을 등록해 주세요.');
        }

        if (Utils::get('type', $params, 'S') == 'S' && Utils::get('thumbnail_main', $files)) {
            $this->storageRepository->validate($files['thumbnail_main']);
        }

        if (Utils::get('type', $params, 'S') == 'S' && !Utils::get('content', $params)) {
            throw new Exception('내용을 입력해 주세요.');
        }

        if (Utils::get('seq', $params)) {
            $data = $this->newsRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 D 이야기 정보를 찾을 수 없습니다.');
            }
        }
    }

    public function remove($id)
    {
        $result = $this->newsRepository->delete($id);

        if ($result) {
            $this->adminLoggerService->add("D 이야기 삭제 || 삭제 D 이야기 : {$result}");
            return true;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function search_recommend()
    {
        $result = $this->newsRepository->search_recommend();

        return $result;
    }

    public function update_recommend($params)
    {
        if (!Utils::get('recommend_seq', $params) || !is_array($params['recommend_seq'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        DataBase::startTransaction();
        try {
            // 전체 추천 제거
            $this->newsRepository->update(array('recommend' => 'N', 'recommend_sort' => null), null);

            foreach ($params['recommend_seq'] as $idx => $seq) {
                $this->newsRepository->update(
                    array(
                        'recommend'      => 'Y',
                        'recommend_sort' => $idx,
                    ),
                    $seq
                );
            }
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
        DataBase::commit();

        return true;
    }

    public function delete_recommend()
    {
        DataBase::startTransaction();
        try {
            // 전체 추천 제거
            $this->newsRepository->update(array('recommend' => 'N', 'recommend_sort' => null), null);
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
        DataBase::commit();

        return true;
    }

    public function search_main($type = '')
    {
        $result = array(
            'special' => $this->newsRepository->search_main('S'),
            'news'    => $this->newsRepository->search_main(''),
        );

        if (!empty($type) && array_key_exists($type, $result)) {
            return $result[$type];
        }

        return $result;
    }

    public function save_main($params)
    {
        /*
        if (!Utils::get('special', $params) || !is_array($params['special'])) {
            throw new Exception('잘못된 접근입니다.');
        }
        */

        if (!Utils::get('news', $params) || !is_array($params['news'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        /*
        $special = array_values(array_filter($params['special'], function ($item) {
            return !empty($item);
        }));
        */

        $news = array_values(array_filter($params['news'], function ($item) {
            return !empty($item);
        }));

        if (/*empty($special) || count($special) != 4 || */empty($news) || count($news) != 4) {
            throw new Exception('메인에 노출될 D 이야기를 등록해 주세요.');
        }

        DataBase::startTransaction();
        try {
            // UPDATE ALL ITEM DISABLE MAIN
            $this->newsRepository->clear_main();

            // UPDATE SPECIAL ITEMS
            /*
            foreach ($special as $idx => $id) {
                $this->newsRepository->update(
                    array(
                        'main'      => 'Y',
                        'main_sort' => $idx,
                    ),
                    $id
                );
            }
            */

            // UPDATE NEWS ITEMS
            foreach ($news as $idx => $id) {
                $this->newsRepository->update(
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

    public function get_next($id)
    {
        return $this->newsRepository->next($id);
    }

    public function get_prev($id)
    {
        return $this->newsRepository->prev($id);
    }

    public function increment_view($id)
    {
        $this->newsRepository->increment_view($id);
    }
}
