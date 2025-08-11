<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

use SugarApiExceptionNotAuthorized;
use SugarApiExceptionInvalidParameter;

class MaintenanceModeApi extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'getStatus' => array(
                'reqType' => 'GET',
                'noLoginRequired' => false,
                'path' => array('Administration', 'MaintenanceMode'),
                'pathVars' => array('', ''),
                'method' => 'getStatus',
                'shortHelp' => 'Get current Maintenance Mode status',
                'longHelp' => '',
            ),
            'setStatusPut' => array(
                'reqType' => 'PUT',
                'noLoginRequired' => false,
                'path' => array('Administration', 'MaintenanceMode'),
                'pathVars' => array('', ''),
                'method' => 'setStatus',
                'shortHelp' => 'Enable/disable Maintenance Mode',
                'longHelp' => '',
            ),
            'setStatusGet' => array(
                'reqType' => 'GET',
                'noLoginRequired' => false,
                'path' => array('Administration', 'MaintenanceMode', '?'),
                'pathVars' => array('', '', 'status'),
                'method' => 'setStatus',
                'shortHelp' => 'Enable/disable Maintenance Mode via GET',
                'longHelp' => '',
            ),
        );
    }

    protected function assertAdmin($api)
    {
        if (!$api->user->isAdmin()) {
            throw new SugarApiExceptionNotAuthorized('Only admin users can manage maintenance mode.');
        }
    }

    public function getStatus($api, $args)
    {
        $this->assertAdmin($api);
        global $sugar_config;
        $enabled = !empty($sugar_config['maintenanceMode']);
        return array('maintenanceMode' => (bool)$enabled);
    }

    public function setStatus($api, $args)
    {
        $this->assertAdmin($api);

        $raw = null;
        if (isset($args['status'])) {
            $raw = $args['status'];
        } elseif (isset($args['maintenanceMode'])) {
            $raw = $args['maintenanceMode'];
        }

        if ($raw === null) {
            throw new SugarApiExceptionInvalidParameter("Missing 'status' parameter. Use 'on' or 'off' (or true/false).");
        }

        $val = null;
        if (is_bool($raw)) {
            $val = $raw;
        } else {
            $raw = strtolower(trim((string)$raw));
            if ($raw === 'on' || $raw === 'true' || $raw === '1') {
                $val = true;
            } elseif ($raw === 'off' || $raw === 'false' || $raw === '0') {
                $val = false;
            }
        }

        if ($val === null) {
            throw new SugarApiExceptionInvalidParameter("Invalid status value. Use 'on' or 'off' (or true/false).");
        }

        require_once 'modules/Configurator/Configurator.php';
        $cfg = new Configurator();
        $cfg->loadConfig();
        $cfg->config['maintenanceMode'] = (bool)$val;
        $cfg->saveConfig();

        return array('maintenanceMode' => (bool)$cfg->config['maintenanceMode']);
    }
}
?>
