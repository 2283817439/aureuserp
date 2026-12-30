<?php

return [
    'navigation' => [
        'title' => '报表',
        'group' => '库存',
    ],

    'moves' => [
        'navigation' => [
            'title' => '移动历史记录',
        ],

        'filters' => [
            'product-category'     => '产品类别',
            'source-location'      => '源库位',
            'destination-location' => '目标库位',
            'package'              => '包装',
            'lot'                  => '批次/序列号',
            'package-type'         => '包装类型',
        ],

        'groups' => [
            'product'   => '产品',
            'status'    => '状态',
            'date'      => '日期',
            'operation' => '操作',
            'location'  => '库位',
            'category'  => '类别',
        ],
    ],

    'quantities' => [
        'navigation' => [
            'title' => '库位',
        ],

        'filters' => [
            'warehouse'        => '仓库',
            'location'         => '库位',
            'product-category' => '产品类别',
            'storage-category' => '存储类别',
            'package'          => '包装',
            'lot'              => '批次/序列号',
            'package-type'     => '包装类型',
        ],

        'groups' => [
            'product'          => '产品',
            'product-category' => '产品类别',
            'location'         => '库位',
            'storage-category' => '存储类别',
            'lot'              => '批次/序列号',
            'package'          => '包装',
            'company'          => '公司',
        ],
    ],
];
