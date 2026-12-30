<?php

return [
    'navigation' => [
        'title' => '数量',
        'group' => '调整',
    ],

    'form' => [
        'fields' => [
            'location'         => '库位',
            'product'          => '产品',
            'package'          => '包装',
            'lot'              => '批次 / 序列号',
            'counted-qty'      => '盘点数量',
            'scheduled-at'     => '计划时间',
            'storage-category' => '存储类别',
        ],
    ],

    'table' => [
        'columns' => [
            'location'           => '库位',
            'product'            => '产品',
            'product-category'   => '产品类别',
            'lot'                => '批次 / 序列号',
            'storage-category'   => '存储类别',
            'available-quantity' => '可用数量',
            'quantity'           => '数量',
            'package'            => '包装',
            'last-counted-at'    => '上次盘点时间',
            'on-hand'            => '现有数量',
            'uom'                => '计量单位',
            'counted'            => '盘点数量',
            'difference'         => '差异',
            'scheduled-at'       => '计划时间',
            'user'               => '用户',
            'company'            => '公司',

            'on-hand-before-state-updated' => [
                'notification' => [
                    'title' => '数量已更新',
                    'body'  => '数量已成功更新。',
                ],
            ],
        ],

        'groups' => [
            'product'          => '产品',
            'product-category' => '产品类别',
            'location'         => '库位',
            'storage-category' => '存储类别',
            'lot'              => '批次 / 序列号',
            'company'          => '公司',
            'package'          => '包装',
        ],

        'filters' => [
            'product'             => '产品',
            'uom'                 => '计量单位',
            'product-category'    => '产品类别',
            'location'            => '库位',
            'storage-category'    => '存储类别',
            'lot'                 => '批次 / 序列号',
            'company'             => '公司',
            'package'             => '包装',
            'on-hand-quantity'    => '现有数量',
            'difference-quantity' => '差异数量',
            'incoming-at'         => '入站时间',
            'scheduled-at'        => '计划时间',
            'user'                => '用户',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
            'company'             => '公司',
            'creator'             => '创建人',
        ],

        'header-actions' => [
            'create' => [
                'label' => '添加数量',

                'notification' => [
                    'title' => '数量已添加',
                    'body'  => '数量已成功添加。',
                ],

                'before' => [
                    'notification' => [
                        'title' => '数量已存在',
                        'body'  => '此配置的数量已存在。请改为更新现有数量。',
                    ],
                ],
            ],
        ],

        'actions' => [
            'apply' => [
                'label' => '应用',

                'notification' => [
                    'title' => '数量变更已应用',
                    'body'  => '数量变更已成功应用。',
                ],
            ],

            'clear' => [
                'label' => '清除',

                'notification' => [
                    'title' => '数量变更已清除',
                    'body'  => '数量变更已成功清除。',
                ],
            ],
        ],
    ],
];
