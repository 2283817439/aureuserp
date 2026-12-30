<?php

return [
    'form' => [
        'value'                  => '值',
        'due'                    => '到期',
        'delay-due'              => '逾期延迟',
        'delay-type'             => '延迟类型',
        'days-on-the-next-month' => '下月天数',
        'days'                   => '天',
        'payment-term'           => '付款条件',
    ],

    'table' => [
        'columns' => [
            'due'          => '到期',
            'value'        => '值',
            'value-amount' => '金额值',
            'after'        => '之后',
            'delay-type'   => '延迟类型',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '付款到期条款已更新',
                    'body'  => '付款到期条款已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '付款到期条款已删除',
                    'body'  => '付款到期条款已成功删除。',
                ],
            ],
        ],

        'header-actions' => [
            'create' => [
                'notification' => [
                    'title' => '付款到期条款已创建',
                    'body'  => '付款到期条款已成功创建。',
                ],
            ],
        ],
    ],
];
