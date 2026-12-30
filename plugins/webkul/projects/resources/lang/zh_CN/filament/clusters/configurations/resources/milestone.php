<?php

return [
    'navigation' => [
        'title' => '里程碑',
    ],

    'form' => [
        'name'         => '名称',
        'deadline'     => '截止日期',
        'is-completed' => '是否已完成',
        'project'      => '项目',
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'deadline'     => '截止日期',
            'is-completed' => '是否已完成',
            'completed-at' => '完成时间',
            'project'      => '项目',
            'creator'      => '创建人',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'name'         => '名称',
            'is-completed' => '是否已完成',
            'project'      => '项目',
            'created-at'   => '创建时间',
        ],

        'filters' => [
            'is-completed' => '是否已完成',
            'project'      => '项目',
            'creator'      => '创建人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '里程碑更新',
                    'body'  => '里程碑已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '里程碑已删除',
                    'body'  => '里程碑已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '里程碑已删除',
                    'body'  => '里程碑已成功删除。',
                ],
            ],
        ],
    ],
];
