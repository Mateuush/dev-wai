<?php
  $tabTitle = 'Galeria';
  $scripts = ['<script defer src="/static/scripts/galleryPageScript.js"></script>'];
?>

<main class="content">

    <div>
        <h2 style="margin-top: 10px">Galeria zdjęć</h2>
        <?php
            foreach ($images ?? [] as $image) {
                extract($image);
                include 'components/image.php';
            }

            $currentPage = $currentPage ?? 1;
            $pagesTotal = $pagesTotal ?? 1;

            for($page = 1; $page <= $pagesTotal; $page++) {
                if ($page == $currentPage) {
                    echo '<a class="page-link page-link-active">'.$page.'</a>';
                } else {
                    echo '<a class="page-link page-link-inactive" href="?page='.$page.'">'.$page.'</a>';
                }
            }
        ?>
        <button id="save-selected-btn">Zapamiętaj wybrane</button>
    </div>
</main>