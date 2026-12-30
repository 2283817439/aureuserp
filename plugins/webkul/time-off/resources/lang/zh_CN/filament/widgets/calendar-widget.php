<?php

return [
    'heading' => [
        'title' => '休假申请',
    ],

    'modal-actions' => [
        'edit' => [
            'title'                         => '编辑',
            'duration-display'              => ':count 个工作日|:count 个工作日',
            'duration-display-with-weekend' => ':count 个工作日（+ :weekend 个周末日）|:count 个工作日（+ :weekend 个周末日）',

            'notification' => [
                'title' => '休假已更新',
                'body'  => '您的休假申请已成功更新。',
            ],
        ],

        'delete' => [
            'title' => '删除',

            'notification' => [
                'title' => '休假已删除',
                'body'  => '您的休假申请已成功删除。',
            ],
        ],
    ],

    'config' => [
        'button-text' => [
            'today' => '今天',
            'month' => '月',
            'week'  => '周',
            'list'  => '列表',
            'year'  => '年',
        ],
    ],

    'view-action' => [
        'title'       => '查看',
        'description' => '查看休假申请',
    ],

    'notifications' => [
        'employee-not-found' => [
            'title' => '未找到员工',
            'body'  => '申请休假前，请先在个人资料中添加员工。',
        ],

        'error' => [
            'title' => '出错了',
            'body'  => '我们无法处理您的休假申请。请重试。',
        ],
    ],

    'header-actions' => [
        'create' => [
            'title'       => '新建休假',
            'description' => '创建休假申请',

            'notification' => [
                'title' => '休假已创建',
                'body'  => '休假申请已成功创建。',
            ],

            'employee-not-found' => [
                'notification' => [
                    'title' => '未找到员工',
                    'body'  => '请先在个人资料中添加员工，再创建休假申请。',
                ],
            ],

            'success' => [
                'notification' => [
                    'title' => '休假已创建',
                    'body'  => '您的休假申请已成功创建。',
                ],
            ],
        ],
    ],

    'form' => [
        'title'       => '休假申请',
        'description' => '使用以下详情创建或编辑您的休假申请：',

        'fields' => [
            'time-off-type'             => '休假类型',
            'time-off-type-placeholder' => '选择休假类型',
            'time-off-type-helper'      => '选择您申请的休假类型。',
            'request-date-from'         => '申请起始日期',
            'request-date-to'           => '申请截止日期',
            'period'                    => '期间',
            'half-day'                  => '半天',
            'half-day-helper'           => '切换半天休假。',
            'requested-days'            => '申请时长（天/小时）',
            'description'               => '描述',
            'description-placeholder'   => '未提供描述',
            'description-helper'        => '请简要描述您的休假申请。',
            'duration'                  => '时长',
            'please-select-dates'       => '请选择申请的起止日期。',
        ],
    ],

    'infolist' => [
        'title'       => '休假详情',
        'description' => '以下是您的休假申请详情：',
        'entries'     => [
            'time-off-type'           => '休假类型',
            'request-date-from'       => '申请起始日期',
            'request-date-to'         => '申请截止日期',
            'description'             => '描述',
            'description-placeholder' => '未提供描述',
            'duration'                => '时长',
            'status'                  => '状态',
        ],
    ],

    'events' => [
        'title' => ':name 于 :status：:days 天',
    ],
];
