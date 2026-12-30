<?php

return [
    'notification' => [
        'title' => '产品已更新',
        'body'  => '产品已成功更新。',
    ],

    'header-actions' => [
        'update-quantity' => [
            'label'                     => '更新数量',
            'modal-heading'             => '更新产品数量',
            'modal-submit-action-label' => '更新',

            'form' => [
                'fields' => [
                    'on-hand-qty' => '现有数量',
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'title' => '产品已删除',
                'body'  => '产品已成功删除。',
            ],
        ],
    ],
];
