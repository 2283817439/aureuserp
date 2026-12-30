<?php

return [
    'notification' => [
        'title' => '采购协议已更新',
        'body'  => '采购协议已成功更新。',
    ],

    'header-actions' => [
        'confirm' => [
            'label' => '确认',

            'notification' => [
                'unable' => [
                    'title' => '无法确认采购协议',
                    'body'  => '在确认此采购协议前，至少添加一行产品。',
                ],
            ],
        ],

        'close' => [
            'label'        => '关闭',
            'notification' => [
                'warning' => [
                    'title' => '无法关闭采购协议',
                    'body'  => '您无法关闭此采购协议，因为一些相关询价单不处于已完成或已取消状态。',
                ],
            ],
        ],

        'cancel' => [
            'label' => '取消',
        ],

        'print' => [
            'label' => '打印',
        ],

        'delete' => [
            'notification' => [
                'title' => '采购协议已删除',
                'body'  => '采购协议已成功删除。',
            ],
        ],
    ],
];
