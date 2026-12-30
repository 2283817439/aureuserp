<?php

return [
    'title' => '任务',

    'navigation' => [
        'title' => '任务',
    ],

    'global-search' => [
        'project'   => '项目',
        'customer'  => '客户',
        'milestone' => '里程碑',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'title'             => '标题',
                    'title-placeholder' => '任务标题...',
                    'tags'              => '标签',
                    'name'              => '名称',
                    'color'             => '颜色',
                    'description'       => '描述',
                    'project'           => '项目',
                    'status'            => '状态',
                    'start_date'        => '开始日期',
                    'end_date'          => '结束日期',
                ],
            ],

            'additional' => [
                'title' => '附加信息',
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'project'                     => '项目',
                    'milestone'                   => '里程碑',
                    'milestone-hint-text'         => '通过将服务与销售订单行关联，在达到里程碑时自动交付服务。',
                    'name'                        => '名称',
                    'deadline'                    => '截止日期',
                    'is-completed'                => '是否已完成',
                    'customer'                    => '客户',
                    'assignees'                   => '受派人',
                    'allocated-hours'             => '已分配工时',
                    'allocated-hours-helper-text' => '以小时计（例如 1.5 小时表示 1 小时 30 分钟）',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'                  => 'ID',
            'priority'            => '优先级',
            'state'               => '状态',
            'new-state'           => '新建州/省',
            'update-state'        => '更新状态',
            'title'               => '标题',
            'project'             => '项目',
            'project-placeholder' => '私有任务',
            'milestone'           => '里程碑',
            'customer'            => '客户',
            'assignees'           => '受派人',
            'allocated-time'      => '已分配时间',
            'time-spent'          => '耗时',
            'time-remaining'      => '剩余时间',
            'progress'            => '进度',
            'deadline'            => '截止日期',
            'tags'                => '标签',
            'stage'               => '阶段',
        ],

        'groups' => [
            'state'      => '状态',
            'project'    => '项目',
            'milestone'  => '里程碑',
            'customer'   => '客户',
            'deadline'   => '截止日期',
            'stage'      => '阶段',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'title'             => '标题',
            'priority'          => '优先级',
            'low'               => '低',
            'high'              => '高',
            'state'             => '状态',
            'tags'              => '标签',
            'allocated-hours'   => '已分配工时',
            'total-hours-spent' => '总耗时（小时）',
            'remaining-hours'   => '剩余工时',
            'overtime'          => '加班',
            'progress'          => '进度',
            'deadline'          => '截止日期',
            'created-at'        => '创建时间',
            'updated-at'        => '更新时间',
            'assignees'         => '受派人',
            'customer'          => '客户',
            'project'           => '项目',
            'stage'             => '阶段',
            'milestone'         => '里程碑',
            'company'           => '公司',
            'creator'           => '创建人',
        ],

        'actions' => [
            'update-state' => [
                'modal-heading' => '更新任务状态',
            ],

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

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '任务已恢复',
                    'body'  => '这些任务已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '任务已删除',
                    'body'  => '这些任务已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '任务已强制删除',
                    'body'  => '这些任务已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'title'       => '标题',
                    'state'       => '状态',
                    'tags'        => '标签',
                    'priority'    => '优先级',
                    'description' => '描述',
                ],
            ],

            'project-information' => [
                'title' => '项目信息',

                'entries' => [
                    'project'   => '项目',
                    'milestone' => '里程碑',
                    'customer'  => '客户',
                    'assignees' => '受派人',
                    'deadline'  => '截止日期',
                    'stage'     => '阶段',
                ],
            ],

            'time-tracking' => [
                'title' => '工时跟踪',

                'entries' => [
                    'allocated-time'        => '已分配时间',
                    'time-spent'            => '耗时',
                    'time-spent-suffix'     => ' 小时',
                    'time-remaining'        => '剩余时间',
                    'time-remaining-suffix' => ' 小时',
                    'progress'              => '进度',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-at'   => '创建时间',
                    'created-by'   => '创建人',
                    'last-updated' => '最后更新',
                ],
            ],

            'statistics' => [
                'title' => '统计',

                'entries' => [
                    'sub-tasks'         => '子任务',
                    'timesheet-entries' => '工时表条目',
                ],
            ],
        ],
    ],
];
