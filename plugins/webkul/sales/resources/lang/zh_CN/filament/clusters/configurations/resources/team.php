<?php

return [
    'title' => '销售团队',

    'navigation' => [
        'title' => '销售团队',
    ],

    'form' => [
        'sections' => [
            'fields' => [
                'name'     => '销售团队',
                'status'   => '状态',
                'fieldset' => [
                    'team-details' => [
                        'title'  => '团队详情',
                        'fields' => [
                            'team-leader'            => '团队负责人',
                            'company'                => '公司',
                            'invoiced-target'        => '开票目标',
                            'invoiced-target-suffix' => '/ 月',
                            'color'                  => '颜色',
                            'members'                => '成员',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'              => 'ID',
            'company'         => '公司',
            'team-leader'     => '团队负责人',
            'name'            => '名称',
            'status'          => '状态',
            'invoiced-target' => '开票目标',
            'color'           => '颜色',
            'created-by'      => '创建人',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'filters' => [
            'name'        => '名称',
            'team-leader' => '团队负责人',
            'company'     => '公司',
            'created-by'  => '创建人',
            'updated-at'  => '更新时间',
            'created-at'  => '创建时间',
        ],

        'groups' => [
            'name'        => '名称',
            'company'     => ' 公司',
            'team-leader' => '团队负责人',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '销售团队已恢复',
                    'body'  => '销售团队已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '销售团队已删除',
                    'body'  => '销售团队已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '销售团队已强制删除',
                    'body'  => '销售团队已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '销售团队已恢复',
                    'body'  => '这些销售团队已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '销售团队已删除',
                    'body'  => '这些销售团队已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '销售团队已强制删除',
                    'body'  => '这些销售团队已成功强制删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '销售团队已创建',
                    'body'  => '这些销售团队已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'name'     => '销售团队',
                'status'   => '状态',
                'fieldset' => [
                    'team-details' => [
                        'title'   => '团队详情',
                        'entries' => [
                            'team-leader'            => '团队负责人',
                            'company'                => '公司',
                            'invoiced-target'        => '开票目标',
                            'invoiced-target-suffix' => '/ 月',
                            'color'                  => '颜色',
                            'members'                => '成员',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
