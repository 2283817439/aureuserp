<?php

return [
    'title' => '记账凭证',

    'navigation' => [
        'title' => '记账凭证',
    ],

    'record-sub-navigation' => [
        'payment' => '付款',
    ],

    'global-search' => [
        'number'   => '编号',
        'partner'  => '合作伙伴',
        'date'     => '发票日期',
        'due-date' => '发票到期日',
    ],

    'form' => [
        'section' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'reference'       => '编号',
                    'accounting-date' => '会计日期',
                    'journal'         => '日记账',
                ],
            ],
        ],

        'tabs' => [
            'lines' => [
                'title' => '日记账分录行',

                'repeater' => [
                    'title'       => '项目',
                    'add-item'    => '添加项目',

                    'columns' => [
                        'account'                  => '科目',
                        'partner'                  => '合作伙伴',
                        'label'                    => '标签',
                        'amount-currency'          => '金额（货币）',
                        'currency'                 => '货币',
                        'taxes'                    => '税',
                        'debit'                    => '借方',
                        'credit'                   => '贷方',
                        'discount-amount-currency' => '折扣金额（货币）',
                    ],

                    'fields' => [
                        'account'                  => '科目',
                        'partner'                  => '合作伙伴',
                        'label'                    => '标签',
                        'amount-currency'          => '金额（货币）',
                        'currency'                 => '货币',
                        'taxes'                    => '税',
                        'debit'                    => '借方',
                        'credit'                   => '贷方',
                        'discount-amount-currency' => '折扣金额（货币）',
                    ],
                ],
            ],

            'other-information' => [
                'title'    => '其他信息',

                'fields' => [
                    'checked'                 => '已核对',
                    'company'                 => '公司',
                    'fiscal-position'         => '财政状况',
                    'fiscal-position-tooltip' => '税务立场用于根据客户所在地调整税项和科目。',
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
            'invoice-date' => '发票日期',
            'date'         => '日期',
            'number'       => '编号',
            'partner'      => '合作伙伴',
            'reference'    => '编号',
            'journal'      => '日记账',
            'company'      => '公司',
            'total'        => '合计',
            'state'        => '状态',
            'checked'      => '已核对',
        ],

        'summarizers' => [
            'total' => '合计',
        ],

        'groups' => [
            'partner'        => '合作伙伴',
            'journal'        => '日记账',
            'state'          => '状态',
            'payment-method' => '付款方式',
            'date'           => '日期',
            'invoice-date'   => '发票日期',
            'company'        => '公司',
        ],

        'filters' => [
            'number'                       => '编号',
            'invoice-partner-display-name' => '发票合作伙伴显示名称',
            'invoice-date'                 => '发票日期',
            'invoice-due-date'             => '发票到期日',
            'invoice-origin'               => '发票来源',
            'reference'                    => '编号',
            'created-at'                   => '创建时间',
            'updated-at'                   => '更新时间',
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
                    'number'          => '编号',
                    'reference'       => '编号',
                    'accounting-date' => '会计日期',
                    'journal'         => '日记账',
                ],
            ],
        ],

        'tabs' => [
            'lines' => [
                'title' => '日记账分录行',

                'repeater' => [
                    'entries' => [
                        'account'  => '科目',
                        'partner'  => '合作伙伴',
                        'label'    => '标签',
                        'currency' => '货币',
                        'taxes'    => '税',
                        'debit'    => '借方',
                        'credit'   => '贷方',
                    ],
                ],
            ],

            'other-information' => [
                'title' => '其他信息',

                'fieldset' => [
                    'accounting' => [
                        'title' => '会计',

                        'entries' => [
                            'company'         => '公司',
                            'fiscal-position' => '财政状况',
                            'checked'         => '已核对',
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
