<?php

return [
    'form' => [
        'sections' => [
            'fields' => [
                'company'            => '公司',
                'country'            => '国家',
                'name'               => '名称',
                'preceding-subtotal' => '前置小计',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'company'            => '公司',
            'country'            => '国家',
            'created-by'         => '创建人',
            'name'               => '名称',
            'preceding-subtotal' => '前置小计',
            'created-at'         => '创建时间',
            'updated-at'         => '更新时间',
        ],

        'groups' => [
            'name'       => '名称',
            'company'    => '公司',
            'country'    => '国家',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '税组已删除',
                        'body'  => '税组已成功删除。',
                    ],

                    'error' => [
                        'title' => '税组无法删除',
                        'body'  => '该税组正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '税组已删除',
                        'body'  => '这些税组已成功删除。',
                    ],

                    'error' => [
                        'title' => '税组无法删除',
                        'body'  => '这些税组正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'company'            => '公司',
                'country'            => '国家',
                'name'               => '名称',
                'preceding-subtotal' => '前置小计',
            ],
        ],
    ],
];
