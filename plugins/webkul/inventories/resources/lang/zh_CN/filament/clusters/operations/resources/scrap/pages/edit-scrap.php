<?php

return [
    'notification' => [
        'title' => '报废已更新',
        'body'  => '报废已成功更新。',
    ],

    'header-actions' => [
        'validate' => [
            'label' => '验证',

            'notification' => [
                'warning' => [
                    'title' => '库存不足',
                    'body'  => '报废库存不足，无法验证。',
                ],

                'success' => [
                    'title' => '报废已标记为完成',
                    'body'  => '报废已成功标记为完成。',
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '报废已删除',
                    'body'  => '报废已成功删除。',
                ],

                'error' => [
                    'title' => '报废无法删除',
                    'body'  => '这些报废正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
