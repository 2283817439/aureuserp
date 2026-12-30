<?php

return [
    'label' => '打开会话',

    'form' => [
        'fields' => [
            'cash-balance-start' => '开业现金余额',
            'opening-notes'      => '备注',
        ],
    ],

    'notification' => [
        'success' => [
            'title' => '会话已打开',
            'body'  => '会话现已进行中。',
        ],
    ],
];
