<?php
class CKEditorService
{
    private $storageRepository;

    public function __construct(StorageRepository $storageRepository)
    {
        $this->storageRepository = $storageRepository;
    }

    public function upload($files)
    {
        if (!Utils::get('upload', $files)) {
            throw new Exception('잘못된 접근입니다.');
        }

        $this->validate(Utils::get('upload', $files));

        return $this->storageRepository->upload('ckeditor', Utils::get('upload', $files));
    }

    public function validate($file)
    {
        $this->storageRepository->validate($file);
    }
}
