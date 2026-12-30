<?php

return [
    'title' => '数量',

    'tabs' => [
        'internal-locations' => '内部库位',
        'transit-locations'  => '在途库位',
        'on-hand'            => '现有库存',
        'to-count'           => '待盘点',
        'to-apply'           => '待申请',
    ],

    'form' => [
        'fields' => [
            'product'          => '产品',
            'location'         => '库位',
            'package'          => '包装',
            'lot'              => '批次 / 序列号',
            'on-hand-qty'      => '现有数量',
            'storage-category' => '存储类别',
        ],
    ],

    'table' => [
        'columns' => [
            'product'           => '产品',
            'location'          => '库位',
            'lot'               => '批次 / 序列号',
            'storage-category'  => '存储类别',
            'quantity'          => '数量',
            'package'           => '包装',
            'on-hand'           => '现有数量',
            'unit'              => '单位',
            'reserved-quantity' => '预留数量',

            'on-hand-before-state-updated' => [
                'notification' => [
                    'title' => '数量已更新',
                    'body'  => '数量已成功更新。',
                ],
            ],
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
                        'body'  => '相同配置已有数量。请改为更新数量。',
                    ],
                ],
            ],
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '数量已删除',
                    'body'  => '数量已成功删除。',
                ],
            ],
        ],
    ],
];
