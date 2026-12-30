<?php

return [
    'title' => '取消',
    'modal' => [
        'heading'     => '取消报价单',
        'description' => '您确定要取消此报价单吗？',
    ],

    'footer-actions' => [
        'send-and-cancel' => [
            'title' => '发送并取消',

            'notification' => [
                'missing-email'       => '未为 :partner 设置邮箱地址。请添加邮箱地址、移除此收件人，或取消且不发送邮件。',
                'missing-recipient'   => '请至少选择一位收件人以发送取消邮件。',
                'missing-subject'     => '请输入要发送取消邮件的主题。',
                'missing-description' => '请输入要发送取消邮件的消息内容。',

                'cancelled' => [
                    'title' => '报价单已取消',
                    'body'  => '报价单已取消，邮件已成功发送。',
                ],
            ],
        ],

        'cancel' => [
            'title' => '取消',

            'notification' => [
                'cancelled' => [
                    'title' => '报价单已取消',
                    'body'  => '报价单已成功取消。',
                ],
            ],
        ],

        'close' => [
            'title' => '关闭',
        ],
    ],

    'form' => [
        'fields' => [
            'partner'             => '合作伙伴',
            'subject'             => '主题',
            'subject-placeholder' => '主题',
            'subject-default'     => '报价单 :name 已为销售订单 #:id 取消',
            'description'         => '描述',
            'description-default' => '尊敬的 <b>:partner_name</b>，<br/><br/>特此通知，您的销售订单 <b>:name</b> 已取消。因此，该订单将不再产生任何费用。如需退款，将尽快处理。<br/><br/>如有任何疑问或需要进一步协助，欢迎随时与我们联系。',
        ],
    ],
];
