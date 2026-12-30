<?php

return [
    'navigation' => [
        'title' => '价目表',
        'group' => '产品',
    ],

    'header-actions' => [
        'create' => [
            'label' => '新建价格表',
        ],
    ],

    'form' => [
        'section' => [
            'general' => [
                'title' => '通用信息',

                'fields' => [
                    'name'     => '价格表名称',
                    'currency' => '货币',
                    'company'  => '公司',
                    'status'   => '启用',
                ],
            ],

            'rules' => [
                'title'        => '价格规则',
                'description'  => '第一条匹配产品的规则决定其价格。更具体的规则优先于更宽泛的规则。',
                'add-rule'     => '添加规则',
                'all-products' => '全部产品',

                'actions' => [
                    'edit' => '编辑规则',
                ],

                'columns' => [
                    'apply-to'     => '应用时点',
                    'target'       => '适用于',
                    'min-quantity' => '最小数量',
                    'type'         => '计算价格',
                    'price'        => '价格',
                    'period'       => '期间',
                ],

                'formula' => [
                    'discount'     => '折扣',
                    'markup'       => '加价',
                    'rule-tip'     => ':base，含 :discount % :type 和 :surcharge 额外费用'."\n".'Example: :amount * :factor + :surcharge → :total',
                    'rounding-tip' => '提示：想四舍五入到 9.99？将舍入设为 10.00，并将额外费用设为 -0.01。',
                ],

                'fields' => [
                    'apply-to-product'      => '产品',
                    'apply-to-category'     => '类别',
                    'all-products'          => '全部产品',
                    'all-categories'        => '全部类别',
                    'all-variants'          => '全部变体',
                    'variant'               => '变体',
                    'on'                    => '开',
                    'sales-price'           => '销售价格',
                    'apply-to'              => '应用于',
                    'product'               => '产品',
                    'category'              => '产品类别',
                    'min-quantity'          => '最小数量',
                    'type'                  => '价格类型',
                    'fixed-price'           => '固定价格',
                    'percent-price'         => '折扣',
                    'percent-price-helper'  => '使用负值以应用加价。',
                    'base'                  => '基准价格',
                    'base-price-list'       => '其他价目表',
                    'price-discount'        => '折扣',
                    'price-discount-helper' => '使用负值以应用加价。',
                    'price-markup'          => '加价',
                    'price-round'           => '取整到',
                    'price-round-helper'    => '将价格取整为此值的倍数，在折扣之后、额外费用之前应用。',
                    'price-surcharge'       => '额外费用',
                    'price-min-margin'      => '最小利润率',
                    'price-max-margin'      => '最大利润率',
                    'starts-at'             => '有效期',
                    'ends-at'               => '结束日期',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'     => '价目表',
            'currency' => '货币',
            'company'  => '公司',
            'rules'    => '规则',
            'status'   => '启用',
        ],

        'filters' => [
            'status'   => '启用',
            'currency' => '货币',
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '价格表已删除',
                    'body'  => '所选价格表已成功删除。',
                ],
            ],
        ],
    ],
];
