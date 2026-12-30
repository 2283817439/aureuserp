<?php

return [
    'title'      => '计提计划',
    'navigation' => [
        'title' => '计提计划',
    ],

    'form' => [
        'fields' => [
            'name'                    => '标题',
            'is-based-on-worked-time' => '基于工作时间',
            'accrued-gain-time'       => '累积获得时间',
            'carry-over-time'         => '结转时间',
            'carry-over-date'         => '结转日期',
            'status'                  => '状态',
        ],
    ],

    'table' => [
        'columns' => [
            'name'   => '名称',
            'levels' => '等级',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '累积计划已删除',
                    'body'  => '累计计划已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '累积计划已删除',
                    'body'  => '累计计划已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'basic-information' => '基本信息',
        ],

        'entries' => [
            'name'                    => '名称',
            'is-based-on-worked-time' => '基于工作时间',
            'accrued-gain-time'       => '累积获得时间',
            'carry-over-time'         => '结转时间',
            'carry-over-day'          => '结转日',
            'carry-over-month'        => '结转月',
        ],
    ],
];
