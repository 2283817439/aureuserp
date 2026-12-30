<?php

return [
    'manufacturing-manager' => [
        'unplan-order' => [
            'work-orders-already-done'    => '部分工单已完成，因此无法取消计划此生产订单。\\n\\n浪费掉所有这些进度实在可惜，对吧？',
            'work-orders-already-started' => '部分工单已开始，因此无法取消计划此生产订单。\\n\\n浪费掉所有这些进度实在可惜，对吧？',
        ],
    ],

    'work-center-productivity-log' => [
        'time-tracking'                    => '时间跟踪：:name',
        'no-performance-productivity-loss' => '您需要在“绩效”类别中至少定义一个未归档的生产率损失。请在配置设置中创建。',
    ],

    'work-center' => [
        'already-unblocked' => '它已被解除阻断。',
    ],

    'work-order' => [
        'unblock-work-center'        => '请解除工作中心的阻塞以启动工单。',
        'already-done-or-cancelled'  => '您无法启动已完成或已取消的工单',
        'no-calendar-on-work-center' => '工作中心 :name 未定义日历。',
        'no-productivity-loss'       => '您需要在“生产率”类别中至少定义一个生产率损失。请在配置设置中创建。',
        'no-performance-loss'        => '您需要在“绩效”类别中至少定义一个生产率损失。请在配置设置中创建。',
        'impossible-to-plan'         => '无法排程该工单。请检查工作中心的可用情况。',
    ],

    'order' => [
        'product-in-byproducts'                    => '您无法将 :product 同时作为成品和副产品',
        'missing-lot-serial-number'                => '您需要为产品提供批次/序列号并「消耗」它们：:missing_products',
        'serial-number-already-produced'           => '产品 :product 的此序列号已生产',
        'byproduct-serial-number-already-produced' => '用于副产品 :product 的序列号 :number 已生产',
        'component-serial-number-consumed'         => '用于组件 :component 的序列号 :number 已消耗',
        'components-availability'                  => [
            'available'     => '可用',
            'not-available' => '不可用',
            'expected'      => '预计 :date',
        ],
    ],
];
