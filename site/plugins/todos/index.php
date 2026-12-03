<?php

Kirby::plugin(
    name: 'yourname/todos',
    extends: [
        'areas' => [
            'todos' => fn() => [
                // ... other code for the custom Panel area
                'drawers' => [
                    'todo.update' => [
                        'pattern' => 'todos/update',
                        'load' => fn() => [
                            'component' => 'k-form-drawer',
                            'props' => [
                                'title' => 'Edit todo',
                                'icon' => 'check',
                                'fields' => [
                                    'note' => ['label' => 'Note', 'type' => 'info', 'theme' => 'negative', 'text' => 'Demo only, it does nothing.'],
                                    'text' => ['label' => 'Todo', 'type' => 'text'],
                                    'notes' => ['label' => 'Notes', 'type' => 'textarea'],
                                ],
                                'value' => []
                            ]
                        ],
                    ]
                ]
            ]
        ]
    ]
);