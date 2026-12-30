<?php

return [
    'form' => [
        'factor-percent'    => '系数百分比',
        'factor-ratio'      => '系数比率',
        'repartition-type'  => '分配类型',
        'document-type'     => '单据类型',
        'account'           => '科目',
        'tax'               => '税',
        'tax-closing-entry' => '税务结账凭证',
    ],

    'table' => [
        'columns' => [
            'factor-percent'    => '系数百分比（%）',
            'account'           => '科目',
            'tax'               => '税',
            'company'           => '公司',
            'repartition-type'  => '分配类型',
            'document-type'     => '单据类型',
            'tax-closing-entry' => '税务结账凭证',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '税分摊已更新',
                    'body'  => '税务分配已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '税分摊条款已删除',
                    'body'  => '税务分配条目已成功删除。',
                ],
            ],
        ],

        'header-actions' => [
            'create' => [
                'notification' => [
                    'title' => '税分摊条款已创建',
                    'body'  => '税务分配条目已成功创建。',
                ],
            ],
        ],
    ],
];
