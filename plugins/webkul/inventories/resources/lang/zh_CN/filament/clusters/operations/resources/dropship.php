<?php

return [
    'navigation' => [
        'title' => '直运',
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
                        'title' => '直运单已删除',
                        'body'  => '直运已成功删除。',
                    ],

                    'error' => [
                        'title' => '直运单无法删除',
                        'body'  => '该直运单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '直运已删除',
                        'body'  => '直运已成功删除。',
                    ],

                    'error' => [
                        'title' => '直运无法删除',
                        'body'  => '直运因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],
];
