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
                    'customer-invoice' => '客户贷项通知单',
                    'customer'         => '客户',
                    'invoice-date'     => '发票日期',
                    'due-date'         => '到期日',
                    'payment-term'     => '付款条件',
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
                    'invoice' => [
                        'title'  => '发票',
                        'fields' => [
                            'customer-reference' => '客户编号',
                            'sales-person'       => '销售员',
                            'payment-reference'  => '付款编号',
                            'recipient-bank'     => '收款银行',
                            'delivery-date'      => '出库日期',
                        ],
                    ],

                    'accounting' => [
                        'title' => '会计',

                        'fields' => [
                            'incoterm'          => '国际贸易术语',
                            'incoterm-location' => '国际贸易术语地点',
                            'payment-method'    => '付款方式',
                            'auto-post'         => '自动过账',
                            'checked'           => '已核对',
                        ],
                    ],

                    'additional-information' => [
                        'title'  => '附加信息',
                        'fields' => [
                            'company'  => '公司',
                            'currency' => '货币',
                        ],
                    ],

                    'marketing' => [
                        'title'  => '营销',
                        'fields' => [
                            'campaign' => '营销活动',
                            'medium'   => '媒介',
                            'source'   => '来源',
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
                    'customer-invoice' => '客户贷项通知单',
                    'customer'         => '客户',
                    'invoice-date'     => '发票日期',
                    'due-date'         => '到期日',
                    'payment-term'     => '付款条件',
                ],
            ],
        ],

        'tabs' => [
            'invoice-lines' => [
                'title' => '发票明细行',

                'repeater' => [
                    'products' => [
                        'entries' => [
                            'product'             => '产品',
                            'quantity'            => '数量',
                            'unit'                => '计量单位',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'sub-total'           => '小计',
                            'total'               => '合计',
                        ],
                    ],
                ],
            ],

            'other-information' => [
                'title'    => '其他信息',
                'fieldset' => [
                    'invoice' => [
                        'title'   => '发票',
                        'entries' => [
                            'customer-reference' => '客户编号',
                            'sales-person'       => '销售员',
                            'payment-reference'  => '付款编号',
                            'recipient-bank'     => '收款银行',
                            'delivery-date'      => '出库日期',
                        ],
                    ],

                    'accounting' => [
                        'title' => '会计',

                        'fieldset' => [
                            'incoterm'          => '国际贸易术语',
                            'incoterm-location' => '国际贸易术语地点',
                            'payment-method'    => '付款方式',
                            'auto-post'         => '自动过账',
                            'checked'           => '已核对',
                        ],
                    ],

                    'additional-information' => [
                        'title'   => '附加信息',
                        'entries' => [
                            'company'  => '公司',
                            'currency' => '货币',
                        ],
                    ],

                    'marketing' => [
                        'title'   => '营销',
                        'entries' => [
                            'campaign' => '营销活动',
                            'medium'   => '媒介',
                            'source'   => '来源',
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
