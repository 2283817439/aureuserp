<?php

return [
    'notification' => [
        'title' => '出库单已更新',
        'body'  => '出库单已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '出库单已删除',
                    'body'  => '出库单已成功删除。',
                ],

                'error' => [
                    'title' => '出库单无法删除',
                    'body'  => '该出库单正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
