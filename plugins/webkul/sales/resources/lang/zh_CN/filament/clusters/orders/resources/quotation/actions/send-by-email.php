<?php

return [
    'title'        => '通过电子邮件发送',
    'resend-title' => '通过电子邮件重新发送',
    'quotation'    => '报价单',
    'quotations'   => '报价单',

    'modal' => [
        'heading' => '通过邮件发送报价单',
    ],

    'form' => [
        'fields' => [
            'partners'    => '合作伙伴',
            'subject'     => '主题',
            'description' => '描述',
            'attachment'  => '附件',
        ],
    ],

    'actions' => [
        'notification' => [
            'email' => [
                'no_recipients' => [
                    'title' => '未选择收件人',
                    'body'  => '请至少选择一个合作伙伴发送报价单。',
                ],

                'all_success' => [
                    'title' => '报价单已发送！',
                    'body'  => '您的 :plural 已成功发送至：:recipients',
                ],

                'all_failed' => [
                    'title' => '无法发送报价单',
                    'body'  => '发送报价单时遇到问题：:failures',
                ],

                'partial_success' => [
                    'title'       => '部分报价单已发送',
                    'sent_part'   => '已成功交付至：:recipients',
                    'failed_part' => '无法投递至：:failures',
                ],

                'failure_item' => ':partner（:reason）',
            ],
        ],
    ],

];
