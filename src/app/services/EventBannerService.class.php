<?php
class EventBannerService
{
    private $eventBannerRepository;
    private $storageRepository;

    public function __construct(EventBannerRepository $eventBannerRepository, StorageRepository $storageRepository)
    {
        $this->eventBannerRepository = $eventBannerRepository;
        $this->storageRepository = $storageRepository;
    }

    public function get()
    {
        $result = $this->eventBannerRepository->get_latest();

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'author'            => Utils::get_current_admin('id'),
            'is_show'           => (Utils::get('show', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'image_pc'          => Utils::get('image_pc', $params, ''),
            'alt_tag_pc'        => Utils::get('alt_tag_pc', $params),
            'color_pc'          => Utils::get('color_pc', $params, '#ffffff'),
            'image_mobile'      => Utils::get('image_mobile', $params, ''),
            'alt_tag_mobile'    => Utils::get('alt_tag_mobile', $params),
            'link'              => Utils::get('link', $params),
            'target'            => (Utils::get('target', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'status'            => 'Y',
            'created'           => $this->eventBannerRepository->call('now'),
        );

        if (!Utils::get('image_pc', $params)) {
            throw new Exception('PC 이미지를 등록해 주세요.');
        }

        if (!Utils::get('image_mobile', $params)) {
            throw new Exception('모바일 이미지를 등록해 주세요.');
        }

        if (Utils::get('image_pc', $files)) {
            $data['image_pc'] = $this->storageRepository->upload('event_banner', Utils::get('image_pc', $files));

            // 리사이징
            $this->storageRepository->crop($data['image_pc'], 'event_banner');
        }

        if (Utils::get('image_mobile', $files)) {
            $data['image_mobile'] = $this->storageRepository->upload('event_banner', Utils::get('image_mobile', $files));
        }

        $result = $this->eventBannerRepository->insert($data);

        if ($result) {
            return true;
        }

        if (Utils::get('image_pc', $files)) {
            $this->storageRepository->remove(Utils::get('image_pc', $data));
        }

        if (Utils::get('image_mobile', $files)) {
            $this->storageRepository->remove(Utils::get('image_mobile', $data));
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params, $files)
    {
        if (!Utils::get('link', $params)) {
            throw new Exception('이벤트 배너 URL을 입력해 주세요.');
        }

        if (!Utils::get('image_pc', $params) && !Utils::get('image_pc', $files)) {
            throw new Exception('PC 버전 이미지를 등록해 주세요.');
        } elseif (Utils::get('image_pc', $files)) {
            $this->storageRepository->validate(Utils::get('image_pc', $files));
        }

        if (!Utils::get('image_mobile', $params) && !Utils::get('image_mobile', $files)) {
            throw new Exception('Mobile 버전 이미지를 등록해 주세요.');
        } elseif (Utils::get('image_mobile', $files)) {
            $this->storageRepository->validate(Utils::get('image_mobile', $files));
        }
    }
}
