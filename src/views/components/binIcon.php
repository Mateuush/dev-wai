<button id="bin-btn">kosz
    <?php
        $quantity = 0;
        $arrayKeys = array_keys($_SESSION['selectedImages']);
        for ($i = 0; $i < count($arrayKeys); $i++) {
            if (trim($arrayKeys[$i]) !== '') {
                $quantity += $_SESSION['selectedImages'][$arrayKeys[$i]];
            }
        }
        echo '('.$quantity;
    ?>
)</button>