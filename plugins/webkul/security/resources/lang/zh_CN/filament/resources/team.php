<?php

return [
    'title' => '团队',

    'navigation' => [
        'title' => '团队',
    ],

    'form' => [
        'fields' => [
            'name' => '名称',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'created-by' => '创建人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '团队已更新',
                    'body'  => '团队已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '团队已删除',
                    'body'  => '团队已成功删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '团队已创建',
                    'body'  => '这些团队已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'name'          => '名称',
                'job-title'     => '职位名称',
                'work-email'    => '工作邮箱',
                'work-mobile'   => '工作手机',
                'work-phone'    => '工作电话',
                'manager'       => '经理',
                'department'    => '部门',
                'job-position'  => '职位',
                'team-tags'     => '团队标签',
                'coach'         => '教练',
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name' => '名称',
        ],
    ],
];
