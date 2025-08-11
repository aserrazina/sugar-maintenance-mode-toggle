<?php
$manifest = array(
    'acceptable_sugar_versions' => array('regex_matches' => array('^\d+\.\d+\.\d+')),
    'acceptable_sugar_flavors' => array('ENT', 'PRO', 'ULT'),
    'key' => 'MAINT001',
    'author' => 'Andre',
    'description' => 'Admin drawer to view and toggle Maintenance Mode.',
    'icon' => '',
    'is_uninstallable' => true,
    'name' => 'Maintenance Mode Toggle',
    'published_date' => '2025-08-11',
    'type' => 'module',
    'version' => '1.0.1',
);

$installdefs = array(
    'id' => 'cust_maintenance_mode_toggle',
    'copy' => array(
        array(
            'from' => '<basepath>/copy/custom/clients/base/api/MaintenanceModeApi.php',
            'to'   => 'custom/clients/base/api/MaintenanceModeApi.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/Extension/modules/Administration/Ext/Administration/MaintenanceModePanel.php',
            'to'   => 'custom/Extension/modules/Administration/Ext/Administration/MaintenanceModePanel.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/include/javascript/maintenance-mode-toggle/maintenance-mode-toggle.js',
            'to'   => 'custom/include/javascript/maintenance-mode-toggle/maintenance-mode-toggle.js',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/layouts/maintenance-mode-toggle-drawer/maintenance-mode-toggle-drawer.php',
            'to'   => 'custom/clients/base/layouts/maintenance-mode-toggle-drawer/maintenance-mode-toggle-drawer.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.hbs',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.hbs',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.js',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.js',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.php',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-header-buttons/maintenance-mode-toggle-header-buttons.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.hbs',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.hbs',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.js',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.js',
        ),
        array(
            'from' => '<basepath>/copy/custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.php',
            'to'   => 'custom/clients/base/views/maintenance-mode-toggle-panel/maintenance-mode-toggle-panel.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/Extension/modules/Administration/Ext/Language/en_us.maintenance_mode.php',
            'to'   => 'custom/Extension/modules/Administration/Ext/Language/en_us.maintenance_mode.php',
        ),
        array(
            'from' => '<basepath>/copy/custom/Extension/application/Ext/JSGroupings/maintenance-mode-toggle.php',
            'to'   => 'custom/Extension/application/Ext/JSGroupings/maintenance-mode-toggle.php',
        )
    ),
);
?>
