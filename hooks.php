<?php
declare(strict_types=1);

/**
 * ksf_FA_Marketing - FrontAccounting Module
 *
 * FA adapter over ksfraser/ksf-marketing standalone business logic.
 *
 * @package   ksfraser\FrontAccounting\Marketing
 * @author    Kevin Fraser
 * @version   2.4.19-0
 * @license   GPL-3.0
 *
 * @BABOK Related: BR-MKT-001
 *
 * @hook      install           Called when module is installed.
 * @hook      uninstall         Called when module is deleted.
 * @hook      install_options   Register pages under Marketing app.
 * @hook      install_access    Define security areas.
 * @hook      activate_extension Install SQL schema.
 */

define('SS_ksf_FA_Marketing', 146 << 8);

$autoload = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

use Ksfraser\FrontAccounting\Marketing\App\MarketingAppShell;
use Ksfraser\FrontAccounting\Marketing\App\MarketingFrontController;

class hooks_ksf_FA_Marketing extends hooks
{
    use \Ksfraser\Traits\HookQueryProviderTrait;

    var $module_name = 'ksf_FA_Marketing';
    var $version     = '2.4.19-0';

    protected function _getAdvertisedValues(): array
    {
        return [
            'marketing.hooks_version' => '1.0',
            'marketing.module_version' => '1.0.0',
            'marketing.features' => ['campaigns', 'leads', 'email_templates'],
        ];
    }

    public function getModuleConstants(&$data, $opts = null)
    {
        $constants = [
            'KSF_MARKETING_MODULE_NAME' => $this->module_name,
            'KSF_MARKETING_CAPABILITIES' => 'campaign_create,lead_create,email_template_create',
        ];
        $data['constants'] = $constants;
        $data['_module'] = $this->module_name;
        return $constants;
    }

    public function getModuleCapabilities(&$data, $opts = null)
    {
        $capabilities = [
            'campaign_create' => [
                'description' => 'Create marketing campaigns',
                'methods' => ['CREATE_CAMPAIGN', 'CAMPAIGN_CREATED'],
            ],
            'lead_create' => [
                'description' => 'Create marketing leads',
                'methods' => ['CREATE_LEAD', 'LEAD_CREATED'],
            ],
            'email_template_create' => [
                'description' => 'Create email templates',
                'methods' => ['CREATE_EMAIL_TEMPLATE', 'EMAIL_TEMPLATE_CREATED'],
            ],
        ];
        $data['capabilities'] = $capabilities;
        $data['_module'] = $this->module_name;
        return $capabilities;
    }

    public function hasCapability(&$data, $opts = null)
    {
        $cap = $opts['capability'] ?? null;
        if ($cap === null) {
            return false;
        }
        $available = array_keys($this->getModuleCapabilities($data)['capabilities'] ?? []);
        return in_array($cap, $available, true);
    }

    public function respondToCapabilityRequest(&$data, $opts = null)
    {
        $cap = $opts['capability'] ?? null;
        if ($cap === null || !$this->hasCapability($data, $opts)) {
            $data['supported'] = false;
            return;
        }
        $data['supported'] = true;
        $data['module'] = $this->module_name;
    }

    /**
     * Register module menus under Marketing application
     */
    function install_options($app) {
        if ($app->id == 'orders') {
            $app->add_rapp_function(0, 'marketing_campaigns', _("Campaigns"), 'modules/ksf_FA_Marketing/index.php?view=campaigns', SA_ksf_FA_MarketingVIEW);
            $app->add_rapp_function(0, 'marketing_leads', _("Leads"), 'modules/ksf_FA_Marketing/index.php?view=leads', SA_ksf_FA_MarketingVIEW);
            $app->add_rapp_function(0, 'marketing_email_templates', _("Email Templates"), 'modules/ksf_FA_Marketing/index.php?view=email_templates', SA_ksf_FA_MarketingMANAGE);
            $app->add_rapp_function(0, 'marketing_config', _("Marketing Config"), 'modules/ksf_FA_Marketing/index.php?view=config', SA_ksf_FA_MarketingMANAGE);
        }
    }

    /**
     * Define security permission areas
     */
    function install_access() {
        $security_sections[SS_ksf_FA_Marketing] = _("Marketing");
        $security_areas['SA_ksf_FA_MarketingVIEW'] = array(
            SS_ksf_FA_Marketing | 1,
            _("View Marketing")
        );
        $security_areas['SA_ksf_FA_MarketingMANAGE'] = array(
            SS_ksf_FA_Marketing | 2,
            _("Manage Marketing Config")
        );
        return array($security_areas, $security_sections);
    }

    /**
     * Install database schema on activation
     */
    function activate_extension($company, $check_only=true) {
        $this->ensure_composer_dependencies();

        if (!$this->ksf_fa_common_available()) {
            display_warning(_('Marketing requires the ksf-fa-common Composer package. Run composer install, then re-activate Marketing.'));
            return false;
        }

        // Ensure shared 0_ksf_modules table exists before registering this module.
        if (!$check_only) {
            $this->install_common_table('ksf_modules.sql');
        }

        // Apply per-table SQL files using update_databases()
        // This handles @TB_PREF@ replacement automatically
        if (file_exists(dirname(__FILE__) . '/sql/install.sql')) {
            $updates = array(
                'ksf_mkt_campaigns.sql'      => array('mkt_campaigns'),
                'ksf_mkt_leads.sql'          => array('mkt_leads'),
                'ksf_mkt_email_templates.sql'=> array('mkt_email_templates'),
                'ksf_mkt_lead_scores.sql'    => array('mkt_lead_scores'),
                'ksf_mkt_lead_lists.sql'     => array('mkt_lead_lists'),
                'ksf_mkt_campaign_leads.sql' => array('mkt_campaign_leads'),
                'ksf_mkt_email_sends.sql'    => array('mkt_email_sends'),
                'ksf_mkt_email_events.sql'   => array('mkt_email_events'),
            );
            return $this->update_databases($company, $updates, $check_only);
        }

        return true;
    }

    /**
     * Check that ksf-FA-Common Composer package is installed and autoloadable.
     */
    private function ksf_fa_common_available()
    {
        $autoload = dirname(__FILE__) . '/vendor/autoload.php';
        if (!file_exists($autoload)) {
            return false;
        }
        return class_exists('ksfraser\\FrontAccounting\\Common\\Utils\\SchemaInstaller', false);
    }

    /**
     * Execute a shared table SQL file from the ksf-FA-Common vendor package.
     * Each statement is run individually via db_query(); CREATE TABLE IF NOT EXISTS
     * makes re-runs safe.
     *
     * @param string $tableFile e.g. 'ksf_modules.sql'
     * @return bool
     */
    private function install_common_table(string $tableFile): bool
    {
        $vendorDir = dirname(__FILE__) . '/vendor/ksfraser/ksf-fa-common';
        $sqlPath   = $vendorDir . '/sql/' . $tableFile;

        if (!file_exists($sqlPath)) {
            if (function_exists('hook_invoke_all')) {
                $payload = [
                    'module' => $this->module_name,
                    'level' => 'error',
                    'message' => 'common table SQL not found',
                    'context' => ['sqlPath' => $sqlPath],
                ];
                hook_invoke_all('ksf_log', $payload);
            }
            return false;
        }

        $sql = file_get_contents($sqlPath);
        if ($sql === false) {
            return false;
        }

        $sql = preg_replace('/--[^\n]*/', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
        $statements = array_map('trim', explode(';', $sql));

        $ok = true;
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '') {
                continue;
            }
            if (!db_query($stmt, 'Common table install failed: ' . substr($stmt, 0, 80))) {
                $ok = false;
            }
        }
        return $ok;
    }

    /**
     * Install composer dependencies if vendor/ missing
     */
    private function ensure_composer_dependencies() {
        $module_dir = dirname(__FILE__);
        $autoload_path = $module_dir . '/vendor/autoload.php';

        if (file_exists($autoload_path)) {
            return;
        }

        $composer_path = $module_dir . '/composer.json';
        if (!file_exists($composer_path)) {
            return;
        }

        chdir($module_dir);
        $output = array();
        $return_code = 0;
        exec('composer install --no-dev --no-interaction --prefer-dist 2>&1', $output, $return_code);
        if ($return_code !== 0) {
            if (function_exists('hook_invoke_all')) {
                $payload = [
                    'module' => $this->module_name,
                    'level' => 'error',
                    'message' => 'composer install failed',
                    'context' => ['output' => implode("\n", $output)],
                ];
                hook_invoke_all('ksf_log', $payload);
            }
        }
    }
}
