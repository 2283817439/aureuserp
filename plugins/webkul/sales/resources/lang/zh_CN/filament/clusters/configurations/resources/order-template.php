<?php

return [
    'title' => '订单模板产品',

    'navigation' => [
        'title' => '订单模板产品',
        'group' => '销售订单',
    ],

    'global-search' => [
        'name'    => '名称',
    ],

    'form' => [
        'fields' => [
            'sort'           => '排序',
            'order-template' => '订单模板',
            'company'        => '公司',
            'product'        => '产品',
            'product-uom'    => '产品计量单位',
            'creator'        => '创建人',
            'display-type'   => '显示类型',
            'name'           => '名称',
            'quantity'       => '数量',
        ],
    ],

    'table' => [
        'columns' => [
            'sort'           => '排序',
            'order-template' => '订单模板',
            'company'        => '公司',
            'product'        => '产品',
            'product-uom'    => '产品计量单位',
            'created-by'     => '创建人',
            'display-type'   => '显示类型',
            'name'           => '名称',
            'quantity'       => '数量',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',

        ],
        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '订单模板产品已更新',
                    'body'  => '订单模板产品已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '订单模板产品已删除',
                    'body'  => '订单模板产品已成功删除。',
                ],
            ],
        ],
        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '订单模板产品已删除',
                    'body'  => '订单模板产品已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'sort'           => '排序顺序',
            'order-template' => '订单模板',
            'company'        => '公司',
            'product'        => '产品',
            'product-uom'    => '产品计量单位',
            'display-type'   => '显示类型',
            'name'           => '名称',
            'quantity'       => '数量',
        ],
    ],
];
