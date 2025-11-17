<?php
  $tabTitle = 'Rejestracja';
?>

<main class="content content-centered">
<?php if (isset($success)): ?>
  <span>Udało się założyć konto</span>
  <a href="/">Przejdź do strony głównej</a>
<?php else: ?>
  <div class="form-container">
    <h2>Rejestracja</h2>
    <?php if (isset($error)): ?>
      <p id="error"><?= $error ?></p>
    <?php endif; ?>
    <form action="/register" method="post" enctype="multipart/form-data">
      <input type="email" id="email" name="email" class="form-input" placeholder="Adres e-mail" autocomplete="off">
      <input type="text" id="login" name="login" class="form-input" placeholder="Login" autocomplete="off">
      <input type="password" id="pass" name="pass" class="form-input" placeholder="Hasło" autocomplete="off">
      <input type="password" id="repass" name="repass" class="form-input" placeholder="Powtórz hasło" autocomplete="off">
        <label>zdjęcie profilowe
            <input type="file">
        </label>
      <button>Załóż konto</button>
    </form>
    <p style="text-align: center;">Masz już konto? <a href="/login">Zaloguj się</a></p>
  </div>
<?php endif; ?>
</main>