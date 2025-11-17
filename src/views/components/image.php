<div>
    <img style="max-height: 200px" src="<?= $path ?? '' ?>">
    <br><b>Tytuł</b> <span><?= htmlspecialchars($title ?? '') == '' ? 'brak': htmlspecialchars($title ?? '') ?></span><br>
    <b>Autor</b> <span><?= htmlspecialchars($author ?? '') ?></span>
    <input class="selectedImage" id="<?= $id ?? null ?>" <?= isset($_SESSION['selectedImages'][$id]) ? 'checked' : null ?> type="checkbox">
</div>
