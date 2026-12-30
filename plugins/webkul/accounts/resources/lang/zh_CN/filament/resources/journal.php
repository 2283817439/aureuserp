<?php

return [
    'form' => [
        'tabs' => [
            'journal-entries' => [
                'title' => '记账凭证',

                'field-set' => [
                    'accounting-information' => [
                        'title'  => '会计信息',
                        'fields' => [
                            'dedicated-credit-note-sequence' => '专用贷项通知单序列',
                            'dedicated-payment-sequence'     => '专用付款序列',
                            'sort-code-placeholder'          => '输入日记账编码',
                            'sort-code'                      => '排序',
                            'currency'                       => '货币',
                            'color'                          => '颜色',
                            'default-account'                => '默认科目',
                            'profit-account'                 => '利润科目',
                            'loss-account'                   => '亏损科目',
                            'suspense-account'               => '待处理账户',
                            'bank-account'                   => '银行账户',
                        ],
                    ],

                    'bank-account-number' => [
                        'title' => '银行账号',
                    ],
                ],
            ],

            'incoming-payments' => [
                'title'            => '收款',
                'add-action-label' => '添加明细行',

                'fields' => [
                    'payment-method'             => '付款方式',
                    'display-name'               => '显示名称',
                    'account-number'             => '未清收款账户',
                    'relation-notes'             => '关系备注',
                    'relation-notes-placeholder' => '填写关系详情',
                ],
            ],

            'outgoing-payments' => [
                'title'            => '付款',
                'add-action-label' => '添加明细行',

                'fields' => [
                    'payment-method'             => '付款方式',
                    'display-name'               => '显示名称',
                    'account-number'             => '未清付款账户',
                    'relation-notes'             => '关系备注',
                    'relation-notes-placeholder' => '填写关系详情',
                ],
            ],

            'advanced-settings' => [
                'title'  => '高级设置',

                'fields' => [
                    'allowed-accounts'       => '允许的科目',
                    'control-access'         => '控制访问权限',
                    'payment-communication'  => '付款附言',
                    'auto-check-on-post'     => '过账时自动检查',
                    'communication-type'     => '沟通类型',
                    'communication-standard' => '沟通标准',
                ],
            ],
        ],

        'general' => [
            'title' => '通用信息',

            'fields' => [
                'name'    => '名称',
                'type'    => '类型',
                'company' => '公司',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'type'       => '类型',
            'code'       => '代码',
            'currency'   => '货币',
            'created-by' => '创建人',
            'status'     => '状态',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '日记账已删除',
                        'body'  => '日记账已成功删除。',
                    ],

                    'error' => [
                        'title' => '日记账删除失败',
                        'body'  => '日记账因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '日记账已删除',
                        'body'  => '日记账已成功删除。',
                    ],

                    'error' => [
                        'title' => '日记账删除失败',
                        'body'  => '日记账因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'tabs' => [
            'journal-entries' => [
                'title' => '记账凭证',

                'field-set' => [
                    'accounting-information' => [
                        'title'   => '会计信息',

                        'entries' => [
                            'dedicated-credit-note-sequence' => '专用贷项通知单序列',
                            'dedicated-payment-sequence'     => '专用付款序列',
                            'sort-code-placeholder'          => '输入日记账编码',
                            'sort-code'                      => '排序',
                            'currency'                       => '货币',
                            'color'                          => '颜色',
                            'default-account'                => '默认科目',
                            'profit-account'                 => '利润科目',
                            'loss-account'                   => '亏损科目',
                            'suspense-account'               => '待处理账户',
                        ],
                    ],

                    'bank-account-number' => [
                        'title' => '银行账号',

                        'entries' => [
                            'account-number' => '银行账号',
                        ],
                    ],
                ],
            ],

            'incoming-payments' => [
                'title' => '收款',

                'entries' => [
                    'payment-method'             => '付款方式',
                    'display-name'               => '显示名称',
                    'account-number'             => '未清收款账户',
                    'relation-notes'             => '关系备注',
                    'relation-notes-placeholder' => '填写关系详情',
                ],
            ],

            'outgoing-payments' => [
                'title' => '付款',

                'entries' => [
                    'payment-method'             => '付款方式',
                    'display-name'               => '显示名称',
                    'account-number'             => '未清付款账户',
                    'relation-notes'             => '关系备注',
                    'relation-notes-placeholder' => '填写关系详情',
                ],
            ],

            'advanced-settings' => [
                'title'   => '高级设置',

                'allowed-accounts' => [
                    'title' => '允许的科目',

                    'entries' => [
                        'allowed-accounts'       => '允许的科目',
                        'control-access'         => '控制访问权限',
                        'auto-check-on-post'     => '过账时自动检查',
                    ],
                ],

                'payment-communication'  => [
                    'title' => '付款附言',

                    'entries' => [
                        'communication-type'     => '沟通类型',
                        'communication-standard' => '沟通标准',
                    ],
                ],
            ],
        ],

        'general' => [
            'title' => '通用信息',

            'entries' => [
                'name'    => '名称',
                'type'    => '类型',
                'company' => '公司',
            ],
        ],
    ],

];
