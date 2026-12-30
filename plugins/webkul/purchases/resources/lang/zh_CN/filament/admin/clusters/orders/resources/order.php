<?php

return [
    'global-search' => [
        'vendor'    => '供应商',
        'reference' => '编号',
        'amount'    => '金额',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'vendor'                   => '供应商',
                    'vendor-reference'         => '供应商编号',
                    'vendor-reference-tooltip' => '供应商提供的销售订单或投标编号。收货时用于匹配，因为该编号通常包含在供应商的送货单中。',
                    'agreement'                => '协议',
                    'currency'                 => '货币',
                    'confirmation-date'        => '确认日期',
                    'order-deadline'           => '订单截止日期',
                    'expected-arrival'         => '预期到达',
                    'confirmed-by-vendor'      => '供应商已确认',
                    'deliver-to'               => '交付至',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => '产品',

                'repeater' => [
                    'products' => [
                        'title'            => '产品',
                        'add-product-line' => '添加产品',

                        'fields' => [
                            'product'             => '产品',
                            'expected-arrival'    => '预期到达',
                            'quantity'            => '数量',
                            'received'            => '已收到',
                            'billed'              => '已开票',
                            'unit'                => '单位',
                            'packaging-qty'       => '包装数量',
                            'packaging'           => '包装',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'amount'              => '金额',
                        ],

                        'notifications' => [
                            'quantity-below-received' => [
                                'title' => '无法减少数量',
                                'body'  => '您无法将数量减少到已收数量（:qty）以下。',
                            ],

                            'blanket-order-qty-limit' => [
                                'title' => '数量超过总括订单限额',
                                'body'  => '产品数量（:product_qty）超过框架订单的可用数量（:available_qty）。',
                            ],
                        ],

                        'columns' => [
                            'product'             => '产品',
                            'expected-arrival'    => '预期到达',
                            'quantity'            => '数量',
                            'received'            => '已收到',
                            'billed'              => '已开票',
                            'unit'                => '单位',
                            'packaging-qty'       => '包装数量',
                            'packaging'           => '包装',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'amount'              => '金额',
                        ],

                        'delete-action' => [
                            'error' => [
                                'title' => '无法删除产品',
                                'body'  => '无法从已确认的采购订单中删除产品。',
                            ],
                        ],

                        'actions' => [
                            'open-product' => [
                                'tooltip' => '打开产品',
                            ],
                        ],
                    ],

                    'section' => [
                        'title' => '添加章节',

                        'fields' => [],
                    ],

                    'note' => [
                        'title' => '添加备注',

                        'fields' => [],
                    ],
                ],
            ],

            'additional' => [
                'title' => '附加信息',

                'fields' => [
                    'buyer'             => '买家',
                    'company'           => '公司',
                    'source-document'   => '源单据',
                    'incoterm'          => '国际贸易术语',
                    'incoterm-tooltip'  => '国际贸易术语（Incoterms）是一套用于全球交易的标准化贸易术语，用于界定买卖双方的责任。',
                    'incoterm-location' => '国际贸易术语地点',
                    'payment-term'      => '付款条件',
                    'fiscal-position'   => '财政状况',
                ],
            ],

            'terms' => [
                'title' => '条款和条件',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'favorite'         => '收藏',
            'priority'         => '优先级',
            'vendor-reference' => '供应商编号',
            'reference'        => '编号',
            'vendor'           => '供应商',
            'buyer'            => '买家',
            'company'          => '公司',
            'order-deadline'   => '订单截止日期',
            'source-document'  => '源单据',
            'untaxed-amount'   => '未含税金额',
            'total-amount'     => '总金额',
            'status'           => '状态',
            'billing-status'   => '开票状态',
            'receipt-status'   => '入库单状态',
            'currency'         => '货币',
        ],

        'groups' => [
            'vendor'     => '供应商',
            'buyer'      => '买家',
            'state'      => '状态',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'status'           => '状态',
            'vendor-reference' => '供应商编号',
            'reference'        => '编号',
            'untaxed-amount'   => '未含税金额',
            'total-amount'     => '总金额',
            'order-deadline'   => '订单截止日期',
            'vendor'           => '供应商',
            'buyer'            => '买家',
            'company'          => '公司',
            'payment-term'     => '付款条件',
            'incoterm'         => '国际贸易术语',
            'status'           => '状态',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '订单已删除',
                        'body'  => '订单已成功删除。',
                    ],

                    'error' => [
                        'title' => '订单无法删除',
                        'body'  => '该订单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '订单已删除',
                        'body'  => '这些订单已成功删除。',
                    ],

                    'error' => [
                        'title' => '订单无法删除',
                        'body'  => '这些订单正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'summary' => [
        'tax' => '税',
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'purchase-order'           => '采购订单',
                    'vendor'                   => '供应商',
                    'vendor-reference'         => '供应商编号',
                    'vendor-reference-tooltip' => '供应商提供的销售订单或投标编号。收货时用于匹配，因为该编号通常包含在供应商的送货单中。',
                    'agreement'                => '协议',
                    'currency'                 => '货币',
                    'confirmation-date'        => '确认日期',
                    'order-deadline'           => '订单截止日期',
                    'expected-arrival'         => '预期到达',
                    'confirmed-by-vendor'      => '供应商已确认',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => '产品',

                'repeater' => [
                    'products' => [
                        'title'            => '产品',
                        'add-product-line' => '添加产品',

                        'entries' => [
                            'product'             => '产品',
                            'expected-arrival'    => '预期到达',
                            'quantity'            => '数量',
                            'received'            => '已收到',
                            'billed'              => '已开票',
                            'unit'                => '单位',
                            'packaging-qty'       => '包装数量',
                            'packaging'           => '包装',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'amount'              => '金额',
                        ],
                    ],

                    'section' => [
                        'title' => '添加章节',
                    ],

                    'note' => [
                        'title' => '添加备注',
                    ],
                ],
            ],

            'additional' => [
                'title' => '附加信息',

                'entries' => [
                    'buyer'             => '买家',
                    'company'           => '公司',
                    'source-document'   => '源单据',
                    'incoterm'          => '国际贸易术语',
                    'incoterm-tooltip'  => '国际贸易术语（Incoterms）是一套用于全球交易的标准化贸易术语，用于界定买卖双方的责任。',
                    'incoterm-location' => '国际贸易术语地点',
                    'payment-term'      => '付款条件',
                    'fiscal-position'   => '财政状况',
                ],
            ],

            'terms' => [
                'title' => '条款和条件',
            ],
        ],
    ],
];
