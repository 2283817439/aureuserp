<?php

return [
    'inventory-manager' => [
        'check-availability' => [
            'no-moves' => '无可检查可用性的内容。',
        ],

        'cancel-move' => [
            'already-done' => '您无法取消已设为「已完成」的库存移动。请创建退货以撤销已发生的移动。',
        ],

        'unreserve-move' => [
            'already-done' => '不能取消预留已设为“已完成”的库存移动。',
        ],

        'validate' => [
            'quantity-rounding-mismatch' => '产品“:product”的已完成数量不符合计量单位“:unit”定义的舍入精度。请更改已完成数量或计量单位的舍入精度。',
            'no-negative-quantities'     => '不允许负数量',
            'missing-lot-serial-number'  => '您需要为产品提供批次/序列号：\\n:products',
        ],

        'run-procurement' => [
            'no-rule-found'      => '未找到在“:location”补货“:product”的规则。\\n请检查该产品的路线配置。',
            'no-source-location' => '库存规则未定义来源库位：:name！',
            'no-vendor-price'    => '没有匹配的供应商价格可为产品 :product 生成采购订单（未定义供应商、未达到最小数量、日期无效等）。请打开产品表单并完善供应商列表。',
        ],

        'return' => [
            'origin'               => ':operation_name 的退货',
            'return-of-return'     => '调拨 :operation 是退货，无法再次退货。',
            'more-than-returnable' => '您无法退回超过 :quantity :uom 的 :product。',
            'negative-quantity'    => '您无法退回 :product 的负数数量。',
            'nothing-to-return'    => '没有可退回的内容。请为至少一种产品输入大于零的数量。',
            'not-done'             => '调拨 :operation 尚未完成，因此无法退货。',
            'failed'               => '无法创建退货。请重试或联系管理员。',
        ],
    ],

    'move-line' => [
        'negative-quantity-not-allowed' => '不允许预留负数数量。',
    ],

    'product-quantity' => [
        'quantity-not-set'                 => '应设置数量或预留数量。',
        'removal-strategy-not-implemented' => '移除策略 :strategy 未实现。',
        'unreserve-more-than-stock'        => '无法取消预留超过库存数量的 :name 产品。',
    ],

    'product' => [
        'endless-loop-rule' => '规则配置无效，以下规则会导致无限循环：:name',
    ],

    'move' => [
        'quantity-rounding-mismatch' => '产品 :product 的已完成数量不符合计量单位 :unit 定义的舍入精度。请更改已完成数量或计量单位的舍入精度。',
        'split-done-or-cancel'       => '您无法拆分已设为「已完成」或「已取消」的库存移动。',
        'split-draft'                => '您无法拆分草稿移动。需要先确认。',
        'serial-already-assigned'    => '该序列号已分配给产品：:product，序列号：:serial_number',

        'cross-company' => [
            'title' => '不允许跨公司调拨',
            'body'  => '调拨不能直接在属于不同公司的库位（:source 和 :destination）之间移动库存。暂不支持公司间调拨。',
        ],
    ],

    'rule' => [
        'delay-on'     => ':name 的延迟',
        'days'         => '+ :days 天',
        'time-horizon' => '时间范围',
    ],
];
