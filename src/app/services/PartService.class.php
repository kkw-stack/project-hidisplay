<?php
class PartService
{
    private $partRepository;
    private $storageRepository;
    private $encryptService;
    private $adminLoggerService;

    public function __construct(PartRepository $partRepository, StorageRepository $storageRepository, EncryptService $encryptService, AdminLoggerService $adminLoggerService)
    {
        $this->partRepository = $partRepository;
        $this->storageRepository = $storageRepository;
        $this->encryptService = $encryptService;
        $this->adminLoggerService = $adminLoggerService;
    }

    public function search($params, $paging)
    {
        $result = $this->partRepository->search($params, $paging);

        return $result;
    }

    public function get_data($id)
    {
        $result = $this->partRepository->get($id);

        if (!empty($result)) {
            $result['tp_phone'] = $this->encryptService->decode($result['tp_phone']);
            $result['tp_email'] = $this->encryptService->decode($result['tp_email']);
        }

        return $result;
    }

    public function save($params, $files)
    {
        $this->validate($params, $files);

        $data = array(
            'tp_name'        => Utils::get('tp_name', $params),
            'tp_ceo'         => Utils::get('tp_ceo', $params),
            'tp_show'        => Utils::get('tp_show', $params),
            'tp_address'     => Utils::get('tp_address', $params),
            'tp_address_sub' => Utils::get('tp_address_sub', $params),
            'regdate'        => Utils::get('regdate', $params, $this->partRepository->call('now')),
            'tp_content'     => Utils::get('tp_content', $params),
            'status'         => 'Y',
            'tp_type'        => Utils::get('tp_type', $params),
            'tp_phone'       => $this->encryptService->encode(Utils::get('tp_phone', $params)),
            'tp_email'       => $this->encryptService->encode(Utils::get('tp_email', $params)),
        );

        if (!empty($files)) {
            foreach ($files as $key => $file) {
                $this->storageRepository->validate($file);
            }

            foreach ($files as $key => $file) {
                $uploaded = $this->storageRepository->upload('parts', $file);

                if ($uploaded) {
                    /*
                    if ($key == 'tp_thumbnail') {
                        $this->storageRepository->crop($uploaded);
                    }
                    */

                    $data[$key] = $uploaded;
                }
            }
        }

        if (Utils::get('seq', $params)) {
            $result = $this->partRepository->update($data, $params['seq']);

            if ($result) {
                $this->adminLoggerService->add("부품업체 수정 || 수정 부품업체 : {$result}");

                // 기존 파일 삭제
                if (!empty($files)) {
                    try {
                        foreach (array_keys($files) as $file_key) {
                            if (Utils::get($file_key, $params)) {
                                $this->storageRepository->remove($params[$file_key]);
                            }
                        }
                    } catch (Exception $e) {
                    }
                }

                return true;
            }
        } else {
            $result = $this->partRepository->insert($data);

            if ($result) {
                $this->adminLoggerService->add("부품업체 등록 || 등록 부품업체 : {$result}");

                return true;
            }
        }

        // 업로드한 파일 삭제
        if (!empty($files)) {
            foreach (array_keys($files) as $file_key) {
                if (Utils::get($file_key, $data)) {
                    $this->storageRepository->remove($data[$file_key]);
                }
            }
        }

        throw new Exception('처리 중 오류가 발생했습니다.');
    }

    public function remove($id)
    {
        return $this->partRepository->delete($id);
    }

    public function validate($params, $files)
    {
        if (!Utils::get('tp_name', $params)) {
            throw new Exception('부품업체 명을 입력해 주세요.');
        }

        if (!Utils::get('tp_ceo', $params)) {
            throw new Exception('대표자 이름은 필수입력입니다.');
        }

        if (!Utils::get('tp_phone', $params)) {
            throw new Exception('연락처를 입력해 주세요.');
        }

        if (!Utils::get('tp_email', $params)) {
            throw new Exception('이메일을 입력해 주세요.');
        }

        if (!Utils::get('tp_type', $params)) {
            throw new Exception('분야를 선택해 주세요.');
        }

        if (!Utils::get('tp_address', $params)) {
            throw new Exception('위치를 입력해 주세요.');
        }

        if (!Utils::get('tp_content', $params)) {
            throw new Exception('소개를 입력해 주세요.');
        }

        if (!Utils::get('seq', $params)) {
            /*
            if (!Utils::get('tp_thumbnail', $files)) {
                throw new Exception('썸네일은 필수입력입니다.');
            }
            */

            if (!Utils::get('tp_logo', $files)) {
                throw new Exception('로고를 등록해 주세요.');
            }
        } else {
            $data = $this->get_data(Utils::get('seq', $params));

            if (empty($data)) {
                throw new Exception('해당 부품업체 정보를 찾을 수 없습니다.');
            }
        }
    }
}
