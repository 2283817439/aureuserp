<?php

return [
    'title' => '标签',

    'navigation' => [
        'title' => '标签',
        'group' => '申请',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '输入标签名称',
            'color'            => '颜色',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '名称',
            'color'      => '颜色',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'name'       => '名称',
            'employee'   => '员工',
            'created-by' => '创建人',
            'updated-at' => '更新时间',
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '标签已更新',
                    'body'  => '标签已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '标签已删除',
                    'body'  => '标签已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '申请人分类已删除',
                    'body'  => '应聘者类别已成功删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '标签已创建',
                    'body'  => '标签已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name'  => '名称',
        'color' => '颜色',
    ],
];
