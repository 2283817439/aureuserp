<?php

return [
    'label' => '取消',

    'action' => [
        'notification' => [
            'warning' => [
                'receipts' => [
                    'title' => '无法取消订单',
                    'body'  => '订单因已有完成的入库单而无法取消。',
                ],

                'bills' => [
                    'title' => '无法取消订单',
                    'body'  => '订单无法取消。必须先取消其关联的供应商账单。',
                ],
            ],

            'success' => [
                'title' => '订单已取消',
                'body'  => '订单已成功取消。',
            ],
        ],
    ],
];
