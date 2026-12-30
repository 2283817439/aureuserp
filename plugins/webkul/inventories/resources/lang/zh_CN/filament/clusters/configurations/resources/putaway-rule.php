<?php

return [
    'navigation' => [
        'title' => '上架规则',
        'group' => '仓库管理',
    ],

    'form' => [
        'fields' => [
            'in-location'          => '产品到货时',
            'product'              => '产品',
            'product-placeholder'  => '全部产品',
            'category'             => '产品类别',
            'category-placeholder' => '全部类别',
            'storage-category'     => '存储类别',
            'out-location'         => '存入',
            'sub-location'         => '子库位',
            'company'              => '公司',
        ],
    ],

    'table' => [
        'columns' => [
            'in-location'      => '产品到货时',
            'product'          => '产品',
            'category'         => '产品类别',
            'storage-category' => '存储类别',
            'out-location'     => '存入',
            'sub-location'     => '子库位',
            'company'          => '公司',
            'deleted-at'       => '删除时间',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '上架规则已更新',
                    'body'  => '上架规则已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '上架规则已恢复',
                    'body'  => '上架规则已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '上架规则已删除',
                    'body'  => '上架规则已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'error' => [
                        'title' => '上架规则无法删除',
                        'body'  => '该上架规则被其他记录引用，无法永久删除。',
                    ],

                    'success' => [
                        'title' => '上架规则已永久删除',
                        'body'  => '上架规则已成功永久删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '上架规则已恢复',
                    'body'  => '这些上架规则已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '上架规则已删除',
                    'body'  => '这些上架规则已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'error' => [
                        'title' => '上架规则无法删除',
                        'body'  => '部分上架规则因被其他记录引用而无法永久删除。',
                    ],

                    'success' => [
                        'title' => '上架规则已永久删除',
                        'body'  => '这些上架规则已成功永久删除。',
                    ],
                ],
            ],
        ],
    ],
];
