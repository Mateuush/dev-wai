<?php

const MEGABYTE_SIZE = 1024*1024;
const THUMBNAIL_WIDTH = 200;
const THUMBNAIL_HEIGHT = 125;
const JPG = 'image/jpeg';
const PNG = 'image/png';

class File
{
    private $size;
    private $tmpName;
    private $extension;
    private $uploadPath;
    private $thumbnailUploadPath;
    private $uploadSuccess;
    private $pathPrefix = '../web';
    private $destinationPath;
    private $mimeType;
    public $allowedTypes = [PNG, JPG];

    public function __construct(string $formFieldName)
    {
        $this->uploadSuccess = false;
        $this->interceptFile($formFieldName);
    }

    private function interceptFile(string $formFieldName)
    {
        $file = $_FILES[$formFieldName] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return;
        $this->size = $file['size'];
        $this->tmpName = $file['tmp_name'];
        $this->extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $this->uploadSuccess = true;
    }

    public function uploadSuccess(): bool
    {
        return $this->uploadSuccess;
    }

    public function isSizeOk(int $maxFileSizeInMegabytes): bool
    {
        if ($this->size > $maxFileSizeInMegabytes * MEGABYTE_SIZE) return false;
        return true;
    }

    public function isTypeOk(array $allowedFileMimeTypes): bool
    {
        $this->mimeType = getimagesize($this->tmpName)['mime'];
        if (!in_array($this->mimeType, $allowedFileMimeTypes)) return false;
        return true;
    }

    public function getThumbnailUploadPath(): string
    {
        return $this->thumbnailUploadPath;
    }

    public function moveFileTo(string $destinationPath)
    {
        $this->destinationPath = $destinationPath;
        $this->uploadPath = $destinationPath.uniqid().'.'.$this->extension;
        move_uploaded_file($this->tmpName, $this->pathPrefix.$this->uploadPath);
    }

    public function generateThumbnail(): bool
    {
        $image = null;
        $imageFunctionName = 'image';

        $imagePath = $this->pathPrefix.$this->uploadPath; //! To nie może być ścieżka
        $imageData = getimagesize($imagePath);
        $defaultWidth = $imageData[0];
        $defaultHeight = $imageData[1];
        $mimeType = $imageData['mime'];

        switch ($mimeType) {
            case JPG:
                $image = imagecreatefromjpeg($imagePath);
                $imageFunctionName .= 'jpeg';
                break;
            case PNG:
                $image = imagecreatefrompng($imagePath);
                $imageFunctionName .= 'png';
                break;
            default:
                return false;
        }

        $thumbnail = imagecreatetruecolor(THUMBNAIL_WIDTH, THUMBNAIL_HEIGHT);
        $success = imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, THUMBNAIL_WIDTH, THUMBNAIL_HEIGHT, $defaultWidth, $defaultHeight);

        if(!$success) return false;

        $this->thumbnailUploadPath = $this->destinationPath.'thumbnail_'.uniqid().'.'.$this->extension;
        $imageFunctionName($thumbnail, $this->pathPrefix.$this->thumbnailUploadPath);

        imagedestroy($image);
        imagedestroy($thumbnail);

        return true;
    }
}