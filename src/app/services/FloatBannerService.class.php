<?php
class FloatBannerService
{
    private $floatBannerRepository;
    private $storageRepository;

    public function __construct(FloatBannerRepository $floatBannerRepository, StorageRepository $storageRepository)
    {
        $this->floatBannerRepository = $floatBannerRepository;
        $this->storageRepository = $storageRepository;
    }

    public function get()
    {
        $result = $this->floatBannerRepository->get_latest();

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'author'  => Utils::get_current_admin('id'),
            'is_show' => (Utils::get('show', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'image'   => Utils::get('image', $params, ''),
            'link'    => Utils::get('link', $params),
            'alt_tag' => Utils::get('alt_tag', $params),
            'target'  => (Utils::get('target', $params, 'N') == 'Y' ? 'Y' : 'N'),
            'status'  => 'Y',
            'created' => $this->floatBannerRepository->call('now'),
        );

        if (Utils::get('image', $files)) {
            $data['image'] = $this->storageRepository->upload('float_banner', Utils::get('image', $files));

            // 리사이징
            $this->storageRepository->crop($data['image'], 'float_button');
        }

        $result = $this->floatBannerRepository->insert($data);

        if ($result) {
            return true;
        }

        if (Utils::get('image', $data)) {
            $this->storageRepository->remove(Utils::get('image', $data));
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function validate($params, $files)
    {
        if (!Utils::get('link', $params)) {
            throw new Exception('플로팅 버튼 URL을 입력해 주세요.');
        }

        if (!Utils::get('image', $params) && !Utils::get('image', $files)) {
            throw new Exception('플로팅 버튼 이미지를 등록해 주세요.');
        }

        if (!Utils::get('alt_tag', $params)) {
            throw new Exception('alt 태그를 입력해 주세요.');
        }

        if (Utils::get('image', $files)) {
            $this->storageRepository->validate(Utils::get('image', $files));
        }
    }
}
