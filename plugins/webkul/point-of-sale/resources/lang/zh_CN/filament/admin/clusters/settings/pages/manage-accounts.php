<?php

return [
    'title' => '会计',

    'form' => [
        'fields' => [
            'receivable-account'      => '默认应收科目',
            'stock-output-account'    => '库存出库账户',
            'balancing-account'       => '默认平衡科目',
            'enable-cogs'             => '过账销货成本',
            'enable-cogs-helper-text' => '根据产品成本快照过账成本凭证。尚无估值层，因此库存出库科目作为销货成本的抵减科目。',
            'allow-balancing-line'    => '允许平衡行',
        ],
    ],
];
