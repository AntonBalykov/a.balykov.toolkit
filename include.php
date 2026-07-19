<?php

defined('B_PROLOG_INCLUDED') || die();

$autoload = __DIR__ . '/vendor/autoload.php';

if (file_exists($autoload)) {
    require_once $autoload;
}