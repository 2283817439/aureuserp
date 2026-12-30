<?php

return [
    'navigation' => [
        'title' => '入库单',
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
                        'title' => '入库单已删除',
                        'body'  => '入库单已成功删除。',
                    ],

                    'error' => [
                        'title' => '入库单无法删除',
                        'body'  => '该入库单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '入库单已删除',
                        'body'  => '这些入库单已成功删除。',
                    ],

                    'error' => [
                        'title' => '入库单无法删除',
                        'body'  => '这些入库单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],
];
