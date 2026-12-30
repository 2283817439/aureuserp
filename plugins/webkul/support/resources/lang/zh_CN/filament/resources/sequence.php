<?php

return [
    'model-label' => '序列',

    'plural-model-label' => '序列',

    'navigation' => [
        'title' => '序列',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'       => '通用',
                'description' => '日记账、仓库和作业类型的序列会在创建这些记录时自动生成——可在此编辑。仅自定义代码型序列才需手动创建。',

                'fields' => [
                    'name'      => '名称',
                    'code'      => '代码',
                    'code-help' => '单据使用的技术标识符，例如 sales.order。自动创建的序列已有正确的代码。',
                    'company'   => '公司',
                ],
            ],

            'format' => [
                'title' => '编号',

                'fields' => [
                    'prefix'           => '前缀',
                    'prefix-help'      => '占位符：%(year)、%(y)、%(month)、%(day)。例如：INV/%(year)/',
                    'suffix'           => '后缀',
                    'padding'          => '编号填充',
                    'next-number'      => '下一个编号',
                    'next-number-help' => '只能递增。如需安全地重新开始编号，请删除该序列——它将按现有最大单据编号重新创建。',
                    'step'             => '步骤',
                    'reset-frequency'  => '重置计数器',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'            => '名称',
            'code'            => '代码',
            'applies-to'      => '适用于',
            'company'         => '公司',
            'next-preview'    => '下一个单据编号',
            'next-number'     => '下一个编号',
            'reset-frequency' => '重置计数器',
        ],

        'variants' => [
            'refund'         => '退款',
            'payment'        => '付款',
            'refund-payment' => '退款 + 付款',
        ],

        'filters' => [
            'company' => '公司',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '序列已更新',
                    'body'  => '序号已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '序列已删除',
                    'body'  => '序号已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '序列已删除',
                    'body'  => '这些序号已成功删除。',
                ],
            ],
        ],
    ],
];
