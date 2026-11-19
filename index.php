<?php
/**
 * ksf_FA_Marketing — single front controller.
 *
 * URL shape:
 *   index.php                                default tab (campaigns list)
 *   index.php?view=campaigns                 read a tab
 *   index.php?tab=campaigns                  alias
 *   index.php?view=campaigns&page=3          tab + paging
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */

chdir(__DIR__);

if (file_exists(__DIR__ . '/bootstrap.php')) {
    require_once __DIR__ . '/bootstrap.php';
}

$path_to_root = "../..";

$frontController = new \Ksfraser\FrontAccounting\Marketing\App\MarketingFrontController(
    new \Ksfraser\FrontAccounting\Marketing\App\MarketingAppShell(),
    'SA_ksf_FA_MarketingVIEW',
    $path_to_root
);

$page_security = $frontController->getSecurityArea();
include_once($path_to_root . "/includes/session.inc");
add_access_extensions();

include_once($path_to_root . "/includes/ui.inc");

$frontController->run();
