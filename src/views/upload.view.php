<?php
  $tabTitle = 'Publikacja zdjęcia';
  $author = $login ?? '';
?>

<main class="content content-centered">
  <div class="form-container">
    <h2>Publikacja zdjęcia</h2>
    <?php if (isset($error)): ?>
      <p id="error"><?= $error ?></p>
    <?php endif; ?>
    <form action="/upload" method="post" enctype="multipart/form-data">
        <label>
            Zdjęcie
            <input type="file" name="image">
        </label>
      <input type="text" class="form-input" name="title" placeholder="tytuł" autocomplete="off">
      <input type="text" value="<?= $author ?>" class="form-input" name="author" placeholder="autor" autocomplete="off">
      <?php if(isset($isVisibilityCustomizable) && $isVisibilityCustomizable): ?>
        <label>
          publiczne
          <input type="radio" name="visibility" value="public" checked>
        </label>
        <label>
          prywatne
          <input type="radio" name="visibility" value="private">
        </label>
      <?php endif; ?>
      <br>
      <button>Opublikuj</button>
    </form>
  </div>
</main>