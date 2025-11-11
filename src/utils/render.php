<?php

function render(string $viewName, array $data = []) {
    extract($data);
    ob_start();
    include "../views/$viewName.view.php";
    $content = ob_get_clean();
    include '../views/components/layout.php';
    exit;
}
