<?php

return [
    'title' => '发票',

    'navigation' => [
        'title' => '发票',
    ],

    'global-search' => [
        'customer' => '客户',
        'date'     => '日期',
        'due-date' => '到期日',
        'amount'   => '金额',
    ],

    'form' => [
        'tabs' => [
            'invoice-lines' => [
                'repeater' => [
                    'products' => [
                        'actions' => [
                            'open-product' => [
                                'tooltip' => '打开产品',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
