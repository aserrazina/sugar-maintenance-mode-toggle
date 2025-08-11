<?php
$admin_option_defs = array();
$admin_option_defs['Administration']['ToggleMaintenanceMode'] = array(
    'Administration',
    'Maintenance Mode Toggle',
    'Enable or disable maintenance mode',
    'javascript:void(parent.SUGAR.App.router.navigate("MaintenanceMode/Toggle", {trigger: true}));',
);
$admin_group_header[] = array(
    'LBL_MAINTENANCE_MODE_HEADER',
    '',
    false,
    $admin_option_defs,
    'LBL_MAINTENANCE_MODE'
);
?>
