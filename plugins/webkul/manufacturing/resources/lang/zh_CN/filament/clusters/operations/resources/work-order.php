<?php

return [
    'navigation' => [
        'title' => '工单',
        'group' => '作业',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'work-order'          => '工单',
                    'work-center'         => '工作中心',
                    'product'             => '产品',
                    'quantity'            => '数量',
                    'manufacturing-order' => '生产订单',
                    'lot-serial'          => '批次/序列号',
                    'start-date'          => '开始日期',
                    'end-date'            => '结束日期',
                    'date-range-separator'=> '至',
                    'expected-duration'   => '预期时长',
                    'duration-suffix'     => '分钟',
                    'real-duration'       => '实际时长',
                ],
            ],
        ],
        'tabs' => [
            'time-tracking' => [
                'title'      => '工时跟踪',
                'add-action' => '添加一行',
                'columns'    => [
                    'user'         => '用户',
                    'duration'     => '时长',
                    'start-date'   => '开始日期',
                    'end-date'     => '结束日期',
                    'productivity' => '生产率',
                ],
                'footer' => [
                    'real-duration' => '实际时长',
                ],
            ],
            'components' => [
                'title'      => '组件',
                'add-action' => '添加一行',
                'columns'    => [
                    'product'    => '产品',
                    'from'       => '从',
                    'to-consume' => '待消耗',
                    'quantity'   => '数量',
                    'uom'        => '计量单位',
                ],
            ],
            'work-instruction' => [
                'title'   => '作业指导',
                'entries' => [
                    'operation' => '操作',
                    'worksheet' => '工作表',
                ],
            ],
            'blocked-by' => [
                'title'  => '被以下项阻拦',
                'fields' => [
                    'work-orders' => '工单',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'operation'           => '操作',
            'work-center'         => '工作中心',
            'manufacturing-order' => '生产订单',
            'product'             => '产品',
            'quantity-remaining'  => '剩余数量',
            'lot-serial'          => '批次/序列号',
            'start'               => '开始',
            'end'                 => '结束',
            'expected-duration'   => '预期时长',
            'real-duration'       => '实际时长',
            'status'              => '状态',
        ],
        'groups' => [
            'status'              => '状态',
            'work-center'         => '工作中心',
            'manufacturing-order' => '生产订单',
            'product'             => '产品',
            'start'               => '开始',
            'end'                 => '结束',
        ],
        'filters' => [
            'work-order'          => '工单',
            'status'              => '状态',
            'operation'           => '操作',
            'work-center'         => '工作中心',
            'manufacturing-order' => '生产订单',
            'product'             => '产品',
            'start'               => '开始',
            'end'                 => '结束',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用',
                'entries' => [
                    'work-order'          => '工单',
                    'work-center'         => '工作中心',
                    'product'             => '产品',
                    'quantity'            => '数量',
                    'manufacturing-order' => '生产订单',
                    'lot-serial'          => '批次/序列号',
                    'start-date'          => '开始日期',
                    'end-date'            => '结束日期',
                    'expected-duration'   => '预期时长',
                    'real-duration'       => '实际时长',
                ],
            ],
        ],
        'tabs' => [
            'time-tracking' => [
                'title'  => '工时跟踪',
                'footer' => [
                    'real-duration' => '实际时长',
                ],
            ],
            'components' => [
                'title' => '组件',
            ],
            'work-instruction' => [
                'title'   => '作业指导',
                'entries' => [
                    'operation' => '操作',
                    'worksheet' => '工作表',
                ],
            ],
            'blocked-by' => [
                'title'   => '被以下项阻拦',
                'columns' => [
                    'work-order'  => '工单',
                    'work-center' => '工作中心',
                    'status'      => '状态',
                ],
            ],
        ],
    ],

    'pages' => [
        'list' => [
            'header-actions' => [
                'create' => [
                    'label' => '新建工单',
                ],
            ],
        ],
    ],
];
