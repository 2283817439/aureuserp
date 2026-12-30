<?php

return [
    'title' => '休假',

    'model-label' => '休假',

    'navigation' => [
        'title' => '休假',
    ],

    'global-search' => [
        'employee'      => '员工',
        'time-off-type' => '休假类型',
        'date-from'     => '起始日期',
        'date-to'       => '截止日期',
    ],

    'form' => [
        'fields' => [
            'employee-name'     => '员工姓名',
            'department-name'   => '部门名称',
            'time-off-type'     => '休假类型',
            'date'              => '日期',
            'dates'             => '日期',
            'request-date-from' => '申请起始日期',
            'request-date-to'   => '申请截止日期',
            'description'       => '描述',
            'period'            => '期间',
            'half-day'          => '半天',
            'requested-days'    => '申请时长（天/小时）',
            'description'       => '描述',
            'attachment'        => '附件',
            'day'               => ':day 天',
            'days'              => ':days 天',
        ],
    ],

    'table' => [
        'columns' => [
            'employee-name'  => '员工',
            'time-off-type'  => '休假类型',
            'description'    => '描述',
            'date-from'      => '起始日期',
            'date-to'        => '截止日期',
            'duration'       => '时长',
            'status'         => '状态',
        ],

        'groups' => [
            'employee-name' => '员工',
            'time-off-type' => '休假类型',
            'status'        => '状态',
            'start-date'    => '开始日期',
            'start-to'      => '结束日期',
            'updated-at'    => '更新时间',
            'created-at'    => '创建时间',
        ],

        'actions' => [
            'approve' => [
                'title' => [
                    'validate' => '验证',
                    'approve'  => '批准',
                ],
                'notification' => [
                    'title' => '休假已批准',
                    'body'  => '休假已成功批准。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '休假已删除',
                    'body'  => '休假已成功删除。',
                ],
            ],

            'refused' => [
                'title'        => '拒绝',
                'notification' => [
                    'title' => '休假已拒绝',
                    'body'  => '休假已成功拒绝。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '休假已删除',
                    'body'  => '休假已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'employee-name'     => '员工姓名',
            'department-name'   => '部门名称',
            'time-off-type'     => '休假类型',
            'date'              => '日期',
            'dates'             => '日期',
            'request-date-from' => '申请起始日期',
            'request-date-to'   => '申请截止日期',
            'description'       => '描述',
            'period'            => '期间',
            'half-day'          => '半天',
            'requested-days'    => '申请时长（天/小时）',
            'attachment'        => '附件',
            'day'               => ':day 天',
            'days'              => ':days 天',
            'date-from'         => '起始日期',
            'date-to'           => '截止日期',
            'status'            => '状态',
        ],
    ],
];
