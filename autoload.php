<?php

// Para usar la biblioteca sin Composer: require 'ruta/tagcode.Sdk.Addendas/autoload.php';
// Carga cada clase cuando se usa por primera vez.
spl_autoload_register(static function (string $Class): void {
    $Prefix = 'tagcode\\Sdk\\Addendas\\';
    if (!str_starts_with($Class, $Prefix)) return;
    $File = __DIR__ . '/src/' . str_replace('\\', '/', substr($Class, strlen($Prefix))) . '.php';
    if (is_file($File)) require $File;
});
