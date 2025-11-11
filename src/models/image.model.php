<?php

require_once '../utils/Model.php';

class ImageModel extends Model {
    private $imagesPerPage = 2;

    public function __construct() {
        $this->getDatabaseConnection();
        $this->setCollection('images');
        //$this->deleteImagesForDevPurposes();
    }

    private function deleteImagesForDevPurposes() {
        $this->collection->deleteMany([]);
    }

    public function getImages(string $userId, int $currentPage): array {
        $images = iterator_to_array($this->collection->find([], [
            'limit' => $this->imagesPerPage,
            'skip' => ($currentPage - 1) * $this->imagesPerPage,
            'sort' => [
                'timestamp' => -1
            ]]
        ));

        $userPrivateImagesCount = $this->collection->count(['author_id' => $userId, 'is_private' => true]);
        $publicImagesCount = $this->collection->count(['is_private' => false]);
        $availableImagesCount = $userPrivateImagesCount + $publicImagesCount;
        $totalPages = ceil($availableImagesCount / $this->imagesPerPage);

        $imagesList = [];

        foreach($images as $image) {
            $imageRecord = [];

            $authorId = $image['author_id'] ?? null;
            $isPrivate = $image['is_private'];

            if ($authorId !== $userId && $isPrivate) continue;

            if ($isPrivate) {
                $imageRecord['isPrivate'] = $isPrivate;
            }

            $imageRecord['id'] = (string)$image['_id'];
            $imageRecord['author'] = $image['author'];
            $imageRecord['path'] = $image['path'];
            $imageRecord['title'] = $image['title'];

            $imagesList[] = $imageRecord;
        }

        return [
            'list' => $imagesList,
            'pagesTotal' => $totalPages,
        ];
    }

    public function getSelectedImages(): array
    {
        $images = iterator_to_array($this->collection->find([]));
        $imagesList = [];

        foreach($images as $image) {
            $imageRecord = [];

            $imageRecord['id'] = (string)$image['_id'];

            $inArray = in_array($imageRecord['id'], array_keys($_SESSION['selectedImages']));
            if (!$inArray) continue;

            $imageRecord['author'] = $image['author'];
            $imageRecord['path'] = $image['path'];
            $imageRecord['title'] = $image['title'];

            $imagesList[] = $imageRecord;
        }

        return $imagesList;
    }

    public function addNewImage(string $imagePath, string $title, string $author, bool $isPrivate, string $authorId) {
        return $this->collection->insertOne([
            'path' => $imagePath,
            'title' => $title,
            'author' => $author,
            'author_id' => $authorId,
            'is_private' => $isPrivate
        ]);
    }

    public function getImagesByPattern(string $pattern) {
        return $this->collection->find([
            'title' => [
                '$regex' => $pattern,
                '$options' => 'i'
            ]
        ]);
    }
}