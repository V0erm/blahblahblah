<?php

use Classes\Database;

require __DIR__ . "/../vendor/autoload.php";

echo "<pre>";

// пробуем запит к БД
$db = Classes\Database::select("SELECT 1 as test");

var_dump($db);

echo "</pre>";
