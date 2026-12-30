<?php

return [
    'form' => [
        'partner' => '合作伙伴',
        'name'    => '名称',
        'email'   => '电子邮箱',
        'phone'   => '电话',
        'mobile'  => '手机',
        'type'    => '类型',
        'address' => '地址',
        'city'    => '城市',
        'street1' => '地址第 1 行',
        'street2' => '地址第 2 行',
        'state'   => '状态',
        'zip'     => '邮编',
        'code'    => '代码',
        'country' => '国家',
    ],

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => '添加地址',

                'notification' => [
                    'title' => '地址已创建',
                    'body'  => '地址已成功创建。',
                ],
            ],
        ],

        'columns' => [
            'type'    => '类型',
            'name'    => '联系人名称',
            'address' => '地址',
            'city'    => '城市',
            'street1' => '地址第 1 行',
            'street2' => '地址第 2 行',
            'state'   => '状态',
            'zip'     => '邮编',
            'country' => '国家',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '地址已更新',
                    'body'  => '地址已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '地址已删除',
                    'body'  => '地址已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '地址已删除',
                    'body'  => '地址已成功删除。',
                ],
            ],
        ],
    ],
];
