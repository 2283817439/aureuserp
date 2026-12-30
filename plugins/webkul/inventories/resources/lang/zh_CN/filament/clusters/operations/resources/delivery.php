<?php

return [
    'navigation' => [
        'title' => '出库单',
        'group' => '调拨',
    ],

    'global-search' => [
        'partner' => '合作伙伴',
        'origin'  => '来源',
    ],

    'table' => [
        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '出库单已删除',
                        'body'  => '出库单已成功删除。',
                    ],

                    'error' => [
                        'title' => '出库单无法删除',
                        'body'  => '该出库单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '出库单已删除',
                        'body'  => '出库单已成功删除。',
                    ],

                    'error' => [
                        'title' => '出库单无法删除',
                        'body'  => '出库单因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],
];
