<?php

return [
    'title' => '用工类型',

    'navigation' => [
        'title' => '用工类型',
        'group' => '招聘',
    ],

    'form' => [
        'fields' => [
            'name'    => '雇佣类型',
            'code'    => '代码',
            'country' => '国家',
        ],
    ],

    'table' => [
        'columns' => [
            'id'         => 'ID',
            'name'       => '雇佣类型',
            'code'       => '代码',
            'country'    => '国家',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'name'       => '雇佣类型',
            'country'    => '国家',
            'created-by' => '创建人',
            'updated-at' => '更新时间',
            'created-at' => '创建时间',
        ],

        'groups' => [
            'name'       => '雇佣类型',
            'country'    => '国家',
            'code'       => '代码',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '雇佣类型',
                    'body'  => '雇佣类型已成功编辑。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '雇佣类型已删除',
                    'body'  => '雇佣类型已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '雇佣类型已删除',
                    'body'  => '雇佣类型已成功删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '用工类型',
                    'body'  => '雇佣类型已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'    => '雇佣类型',
            'code'    => '代码',
            'country' => '国家',
        ],
    ],
];
