<?php

return [
    'notification' => [
        'title' => '直运已更新',
        'body'  => '直运已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '直运单已删除',
                    'body'  => '直运已成功删除。',
                ],

                'error' => [
                    'title' => '直运单无法删除',
                    'body'  => '该直运单正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
