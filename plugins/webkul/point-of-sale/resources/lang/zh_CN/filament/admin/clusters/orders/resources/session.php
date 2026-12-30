<?php

return [

    'navigation' => [
        'title' => '会话',
        'group' => '收银台',
    ],

    'infolist' => [
        'section' => [
            'general' => [
                'title'   => '会话',
                'entries' => [
                    'session'          => '会话',
                    'opened-by'        => '开班人',
                    'point-of-sale'    => '收银台',
                    'opening-date'     => '开班日期',
                    'starting-balance' => '期初余额',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'                  => '会话 ID',
            'config'                => '收银台',
            'user'                  => '开班人',
            'started-at'            => '开班日期',
            'stopped-at'            => '关闭日期',
            'cash-balance-start'    => '期初余额',
            'cash-balance-end-real' => '期末余额',
            'cash-balance-end'      => '理论期末余额',
            'order-count'           => '订单',
            'total-payments-amount' => '付款',
            'cash-difference'       => '差异',
            'is-rescue'             => '救援',
            'has-failed-operations' => '失败的操作',
            'state'                 => '状态',
            'company'               => '公司',
        ],

        'groups' => [
            'config'     => '收银台',
            'state'      => '状态',
            'started-at' => '打开时间',
        ],

        'filters' => [
            'state'  => '状态',
            'config' => '收银台',
        ],
    ],
];
