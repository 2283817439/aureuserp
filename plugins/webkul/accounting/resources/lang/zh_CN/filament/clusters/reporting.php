<?php

return [
    'navigation' => [
        'title' => '报表',
    ],
    'common' => [
        'from-to'                  => ':report - 从 :from 到 :to',
        'expand-all'               => '全部展开',
        'collapse-all'             => '全部折叠',
        'account'                  => '科目',
        'date'                     => '日期',
        'communication'            => '沟通',
        'partner'                  => '合作伙伴',
        'journal'                  => '日记账',
        'invoice-date'             => '发票日期',
        'due-date'                 => '到期日',
        'debit'                    => '借方',
        'credit'                   => '贷方',
        'balance'                  => '余额',
        'total'                    => '合计',
        'opening-balance'          => '期初余额',
        'initial-balance'          => '期初余额',
        'end-balance'              => '期末余额',
        'not-due'                  => '未到期',
        'no-data'                  => '暂无数据',
        'no-accounts-transactions' => '本期没有发生交易的科目',
        'currency-notice'          => [
            'consolidated'  => '已汇总 :count 家公司，以 :currency 显示。',
            'missing-rates' => '未找到 :companies 的汇率。该公司的金额已未经换算计入，下方合计不可靠。|未找到 :companies 的汇率。这些公司的金额已未经换算计入，下方合计不可靠。',
        ],
    ],
    'pages' => [
        'balance-sheet' => [
            'navigation' => [
                'title' => '资产负债表',
                'group' => '报表',
            ],
            'actions' => [
                'export-excel' => '导出为 Excel',
                'export-pdf'   => '导出为 PDF',
            ],
            'filters' => [
                'date-range' => '日期范围',
                'journals'   => '日记账',
            ],
            'content' => [
                'sections' => [
                    'assets' => [
                        'title'       => '资产',
                        'total-label' => '资产合计',
                        'subsections' => [
                            'current-assets' => [
                                'title'       => '流动资产',
                                'total-label' => '流动资产合计',
                            ],
                            'fixed-assets' => [
                                'title'       => '固定资产',
                                'total-label' => '固定资产合计',
                            ],
                            'non-current-assets' => [
                                'title'       => '非流动资产',
                                'total-label' => '非流动资产合计',
                            ],
                        ],
                    ],
                    'liabilities' => [
                        'title'       => '负债',
                        'total-label' => '负债合计',
                        'subsections' => [
                            'current-liabilities' => [
                                'title'       => '流动负债',
                                'total-label' => '流动负债合计',
                            ],
                            'non-current-liabilities' => [
                                'title'       => '非流动负债',
                                'total-label' => '非流动负债合计',
                            ],
                        ],
                    ],
                    'equity' => [
                        'title'       => '所有者权益',
                        'total-label' => '权益合计',
                        'subsections' => [
                            'unallocated-earnings' => [
                                'title'          => '未分配收益',
                                'current-year'   => '本年未分配收益',
                                'previous-years' => '以前年度未分配收益',
                                'total-label'    => '未分配收益合计',
                            ],
                            'retained-earnings' => [
                                'title'       => '留存收益',
                                'total-label' => '留存收益合计',
                            ],
                        ],
                    ],
                ],
                'grand-total-label' => '负债 + 所有者权益',
            ],
        ],
        'profit-loss' => [
            'navigation' => [
                'title' => '损益',
                'group' => '报表',
            ],
            'actions' => [
                'export-excel' => '导出为 Excel',
                'export-pdf'   => '导出为 PDF',
            ],
            'filters' => [
                'date-range' => '日期范围',
                'journals'   => '日记账',
            ],
            'content' => [
                'sections' => [
                    'revenue' => [
                        'title'         => '收入',
                        'total-label'   => '总收入',
                        'empty-message' => '本期没有发生交易的收入科目',
                    ],
                    'expenses' => [
                        'title'         => '费用',
                        'total-label'   => '费用合计',
                        'empty-message' => '本期没有发生交易的费用科目',
                    ],
                ],
            ],
        ],
        'general-ledger' => [
            'navigation' => [
                'title' => '总账',
                'group' => '审计报表',
            ],
            'actions' => [
                'export-excel' => '导出为 Excel',
                'export-pdf'   => '导出为 PDF',
            ],
            'filters' => [
                'date-range' => '日期范围',
                'journals'   => '日记账',
            ],
        ],
        'trial-balance' => [
            'navigation' => [
                'title' => '试算平衡表',
                'group' => '审计报表',
            ],
            'actions' => [
                'export-excel' => '导出为 Excel',
                'export-pdf'   => '导出为 PDF',
            ],
            'filters' => [
                'date-range' => '日期范围',
                'journals'   => '日记账',
            ],
        ],
        'partner-ledger' => [
            'navigation' => [
                'title' => '合作伙伴账簿',
                'group' => '合作伙伴报表',
            ],
            'actions' => [
                'export-excel' => '导出 Excel',
                'export-pdf'   => '导出 PDF',
            ],
            'filters' => [
                'date-range' => '日期范围',
                'partners'   => '合作伙伴',
                'journals'   => '日记账',
            ],
        ],
        'aged-receivable' => [
            'navigation' => [
                'title' => '应收账款账龄',
                'group' => '合作伙伴报表',
            ],
            'actions' => [
                'export-excel' => '导出 Excel',
                'export-pdf'   => '导出 PDF',
            ],
            'filters' => [
                'as-of'         => '截至',
                'based-on'      => '基于',
                'period-length' => '周期长度（天）',
                'journals'      => '日记账',
                'partners'      => '合作伙伴',
                'entries'       => '条目',
                'options'       => [
                    'due-date'       => '到期日',
                    'invoice-date'   => '发票日期',
                    'days-30'        => '30 天',
                    'days-60'        => '60 天',
                    'days-90'        => '90 天',
                    'posted-entries' => '已过账凭证',
                    'all-entries'    => '所有条目',
                ],
            ],
        ],
        'aged-payable' => [
            'navigation' => [
                'title' => '应付账款账龄',
                'group' => '合作伙伴报表',
            ],
            'actions' => [
                'export-excel' => '导出 Excel',
                'export-pdf'   => '导出 PDF',
            ],
            'filters' => [
                'as-of'         => '截至',
                'based-on'      => '基于',
                'period-length' => '周期长度（天）',
                'journals'      => '日记账',
                'partners'      => '合作伙伴',
                'entries'       => '条目',
                'options'       => [
                    'due-date'       => '到期日',
                    'invoice-date'   => '发票日期',
                    'days-30'        => '30 天',
                    'days-60'        => '60 天',
                    'days-90'        => '90 天',
                    'posted-entries' => '已过账凭证',
                    'all-entries'    => '所有条目',
                ],
            ],
        ],
    ],
];
