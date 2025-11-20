<?php
require_once __DIR__ . '/logic/DashboardController.php';

$controller = new DashboardController();
$viewData = $controller->getViewData();

extract($viewData);

require __DIR__ . '/views/dashboard/layout.php';
