<?php
  $tabTitle = 'Wyszukiwanie';
  $scripts = [
    '<script defer src="/static/scripts/searchInputHandler.js"></script>'
  ];
?>

<main class="content">
  <h2 style="margin-top: 10px">Wyszukiwarka zdjęć</h2>
  <div style="display: flex; justify-content: center">
    <input type="text" id="search-input" class="form-input" placeholder="Wpisz tytuł lub jego fragment">
  </div>
  <div>
    <span id="loading">Ładowanie</span>
    <div id="search-results-container"></div>
  </div>
</main>
