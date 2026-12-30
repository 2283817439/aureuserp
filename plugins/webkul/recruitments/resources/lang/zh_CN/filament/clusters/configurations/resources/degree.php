<?php

return [
    'title' => '学位',

    'navigation' => [
        'title' => '学位',
        'group' => '申请',
    ],

    'groups' => [
        'status'     => '状态',
        'created-by' => '创建人',
        'created-at' => '创建时间',
        'updated-at' => '更新时间',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '输入学位名称',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '名称',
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
                    'title' => '学历已更新',
                    'body'  => '学位已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '学历已删除',
                    'body'  => '学位已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '学历已删除',
                    'body'  => '学位已成功删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '学位已创建',
                    'body'  => '学历已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'name' => '名称',
    ],
];
