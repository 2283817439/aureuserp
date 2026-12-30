<?php

return [
    'notification' => [
        'title' => '订单已更新',
        'body'  => '订单已成功更新。',
    ],

    'header-actions' => [
        'confirm' => [
            'label' => '确认',
        ],

        'close' => [
            'label' => '关闭',
        ],

        'cancel' => [
            'label' => '取消',
        ],

        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '订单已删除',
                    'body'  => '订单已成功删除。',
                ],

                'error' => [
                    'title' => '订单无法删除',
                    'body'  => '该订单正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
