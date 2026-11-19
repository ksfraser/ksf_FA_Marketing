<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Marketing\App;

use ksfraser\FrontAccounting\Common\App\AbstractAppShell;
use ksfraser\FrontAccounting\Common\Menu\FAModuleMenu;
use Ksfraser\FrontAccounting\Marketing\Controller\CampaignsTabController;
use Ksfraser\FrontAccounting\Marketing\Controller\LeadsTabController;
use Ksfraser\FrontAccounting\Marketing\Controller\EmailTemplatesTabController;

/**
 * MarketingAppShell — application shell SRP.
 *
 * Registers the Marketing core tabs, then fires `marketing_register_tabs`
 * on boot() so other modules can register their own tabs.
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */
class MarketingAppShell extends AbstractAppShell
{
    public function __construct()
    {
        parent::__construct('marketing', 'index.php', 'view', 'campaigns');

        $this->add_module(_("Marketing"));

        $menu = new FAModuleMenu(
            'modules/ksf_FA_Marketing/index.php',
            'view',
            ''
        );

        $menu->addItem('campaigns', _("Campaigns"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MarketingVIEW');
        $menu->addItem('leads', _("Leads"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MarketingVIEW');
        $menu->addItem('email_templates', _("Email Templates"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MarketingVIEW');

        $this->add_extensions();
    }
}
