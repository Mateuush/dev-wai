<div class="banner">
    <div>
        <div>
            <div>Moja stronka</div>
            <div>ze zdjęciami</div>
        </div>
    </div>
    <div>
        <div>
            <h2><?= isset($login) ? 'Zalogowany jako' : 'Logowanie' ?></h2>
            <div>
                <?php if(isset($login)): ?>
                    <span style="font-weight: bold"><?= $login ?></span>
                    <a href="/logout">Wyloguj się</a>
                <?php else: ?>
                    <a href="/register">Załóż konto</a>
                    <a href="/login">Zaloguj się</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>