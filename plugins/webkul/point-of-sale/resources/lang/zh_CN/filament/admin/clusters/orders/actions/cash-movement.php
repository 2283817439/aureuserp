<?php

return [
    'label' => '现金存入/取出',

    'form' => [
        'fields' => [
            'type'   => '类型',
            'amount' => '金额',
            'reason' => '原因',
        ],
    ],

    'notification' => [
        'success' => [
            'title' => '现金变动已记录',
            'body'  => '收银抽屉余额已更新。',
        ],
    ],
];
