<?php


namespace Module\NotifierEmail\Driver;


use ModStart\Core\Util\FormatUtil;
use Module\Vendor\Job\MailSendJob;
use Module\Vendor\Provider\Notifier\AbstractNotifierProvider;

class EmailNotifierProvider extends AbstractNotifierProvider
{
    public function name()
    {
        return 'Email';
    }

    public function title()
    {
        return '邮件通知';
    }

    public function notify($biz, $title, $content, $param = [])
    {
        // 调用方可传 param['html'] 提供邮件专用 HTML（如带长图的通知），
        // 未提供时沿用 $content，其它通知渠道（钉钉 / 企业微信）继续使用纯文本 $content。
        if (isset($param['html']) && '' !== trim(strval($param['html']))) {
            $content = $param['html'];
        }
        $emails = modstart_config('NotifierEmail_Biz_' . $biz, '');
        if (empty($emails)) {
            $emails = modstart_config('NotifierEmail_DefaultEmail', '');
        }
        foreach (explode(',', trim($emails)) as $email) {
            if (!FormatUtil::isEmail($email)) {
                continue;
            }
            MailSendJob::create($email, $title, 'module::NotifierEmail.View.mail.notify', [
                'title' => $title,
                'content' => $content,
                'param' => $param,
            ], null, []);
        }
    }
}
