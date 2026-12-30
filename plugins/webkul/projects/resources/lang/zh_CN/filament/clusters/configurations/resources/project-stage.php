<?php

return [
    'navigation' => [
        'title' => '项目阶段',
    ],

    'form' => [
        'name' => '名称',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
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
                    'title' => '项目阶段已更新',
                    'body'  => '项目阶段已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '项目阶段已恢复',
                    'body'  => '项目阶段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '项目阶段已删除',
                    'body'  => '项目阶段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '项目阶段已永久删除',
                        'body'  => '项目阶段已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '项目阶段无法删除',
                        'body'  => '该项目阶段正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '项目阶段已恢复',
                    'body'  => '这些项目阶段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '项目阶段已删除',
                    'body'  => '这些项目阶段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '项目阶段已永久删除',
                    'body'  => '这些项目阶段已成功强制删除。',
                ],
            ],
        ],
    ],
];
