<?php

return [
    'heading' => [
        'title' => '维护日历',
    ],

    'config' => [
        'button-text' => [
            'today' => '今天',
            'year'  => '年',
            'month' => '月',
            'week'  => '周',
            'list'  => '列表',
        ],
    ],

    'header-actions' => [
        'create' => [
            'label'         => '新建申请',
            'modal-heading' => '新建维修请求',
            'notification'  => [
                'success' => [
                    'title' => '维护请求已创建',
                    'body'  => '维护请求已成功创建。',
                ],
                'error' => [
                    'title' => '维护请求无法创建',
                    'body'  => '请先创建维护阶段和团队。',
                ],
            ],
        ],
    ],

    'view-action' => [
        'label' => '查看',
    ],

    'modal-actions' => [
        'edit' => [
            'label' => '编辑',
        ],
    ],

    'form' => [
        'fields' => [
            'subject'      => '主题',
            'scheduled-at' => '计划时间',
        ],
    ],

    'infolist' => [
        'title'   => '维护请求',
        'entries' => [
            'subject'          => '主题',
            'date'             => '日期',
            'time'             => '时间',
            'technician'       => '技术人员',
            'priority'         => '优先级',
            'maintenance-type' => '维护类型',
            'stage'            => '阶段',
        ],
    ],
];
