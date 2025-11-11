<div>
    <img style="max-height: 200px" src="<?= $path ?? '' ?>">
    <span><?= htmlspecialchars($title ?? '') ?></span>
    <span><?= htmlspecialchars($author ?? '') ?></span>
    <input class="selectedImage" id="<?= $id ?? null ?>" type="checkbox">
    <input min="1" type="number" value="<?= $_SESSION['selectedImages'][$id] ?>">
</div>
