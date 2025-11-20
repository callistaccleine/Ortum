<?php
require_once __DIR__ . '/logic/HomeController.php';

$controller = new HomeController();
$viewData = $controller->getViewData();

extract($viewData);

require __DIR__ . '/views/home/layout.php';
