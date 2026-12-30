<?php

return [
    'title' => '工时表',

    'navigation' => [
        'title' => '工时表',
    ],

    'global-search' => [
        'project' => '项目',
        'task'    => '任务',
        'date'    => '日期',
    ],

    'form' => [
        'date'                   => '日期',
        'employee'               => '员工',
        'project'                => '项目',
        'task'                   => '任务',
        'description'            => '描述',
        'time-spent'             => '耗时',
        'time-spent-helper-text' => '耗时（小时）（例如 1.5 小时表示 1 小时 30 分钟）',
    ],

    'table' => [
        'columns' => [
            'date'        => '日期',
            'employee'    => '员工',
            'project'     => '项目',
            'task'        => '任务',
            'description' => '描述',
            'time-spent'  => '耗时',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
        ],

        'groups' => [
            'date'       => '日期',
            'employee'   => '员工',
            'project'    => '项目',
            'task'       => '任务',
            'creator'    => '创建人',
        ],

        'filters' => [
            'date-from'  => '起始日期',
            'date-until' => '截止日期',
            'employee'   => '员工',
            'project'    => '项目',
            'task'       => '任务',
            'creator'    => '创建人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '工时单已更新',
                    'body'  => '工时单已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工时单已删除',
                    'body'  => '工时单已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '工时表已删除',
                    'body'  => '这些工时表已成功删除。',
                ],
            ],
        ],
    ],
];
