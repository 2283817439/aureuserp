<?php

return [
    'title' => '查看货币',

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '货币已删除',
                'body'  => '货币已成功删除。',

                'error' => [
                    'title' => '货币无法删除',
                    'body'  => '该货币正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
