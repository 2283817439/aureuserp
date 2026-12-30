<?php

return [
    'move' => [
        'no-journal-found-title' => '会计尚未设置',
        'no-journal-found'       => '在公司 :company 中未找到以下任一类型的日记账：:types。请先为该公司设置会计科目表。',
    ],

    'posting' => [
        'invalid-entry'         => '记账凭证无效：:field。',
        'unbalanced'            => '记账凭证 :move 不平衡：借方 :debit，贷方 :credit。',
        'rejected-by-validator' => '过账被拒绝：:reason',
        'move-not-postable'     => '记账凭证无法过账：:reason',
        'move-not-reversible'   => '记账凭证 :move 无法冲销。',
        'duplicate-source'      => '源键已被记账凭证 :move 以不同详情使用。',
        'unexpected-error'      => '发生意外错误并已记录。',
    ],

    'reversal' => [
        'reference'             => '冲销：:name',
        'reference-with-reason' => '冲销：:name，:reason',
    ],

    'exchange-difference' => [
        'line-label'     => '货币汇兑差额',
        'not-configured' => '请先设置汇兑差额日记账以及汇兑损益账户。',
    ],

    'tax-formula' => [
        'empty'                => '公式不能为空。',
        'invalid-character'    => '公式包含无效字符：:character',
        'unexpected-token'     => '公式包含意外标记：:token',
        'unexpected-end'       => '公式意外结束。',
        'unclosed-parenthesis' => '公式包含未闭合的括号。',
        'unknown-variable'     => '未知变量“:variable”。仅可使用以下变量：:variables',
        'unknown-function'     => '未知函数“:function”。仅可使用以下函数：:functions',
    ],

    'payment' => [
        'missing-payment-type' => '确认此付款前请设置付款类型。',
    ],
];
