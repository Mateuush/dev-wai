<div>
    <img style="max-height: 200px" src="<?= $path ?? '' ?>">
    <span><?= htmlspecialchars($title ?? '') ?></span>
    <span><?= htmlspecialchars($author ?? '') ?></span>
    <input class="selectedImage" id="<?= $id ?? null ?>" <?= isset($_SESSION['selectedImages'][$id]) ? 'checked' : null ?> type="checkbox">
</div>
