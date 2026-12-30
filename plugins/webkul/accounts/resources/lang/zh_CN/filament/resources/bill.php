<?php

return [
    'title' => '发票',

    'navigation' => [
        'title' => '发票',
        'group' => '发票',
    ],

    'global-search' => [
        'vendor'   => '供应商',
        'date'     => '日期',
        'due-date' => '到期日',
    ],

    'form' => [
        'section' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'vendor-bill'       => '供应商账单',
                    'vendor'            => '供应商',
                    'bill-date'         => '供应商账单日期',
                    'bill-reference'    => '供应商账单编号',
                    'accounting-date'   => '会计日期',
                    'payment-reference' => '付款编号',
                    'recipient-bank'    => '收款银行',
                    'due-date'          => '到期日',
                    'payment-term'      => '付款条件',
                    'journal'           => '日记账',
                    'currency'          => '货币',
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

                        'columns' => [
                            'product'             => '产品',
                            'quantity'            => '数量',
                            'unit'                => '单位',
                            'taxes'               => '税',
                            'discount-percentage' => '折扣 (%)',
                            'unit-price'          => '单价',
                            'sub-total'           => '小计',
                        ],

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
                            'company'                 => '公司',
                            'incoterm'                => '国际贸易术语',
                            'incoterm-location'       => '国际贸易术语地点',
                            'payment-method'          => '付款方式',
                            'fiscal-position'         => '财政状况',
                            'fiscal-position-tooltip' => '税务立场用于根据客户所在地调整税项和科目。',
                            'cash-rounding'           => '现金舍入方式',
                            'cash-rounding-tooltip'   => '指定该货币可现金支付的最小单位。',
                            'auto-post'               => '自动过账',
                            'checked'                 => '已核对',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
    ],

    'table' => [
        'total'   => '合计',
        'columns' => [
            'number'           => '编号',
            'state'            => '状态',
            'vendor'           => '供应商',
            'bill-date'        => '供应商账单日期',
            'checked'          => '已核对',
            'accounting-date'  => '会计',
            'due-date'         => '到期日',
            'source-document'  => '源单据',
            'reference'        => '编号',
            'sales-person'     => '销售员',
            'tax-excluded'     => '不含税',
            'tax'              => '税',
            'total'            => '合计',
            'amount-due'       => '应付金额',
            'bill-currency'    => '供应商账单货币',
        ],

        'summarizers' => [
            'total' => '合计',
        ],

        'groups' => [
            'name'                         => '名称',
            'bill-partner-display-name'    => '供应商账单合作伙伴显示名称',
            'bill-date'                    => '供应商账单日期',
            'checked'                      => '已核对',
            'date'                         => '日期',
            'bill-due-date'                => '供应商账单到期日期',
            'bill-origin'                  => '供应商账单来源',
            'sales-person'                 => '销售员',
            'currency'                     => '货币',
            'created-at'                   => '创建时间',
            'updated-at'                   => '更新时间',
        ],

        'filters' => [
            'number'                    => '编号',
            'bill-partner-display-name' => '供应商账单合作伙伴显示名称',
            'bill-date'                 => '供应商账单日期',
            'bill-due-date'             => '供应商账单到期日期',
            'bill-origin'               => '供应商账单来源',
            'reference'                 => '编号',
            'payment-reference'         => '付款编号',
            'narration'                 => '摘要',
            'partner'                   => '合作伙伴',
            'journal'                   => '日记账',
            'fiscal-position'           => '财政状况',
            'currency'                  => '货币',
            'company'                   => '公司',
            'date'                      => '会计日期',
            'delivery-date'             => '出库日期',
            'amount-untaxed'            => '未含税金额',
            'amount-tax'                => '税额',
            'amount-total'              => '总金额',
            'amount-residual'           => '应付金额',
            'checked'                   => '已核对',
            'posted-before'             => '已过账',
            'is-move-sent'              => '已发送',
            'created-at'                => '创建时间',
            'updated-at'                => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '付款已删除',
                    'body'  => '付款已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '付款已删除',
                    'body'  => '付款已成功删除。',
                ],
            ],
        ],

        'toolbar-actions' => [
            'export' => [
                'label' => '导出',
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
                    'journal'           => '日记账',
                    'currency'          => '货币',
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
                            'company'           => '公司',
                            'incoterm'          => '国际贸易术语',
                            'incoterm-location' => '国际贸易术语地点',
                            'payment-method'    => '付款方式',
                            'checked'           => '已核对',
                            'fiscal-position'   => '财政状况',
                            'cash-rounding'     => '现金舍入方式',
                            'checked'           => '已核对',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],

            'journal-items' => [
                'title' => '日记账分录行',

                'repeater' => [
                    'entries' => [
                        'account'  => '科目',
                        'partner'  => '合作伙伴',
                        'label'    => '标签',
                        'due-date' => '到期日',
                        'currency' => '货币',
                        'taxes'    => '税',
                        'debit'    => '借方',
                        'credit'   => '贷方',
                    ],
                ],
            ],
        ],
    ],
];
