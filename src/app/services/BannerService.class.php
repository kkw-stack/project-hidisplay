<?php
class BannerService
{
    private $bannerRepository;
    private $storageRepository;
    private $adminLoggerService;

    public function __construct(BannerRepository $bannerRepository, StorageRepository $storageRepository, AdminLoggerService $adminLoggerService)
    {
        $this->bannerRepository = $bannerRepository;
        $this->storageRepository = $storageRepository;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->bannerRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        return $this->bannerRepository->get($id);
    }

    public function save($params, $files = array())
    {
        $this->validate($params, $files);

        $data = array(
            'author'                => Utils::get_current_admin('id'),
            'type_pc'               => Utils::get('type_pc', $params),
            'video_pc'              => Utils::get('video_pc', $params),
            'title_pc'              => Utils::get('title_pc', $params),
            'sub_title_pc'          => Utils::get('sub_title_pc', $params),
            'link_pc'               => Utils::get('link_pc', $params),
            'link_type_pc'          => (Utils::get('link_type_pc', $params) == 'Y' ? 'Y' : 'N'),
            'button_name_pc'        => Utils::get('button_name_pc', $params),
            'popup_video_pc'        => Utils::get('popup_video_pc', $params),
            'type_mobile'           => Utils::get('type_mobile', $params),
            'video_mobile'          => Utils::get('video_mobile', $params),
            'title_mobile'          => Utils::get('title_mobile', $params),
            'sub_title_mobile'      => Utils::get('sub_title_mobile', $params),
            'link_mobile'           => Utils::get('link_mobile', $params),
            'link_type_mobile'      => (Utils::get('link_type_mobile', $params) == 'Y' ? 'Y' : 'N'),
            'button_name_mobile'    => Utils::get('button_name_mobile', $params),
            'popup_video_mobile'    => Utils::get('popup_video_mobile', $params),
            'is_show'               => Utils::get('show', $params),
            'regdate'               => Utils::get_date('regdate', $params, 'Y-m-d'),
        );

        if (Utils::get('thumbnail_pc', $files)) {
            $data['thumbnail_pc'] = $this->storageRepository->upload('banner', $files['thumbnail_pc']);

            // 이미지 크롬
            $this->storageRepository->crop($data['thumbnail_pc'], 'main_visual');
        }

        if (Utils::get('thumbnail_mobile', $files)) {
            $data['thumbnail_mobile'] = $this->storageRepository->upload('banner', $files['thumbnail_mobile']);
        }

        if (Utils::get('seq', $params)) {
            $result = $this->bannerRepository->update($data, $params['seq']);

            if ($result) {
                $this->adminLoggerService->add("베너 수정 || 수정 베너 : {$result}");

                // 기존 파일 삭제
                try {
                    if (Utils::get('thumbnail_pc', $files) && Utils::get('thumbnail_pc', $params)) {
                        $this->storageRepository->remove($params['thumbnail_pc']);
                    }
                    if (Utils::get('thumbnail_mobile', $files) && Utils::get('thumbnail_mobile', $params)) {
                        $this->storageRepository->remove($params['thumbnail_mobile']);
                    }
                } catch (Exception $e) {
                }

                return true;
            }
        } else {
            $data['created'] = $this->bannerRepository->call('now');
            $result = $this->bannerRepository->insert($data);

            if ($result) {
                $this->adminLoggerService->add("베너 등록 || 등록 베너 : {$result}");
                return true;
            }
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function delete($params)
    {
        if (!Utils::get('seq', $params)) {
            throw new Exception('잘못된 접근입니다.');
        }
        $data = $this->bannerRepository->get($params['seq']);

        if (empty($data)) {
            throw new Exception('해당 배너 정보를 찾을 수 없습니다.');
        }

        $result = $this->bannerRepository->delete($params['seq']);

        if ($result) {
            $this->adminLoggerService->add("베너 삭제 || 삭제 베너 : {$result}");
            return true;
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params, $files)
    {

        if (!Utils::get('seq', $params) && !Utils::get('thumbnail_pc', $files)) {
            throw new Exception('이미지는 필수입력입니다.');
        } elseif (Utils::get('thumbnail_pc', $files)) {
            $this->storageRepository->validate($files['thumbnail_pc']);
        }

        if (!Utils::get('seq', $params) && !Utils::get('thumbnail_mobile', $files)) {
            throw new Exception('이미지는 필수입력입니다.');
        } elseif (Utils::get('thumbnail_mobile', $files)) {
            $this->storageRepository->validate($files['thumbnail_mobile']);
        }

        if (Utils::get('seq', $params)) {
            $data = $this->bannerRepository->get($params['seq']);

            if (empty($data)) {
                throw new Exception('해당 배너 정보를 찾을 수 없습니다.');
            }
        }
    }
}
