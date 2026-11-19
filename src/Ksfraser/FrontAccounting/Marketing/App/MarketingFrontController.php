<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Marketing\App;

use ksfraser\FrontAccounting\Common\App\AbstractFrontController;

/**
 * MarketingFrontController — single front controller.
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */
class MarketingFrontController extends AbstractFrontController
{
    public function __construct(
        MarketingAppShell $appShell,
        string $fallbackSecurityArea,
        string $path_to_root
    ) {
        parent::__construct($appShell, $fallbackSecurityArea, $path_to_root);
    }
}
