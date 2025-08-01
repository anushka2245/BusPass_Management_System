<?php
    $content = $_POST['content'];
    $file = 'about.php';
    if (file_put_contents($file, $content)==false) {
        echo "File written successfully.";
    } else {
        echo "Error writing file.";
    }
?>