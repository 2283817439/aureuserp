<?php

return [
    'label' => '关闭场次',

    'form' => [
        'fields' => [
            'cash-balance-end-real'             => '盘点现金',
            'cash-balance-end-real-helper-text' => '预期余额：:expected',
            'closing-notes'                     => '备注',
            'balancing-account'                 => '平衡科目',
            'balancing-account-helper-text'     => '仅在结账凭证不平衡时使用。',
        ],
    ],

    'notification' => [
        'unbalanced' => [
            'title' => '关账凭证不平衡',
        ],

        'success' => [
            'title' => '会话已关闭',
            'body'  => '会话已关闭。',
        ],
    ],
];
