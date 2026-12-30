<?php

return [
    'navigation' => [
        'title' => '内部调拨',
        'group' => '调拨',
    ],

    'global-search' => [
        'origin' => '来源',
    ],

    'table' => [
        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '内部调拨已删除',
                        'body'  => '内部调拨已成功删除。',
                    ],

                    'error' => [
                        'title' => '内部调拨无法删除',
                        'body'  => '该内部调拨正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '内部调拨已删除',
                        'body'  => '内部调拨已成功删除。',
                    ],

                    'error' => [
                        'title' => '内部调拨无法删除',
                        'body'  => '内部调拨因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],
];
