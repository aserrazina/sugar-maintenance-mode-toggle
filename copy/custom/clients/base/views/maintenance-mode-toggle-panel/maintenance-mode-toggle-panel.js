({
    plugins: ['Stage2CssLoader'],
    extendsFrom: 'ConfigPanelView',

    initialize: function(options) {
        this._super('initialize', [options]);

        var url = app.api.buildURL('Administration/MaintenanceMode');
        app.api.call('read', url, null, {
            success: function(resp) {
                var isOn = !!(resp && resp.maintenanceMode);
                var onEl = document.getElementById('maintenance_on');
                var offEl = document.getElementById('maintenance_off');
                if (onEl && offEl) {
                    onEl.checked = isOn;
                    offEl.checked = !isOn;
                }
            },
            error: function(err) {
                // default to OFF if cannot read
                var onEl = document.getElementById('maintenance_on');
                var offEl = document.getElementById('maintenance_off');
                if (onEl && offEl) {
                    onEl.checked = false;
                    offEl.checked = true;
                }
                if (window.console) console.error('Error fetching maintenance status', err);
            }
        });

        this.name = app.lang.get('LBL_MAINT_MODE_STATUS', 'Administration');
    },
});
