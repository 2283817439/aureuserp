<?php

return [
    'navigation' => [
        'title' => '存储类别',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'name'               => '名称',
                    'allow-new-products' => '允许新建产品',
                    'max-weight'         => '最大重量',
                    'company'            => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'               => '名称',
            'allow-new-products' => '允许新建产品',
            'max-weight'         => '最大重量',
            'company'            => '公司',
            'deleted-at'         => '删除时间',
            'created-at'         => '创建时间',
            'updated-at'         => '更新时间',
        ],

        'groups' => [
            'allow-new-products' => '允许新建产品',
            'created-at'         => '创建时间',
            'updated-at'         => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '存储类别已删除',
                    'body'  => '存储类别已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '存储类别已删除',
                    'body'  => '这些存储类别已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'entries' => [
                    'name'               => '名称',
                    'allow-new-products' => '允许新建产品',
                    'max-weight'         => '最大重量',
                    'company'            => '公司',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],
        ],
    ],
];
