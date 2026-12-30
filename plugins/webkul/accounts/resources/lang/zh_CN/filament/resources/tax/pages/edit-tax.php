<?php

return [
    'notification' => [
        'title' => '税已更新',
        'body'  => '税已成功更新。',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '税已删除',
                    'body'  => '税已成功删除。',
                ],

                'error' => [
                    'title' => '税无法删除',
                    'body'  => '该税正在使用中，无法删除。',
                ],

                'invalid-repartition-lines' => [
                    'title' => '无效的分摊行',
                ],
            ],
        ],
    ],
];
