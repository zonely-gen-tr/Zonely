<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['verify_mailsendcontroller_url'] = mvc_script_normalize((getControllers("Verify", "MailSendController")), false);
    return $__config;
};
