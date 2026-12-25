<?php
namespace Zonely\MVC\Drawers\Controllers\Invoice;

final class PaymentViewController extends \Zonely\MVC\Drawers\Core\BaseDrawerController
{
    protected $drawerKey = 'payment_view';

    public function handle(array $scope = array())
    {
        $prepare = static function (array $scope) {
            extract($scope, EXTR_SKIP);
            return include dirname(__DIR__, 2) . '/Core/payment-view-data.php';
        };
        $prepared = $prepare($scope);
        if (!$prepared) { http_response_code(404); return ''; }
        if (!headers_sent()) header('Cache-Control: private, no-store, max-age=0');
        return parent::handle(array_replace($scope, $prepared));
    }
}
