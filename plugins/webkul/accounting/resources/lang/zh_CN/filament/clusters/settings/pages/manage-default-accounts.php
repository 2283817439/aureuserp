<?php

return [
    'title' => '管理默认账户',

    'setup' => [
        'action'       => '为此公司设置会计',
        'notice'       => '此公司尚未设置会计。使用上方「设置会计」创建其会计科目表、日记账和默认设置。',
        'notification' => [
            'title' => '会计已设置',
            'body'  => '已为该公司创建会计科目表、日记账和默认设置。',
        ],
    ],

    'form' => [
        'exchange-difference-entries' => [
            'label' => '汇兑差额分录',

            'fields' => [
                'journal' => [
                    'label' => '日记账',
                ],

                'gain' => [
                    'label' => '收益',
                ],

                'loss' => [
                    'label' => '损失',
                ],
            ],
        ],

        'bank-transfer-and-payments' => [
            'label' => '银行转账与付款',

            'fields' => [
                'bank-suspense-account' => [
                    'label' => '银行待处理科目',
                ],

                'transfer-account' => [
                    'label' => '调拨科目',
                ],
            ],
        ],

        'product-accounts' => [
            'label' => '产品科目',

            'fields' => [
                'income-account' => [
                    'label' => '收入科目',
                ],

                'expense-account' => [
                    'label' => '费用科目',
                ],
            ],
        ],
    ],
];
