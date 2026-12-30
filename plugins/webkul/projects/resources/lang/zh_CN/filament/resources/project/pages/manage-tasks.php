<?php

return [
    'title' => '任务',

    'header-actions' => [
        'create' => [
            'label' => '新建任务',
        ],
    ],

    'table' => [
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

    'tabs' => [
        'open-tasks'       => '待办任务',
        'my-tasks'         => '我的任务',
        'unassigned-tasks' => '未分配任务',
        'closed-tasks'     => '已关闭任务',
        'starred-tasks'    => '星标任务',
        'archived-tasks'   => '已归档任务',
    ],
];
