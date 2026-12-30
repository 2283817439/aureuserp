<?php

return [
    'navigation' => [
        'title' => '银行',
        'group' => '银行账户',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'  => '名称',
                    'code'  => '银行标识代码',
                    'email' => '电子邮箱',
                    'phone' => '电话',
                ],
            ],

            'address' => [
                'title' => '地址',

                'fields' => [
                    'address' => '地址',
                    'city'    => '城市',
                    'street1' => '地址第 1 行',
                    'street2' => '地址第 2 行',
                    'state'   => '状态',
                    'zip'     => '邮编',
                    'country' => '国家',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'           => '名称',
            'code'           => '银行标识代码',
            'country'        => '国家',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
            'deleted-at'     => '删除时间',
        ],

        'groups' => [
            'country'               => '国家',
            'created-at'            => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '银行已更新',
                    'body'  => '银行已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '银行已恢复',
                    'body'  => '银行已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '银行已删除',
                    'body'  => '银行已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '银行已彻底删除',
                    'body'  => '银行已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '银行已恢复',
                    'body'  => '银行已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '银行已删除',
                    'body'  => '银行已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '银行已彻底删除',
                    'body'  => '银行已成功强制删除。',
                ],
            ],
        ],
    ],
];
