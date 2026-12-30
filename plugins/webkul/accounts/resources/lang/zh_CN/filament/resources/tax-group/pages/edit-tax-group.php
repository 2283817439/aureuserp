<?php

return [
    'notification' => [
        'title' => '税组已更新',
        'body'  => '税组已成功更新。',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '税组已删除',
                    'body'  => '税组已成功删除。',
                ],

                'error' => [
                    'title' => '税组无法删除',
                    'body'  => '该税组正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
