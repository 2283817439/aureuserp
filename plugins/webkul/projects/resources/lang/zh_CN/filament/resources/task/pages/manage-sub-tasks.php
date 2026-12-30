<?php

return [
    'title' => '子任务',

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => '添加子任务',

                'notification' => [
                    'title' => '任务已创建',
                    'body'  => '任务已成功创建。',
                ],
            ],
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '任务已恢复',
                    'body'  => '任务已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '任务已删除',
                    'body'  => '任务已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '任务已强制删除',
                    'body'  => '任务已成功强制删除。',
                ],
            ],
        ],
    ],
];
