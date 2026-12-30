<?php

return [
    'title' => '付款',

    'form' => [
        'fields' => [
            'journal'                => '日记账',
            'amount'                 => '金额',
            'currency'               => '货币',
            'payment-method-line'    => '付款方式行',
            'payment-date'           => '付款日期',
            'recipient-bank-account' => '收款方银行账户',
            'communication'          => '备忘',
        ],
    ],

    'notifications' => [
        'payment-failed' => [
            'title' => '付款失败',
        ],
    ],
];
