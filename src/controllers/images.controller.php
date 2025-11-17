<?php

require_once '../utils/Controller.php';
require_once '../models/image.model.php';
require_once '../utils/File.php';

class ImagesController extends Controller {
    public function __construct() {
        $this->model = new ImageModel();
    }

    private function checkIfVisibilityIsCustomizable() {
        $this->data['isVisibilityCustomizable'] = (bool)$this->getUserId();
    }

    public function uploadPage() {
        $this->checkIfVisibilityIsCustomizable();
        $this->renderView('upload');
    }

    public function uploadAction() {
        $this->checkIfVisibilityIsCustomizable();
        $this->setView('upload');

        $file = new File('image');

        if (!$file->uploadSuccess()) {
            $this->showError('Nie przesłano pliku');
        }

        if (!$file->isSizeOk(1)) {
            $this->showError('Rozmiar zbyt duży');
        }

        if (!$file->isTypeOk($file->allowedTypes)) {
            $this->showError('Niedozwolony typ. Można tylko .jpg i .png');
        }

        $file->moveFileTo('/images/');

        if(!$file->generateThumbnail()) {
            $this->showError('Coś poszło nie tak');
        }

        $uploadPath = $file->getThumbnailUploadPath();

        $isPrivate = false;
        if (isset($_POST['visibility']) && $_POST['visibility'] === 'private') {
            $isPrivate = true;
        }

        $author = $_POST['author'] ?? '';
        $title = $_POST['title'] ?? '';
        $authorId = (string)$this->getUserId();
        $this->model->addNewImage($uploadPath, $title, $author, $isPrivate, $authorId);
        $this->data['success'] = true;
        $this->renderView();
    }

    private function handleSaveSelectedImages() {
        $selectedImages = $_GET['selectedImages'] ?? null;
        $selectedImagesIdsArray = explode('|', $selectedImages) ?? [];

        foreach ($selectedImagesIdsArray as $selectedImageId) {
            if (!isset($_SESSION['selectedImages'][$selectedImageId])) {
                $_SESSION['selectedImages'][$selectedImageId] = 1;
            }
        }
    }

    public function galleryPage() {
        $this->handleSaveSelectedImages();
        $currentPage = $_GET['page'] ?? 1;
        $userId = (string)$this->getUserId();
        $images = $this->model->getImages($userId, $currentPage);
        $this->data['images'] = $images['list'];
        $this->data['pagesTotal'] = $images['pagesTotal'];
        $this->data['currentPage'] = $currentPage;
        $this->renderView('gallery');
    }

    public function searchPage() {
        $this->renderView('search');
    }

    public function searchAPI() {
        $pattern = $_GET['pattern'] ?? '';
        if (!$pattern) exit;

        $images = $this->model->getImagesByPattern($pattern);
        $html = "";

        foreach($images as $image) {
            $id = (string)$image['_id'];
            extract(iterator_to_array($image));
            ob_start();
            include "../views/components/image.php";
            $html .= ob_get_clean();
        }

        exit($html);
    }

    private function handleDeleteAllSelectedImages() {
        if (isset($_GET['deleteAll']) && count($_SESSION['selectedImages'])) {
            $_SESSION['selectedImages'] = [];
            $this->data['info'] = "Usunięto wszystkie zapamiętane obrazki";
        }
    }

    private function handleDeleteSelectedImages() {
        $imagesToDelete = $_GET['imagesToDelete'] ?? null;
        $imagesToDeleteIds = explode('|', $imagesToDelete) ?? [];

        foreach ($imagesToDeleteIds as $imageToDeleteId) {
            if (isset($_SESSION['selectedImages'][$imageToDeleteId])) {
                unset($_SESSION['selectedImages'][$imageToDeleteId]);
            }
        }
    }

    private function handleQuantityChange() {
        foreach ($_GET as $key => $value) {
            if (str_starts_with($key, 'qc')) {
                $k = substr($key, 3);
                if (isset($_SESSION['selectedImages'][$k])) {
                    $_SESSION['selectedImages'][$k] = $value;
                }
            }
        }
    }

    public function selectedImagesPage() {
        $this->handleQuantityChange();
        $this->handleDeleteAllSelectedImages();
        $this->handleDeleteSelectedImages();
        $this->data['images'] = $this->model->getSelectedImages();
        $this->renderView('selectedImages');
    }
}
