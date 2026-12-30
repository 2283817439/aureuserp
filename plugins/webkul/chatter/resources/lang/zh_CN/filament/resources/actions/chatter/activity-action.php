<?php

return [
    'setup' => [
        'title'               => '安排活动',
        'submit-action-title' => '排班',

        'form' => [
            'fields' => [
                'activity-plan' => '活动计划',
                'plan-date'     => '计划日期',
                'plan-summary'  => '计划摘要',
                'activity-type' => '活动类型',
                'due-date'      => '到期日',
                'summary'       => '摘要',
                'assigned-to'   => '指派给',
                'log-note'      => '日志备注',
            ],
        ],

        'actions' => [
            'notification' => [
                'success' => [
                    'title' => '活动已创建',
                    'body'  => '活动已创建。',
                ],

                'warning'  => [
                    'title' => '没有新文件',
                    'body'  => '所有文件均已上传。',
                ],

                'error' => [
                    'title' => '活动创建失败',
                    'body'  => '创建活动失败 ',
                ],
            ],
        ],
    ],
];
