<?php

declare(strict_types=1);

// The closed lists of a return policy: https://developers.google.com/search/docs/appearance/structured-data/return-policy
// Inside a function: a required file shares the variables of the one that requires it.
return (static function (): array {
    $term = static fn(string $values): string => '~^(https?://schema\.org/)?(' . $values . ')$~D';

    $category = $term('MerchantReturnFiniteReturnWindow|MerchantReturnNotPermitted|MerchantReturnUnlimitedWindow');
    $fees = $term('FreeReturn|ReturnFeesCustomerResponsibility|ReturnShippingFees');
    $label = $term('ReturnLabelCustomerResponsibility|ReturnLabelDownloadAndPrint|ReturnLabelInBox');

    return [
        'returnPolicyCategory' => $category,
        'itemCondition' => $term('DamagedCondition|NewCondition|RefurbishedCondition|UsedCondition'),
        'returnMethod' => $term('ReturnAtKiosk|ReturnByMail|ReturnInStore'),
        'returnFees' => $fees,
        'refundType' => $term('ExchangeRefund|FullRefund|StoreCreditRefund'),
        'returnLabelSource' => $label,
        'customerRemorseReturnFees' => $fees,
        'customerRemorseReturnLabelSource' => $label,
        'itemDefectReturnFees' => $fees,
        'itemDefectReturnLabelSource' => $label,
        'returnPolicySeasonalOverride.returnPolicyCategory' => $category,
    ];
})();
