<?php

return [
    'form' => [
        'fieldsets' => [
            'account-properties' => [
                'label' => '账户属性',

                'fields' => [
                    'income-account'                    => '收入科目',
                    'income-account-hint-tooltip'       => '验证客户发票时将使用此科目。',
                    'expense-account'                   => '费用科目',
                    'expense-account-hint-tooltip'      => '费用在供应商账单确认时记录；但在采用永续库存估值的英美会计下，费用改为在客户发票确认时确认为销货成本。',
                    'down-payment-account'              => '预付款科目',
                    'down-payment-account-hint-tooltip' => '选择此类别预付款将记入的账户。',
                ],
            ],
        ],
    ],
];
