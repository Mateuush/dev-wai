<?php
    $tabTitle = "Wybrane obrazki";
    $scripts = ['<script defer src="/static/scripts/selectedImagesPageScript.js"></script>'];
?>
<main class="content">
    <div id="selectedImagesContainer">
        <h2 style="margin-top: 10px">Zapamiętane zdjęcia</h2>

        <?php if (isset($info)): ?>
            <p><?= $info ?></p>
        <?php endif ?>

        <?php
            foreach ($images ?? [] as $image) {
                extract($image);
                include 'components/selectedImage.php';
            }
        ?>
    </div>

    <button id="saveChanges">Zapisz zmiany</button>
    <button id="deleteSelectedImagesBtn" disabled>Usuń zaznaczone z zapamiętanych</button>

    <?php include_once 'components/binIcon.php'; ?>
</main>
