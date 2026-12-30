<?php

return [
    'model-label'        => '活动',
    'plural-model-label' => '活动',

    'navigation' => [
        'title' => '我的活动',
    ],

    'table' => [
        'columns' => [
            'due-date'      => '到期日',
            'due-status'    => '到期状态',
            'opportunity'   => '线索 / 商机',
            'customer'      => '客户',
            'activity-type' => '活动类型',
            'summary'       => '摘要',
            'assigned-to'   => '指派给',
            'stage'         => '阶段',
            'created-at'    => '创建时间',
        ],

        'groups' => [
            'activity-type' => '活动类型',
            'assigned-to'   => '指派给',
            'due-date'      => '到期日',
        ],

        'filters' => [
            'due-status'    => '到期',
            'activity-type' => '活动类型',
            'assigned-to'   => '指派给',
        ],

        'empty-state' => [
            'heading'     => '无活动',
            'description' => '使用安排活动，或商机上的时钟图标，规划您的下一步。',
        ],
    ],

    'actions' => [
        'schedule' => [
            'label' => '安排活动',

            'modal' => [
                'heading' => '安排活动',
                'submit'  => '排班',
            ],

            'form' => [
                'opportunity'   => '商机',
                'activity-type' => '活动类型',
                'due-date'      => '到期日',
                'summary'       => '摘要',
                'assigned-to'   => '指派给',
                'note'          => '备注',
            ],

            'notification' => [
                'success' => [
                    'title' => '活动已安排',
                    'body'  => '活动已安排在“:opportunity”上。',
                ],

                'forbidden' => [
                    'title' => '不允许',
                    'body'  => '您没有在此商机上安排活动的权限。',
                ],
            ],
        ],

        'open' => [
            'label' => '打开记录',
        ],

        'done' => [
            'label'             => '标记为完成',
            'bulk-notification' => '已将 :count 项活动标记为完成。',

            'modal' => [
                'heading' => '将活动标记为已完成',
                'submit'  => '已完成',
            ],

            'form' => [
                'feedback' => '反馈',
            ],

            'notification' => [
                'title' => '活动已完成',
                'body'  => '活动已标记为完成并记录在商机上。',
            ],
        ],

        'snooze' => [
            'label'        => '暂缓 :days 天',
            'notification' => '活动已推迟至 :date。',
        ],

        'reschedule' => [
            'label' => '重新安排',

            'modal' => [
                'heading' => '重新安排活动',
            ],

            'form' => [
                'due-date'    => '到期日',
                'summary'     => '摘要',
                'assigned-to' => '指派给',
            ],

            'notification' => [
                'title' => '活动已重新安排',
                'body'  => '活动已更新。',
            ],
        ],

        'cancel' => [
            'label'      => '取消活动',
            'bulk-label' => '取消活动',

            'modal' => [
                'heading' => '取消活动',
            ],

            'notification' => [
                'title' => '活动已取消',
                'body'  => '活动已移除。',
            ],
        ],
    ],
];
