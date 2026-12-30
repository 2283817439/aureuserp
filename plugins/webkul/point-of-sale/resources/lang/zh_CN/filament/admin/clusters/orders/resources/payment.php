<?php

return [
    'navigation' => [
        'title' => '付款',
        'group' => '收银台',
    ],

    'table' => [
        'columns' => [
            'order'           => '订单',
            'session'         => '会话',
            'payment-method'  => '方法',
            'amount'          => '金额',
            'partner'         => '客户',
            'is-change'       => '更改',
            'terminal-status' => '终端状态',
            'paid-at'         => '付款时间',
        ],

        'groups' => [
            'payment-method' => '方法',
            'session'        => '会话',
        ],

        'filters' => [
            'payment-method' => '方法',
            'session'        => '会话',
        ],
    ],
];
