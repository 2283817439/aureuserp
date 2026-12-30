<?php

return [
    'title' => '发票',

    'navigation' => [
        'title' => '发票',
        'group' => '发票',
    ],

    'form' => [
        'section' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'vendor-credit-note' => '供应商贷项通知单',
                    'vendor'             => '供应商',
                    'bill-date'          => '供应商账单日期',
                    'bill-reference'     => '供应商账单编号',
                    'accounting-date'    => '会计日期',
                    'payment-reference'  => '付款编号',
                    'recipient-bank'     => '收款银行',
                    'due-date'           => '到期日',
                    'payment-term'       => '付款条件',
                ],
            ],
        ],

        'tabs' => [
            'invoice-lines' => [
                'title' => '发票明细行',

                'repeater' => [
                    'products' => [
                        'title'       => '产品',
                        'add-product' => '添加产品',

                        'fields' => [
                            'product'             => '产品',
                            'quantity'            => '数量',
                            'unit'                => '单位',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'sub-total'           => '小计',
                        ],
                    ],
                ],
            ],

            'other-information' => [
                'title'    => '其他信息',
                'fieldset' => [
                    'accounting' => [
                        'title' => '会计',

                        'fields' => [
                            'incoterm'          => '国际贸易术语',
                            'incoterm-location' => '国际贸易术语地点',
                        ],
                    ],

                    'secured' => [
                        'title'  => '已保障',
                        'fields' => [
                            'payment-method' => '付款方式',
                            'auto-post'      => '自动过账',
                            'checked'        => '已核对',
                        ],
                    ],

                    'additional-information' => [
                        'title'  => '附加信息',
                        'fields' => [
                            'company'  => '公司',
                            'currency' => '货币',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
    ],

    'infolist' => [
        'section' => [
            'general' => [
                'title'   => '通用',
                'entries' => [
                    'vendor-invoice'    => '供应商发票',
                    'vendor'            => '供应商',
                    'bill-date'         => '供应商账单日期',
                    'bill-reference'    => '供应商账单编号',
                    'accounting-date'   => '会计日期',
                    'payment-reference' => '付款编号',
                    'recipient-bank'    => '收款银行',
                    'due-date'          => '到期日',
                    'payment-term'      => '付款条件',
                ],
            ],
        ],

        'tabs' => [
            'invoice-lines' => [
                'title' => '发票明细行',

                'repeater' => [
                    'products' => [
                        'title'       => '产品',
                        'add-product' => '添加产品',

                        'entries' => [
                            'product'             => '产品',
                            'quantity'            => '数量',
                            'unit'                => '单位',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'sub-total'           => '小计',
                        ],
                    ],
                ],
            ],

            'other-information' => [
                'title'    => '其他信息',
                'fieldset' => [
                    'accounting' => [
                        'title' => '会计',

                        'entries' => [
                            'incoterm'          => '国际贸易术语',
                            'incoterm-location' => '国际贸易术语地点',
                        ],
                    ],

                    'secured' => [
                        'title'   => '已保障',
                        'entries' => [
                            'payment-method' => '付款方式',
                            'auto-post'      => '自动过账',
                            'checked'        => '已核对',
                        ],
                    ],

                    'additional-information' => [
                        'title'   => '附加信息',
                        'entries' => [
                            'company'  => '公司',
                            'currency' => '货币',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
    ],
];
