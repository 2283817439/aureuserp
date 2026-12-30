<?php

return [
    'navigation' => [
        'title' => '任务阶段',
    ],

    'form' => [
        'name'    => '名称',
        'project' => '项目',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'project'    => '项目',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'project'    => '项目',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'project' => '项目',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '任务阶段已更新',
                    'body'  => '任务阶段已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '任务阶段已恢复',
                    'body'  => '任务阶段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '任务阶段已删除',
                    'body'  => '任务阶段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '任务阶段已强制删除',
                        'body'  => '任务阶段已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '任务阶段无法删除',
                        'body'  => '该任务阶段正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '任务阶段已恢复',
                    'body'  => '这些任务阶段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '任务阶段已删除',
                    'body'  => '这些任务阶段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '任务阶段已强制删除',
                    'body'  => '这些任务阶段已成功强制删除。',
                ],
            ],
        ],
    ],
];
