<?php

return [
    'navigation' => [
        'title' => '付款方式',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'                             => '名称',
                    'company'                          => '公司',
                    'terminal-type'                    => '集成',
                    'is-split-transaction'             => '识别客户',
                    'is-split-transaction-helper-text' => '为每笔付款在客户应收款上过账一条日记账分录。',
                    'is-active'                        => '启用',
                ],
            ],

            'accounting' => [
                'title' => '会计',

                'fields' => [
                    'journal'             => '日记账',
                    'journal-placeholder' => '留空以使用客户的应收账户',
                    'account-placeholder' => '留空以使用公司设置中的默认账户',
                    'receivable-account'  => '中间科目',
                    'outstanding-account' => '未清账户',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'                    => '名称',
                    'type'                    => '类型',
                    'terminal-type'           => '付款终端',
                    'journal-name'            => '日记账',
                    'receivableAccount-name'  => '应收科目',
                    'outstandingAccount-name' => '未清账户',
                    'is-cash-count'           => '钱箱中盘点金额',
                    'is-split-transaction'    => '拆分交易',
                    'is-active'               => '启用',
                    'company-name'            => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'               => '名称',
            'type'               => '类型',
            'journal'            => '日记账',
            'configs'            => 'POS',
            'terminal-type'      => '集成',
            'receivable-account' => '中间科目',
            'is-cash-count'      => '钱箱',
            'is-active'          => '启用',
            'company'            => '公司',
        ],

        'groups' => [
            'type'    => '类型',
            'company' => '公司',
        ],

        'filters' => [
            'type' => '类型',
        ],

        'record-actions' => [
            'restore' => [
                'notification' => [
                    'success' => [
                        'title' => '付款方式已恢复',
                        'body'  => '付款方式已恢复。',
                    ],
                ],
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '付款方式已删除',
                        'body'  => '付款方式已删除。',
                    ],
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '付款方式已永久删除',
                        'body'  => '付款方式已永久删除。',
                    ],

                    'error' => [
                        'title' => '付款方式无法删除',
                        'body'  => '该付款方式已有付款记录，无法永久删除。请改为将其归档。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '付款方式已永久删除',
                        'body'  => '所选付款方式已永久删除。',
                    ],

                    'error' => [
                        'title' => '付款方式无法删除',
                        'body'  => '一个或多个付款方式因已有付款而无法永久删除。请改为归档。',
                    ],
                ],
            ],
        ],
    ],

    'in-open-session' => [
        'title' => '付款方式使用中',
    ],
];
