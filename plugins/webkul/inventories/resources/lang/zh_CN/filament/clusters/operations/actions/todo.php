<?php

return [
    'label' => '标记为待办',

    'notification' => [
        'warning' => [
            'title' => '入库单无库存移动',
            'body'  => '该入库单没有可标记为待办的库存移动。',
        ],

        'success' => [
            'title' => '入库单已标记为待办',
            'body'  => '入库单已成功标记为待办。',
        ],
    ],
];
