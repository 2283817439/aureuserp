<?php

return [
    'navigation' => [
        'title' => '项目',
    ],

    'global-search' => [
        'project-manager' => '项目经理',
        'customer'        => '客户',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'             => '名称',
                    'name-placeholder' => '项目名称…',
                    'description'      => '描述',
                ],
            ],

            'additional' => [
                'title' => '附加信息',

                'fields' => [
                    'project-manager'             => '项目经理',
                    'customer'                    => '客户',
                    'start-date'                  => '开始日期',
                    'end-date'                    => '结束日期',
                    'allocated-hours'             => '已分配工时',
                    'allocated-hours-helper-text' => '以小时计（例如 1.5 小时表示 1 小时 30 分钟）',
                    'tags'                        => '标签',
                    'company'                     => '公司',
                ],
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'visibility'                   => '可见性',
                    'visibility-hint-tooltip'      => '将员工添加为关注者即可让其访问您的项目或任务。分配给他们的任务将自动获得访问权限。',
                    'private-description'          => '仅受邀内部用户。',
                    'internal-description'         => '所有内部用户可见。',
                    'public-description'           => '受邀门户用户和所有内部用户。',
                    'time-management'              => '时间管理',
                    'allow-timesheets'             => '允许工时记录',
                    'allow-timesheets-helper-text' => '记录任务工时并跟踪进度',
                    'task-management'              => '任务管理',
                    'allow-milestones'             => '允许里程碑',
                    'allow-milestones-helper-text' => '监控对成功至关重要的关键里程碑。',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'            => '名称',
            'customer'        => '客户',
            'start-date'      => '开始日期',
            'end-date'        => '结束日期',
            'planned-date'    => '计划日期',
            'remaining-hours' => '剩余工时',
            'project-manager' => '项目经理',
        ],

        'groups' => [
            'stage'           => '阶段',
            'project-manager' => '项目经理',
            'customer'        => '客户',
            'created-at'      => '创建时间',
        ],

        'filters' => [
            'name'             => '名称',
            'visibility'       => '可见性',
            'start-date'       => '开始日期',
            'end-date'         => '结束日期',
            'allow-timesheets' => '允许工时记录',
            'allow-milestones' => '允许里程碑',
            'allocated-hours'  => '已分配工时',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
            'stage'            => '阶段',
            'customer'         => '客户',
            'project-manager'  => '项目经理',
            'company'          => '公司',
            'creator'          => '创建人',
            'tags'             => '标签',
        ],

        'actions' => [
            'tasks'      => ':count 个任务',
            'milestones' => '已完成 :completed/:all 个里程碑',

            'restore' => [
                'notification' => [
                    'title' => '项目已恢复',
                    'body'  => '项目已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '项目已删除',
                    'body'  => '项目已成功删除。',
                ],
            ],

            'force-delete' => [

                'notification' => [

                    'success' => [
                        'title' => '项目已永久删除',
                        'body'  => '项目已成功永久删除。',
                    ],

                    'error' => [
                        'title' => '项目无法永久删除',
                        'body'  => '该项目与其他记录关联。',
                    ],

                ],
            ],

        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'             => '名称',
                    'name-placeholder' => '项目名称…',
                    'description'      => '描述',
                ],
            ],

            'additional' => [
                'title' => '附加信息',

                'entries' => [
                    'project-manager'        => '项目经理',
                    'customer'               => '客户',
                    'project-timeline'       => '项目时间线',
                    'allocated-hours'        => '已分配工时',
                    'allocated-hours-suffix' => ' 小时',
                    'remaining-hours'        => '剩余工时',
                    'remaining-hours-suffix' => ' 小时',
                    'current-stage'          => '当前阶段',
                    'tags'                   => '标签',
                ],
            ],

            'statistics' => [
                'title' => '统计',

                'entries' => [
                    'total-tasks'         => '任务总数',
                    'milestones-progress' => '里程碑进度',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-at'   => '创建时间',
                    'created-by'   => '创建人',
                    'last-updated' => '最后更新',
                ],
            ],

            'settings' => [
                'title' => '项目设置',

                'entries' => [
                    'visibility'         => '可见性',
                    'timesheets-enabled' => '已启用工时表',
                    'milestones-enabled' => '里程碑已启用',
                ],
            ],
        ],
    ],
];
