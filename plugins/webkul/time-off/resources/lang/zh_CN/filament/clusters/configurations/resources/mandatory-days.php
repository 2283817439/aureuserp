<?php

return [
    'title' => '强制休假日',

    'model-label' => '强制休假日',

    'navigation' => [
        'title' => '强制假期',
    ],

    'form' => [
        'fields' => [
            'name'       => '名称',
            'start-date' => '开始日期',
            'end-date'   => '结束日期',
            'color'      => '颜色',
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'created-by'   => '创建人',
            'start-date'   => '开始日期',
            'end-date'     => '结束日期',
        ],

        'filters' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'created-by'   => '创建人',
            'start-date'   => '开始日期',
            'end-date'     => '结束日期',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'name'         => '名称',
            'company-name' => '公司名称',
            'created-by'   => '创建人',
            'start-date'   => '开始日期',
            'end-date'     => '结束日期',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '强制休假日已更新',
                    'body'  => '强制休假日已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '强制休假日已删除',
                    'body'  => '强制休假日已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '强制休假日已删除',
                    'body'  => '强制休假日已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'       => '名称',
            'start-date' => '开始日期',
            'end-date'   => '结束日期',
            'color'      => '颜色',
        ],
    ],
];
