<?php

return [

    'form' => [
        'section' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'order'      => '收银台订单',
                    'ordered-at' => '日期',
                    'customer'   => '客户',
                    'cashier'    => '收银员',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title'   => '产品',
                'columns' => [
                    'product'            => '产品',
                    'lot'                => '批次/序列号',
                    'quantity'           => '数量',
                    'uom'                => '计量单位',
                    'unit-price'         => '单价',
                    'discount'           => '折扣 %',
                    'taxes'              => '税',
                    'tax-excluded'       => '不含税',
                    'tax-included'       => '含税',
                    'full-product-name'  => '完整产品名称',
                    'customer-note'      => '客户备注',
                    'total-cost'         => '总成本',
                    'margin'             => '毛利',
                    'margin-percent'     => '毛利率 (%)',
                    'refunded-quantity'  => '已退款数量',
                ],

                'actions' => [
                    'open-product' => '打开产品',
                ],

                'summary' => [
                    'untaxed'  => '未含税金额',
                    'taxes'    => '税',
                    'rounding' => '舍入',
                    'total'    => '合计',
                    'paid'     => '已付款',
                    'change'   => '更改',
                ],
            ],

            'payments' => [
                'title'  => '付款',
                'add'    => '添加一行',
                'fields' => [
                    'paid-at'         => '日期',
                    'method'          => '付款方式',
                    'amount'          => '金额',
                    'card-type'       => '卡号（末 4 位）',
                    'card-brand'      => '银行卡品牌',
                    'cardholder-name' => '持卡人姓名',
                ],
            ],

            'extra-info' => [
                'title'  => '额外信息',
                'fields' => [
                    'receipt-number'  => '入库单号',
                    'tracking-number' => '跟踪编号',
                    'email'           => '电子邮箱',
                    'mobile'          => '手机',
                ],
            ],

            'notes' => [
                'title' => '通用备注',
            ],
        ],
    ],

    'infolist' => [
        'section' => [
            'general' => [
                'title'   => '通用',
                'entries' => [
                    'order'         => '收银台订单',
                    'customer'      => '客户',
                    'session'       => '会话',
                    'ordered-at'    => '下单时间',
                    'point-of-sale' => '收银台',
                ],
            ],
        ],

        'tabs' => [
            'order-line' => [
                'title'   => '订单明细行',
                'entries' => [
                    'product'    => '产品',
                    'quantity'   => '数量',
                    'unit-price' => '单价',
                    'taxes'      => '税',
                    'discount'   => '折扣 (%)',
                    'amount'     => '金额',
                ],
                'totals' => [
                    'untaxed' => '未含税金额',
                    'taxes'   => '税',
                    'total'   => '总金额',
                    'margin'  => '毛利',
                ],
            ],

            'payments' => [
                'title'   => '付款',
                'entries' => [
                    'method'  => '付款方式',
                    'amount'  => '金额',
                    'paid-at' => '付款时间',
                ],
            ],

            'extra-info' => [
                'title'   => '额外信息',
                'entries' => [
                    'receipt-number'  => '入库单号',
                    'tracking-number' => '跟踪编号',
                    'email'           => '电子邮箱',
                    'mobile'          => '手机',
                ],
            ],

            'other-information' => [
                'title'   => '其他信息',
                'entries' => [
                    'reference'      => '编号',
                    'receipt-number' => '入库单号',
                    'operation'      => '操作',
                    'cashier'        => '收银员',
                    'paid'           => '已付款',
                    'change'         => '更改',
                ],
            ],
        ],
    ],
    'navigation' => [
        'title' => '订单',
        'group' => '收银台',
    ],

    'table' => [
        'columns' => [
            'name'                 => '订单编号',
            'reference'            => '入库单号',
            'session'              => '会话',
            'config'               => '收银台',
            'partner'              => '客户',
            'ordered-at'           => '日期',
            'amount-total'         => '合计',
            'amount-paid'          => '已付款',
            'user'                 => '收银员',
            'has-failed-operation' => '操作失败',
            'is-invoiced'          => '已开票',
            'is-edited'            => '已编辑',
            'tracking-number'      => '跟踪编号',
            'state'                => '状态',
        ],

        'groups' => [
            'session'    => '会话',
            'config'     => '收银台',
            'state'      => '状态',
            'ordered-at' => '下单时间',
        ],

        'filters' => [
            'state'   => '状态',
            'session' => '会话',
            'config'  => '收银台',
        ],
    ],
];
