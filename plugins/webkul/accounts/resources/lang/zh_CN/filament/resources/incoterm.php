<?php

return [
    'form' => [
        'fields' => [
            'code' => '代码',
            'name' => '名称',
        ],
    ],

    'table' => [
        'columns' => [
            'code'       => '代码',
            'name'       => '名称',
            'created-by' => '创建人',
        ],

        'groups' => [
            'code' => '代码',
            'name' => '名称',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '国际贸易术语已更新',
                    'body'  => '贸易术语已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '国际贸易术语已删除',
                    'body'  => '贸易术语已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '国际贸易术语已恢复',
                    'body'  => '贸易术语已成功恢复。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '国际贸易术语已恢复',
                    'body'  => '贸易术语已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '国际贸易术语已删除',
                    'body'  => '贸易术语已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '国际贸易术语已强制删除',
                    'body'  => '贸易术语已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name' => '名称',
            'code' => '代码',
        ],
    ],
];
