<?php

use MService\Payment\Pay\Processors\AppPay;
use MService\Payment\Pay\Processors\PaymentConfirmation;
use MService\Payment\Pay\Processors\POSPay;
use MService\Payment\Pay\Processors\QRNotify;
use MService\Payment\Pay\Processors\TransactionQuery;
use MService\Payment\Pay\Processors\TransactionRefund;
use MService\Payment\Shared\SharedModels\Environment;
use MService\Payment\Shared\SharedModels\PartnerInfo;

include_once __DIR__ . 'MService/Payment/Pay/Processors/AppPay.php';
include_once __DIR__ . 'MService/Payment/Pay/Processors/PaymentConfirmation.php';
include_once __DIR__ . 'MService/Payment/Pay/Processors/POSPay.php';
include_once __DIR__ . 'MService/Payment/Pay/Processors/QRNotify.php';
include_once __DIR__ . 'MService/Payment/Pay/Processors/TransactionQuery.php';
include_once __DIR__ . 'MService/Payment/Pay/Processors/TransactionRefund.php';
include_once __DIR__ . 'MService/Payment/Shared/SharedModels/Environment.php';
include_once __DIR__ . 'MService/Payment/Shared/SharedModels/PartnerInfo.php';

class MomoLoader
{
    public static function load()
    {
        $partnerInfo = new PartnerInfo();
        $partnerInfo->setPartnerCode('MOMO');
        $partnerInfo->setAccessKey('accessKey');
        $partnerInfo->setSecretKey('secretKey');
        $partnerInfo->setPartnerName('MOMO');
        $partnerInfo->setPartnerDescription('MOMO Payment Gateway');
        $partnerInfo->setPartnerUrl('https://momo.vn');
        $partnerInfo->setPartnerLogo('https://momo.vn/logo.png');
        $partnerInfo->setPartnerColor('blue');
        $partnerInfo->setPartnerTextColor('white');
        $partnerInfo->setPartnerBanner('https://momo.vn/banner.png');
        $partnerInfo->setPartnerBannerColor('blue');
        $partnerInfo->setPartnerBannerTextColor('white');
        $partnerInfo->setPartnerBannerUrl('https://momo.vn/banner.png');

        $environment = new Environment();
        $environment->setPartnerInfo($partnerInfo);
        $environment->setEnvironment(Environment::ENVIRONMENT_SANDBOX);
        $environment->setPartnerInfo($partnerInfo);

        AppPay::getInstance($environment);
        PaymentConfirmation::getInstance($environment);
        POSPay::getInstance($environment);
        QRNotify::getInstance($environment);
        TransactionQuery::getInstance($environment);
        TransactionRefund::getInstance($environment);
    }
}