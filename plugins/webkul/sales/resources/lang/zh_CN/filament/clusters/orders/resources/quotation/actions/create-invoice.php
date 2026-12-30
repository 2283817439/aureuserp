<?php

return [
    'title' => '创建发票',

    'modal' => [
        'heading' => '创建发票',
    ],

    'notification' => [
        'invoice-created' => [
            'title' => '发票已创建',
            'body'  => '发票已成功创建。',
        ],

        'no-invoiceable-lines' => [
            'title' => '没有可开票明细行',
            'body'  => '没有可开票明细行，请确保已收到数量。',
        ],
    ],

    'form' => [
        'fields' => [
            'create-invoice' => '创建发票',
        ],
    ],
];
