<?php

return [
    'title' => '公共假期',

    'model-label' => '公共假期',

    'navigation' => [
        'title' => '公共假期',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '输入公共假日名称',
            'date-from'        => '开始日期',
            'date-to'          => '结束日期',
            'color'            => '颜色',
            'calendar'         => '日历',
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'calendar'     => '日历',
            'created-by'   => '创建人',
            'date-from'    => '开始日期',
            'date-to'      => '结束日期',
        ],

        'filters' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'created-by'   => '创建人',
            'date-from'    => '开始日期',
            'date-to'      => '结束日期',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'created-by'   => '创建人',
            'date-from'    => '开始日期',
            'date-to'      => '结束日期',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '公共假期已更新',
                    'body'  => '公共假期已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '公共假期已删除',
                    'body'  => '公共假期已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '公共假期已删除',
                    'body'  => '这些公共假期已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'      => '名称',
            'date-from' => '开始日期',
            'date-to'   => '结束日期',
            'color'     => '颜色',
        ],
    ],
];
