<?php

return [
    'title' => '拒绝原因',

    'navigation' => [
        'title' => '拒绝原因',
        'group' => '申请',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'template'         => [
                'title'                    => '模板',
                'applicant-refuse'         => '拒绝申请人',
                'applicant-not-interested' => '申请人无意向',
            ],
            'name-placeholder' => '输入拒绝原因名称',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '名称',
            'template'   => '模板',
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
                    'title' => '拒绝原因已更新',
                    'body'  => '拒绝原因已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '拒绝原因已删除',
                    'body'  => '拒绝原因已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '拒绝原因已删除',
                    'body'  => '这些拒绝原因已成功删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '拒绝原因已创建',
                    'body'  => '拒绝原因已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name'       => '名称',
        'template'   => '模板',
    ],
];
