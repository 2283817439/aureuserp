<?php

return [
    'notification' => [
        'title' => '入库单已更新',
        'body'  => '入库单已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '入库单已删除',
                    'body'  => '入库单已成功删除。',
                ],

                'error' => [
                    'title' => '入库单无法删除',
                    'body'  => '该入库单正在使用，无法删除。',
                ],
            ],
        ],
    ],
];
