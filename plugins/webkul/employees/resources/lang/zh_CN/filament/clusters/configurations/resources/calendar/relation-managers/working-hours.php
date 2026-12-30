<?php

return [
    'modal' => [
        'title' => '工作时间',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用信息',
                'fields' => [
                    'attendance-name' => '考勤名称',
                    'attendance-name' => '考勤名称',
                    'day-of-week'     => '星期几',
                ],
            ],

            'timing-information' => [
                'title' => '时间信息',

                'fields' => [
                    'day-period' => '时段',
                    'week-type'  => '周类型',
                    'work-from'  => '工作开始时间',
                    'work-to'    => '工作结束时间',
                ],
            ],

            'date-information' => [
                'title' => '日期信息',

                'fields' => [
                    'starting-date' => '开始日期',
                    'ending-date'   => '结束日期',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',

                'fields' => [
                    'durations-days' => '时长（天）',
                    'display-type'   => '显示类型',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'          => '考勤名称',
            'day-of-week'   => '星期几',
            'day-period'    => '时段',
            'work-from'     => '工作开始时间',
            'work-to'       => '工作结束时间',
            'starting-date' => '开始日期',
            'ending-date'   => '结束日期',
            'display-type'  => '显示类型',
            'created-by'    => '创建人',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'groups' => [
            'activity-type' => '活动类型',
            'assignment'    => '指派',
            'assigned-to'   => '指派给',
            'interval'      => '间隔',
            'delay-unit'    => '延迟单位',
            'delay-from'    => '延迟起算',
            'created-by'    => '创建人',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'filters' => [
            'display-type' => '显示类型',
            'day-of-week'  => '星期几',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '工作时间已更新',
                    'body'  => '工作时间已成功更新。',
                ],
            ],

            'create' => [
                'notification' => [
                    'title' => '工作时间已创建',
                    'body'  => '工作时间已成功创建。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工作时间已删除',
                    'body'  => '工作时间已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '工作时间已恢复',
                    'body'  => '工作时间已成功恢复。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '工作时间已删除',
                    'body'  => '工作时间已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '工作时间已删除',
                    'body'  => '工作时间已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '工作时间已删除',
                    'body'  => '工作时间已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name'        => '考勤名称',
                    'day-of-week' => '星期几',
                ],
            ],

            'timing-information' => [
                'title' => '时间信息',

                'entries' => [
                    'day-period' => '时段',
                    'week-type'  => '周类型',
                    'work-from'  => '工作开始时间',
                    'work-to'    => '工作结束时间',
                ],
            ],

            'date-information' => [
                'title' => '日期信息',

                'entries' => [
                    'starting-date' => '开始日期',
                    'ending-date'   => '结束日期',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',

                'entries' => [
                    'durations-days' => '时长（天）',
                    'display-type'   => '显示类型',
                ],
            ],
        ],

        'note' => '备注',
    ],
];
