<?php

return [
    'title' => '变体',

    'form' => [
        'date'                   => '日期',
        'employee'               => '员工',
        'description'            => '描述',
        'time-spent'             => '耗时',
        'time-spent-helper-text' => '耗时（小时）（例如 1.5 小时表示 1 小时 30 分钟）',
    ],

    'table' => [
        'columns' => [
            'date'                   => '日期',
            'employee'               => '员工',
            'description'            => '描述',
            'time-spent'             => '耗时',
            'time-spent-on-subtasks' => '子任务耗时',
            'total-time-spent'       => '总耗时',
            'remaining-time'         => '剩余时间',
            'variant-values'         => '变体值',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '变体已删除',
                    'body'  => '变体已成功删除。',
                ],
            ],

            'view' => [
                'extra-footer-actions' => [
                    'print' => [
                        'label' => '打印标签',

                        'form' => [
                            'fields' => [
                                'quantity' => '标签数量',
                                'format'   => '格式',

                                'format-options' => [
                                    'dymo'       => 'Dymo',
                                    '2x7_price'  => '2x7 带价格',
                                    '4x7_price'  => '4x7 带价格',
                                    '4x12'       => '4x12',
                                    '4x12_price' => '4x12 带价格',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
