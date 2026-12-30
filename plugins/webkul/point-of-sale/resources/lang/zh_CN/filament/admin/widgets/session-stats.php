<?php

return [
    'stats' => [
        'open-sessions' => [
            'label'       => '未结会话',
            'description' => '仍在柜台上的会话',
        ],

        'orders' => [
            'label'       => '订单',
            'description' => '所选期间内已结清的订单',
        ],

        'revenue' => [
            'label'       => '收入',
            'description' => '所选期间已结算订单合计',
        ],

        'failed-operations' => [
            'label'       => '失败的操作',
            'description' => '库存移动需要关注的订单',
        ],
    ],
];
