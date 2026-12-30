<?php

return [
    'locations' => [
        'pre-production'  => '生产前',
        'post-production' => '生产后',
    ],

    'operation-types' => [
        'pick-components'        => '拣选组件',
        'store-finished-product' => '存储成品',
        'manufacturing'          => '生产制造',
    ],

    'routes' => [
        'manufacture-one-step'    => ':warehouse：生产（1 步）',
        'manufacture-two-steps'   => ':warehouse：拣选组件后生产（2 步）',
        'manufacture-three-steps' => ':warehouse：拣选组件、生产后入库产品（3 步）',
    ],

    'rules' => [
        'stock-pre-production'      => ':code：库存 → 预生产',
        'pre-production-production' => ':code：预生产 → 生产',
        'post-production-stock'     => ':code：后生产 → 库存',
    ],
];
