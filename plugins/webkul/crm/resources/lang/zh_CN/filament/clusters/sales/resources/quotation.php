<?php

return [
    'navigation' => [
        'title' => '我的报价单',
    ],

    'pages' => [
        'list' => [
            'title' => '我的报价单',
        ],
    ],

    'tabs' => [
        'opportunity' => '商机',
    ],

    'board' => [
        'unauthorized' => '您无法将此报价单移到该列。',

        'card' => [
            'open'        => '打开 :name',
            'customer'    => '客户',
            'total'       => '合计',
            'date'        => '订单日期',
            'salesperson' => '销售员',
        ],
    ],

    'actions' => [
        'mark-as-sent' => [
            'label'        => '将报价单标记为已发送',
            'notification' => '已将 :count 份报价单标记为已发送。',
        ],

        'send-email' => [
            'label'        => '发送邮件',
            'description'  => '每份所选报价单都会通过邮件发送给其客户，并附报价单 PDF。草稿报价单将标记为已发送。',
            'submit'       => '发送',
            'subject'      => ':customer 报价单（编号 :name）',
            'body'         => '尊敬的 :customer，<br><br>您的报价单 <strong>:name</strong>（金额 <strong>:amount</strong>）已准备就绪，可供查阅。<br><br>如有任何疑问，欢迎随时与我们联系。',
            'notification' => '已发送 :sent 份报价单，跳过 :skipped 份（不是报价单、无客户电子邮箱或无访问权限）。',
        ],

        'confirm' => [
            'label'        => '确认',
            'description'  => '所选报价单将变为销售订单。',
            'notification' => '已确认 :confirmed 份报价单，跳过 :skipped 份。',
        ],
    ],
];
