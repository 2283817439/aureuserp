<?php

return [
    'navigation' => [
        'title' => '供应商价目表',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'vendor'                      => '供应商',
                    'vendor-product-name'         => '供应商产品名称',
                    'vendor-product-name-tooltip' => '供应商的产品名称将显示在询价单上。留空则使用内部产品名称。',
                    'vendor-product-code'         => '供应商产品编码',
                    'vendor-product-code-tooltip' => '供应商的产品代码将显示在询价单上。留空则使用内部代码。',
                    'delay'                       => '交货提前期（天）',
                    'delay-tooltip'               => '从采购订单确认到产品入库仓库的提前期（天）。调度程序用其自动规划采购订单。',
                ],
            ],

            'prices' => [
                'title'  => '价格',

                'fields' => [
                    'product'            => '产品',
                    'quantity'           => '数量',
                    'quantity-tooltip'   => '为获得指定价格向此供应商采购所需的最小数量。以供应商的产品计量单位表示，未设置时使用产品的默认计量单位。',
                    'unit-price'         => '单价',
                    'unit-price-tooltip' => '该供应商的产品每单位价格，以供应商的产品计量单位表示，未设置时使用产品的默认计量单位。',
                    'currency'           => '货币',
                    'valid-from'         => '生效起始日',
                    'valid-to'           => '生效截止日',
                    'discount'           => '折扣 (%)',
                    'company'            => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'vendor'              => '供应商',
            'vendor-product-name' => '供应商产品名称',
            'vendor-product-code' => '供应商产品编码',
            'delay'               => '交货提前期（天）',
            'product'             => '产品',
            'quantity'            => '数量',
            'unit-price'          => '单价',
            'currency'            => '货币',
            'valid-from'          => '生效起始日',
            'valid-to'            => '生效截止日',
            'discount'            => '折扣 (%)',
            'company'             => '公司',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
        ],

        'filters' => [
            'vendor'        => '按供应商筛选',
            'product'       => '按产品筛选',
            'currency'      => '按货币筛选',
            'company'       => '按公司筛选',
            'price-from'    => '最低价格',
            'price-to'      => '最高价格',
            'min-qty-from'  => '最小数量（从）',
            'min-qty-to'    => '最小数量（至）',
            'starts-from'   => '有效起始日期',
            'ends-before'   => '有效截止日期',
            'created-from'  => '创建来源',
            'created-until' => '创建截止',
        ],

        'groups' => [
            'vendor'     => '供应商',
            'product'    => '产品',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '供应商价格已删除',
                        'body'  => '供应商价格已成功删除。',
                    ],

                    'error' => [
                        'title' => '供应商价格无法删除',
                        'body'  => '该供应商价格正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '供应商价格已删除',
                        'body'  => '这些供应商价格已成功删除。',
                    ],

                    'error' => [
                        'title' => '供应商价格无法删除',
                        'body'  => '这些供应商价格正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'entries' => [
                    'vendor'                      => '供应商',
                    'vendor-product-name'         => '供应商产品名称',
                    'vendor-product-name-tooltip' => '供应商的产品名称将显示在询价单上。留空则使用内部产品名称。',
                    'vendor-product-code'         => '供应商产品编码',
                    'vendor-product-code-tooltip' => '供应商的产品代码将显示在询价单上。留空则使用内部代码。',
                    'delay'                       => '交货提前期（天）',
                    'delay-tooltip'               => '从采购订单确认到产品入库仓库的提前期（天）。调度程序用其自动规划采购订单。',
                ],
            ],

            'record-information' => [
                'title'  => '记录信息',

                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],

            'prices' => [
                'title'  => '价格',

                'entries' => [
                    'product'            => '产品',
                    'quantity'           => '数量',
                    'quantity-tooltip'   => '为获得指定价格向此供应商采购所需的最小数量。以供应商的产品计量单位表示，未设置时使用产品的默认计量单位。',
                    'unit-price'         => '单价',
                    'unit-price-tooltip' => '该供应商的产品每单位价格，以供应商的产品计量单位表示，未设置时使用产品的默认计量单位。',
                    'currency'           => '货币',
                    'valid-from'         => '生效起始日',
                    'valid-to'           => '生效截止日',
                    'discount'           => '折扣 (%)',
                    'company'            => '公司',
                ],
            ],
        ],
    ],
];
