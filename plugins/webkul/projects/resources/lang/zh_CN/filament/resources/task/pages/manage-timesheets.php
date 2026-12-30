<?php

return [
    'title' => '工时表',

    'form' => [
        'date'                   => '日期',
        'employee'               => '员工',
        'description'            => '描述',
        'time-spent'             => '耗时',
        'time-spent-helper-text' => '耗时（小时）（例如 1.5 小时表示 1 小时 30 分钟）',
    ],

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => '添加工时记录',

                'notification' => [
                    'title' => '工时单已创建',
                    'body'  => '工时单已成功创建。',
                ],
            ],
        ],

        'columns' => [
            'date'                   => '日期',
            'employee'               => '员工',
            'description'            => '描述',
            'time-spent'             => '耗时',
            'time-spent-on-subtasks' => '子任务耗时',
            'total-time-spent'       => '总耗时',
            'remaining-time'         => '剩余时间',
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
    ],
];
