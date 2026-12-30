<?php

return [
    'heading' => [
        'title' => '休假概览',
    ],

    'modal-actions' => [
        'edit' => [
            'title'        => '编辑',
            'notification' => [
                'title' => '休假已更新',
                'body'  => '休假申请已成功更新。',
            ],
        ],

        'delete' => [
            'title' => '删除',

            'notification' => [
                'title' => '休假已删除',
                'body'  => '休假申请已成功删除。',
            ],
        ],
    ],

    'view-action' => [
        'title'       => '查看',
        'description' => '查看休假申请',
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
        ],
    ],

    'form' => [
        'fields' => [
            'time-off-type'     => '休假类型',
            'request-date-from' => '申请起始日期',
            'request-date-to'   => '申请截止日期',
            'period'            => '期间',
            'half-day'          => '半天',
            'requested-days'    => '申请时长（天/小时）',
            'description'       => '描述',
        ],
    ],

    'infolist' => [
        'entries' => [
            'time-off-type'           => '休假类型',
            'request-date-from'       => '申请起始日期',
            'request-date-to'         => '申请截止日期',
            'description'             => '描述',
            'description-placeholder' => '未提供描述',
            'duration'                => '时长',
            'status'                  => '状态',
        ],
    ],
];
