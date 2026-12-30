<?php

return [
    'before-save' => [
        'notification' => [
            'error' => [
                'tracking-update' => [
                    'title' => '更新追踪时出错',
                    'body'  => '您无法更改已使用过的产品的库存跟踪方式。',
                ],

                'reordering-rules' => [
                    'title' => '更新产品时出错',
                    'body'  => '此产品上仍有一些有效的补货规则。请先将其归档或删除。',
                ],

                'reserved' => [
                    'title' => '更新追踪时出错',
                    'body'  => '您无法更改当前在库存移动上预留的产品的库存跟踪方式。如需更改库存跟踪方式，应先取消预留该库存移动。',
                ],

                'qty-not-zero' => [
                    'title' => '更新追踪时出错',
                    'body'  => '更改库存跟踪方式前，应将可用数量设为零。',
                ],

                'available-quantity' => [
                    'title' => '更新产品时出错',
                    'body'  => '将此产品标记为不可储存前，应将可用数量设为零。',
                ],

                'track-by-update' => [
                    'title' => '更新追踪时出错',
                    'body'  => '您库存中有没有批次/序列号的产品。您可以通过库存调整分配批次/序列号。',
                ],
            ],
        ],
    ],
];
