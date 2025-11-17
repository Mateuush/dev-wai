<?php
  $tabTitle = 'Logowanie';
?>

<main class="content content-centered">
<?php if (isset($success)): ?>
  <span>Udane logowanie</span>
  <a href="/">Przejdź do strony głównej</a>
<?php else: ?>
  <div class="form-container">
    <h2>Logowanie</h2>
    <?php if (isset($error)): ?>
      <p id="error"><?= $error ?></p>
    <?php endif; ?>
    <form action="/login" method="post">
      <input type="text" name="login" id="login" class="form-input" placeholder="Login" autocomplete="off">
      <input type="password" name="pass" id="pass" class="form-input" placeholder="Hasło" autocomplete="off">
      <button type="submit">Zaloguj się</button>
    </form>
    <p style="text-align: center;">Nie masz jeszcze konta? <a href="/register">Zarejestruj się</a></p>
  </div>
<?php endif; ?>
</main>