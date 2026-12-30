<?php

return [
    'form' => [
        'fields' => [
            'tax-source'      => '税的来源',
            'tax-destination' => '税的目标',
        ],
    ],

    'table' => [
        'columns' => [
            'tax-source'      => '税的来源',
            'tax-destination' => '税的目标',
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

    'infolist' => [
        'entries' => [
            'tax-source'      => '税的来源',
            'tax-destination' => '税的目标',
        ],
    ],
];
