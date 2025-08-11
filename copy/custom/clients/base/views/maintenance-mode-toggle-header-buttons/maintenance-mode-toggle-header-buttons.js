({
    extendsFrom: 'ConfigHeaderButtonsView',

    initialize: function(options) {
        this._super('initialize', [options]);
    },

    cancelConfig: function() {
        this._super('cancelConfig');
        app.router.navigate(this.module, {trigger: true});
    },

    showSavedConfirmation: function(onClose) {
        onClose = onClose || function() {};
        var isOn = !!document.getElementById('maintenance_on')?.checked;
        var msgKey = isOn ? 'LBL_MAINT_MODE_CONFIG_ON' : 'LBL_MAINT_MODE_CONFIG_OFF';

        var alert = app.alert.show('maintenance_mode_save', {
            level: 'success',
            title: app.lang.get('LBL_MAINTENANCE_MODE_HEADER', 'Administration') + ':',
            messages: app.lang.get(msgKey, 'Administration'),
            autoClose: true,
            autoCloseDelay: 4000,
            onAutoClose: _.bind(function() {
                alert.getCloseSelector().off();
                onClose();
            })
        });
        var $close = alert.getCloseSelector();
        $close.on('click', onClose);
        app.accessibility.run($close, 'click');
    },

    _saveConfig: function() {
        var self = this;
        var isOn = !!document.getElementById('maintenance_on')?.checked;
        var payload = { status: isOn ? 'on' : 'off' };

        app.api.call('update', self._getSaveConfigURL(), payload, {
            success: function(data) {
                self.showSavedConfirmation();
                if (app.drawer.count()) {
                    app.drawer.close(self.context, self.context.get('model'));
                    app.sync();
                }
                app.router.navigate(self.module, {trigger: true});
            },
            error: function() {
                self.getField('save_button').setDisabled(false);
            }
        });
    },

    _getSaveConfigURL: function() {
        return app.api.buildURL('Administration/MaintenanceMode');
    }
});
