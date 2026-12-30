<?php

return [
    'notification' => [
        'title' => '内部调拨已更新',
        'body'  => '内部调拨已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '内部调拨已删除',
                    'body'  => '内部调拨已成功删除。',
                ],

                'error' => [
                    'title' => '内部调拨无法删除',
                    'body'  => '该内部调拨正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
