<?php

$path = dirname(__DIR__, 2).'/app/Services/WhatsAppReceiptService.php';
$c = file_get_contents($path);
if (strncmp($c, "\xEF\xBB\xBF", 3) === 0) {
    $c = substr($c, 3);
    file_put_contents($path, $c);
    echo "bom_removed\n";
} else {
    echo "no_bom\n";
}
echo bin2hex(substr(file_get_contents($path), 0, 5))."\n";
