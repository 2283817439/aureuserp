<?php

return [
    'navigation' => [
        'title' => '补货',
        'group' => '采购',
    ],

    'form' => [
        'fields' => [
        ],
    ],

    'table' => [
        'columns' => [
            'product'           => '产品',
            'location'          => '库位',
            'route'             => '路线',
            'vendor'            => '供应商',
            'trigger'           => '触发器',
            'on-hand'           => '现有库存',
            'min'               => '最小值',
            'max'               => '最大值',
            'multiple-quantity' => '倍数数量',
            'to-order'          => '待订购',
            'uom'               => '计量单位',
            'company'           => '公司',
        ],

        'groups' => [
            'location' => '库位',
            'product'  => '产品',
            'category' => '类别',
        ],

        'filters' => [
        ],

        'header-actions' => [
            'create' => [
                'label' => '添加补货',

                'notification' => [
                    'title' => '补货已添加',
                    'body'  => '补货已成功添加。',
                ],

                'before' => [
                    'notification' => [
                        'title' => '补货已存在',
                        'body'  => '此配置的补货已存在。请改为更新现有补货。',
                    ],
                ],
            ],
        ],

        'actions' => [
        ],
    ],
];
