<?php
class PortfolioService
{
    private $portfolioRepository;
    private $solutionRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(
        PortfolioRepository $portfolioRepository,
        SolutionRepository $solutionRepository,
        StorageRepository $storageRepository,
        AdminLoggerService $adminLoggerService
    )
    {
        $this->portfolioRepository = $portfolioRepository;
        $this->solutionRepository = $solutionRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function get_count_of_solution($partner_id)
    {
        return $this->portfolioRepository->get_count_by_category($partner_id, 'S');
    }

    public function get_count_of_industry($partner_id)
    {
        return $this->portfolioRepository->get_count_by_category($partner_id, 'I');
    }

    public function get_count_of_scale($partner_id)
    {
        $enterprise = $this->portfolioRepository->get_count_by_scale($partner_id, 'E');
        $business = $this->portfolioRepository->get_count_by_scale($partner_id, 'B');

        $result = array();

        if ($enterprise >= 1) {
            $result[] = array('name' => StatusLabel::get('portfolio_scale', 'E'), 'cnt' => $enterprise);
        }

        if ($business > 2) {
            $result[] = array('name' => StatusLabel::get('portfolio_scale', 'B'), 'cnt' => $business);
        }

        return $result;
    }

    public function search($params, $paging)
    {
        $result = $this->portfolioRepository->search($params, $paging);

        return $result;
    }

    public function selected($params)
    {
        $result = $this->portfolioRepository->selected($params);

        return $result;
    }

    public function search_related($id, $industry, $solution, $paging)
    {
        $result = $this->portfolioRepository->search(
            array(
                'exclude'  => $id,
                'industry' => $industry,
                'solution' => $solution,
            ),
            $paging
        );

        return $result;
    }

    public function search_recommend()
    {
        $result = $this->portfolioRepository->search(
            array(
                'show'      => 'Y',
                'recommend' => 'Y',
            ),
            null
        );

        return $result[0];
    }

    public function search_main()
    {
        $result = $this->portfolioRepository->search(
            array(
                'show' => 'Y',
                'main' => 'Y',
            ),
            null
        );

        return $result[0];
    }

    public function get_data($id)
    {
        $result = $this->portfolioRepository->get($id);

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'is_show'              => Utils::get('show', $params, 'N'),
            'author'               => Utils::get('author', $params),
            'title'                => Utils::get('title', $params),
            'client'               => Utils::get('client', $params),
            'area'                 => Utils::get('area', $params),
            'industry'             => Utils::get('industry', $params),
            'solution'             => Utils::get('solution', $params),
            'solution_description' => Utils::get('solution_description', $params),
            'scale'                => Utils::get('scale', $params),
            'period'               => Utils::get('period', $params),
            'complete'             => Utils::get('complete', $params),
            'slide'                => Utils::get('slide', $params, array()),
            'content'              => Utils::get('content', $params),
            'regdate'              => Utils::get('regdate', $params),
            'status'               => 'Y',
        );


        // TODO :: 슬라이드 컨텐츠 추가
        if (Utils::get('slide', $files)) {
            foreach ($files['slide'] as $idx => $file) {
                if (Utils::get($idx, Utils::get('slide', $data))) {
                    $data['slide'][$idx]['image'] = $this->storageRepository->upload('portfolio', $file);

                    // 리사이징
                    $this->storageRepository->crop($data['slide'][$idx]['image'], 'portfolio_slide');
                } else {
                    throw new Exception('슬라이드 정보를 입력해 주세요.');
                }
            }
        }

        if (Utils::get('slide', $data, array())) {
            $data['slide'] = serialize($data['slide']);
        }

        if (Utils::get('thumbnail', $files)) {
            $data['thumbnail'] = $this->storageRepository->upload('portfolio', $files['thumbnail']);

            // 리사이징
            $this->storageRepository->crop($data['thumbnail'], 'portfolio');
            $this->storageRepository->crop($data['thumbnail'], 'portfolio_list');
        }

        if (Utils::get('seq', $params)) {
            $origin = $this->portfolioRepository->get(Utils::get('seq', $params));
            $result = $this->portfolioRepository->update($data, $params['seq']);

            if ($result) {
                try {
                    // 기존 업로드 파일 삭제
                    if (Utils::get('slide', $files) && Utils::get('slide', $params)) {
                        foreach (array_keys(Utils::get('slide', $files, array())) as $idx) {
                            if (!empty($params['slide'][$idx]['image'])) {
                                $old_image = Utils::get('image', Utils::get($idx, Utils::get('slide', $origin, array()), array()), '');

                                if ($old_image) {
                                    $this->storageRepository->remove($old_image);
                                }
                            }
                        }
                    }

                    if (Utils::get('thumbnail', $params) && Utils::get('thumbnail', $files)) {
                        $this->storageRepository->remove($params['thumbnail']);
                    }
                } catch (Exception $e) {
                }
                $this->adminLoggerService->add("설치 사례 수정 || 수정 설치 사례 : {$result}");
                return true;
            }
        } else {
            $result = $this->portfolioRepository->insert($data);

            if ($result) {
                $this->adminLoggerService->add("설치 사례 등록 || 등록 설치 사례 : {$result}");
                return true;
            }
        }

        // 업로드한 파일 삭제
        if (Utils::get('thumbnail', $data)) {
            $this->storageRepository->remove($data['thumbnail']);
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }


    public function validate($params, $files)
    {
        if (Utils::get('seq', $params)) {
            $data = $this->get_data(Utils::get('seq', $params));

            if (empty($data)) {
                throw new Exception('해당 설치사례 정보를 찾을 수 없습니다.');
            }
        }

        if (!Utils::get('title', $params)) {
            throw new Exception('설치사례 명을 입력해 주세요.');
        }

        if (!Utils::get('author', $params)) {
            throw new Exception('설치 파트너스가 지정되지 않았습니다.');
        }

        if (!Utils::get('client', $params)) {
            throw new Exception('고객사를 입력해 주세요.');
        }

        if (!Utils::get('area', $params)) {
            throw new Exception('설치지역을 입력해 주세요.');
        }

        if (!Utils::get('industry', $params)) {
            throw new Exception('업종을 선택해 주세요.');
        }

        if (!Utils::get('solution', $params)) {
            throw new Exception('솔루션을 선택해 주세요.');
        }

        if (!Utils::get('slide', $params)) {
            throw new Exception('이미지 또는 영상을 최소 1개 이상 등록해 주세요.');
        } else {
            foreach (Utils::get('slide', $params) as $item) {
                if (Utils::get('type', $item) == 'V' && !Utils::get('video', $item)) {
                    throw new Exception('영상의 Vimeo 링크를 입력해주세요.');
                }
            }
        }

        if (Utils::get('slide', $files)) {
            foreach (Utils::get('slide', $files) as $file) {
                $this->storageRepository->validate($file);
            }
        }

        if (!Utils::get('seq', $params) && !Utils::get('thumbnail', $files)) {
            throw new Exception('썸네일을 등록해 주세요.');
        }

        if (Utils::get('thumbnail', $files)) {
            $this->storageRepository->validate(Utils::get('thumbnail', $files));
        }

        if (!Utils::get('content', $params)) {
            throw new Exception('소개 내용을 입력해 주세요.');
        }
    }

    public function update_recommend($params)
    {
        if (!Utils::get('recommend_seq', $params) || !is_array($params['recommend_seq'])) {
            throw new Exception('잘못된 접근입니다.');
        }

        DataBase::startTransaction();
        try {
            // 전체 추천 제거
            $this->portfolioRepository->clear_recommend();

            foreach ($params['recommend_seq'] as $idx => $seq) {
                $this->portfolioRepository->update(
                    array(
                        'recommend'      => 'Y',
                        'recommend_sort' => $idx,
                    ),
                    $seq
                );
            }

            DataBase::commit();

            return true;
        } catch (Exception $e) {
            DataBase::rollback();
            throw $e;
        }
    }

    public function save_main($params)
    {
        if (!Utils::get('portfolio', $params) || !is_array(Utils::get('portfolio', $params)) && count(Utils::get('portfolio', $params)) !== 16) {
            throw new Exception('잘못된 접근입니다.');
        }

        $portfolio = array_values(array_filter(Utils::get('portfolio', $params), function ($item) {
            return !empty($item);
        }));

        if (empty($portfolio) || count($portfolio) != 16) {
            throw new Exception('메인에 노출될 설치사례를 등록해 주세요.');
        }

        DataBase::startTransaction();
        try {
            $this->portfolioRepository->clear_main();

            foreach ($portfolio as $idx => $id) {
                $this->portfolioRepository->update(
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

    public function remove($id)
    {
        $result = $this->portfolioRepository->delete($id);

        if ($result) {
            $this->adminLoggerService->add("설치 사례 삭제 || 삭제 설치 사례 : {$result}");
            return true;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function increment_view($id)
    {
        $this->portfolioRepository->increment_view($id);
    }
}
