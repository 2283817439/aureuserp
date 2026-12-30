<?php

return [
    'title' => '工作排班',

    'navigation' => [
        'title' => '工作排班',
    ],

    'groups' => [
        'status'     => '状态',
        'created-by' => '创建人',
        'created-at' => '创建时间',
        'updated-at' => '更新时间',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用信息',
                'fields' => [
                    'name'                  => '名称',
                    'schedule-name'         => '计划名称',
                    'schedule-name-tooltip' => '请填写描述性的工作排班名称。',
                    'timezone'              => '时区',
                    'timezone-tooltip'      => '请选择工作排班的时区。',
                    'company'               => '公司',
                ],
            ],

            'configuration' => [
                'title'  => '工作时间配置',
                'fields' => [
                    'hours-per-day'                   => '每日工时',
                    'hours-per-day-suffix'            => '小时',
                    'full-time-required-hours'        => '全职所需工时',
                    'full-time-required-hours-suffix' => '每周工时',
                ],
            ],

            'flexibility' => [
                'title'  => '灵活性',
                'fields' => [
                    'status'                     => '状态',
                    'two-weeks-calendar'         => '双周日历',
                    'two-weeks-calendar-tooltip' => '启用交替双周工作排班。',
                    'flexible-hours'             => '弹性工时',
                    'flexible-hours-tooltip'     => '允许员工使用弹性工作时间。',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'             => 'ID',
            'name'           => '计划名称',
            'timezone'       => '时区',
            'company'        => '公司',
            'flexible-hours' => '弹性工时',
            'status'         => '状态',
            'daily-hours'    => '每日工时',
            'created-by'     => '创建人',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
        ],

        'filters' => [
            'company'                  => '公司',
            'is-active'                => '状态',
            'two-week-calendar'        => '双周日历',
            'flexible-hours'           => '弹性工时',
            'timezone'                 => '时区',
            'name'                     => '计划名称',
            'attendance'               => '考勤',
            'created-by'               => '创建人',
            'daily-hours'              => '每日工时',
            'full-time-required-hours' => '全职所需工时',
            'updated-at'               => '更新时间',
            'created-at'               => '创建时间',
        ],

        'groups' => [
            'name'           => '计划名称',
            'status'         => '状态',
            'timezone'       => '时区',
            'flexible-hours' => '弹性工时',
            'daily-hours'    => '每日工时',
            'created-by'     => '创建人',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '日历计划已恢复',
                    'body'  => '日历计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '日历计划已删除',
                    'body'  => '日历计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '日历计划已强制删除',
                    'body'  => '日历计划已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '日历计划已恢复',
                    'body'  => '日历计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '日历计划已删除',
                    'body'  => '日历计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '日历计划已强制删除',
                    'body'  => '日历计划已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'name'                  => '名称',
                    'schedule-name'         => '计划名称',
                    'schedule-name-tooltip' => '请填写描述性的工作排班名称。',
                    'timezone'              => '时区',
                    'timezone-tooltip'      => '请选择工作排班的时区。',
                    'company'               => '公司',
                ],
            ],

            'configuration' => [
                'title'   => '工作时间配置',
                'entries' => [
                    'hours-per-day'                   => '每日工时',
                    'hours-per-day-suffix'            => ' 小时',
                    'full-time-required-hours'        => '全职所需工时',
                    'full-time-required-hours-suffix' => ' 每周工时',
                ],
            ],

            'flexibility' => [
                'title'   => '灵活性',
                'entries' => [
                    'status'                     => '状态',
                    'two-weeks-calendar'         => '双周日历',
                    'two-weeks-calendar-tooltip' => '启用交替双周工作排班。',
                    'flexible-hours'             => '弹性工时',
                    'flexible-hours-tooltip'     => '允许员工使用弹性工作时间。',
                ],
            ],
        ],
    ],
];
