SUGAR.App.events.on('router:init', function() {
    SUGAR.App.router.route('MaintenanceMode/Toggle', 'maintenance-mode-toggle', function() {
        SUGAR.App.drawer.open({
            layout: 'maintenance-mode-toggle-drawer',
            context: {
                model: SUGAR.App.data.createBean(),
                title: SUGAR.App.lang.get('LBL_MAINTENANCE_MODE_HEADER', 'Administration')
            }
        });
    });
});
