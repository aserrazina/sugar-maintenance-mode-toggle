<?php
$viewdefs['base']['layout']['maintenance-mode-toggle-drawer'] = [
    'components' => [
        [
            'layout' => [
                'type' => 'default',
                'name' => 'sidebar',
                'components' => [
                    [
                        'layout' => [
                            'type' => 'base',
                            'name' => 'main-pane',
                            'css_class' => 'main-pane span8 overflow-y-auto',
                            'components' => [
                                [
                                    'view' => 'maintenance-mode-toggle-header-buttons',
                                ],
                                [
                                    'view' => 'maintenance-mode-toggle-panel',
                                ],
                            ],
                        ],
                    ],
                    [
                        'layout' => [
                            'type' => 'base',
                            'name' => 'side-pane',
                            'components' => [],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
