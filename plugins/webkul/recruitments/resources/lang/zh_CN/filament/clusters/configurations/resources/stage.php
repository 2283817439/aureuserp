<?php

return [
    'title' => '阶段',

    'navigation' => [
        'title' => '阶段',
        'group' => '职位',
    ],

    'form' => [
        'sections' => [
            'general-information' => [
                'title' => '通用信息',

                'fields' => [
                    'stage-name'   => '阶段名称',
                    'sort'         => '序号顺序',
                    'requirements' => '要求',
                ],
            ],

            'tooltips' => [
                'title'       => '工具提示',
                'description' => '定义申请状态的自定义标签。',

                'fields' => [
                    'gray-label'          => '灰色标签',
                    'gray-label-tooltip'  => '灰色状态的标签。',
                    'red-label'           => '红色标签',
                    'red-label-tooltip'   => '红色状态的标签。',
                    'green-label'         => '绿色标签',
                    'green-label-tooltip' => '绿色状态的标签。',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',

                'fields' => [
                    'job-positions' => '职位',
                    'folded'        => '已折叠',
                    'hired-stage'   => '已入职阶段',
                    'default-stage' => '默认阶段',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'                 => 'ID',
            'name'               => '阶段名称',
            'hired-stage'        => '已入职阶段',
            'default-stage'      => '默认阶段',
            'folded'             => '已折叠',
            'job-positions'      => '职位',
            'created-by'         => '创建人',
            'created-at'         => '创建时间',
            'updated-at'         => '更新时间',
        ],

        'filters' => [
            'name'         => '阶段名称',
            'job-position' => '职位',
            'folded'       => '已折叠',
            'gray-label'   => '灰色标签',
            'red-label'    => '红色标签',
            'green-label'  => '绿色标签',
            'created-by'   => '创建人',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'job-position' => '职位',
            'stage-name'   => '阶段名称',
            'folded'       => '已折叠',
            'gray-label'   => '灰色标签',
            'red-label'    => '红色标签',
            'green-label'  => '绿色标签',
            'created-by'   => '创建人',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '阶段已删除',
                        'body'  => '阶段已成功删除。',
                    ],

                    'error' => [
                        'title' => '阶段无法删除',
                        'body'  => '这些阶段正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '阶段已删除',
                    'body'  => '阶段已成功删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'label' => '新建阶段',
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general-information' => [
                'title' => '通用信息',

                'entries' => [
                    'stage-name'   => '阶段名称',
                    'sort'         => '序号顺序',
                    'requirements' => '要求',
                ],
            ],

            'tooltips' => [
                'title'       => '工具提示',
                'description' => '定义申请状态的自定义标签。',

                'entries' => [
                    'gray-label'          => '灰色标签',
                    'gray-label-tooltip'  => '灰色状态的标签。',
                    'red-label'           => '红色标签',
                    'red-label-tooltip'   => '红色状态的标签。',
                    'green-label'         => '绿色标签',
                    'green-label-tooltip' => '绿色状态的标签。',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',

                'entries' => [
                    'job-positions'      => '职位',
                    'folded'             => '已折叠',
                    'hired-stage'        => '已入职阶段',
                    'default-stage'      => '默认阶段',
                ],
            ],
        ],
    ],

];
