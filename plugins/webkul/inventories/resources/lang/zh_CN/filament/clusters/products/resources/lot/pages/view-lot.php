<?php

return [
    'header-actions' => [
        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '批次已删除',
                    'body'  => '批次已成功删除。',
                ],

                'error' => [
                    'title' => '批次无法删除',
                    'body'  => '该批次正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
