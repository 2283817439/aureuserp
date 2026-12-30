<?php

return [
    'model-label'        => '阶段',
    'plural-model-label' => '阶段',

    'navigation' => [
        'title' => '阶段',
        'group' => '销售管道',
    ],

    'form' => [
        'fields' => [
            'teams'                    => '销售团队',
            'teams-helper-text'        => '其管道显示此阶段的团队。留空则与所有团队共享。',
            'all-teams'                => '全部团队',
            'name'                     => '阶段名称',
            'is-won'                   => '是否为赢单阶段？',
            'is-won-helper-text'       => '移至此阶段的商机标记为赢单（概率 100%）。',
            'requirements'             => '要求',
            'requirements-helper-text' => '关于将商机移至此阶段前必须完成事项的内部指导。',
        ],
    ],

    'table' => [
        'columns' => [
            'teams'         => '销售团队',
            'name'          => '阶段名称',
            'is-won'        => '赢单阶段',
            'requirements'  => '要求',
            'opportunities' => '商机',
            'created-at'    => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '阶段已更新',
                    'body'  => '阶段已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '阶段已删除',
                    'body'  => '阶段已成功删除。',
                ],

                'in-use' => [
                    'title' => '“:name”无法删除',
                    'body'  => '它仍有 :count 条记录。请先将其移至另一阶段。|它仍有 :count 条记录。请先将它们移至另一阶段。',
                ],
            ],
        ],
    ],
];
