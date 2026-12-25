<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/prepare/csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_settings\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_map_s_open' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_label_loop_license_history\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$labelLoopLicenseHistory->execute(array($getAccount["id"]));
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_oku_yaratan_rabbin_adina_oku\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$okuYaratanRabbinAdinaOku->execute(array($getAccount["id"]));
function mc2html(string $s): string
{
  $map = [
    \'0\' => \'#000000\',
    \'1\' => \'#0000AA\',
    \'2\' => \'#00AA00\',
    \'3\' => \'#00AAAA\',
    \'4\' => \'#AA0000\',
    \'5\' => \'#AA00AA\',
    \'6\' => \'#FFAA00\',
    \'7\' => \'#AAAAAA\',
    \'8\' => \'#555555\',
    \'9\' => \'#5555FF\',
    \'a\' => \'#55FF55\',
    \'b\' => \'#55FFFF\',
    \'c\' => \'#FF5555\',
    \'d\' => \'#FF55FF\',
    \'e\' => \'#FFFF55\',
    \'f\' => \'#FFFFFF\',
  ];
  $s = nl2br(htmlspecialchars($s, ENT_QUOTES));
  $open = [\'color\' => [], \'bold\' => [], \'strike\' => [], \'underline\' => [], \'italic\' => []];
  $s = preg_replace_callback(\'/§([0-9a-fknlmor])/i\', function ($m) use (&$open, $map) {
    $code = strtolower($m[1]);
    switch ($code) {
      case \'r\':
        $close = \'\';
        $close .= str_repeat(\'</i>\', count($open[\'italic\']));
        $close .= str_repeat(\'</u>\', count($open[\'underline\']));
        $close .= str_repeat(\'</s>\', count($open[\'strike\']));
        $close .= str_repeat(\'</b>\', count($open[\'bold\']));
        $close .= str_repeat(\'</span>\', count($open[\'color\']));
        foreach ($open as &$arr) {
          $arr = [];
        }
        return $close;
      case \'l\':
        $open[\'bold\'][] = true;
        return \'<b>\';
      case \'m\':
        $open[\'strike\'][] = true;
        return \'<s>\';
      case \'n\':
        $open[\'underline\'][] = true;
        return \'<u>\';
      case \'o\':
        $open[\'italic\'][] = true;
        return \'<i>\';
      default:
        if (isset($map[$code])) {
          $open[\'color\'][] = true;
          return \'<span style="color:\' . $map[$code] . \'">\';
        }
    }
    return \'\';
  }, $s);
  foreach ([\'italic\' => \'i\', \'underline\' => \'u\', \'strike\' => \'s\', \'bold\' => \'b\', \'color\' => \'span\'] as $key => $tag) {
    $s .= str_repeat("</$tag>", count($open[$key]));
  }
  return $s;
}
',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_labellastedbuys\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Profiles/profiles.myproducts.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'if_labellooplicensehistory_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($labelLoopLicenseHistory->rowCount() > 0) : ',
    ],
    'if_getsettings_discordloginstatus_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["discordLoginStatus"] == 1): ',
    ],
    'if_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'if ($getAccount["discord_id"]) : ',
    ],
    'else_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getsettings_discordloginstatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_reviewstatus_equal' => [
        'kind' => 'php',
        'code' => 'if ((int)($getSettings["licenseStatus"] ?? 0) === 1 && (int)($getSettings["reviewStatus"] ?? 0) === 1): ',
    ],
    'end_getsettings_reviewstatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_labellooplicensehistory_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_licenseitems_mvcfragmentvars_uid_auctionitems' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_licenses\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            $licenses->execute([$getAccount["id"]]);
            $licenseItems = $licenses->fetchAll(PDO::FETCH_ASSOC);
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_auctions\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


$uid = $getAccount[\'id\'];
$auctions->execute([$uid, $uid, $uid, $uid]);
$auctionItems = $auctions->fetchAll(PDO::FETCH_ASSOC);

            $combinedItems = array_merge($licenseItems, $auctionItems);
            usort($combinedItems, function ($a, $b) {
              $aNull = is_null($a[\'sort_order\']);
              $bNull = is_null($b[\'sort_order\']);
              if ($aNull && !$bNull) return 1;
              if (!$aNull && $bNull) return -1;
              if ($a[\'sort_order\'] == $b[\'sort_order\']) {
                return strtotime($b[\'licenseCreatedAt\']) - strtotime($a[\'licenseCreatedAt\']);
              }
              return $a[\'sort_order\'] <=> $b[\'sort_order\'];
            });


            $verticalColor = ("info");
            $verticalHeader = _("Ürün Akışı Sağlanmadı!");
            $verticalBody = _("Hesabınızda bulunan ürünler listelenemedi.");
            $veriablesLoad = (\'<div class="alert alert-dismissible bg-\' . $verticalColor . \' d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">\' . $verticalHeader . \'</h5> <span>\' . $verticalBody . \'</span> </div> </div>\');
            if ($labellastedbuys->rowCount() < 1) {
              echo $veriablesLoad;
            }
            ',
    ],
    'if_labellastedbuys_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($labellastedbuys->rowCount() > 0) : ',
    ],
    'loop_combineditems_as_getlabellastedbuys' => [
        'kind' => 'php',
        'code' => 'foreach ($combinedItems as $getLabellastedbuys) : ',
    ],
    'prepare_producttype_plugindata_selectedproduct_order' => [
        'kind' => 'php',
        'code' => '                $productType = $getLabellastedbuys["productType"];
                if ($getLabellastedbuys["gametype"] == 1) {
                  $pluginData = json_decode($getLabellastedbuys["plugin_data"], true);
                  if (is_string($pluginData)) {
                    $pluginData = json_decode($pluginData, true);
                  }

                  $selectedProduct = null;

                  $order = intval($getLabellastedbuys["minecraft"]);
                  if (is_array($pluginData)) {
                    foreach ($pluginData as $item) {
                      if (isset($item["order"]) && intval($item["order"]) === intval($order)) {
                        $selectedProduct = $item;
                        break;
                      }
                    }
                  }
                } elseif ($getLabellastedbuys["gametype"] == 2) {
                  $skinData = json_decode($getLabellastedbuys["skin_data"], true);
                  if (is_string($skinData)) {
                    $skinData = json_decode($skinData, true);
                  }

                  $selectedProduct = null;

                  if (is_array($skinData) && count($skinData) > 0) {
                    $selectedProduct = $skinData[0];
                  }
                }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_expiry_restorer_chech\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                $expiryRestorerChech->execute(array($getLabellastedbuys["lisansID"], date("Y-m-d H:i:s")));
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_last_version\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                $lastVersion->execute(array($getLabellastedbuys["urunumunmagazaID"]));
                $listLastVersion = $lastVersion->fetch();
                if (isset($getLabellastedbuys["totalStart"])) {
                  $userTotalStarts = $getLabellastedbuys["totalStart"];
                } else {
                  $userTotalStarts = 0;
                }
                $imageStatus = null;
                $bodyStatus  = null;
                $mainStatus = null;
                $backgroundStatus = null;
                $buttonExpirity = null;
                $buttonSuspended = null;
                $buttonUpdates = null;
                $buttonMoveProduct = null;
                $buttonUpgradeProduct = null;
                $buttonLicenseSettings = null;
                $smmPanelEnabled = ((int) ($addons["smmPanel"] ?? 0) === 1);
                if ($getSettings["aidatStatus"] == 1) {
                  if ($getLabellastedbuys["suspendStatus"] == 1) {
                    $backgroundStatus = "bg-light-danger";
                    $imageStatus = "https://cdn-icons-png.flaticon.com/512/76/76402.png";
                    $buttonSuspended = \'<button type="button" class="btn btn-sm btn-danger" >
                                      <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-octagon-fill" viewBox="0 0 16 16">
                                          <path d="M11.46.146A.5.5 0 0 0 11.107 0H4.893a.5.5 0 0 0-.353.146L.146 4.54A.5.5 0 0 0 0 4.893v6.214a.5.5 0 0 0 .146.353l4.394 4.394a.5.5 0 0 0 .353.146h6.214a.5.5 0 0 0 .353-.146l4.394-4.394a.5.5 0 0 0 .146-.353V4.893a.5.5 0 0 0-.146-.353L11.46.146zM8 4c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995A.905.905 0 0 1 8 4zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                        </svg>
                                      </span>\'
                      . _(\'Askıya Alındı\') . \'
                                    </button>\';
                  } else {
                    if ($getLabellastedbuys["gametype"] == 1) {
                      $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                    } elseif ($getLabellastedbuys["gametype"] == 2) {
                      $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                    } else {
                      $imageStatus = (\'/Files/Assets/img/store/products/\' . $getLabellastedbuys["image_id"] . \'.\' . $getLabellastedbuys["image_type"]);
                    }
                    if ($getLabellastedbuys["totalStart"] > 0) {

                      if ($getLabellastedbuys["gametype"] == 1) {
                        $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success playUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'" data-order="\' . $selectedProduct["order"] . \'"><span class="svg-icon svg-icon-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                      <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                    </svg>
                                                  </span>\' . _(\'Süreyi Uzat\') . \'
                                                </button>\';
                      } elseif ($getLabellastedbuys["gametype"] == 2) {
                        $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success skinUpdate mb-2" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                      <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                    </svg>
                                                  </span>\' . _(\'Süreyi Uzat\') . \'
                                                </button>\';
                        $buttonLicenseSettings = \'<button type="button" class="btn btn-sm btn-info skin3d" data-id="\' . $getLabellastedbuys["lisansID"] . \'">
                              <span class="svg-icon svg-icon-1">
                                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path opacity="0.3" d="M17 6H3C2.4 6 2 6.4 2 7V21C2 21.6 2.4 22 3 22H17C17.6 22 18 21.6 18 21V7C18 6.4 17.6 6 17 6Z" fill="currentColor"/>
<path d="M17.8 4.79999L9.3 13.3C8.9 13.7 8.9 14.3 9.3 14.7C9.5 14.9 9.80001 15 10 15C10.2 15 10.5 14.9 10.7 14.7L19.2 6.20001L17.8 4.79999Z" fill="currentColor"/>
<path opacity="0.3" d="M22 9.09998V3C22 2.4 21.6 2 21 2H14.9L22 9.09998Z" fill="currentColor"/>
</svg>
                              </span> \' . _(\'Skini Düzenle\') . \'</button>\';
                      } else {
                        $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success duetUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1">
                                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                    <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                  </svg>
                                                </span>\' . _(\'Aidat Ödeme\') . \'
                                              </button>\';
                      }
                      if (!in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
                        $bodyStatus =
                          \'<div class="col-12 px-3">
                                <div class="row d-flex justify-content-center gap-1 align-items-center">
                                  <div class="col-3 text-center">
                                    <div class="symbol symbol-50px symbol" style="margin-top:-10px;" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Bilgi ">
                                      <div class="symbol-label shadow p-3 text-shadow bg-light-warning">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-clipboard2-data-fill" viewBox="0 0 16 16">
                                          <path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5Z" />
                                          <path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585c.055.156.085.325.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5c0-.175.03-.344.085-.5ZM10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7Zm-6 4a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1Zm4-3a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0V9a1 1 0 0 1 1-1Z" />
                                        </svg>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-8">
                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 mx-3">
                                      <div class="fs-6 fw-bolder text-gray-700">\' . $userTotalStarts . (\'
                                      </div>
                                      <div class="fw-bold text-gray-400">
                                        \'.htmlspecialchars(\\mvc_i18n_label(\'ui_43df475e8717514a\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\').\'
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>\');
                      }
                      $backgroundStatus = "bg-light-info";
                      if ($expiryRestorerChech->rowCount() > 0) {

                        if (!in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
                          $buttonSuspended = null;
                          $backgroundStatus = "bg-light-info";
                          $buttonUpdates = \'<button type="button" class="btn btn-sm btn-dark my-2 updates" data-id="\' . $getLabellastedbuys["productid"] . \'"><span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                                    <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                                  </svg></span>\' . _(\'Güncellemeler\') . \'</button>\';
                          $buttonLicenseSettings = \'<button type="button" class="btn btn-sm btn-info licenseUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front-fill" viewBox="0 0 16 16">
                                                                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2.5 1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h2a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-2zm0 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 2a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z" />
                                                                      </svg></span>\' . _(\'Lisans Ayarları\') . \'</button>\';
                        }
                      } else {

                        $buttonLicenseSettings = \'\';
                        $backgroundStatus = "bg-light-danger";
                        if ($getLabellastedbuys["gametype"] == 1) {
                          $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success playUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'" data-order="\' . $selectedProduct["order"] . \'"><span class="svg-icon svg-icon-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                      <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                    </svg>
                                                  </span>\' . _(\'Yenile\') . \'
                                                </button>\';
                          $mainStatus = (\'<div class="badge badge-light-danger fs-4 mb-6">\' . _(\'Süresi bitmiş.\') . \'</div>\');
                        } elseif ($getLabellastedbuys["gametype"] == 2) {
                          $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success skinUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                      <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                    </svg>
                                                  </span>\' . _(\'Yenile\') . \'
                                                </button>\';
                          $mainStatus = (\'<div class="badge badge-light-danger fs-4 mb-6">\' . _(\'Süresi bitmiş.\') . \'</div>\');
                        } else {
                          $buttonExpirity = \'<button type="button" class="btn btn-sm btn-success duetUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-exchange" viewBox="0 0 16 16">
                                                      <path d="M0 5a5.002 5.002 0 0 0 4.027 4.905 6.46 6.46 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05c0-.046 0-.093.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.46 3.46 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98c-.003.046-.003.097-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5zm16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0zm-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787H8.25zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674l.077.018z" />
                                                    </svg>
                                                  </span>\' . _(\'Aidat Ödeme\') . \'
                                                </button>\';
                          $mainStatus = (\'<div class="badge badge-light-danger fs-4 mb-6">\' . _(\'Aidat ödenmesi gerekli!\') . \'</div>\');
                        }
                      }
                    } else {


                      if (in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
                        if ($selectedProduct) {
                          if ($getLabellastedbuys["gametype"] == 1) {
                            $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                            $backgroundStatus = "bg-light-warning";
                            $mainStatus = \'<div class="badge badge-light-warning fs-4 mb-6">\' . _(\'Oyun aktarımı bekliyor...\') . \'</div>\';
                            $buttonUpdates = \'<button type="button" class="btn btn-sm btn-warning my-2 playNow" data-id="\' . $getLabellastedbuys["lisansID"] . \'" data-order="\' . $order . \'">
                                  <span class="svg-icon svg-icon-1">
                                     <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z" fill="currentColor"/>
<path d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z" fill="currentColor"/>
<path opacity="0.3" d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z" fill="currentColor"/>
<path opacity="0.3" d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z" fill="currentColor"/>
</svg>
                                  </span> \' . _(\'Oyuna Aktar\') . \'</button>\';
                            if ($moveProductEnabled) {
                              $buttonMoveProduct = \'<button type="button" class="btn btn-sm btn-primary my-2 moveProduct" data-id="\' . $getLabellastedbuys["lisansID"] . \'">
                                  <span class="svg-icon svg-icon-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
                                      <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
                                    </svg>
                                  </span> \' . _(\'Ürünü Taşı\') . \'</button>\';
                            }
                            $buttonLicenseSettings = \'\';
                          } elseif ($getLabellastedbuys["gametype"] == 2) {
                          }
                        } else {
                          $imageStatus = "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                          $backgroundStatus = "bg-light-danger";
                          $mainStatus = \'<div class="badge badge-light-danger fs-4 mb-6">\' . _(\'Ürün bulunamadı\') . \'</div>\';
                          $buttonUpdates = \'\';
                          $buttonLicenseSettings = \'\';
                        }
                      } else {
                        $imageStatus = "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                        $backgroundStatus = "bg-light-success";
                        $mainStatus = \'<div class="badge badge-light-success fs-4 mb-6">\' . _(\'Çalıştırılmayı bekliyor...\') . \'</div>\';
                        $buttonUpdates = \'<button type="button" class="btn btn-sm btn-dark my-2 updates" data-id="\' . $getLabellastedbuys["productid"] . \'">
                              <span class="svg-icon svg-icon-1">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                      <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z"/>
                                  </svg>
                              </span> \' . _(\'Güncellemeler\') . \'</button>\';
                        $buttonLicenseSettings = \'<button type="button" class="btn btn-sm btn-info licenseUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'">
                              <span class="svg-icon svg-icon-1">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front-fill" viewBox="0 0 16 16">
                                      <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2.5 1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h2a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-2zm0 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 2a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z"/>
                                  </svg>
                              </span> \' . _(\'Lisans Ayarları\') . \'</button>\';
                      }
                    }
                  }
                } else {
                  if ($getLabellastedbuys["suspendStatus"] == 1) {
                    $backgroundStatus = "bg-light-danger";
                    $imageStatus = "https://cdn-icons-png.flaticon.com/512/76/76402.png";
                    $buttonSuspended = \'<button type="button" class="btn btn-sm btn-danger" >
                                      <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-octagon-fill" viewBox="0 0 16 16">
                                          <path d="M11.46.146A.5.5 0 0 0 11.107 0H4.893a.5.5 0 0 0-.353.146L.146 4.54A.5.5 0 0 0 0 4.893v6.214a.5.5 0 0 0 .146.353l4.394 4.394a.5.5 0 0 0 .353.146h6.214a.5.5 0 0 0 .353-.146l4.394-4.394a.5.5 0 0 0 .146-.353V4.893a.5.5 0 0 0-.146-.353L11.46.146zM8 4c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995A.905.905 0 0 1 8 4zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                        </svg>
                                      </span>\'
                      . _(\'Askıya Alındı\') . \'
                                    </button>\';
                  } else {
                    if ($getLabellastedbuys["gametype"] == 1) {
                      $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                    } elseif ($getLabellastedbuys["gametype"] == 2) {
                      $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                    } else {
                      $imageStatus = (\'/Files/Assets/img/store/products/\' . $getLabellastedbuys["image_id"] . \'.\' . $getLabellastedbuys["image_type"]);
                    }
                    if ($getLabellastedbuys["totalStart"] > 0) {
                      if (!in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
                        $bodyStatus =
                          \'<div class="col-12 px-3">
                                <div class="row d-flex justify-content-center gap-1 align-items-center">
                                  <div class="col-3 text-center">
                                    <div class="symbol symbol-50px symbol" style="margin-top:-10px;" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Bilgi ">
                                      <div class="symbol-label shadow p-3 text-shadow bg-light-warning">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-clipboard2-data-fill" viewBox="0 0 16 16">
                                          <path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5Z" />
                                          <path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585c.055.156.085.325.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5c0-.175.03-.344.085-.5ZM10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7Zm-6 4a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1Zm4-3a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0V9a1 1 0 0 1 1-1Z" />
                                        </svg>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-8">
                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 mx-3">
                                      <div class="fs-6 fw-bolder text-gray-700">\' . $userTotalStarts . (\'
                                      </div>
                                      <div class="fw-bold text-gray-400">
                                        \'.htmlspecialchars(\\mvc_i18n_label(\'ui_43df475e8717514a\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\').\'
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>\');
                        $backgroundStatus = "bg-light-info";
                        $buttonSuspended = null;
                        $backgroundStatus = "bg-light-info";
                        $buttonUpdates = \'<button type="button" class="btn btn-sm btn-dark my-2 updates" data-id="\' . $getLabellastedbuys["productid"] . \'"><span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                                    <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                                  </svg></span>\' . _(\'Güncellemeler\') . \'</button>\';
                        $buttonLicenseSettings = \'<button type="button" class="btn btn-sm btn-info licenseUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'"><span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front-fill" viewBox="0 0 16 16">
                                                                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2.5 1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h2a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-2zm0 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 2a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z" />
                                                                      </svg></span>\' . _(\'Lisans Ayarları\') . \'</button>\';
                      }
                    } else {

                      if (in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
                        if ($selectedProduct) {
                          if ($getLabellastedbuys["gametype"] == 1) {
                            $imageStatus = $selectedProduct["image"] ?? "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                            $backgroundStatus = "bg-light-warning";
                            $mainStatus = \'<div class="badge badge-light-warning fs-4 mb-6">\' . _(\'Oyun aktarımı bekliyor...\') . \'</div>\';
                            $buttonUpdates = \'<button type="button" class="btn btn-sm btn-warning my-2 playNow" data-id="\' . $getLabellastedbuys["lisansID"] . \'" data-order="\' . $order . \'">
                                  <span class="svg-icon svg-icon-1">
                                     <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z" fill="currentColor"/>
<path d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z" fill="currentColor"/>
<path opacity="0.3" d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z" fill="currentColor"/>
<path opacity="0.3" d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z" fill="currentColor"/>
</svg>
                                  </span> \' . _(\'Oyuna Aktar\') . \'</button>\';
                            if ($moveProductEnabled) {
                              $buttonMoveProduct = \'<button type="button" class="btn btn-sm btn-primary my-2 moveProduct" data-id="\' . $getLabellastedbuys["lisansID"] . \'">
                                  <span class="svg-icon svg-icon-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
                                      <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
                                    </svg>
                                  </span> \' . _(\'Ürünü Taşı\') . \'</button>\';
                            }
                            $buttonLicenseSettings = \'\';
                          } elseif ($getLabellastedbuys["gametype"] == 2) {
                          }
                        } else {
                          $imageStatus = "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                          $backgroundStatus = "bg-light-danger";
                          $mainStatus = \'<div class="badge badge-light-danger fs-4 mb-6">\' . _(\'Ürün bulunamadı\') . \'</div>\';
                          $buttonUpdates = \'\';
                          $buttonLicenseSettings = \'\';
                        }
                      } else {
                        $imageStatus = "https://cdn-icons-png.flaticon.com/512/81/81020.png";
                        $backgroundStatus = "bg-light-success";
                        $mainStatus = \'<div class="badge badge-light-success fs-4 mb-6">\' . _(\'Çalıştırılmayı bekliyor...\') . \'</div>\';
                        $buttonUpdates = \'<button type="button" class="btn btn-sm btn-dark my-2 updates" data-id="\' . $getLabellastedbuys["productid"] . \'">
                              <span class="svg-icon svg-icon-1">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                      <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z"/>
                                  </svg>
                              </span> \' . _(\'Güncellemeler\') . \'</button>\';
                        $buttonLicenseSettings = \'<button type="button" class="btn btn-sm btn-info licenseUpdate" data-id="\' . $getLabellastedbuys["lisansID"] . \'">
                              <span class="svg-icon svg-icon-1">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front-fill" viewBox="0 0 16 16">
                                      <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2.5 1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h2a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-2zm0 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 2a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1zm3 0a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z"/>
                                  </svg>
                              </span> \' . _(\'Lisans Ayarları\') . \'</button>\';
                      }
                    }
                  }
                }

                if (isset($getLabellastedbuys["server_id"])) {
                  if ($getLabellastedbuys["buyer_user_id"] == $getAccount["id"]) {
                    if ($getLabellastedbuys["status"] == "true") {
                      $imageStatus = "https://minecraftitemids.com/item/128/" . $getLabellastedbuys[\'material\'] . ".png";
                      $backgroundStatus = "bg-light-danger";
                      $mainStatus = \'<div class="badge badge-light-success fs-4 mb-6">\' . _(\'Alındı...\') . \'</div>\';
                      $buttonUpdates = \'\';
                      $buttonLicenseSettings = \'\';
                    } else {
                      $imageStatus = "https://minecraftitemids.com/item/128/" . $getLabellastedbuys[\'material\'] . ".png";
                      $backgroundStatus = "bg-light-warning";
                      $mainStatus = \'<div class="badge badge-light-warning fs-4 mb-6">\' . _(\'Oyun aktarımı bekliyor...\') . \'</div>\';
                      $buttonUpdates = \'<button type="button" class="btn btn-sm btn-warning my-2 auctionNow" data-id="\' . $getLabellastedbuys["urunID"] . \'">
                                  <span class="svg-icon svg-icon-1">
                                      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z" fill="currentColor"/>
<path d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z" fill="currentColor"/>
<path opacity="0.3" d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z" fill="currentColor"/>
<path opacity="0.3" d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z" fill="currentColor"/>
</svg>
                                  </span> \' . _(\'Oyuna Aktar\') . \'</button>\';
                      $buttonLicenseSettings = \'\';
                    }
                  } else {
                    $imageStatus = "https://minecraftitemids.com/item/128/" . $getLabellastedbuys[\'material\'] . ".png";
                    if ($getLabellastedbuys["buyer_user_id"]) {
                      $backgroundStatus = "bg-light-primary";
                      $mainStatus = \'<div class="badge badge-light-success fs-4 mb-6">\' . _(\'Başarıyla satıldı!\') . \'</div>\';
                      $buttonUpdates = \'\';
                      $buttonLicenseSettings = \'\';
                    } else {
                      $backgroundStatus = "bg-light-success";
                      $mainStatus = \'<div class="badge badge-light-warning fs-4 mb-6">\' . _(\'Satılmayı bekliyor...\') . \'</div>\';
                      $buttonUpdates = \'<button type="button" class="btn btn-sm btn-success my-2 auctionNows" data-id="\' . $getLabellastedbuys["urunID"] . \'">
                                  <span class="svg-icon svg-icon-1">
                                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M2 4.63158C2 3.1782 3.1782 2 4.63158 2H13.47C14.0155 2 14.278 2.66919 13.8778 3.04006L12.4556 4.35821C11.9009 4.87228 11.1726 5.15789 10.4163 5.15789H7.1579C6.05333 5.15789 5.15789 6.05333 5.15789 7.1579V16.8421C5.15789 17.9467 6.05333 18.8421 7.1579 18.8421H16.8421C17.9467 18.8421 18.8421 17.9467 18.8421 16.8421V13.7518C18.8421 12.927 19.1817 12.1387 19.7809 11.572L20.9878 10.4308C21.3703 10.0691 22 10.3403 22 10.8668V19.3684C22 20.8218 20.8218 22 19.3684 22H4.63158C3.1782 22 2 20.8218 2 19.3684V4.63158Z" fill="currentColor"/>
<path d="M10.9256 11.1882C10.5351 10.7977 10.5351 10.1645 10.9256 9.77397L18.0669 2.6327C18.8479 1.85165 20.1143 1.85165 20.8953 2.6327L21.3665 3.10391C22.1476 3.88496 22.1476 5.15129 21.3665 5.93234L14.2252 13.0736C13.8347 13.4641 13.2016 13.4641 12.811 13.0736L10.9256 11.1882Z" fill="currentColor"/>
<path d="M8.82343 12.0064L8.08852 14.3348C7.8655 15.0414 8.46151 15.7366 9.19388 15.6242L11.8974 15.2092C12.4642 15.1222 12.6916 14.4278 12.2861 14.0223L9.98595 11.7221C9.61452 11.3507 8.98154 11.5055 8.82343 12.0064Z" fill="currentColor"/>
</svg>
                                  </span> \' . _(\'Düzenle\') . \'</button>\';
                      $buttonLicenseSettings = \'\';
                    }
                  }
                }

                $isLicenseItem = (($getLabellastedbuys["item_type"] ?? \'\') === \'license\');

                if (
                  $upgradeProductEnabled
                  && $isLicenseItem
                  && (int)($getLabellastedbuys["suspendStatus"] ?? 0) !== 1
                  && ($getLabellastedbuys["productType"] ?? \'\') === \'minecraft\'
                  && (int)($getLabellastedbuys["gametype"] ?? 0) === 1
                  && isset($pluginData)
                  && is_array($pluginData)
                  && count($pluginData) > 1
                ) {
                  $currentUpgradeOrder = (int)($getLabellastedbuys["minecraft"] ?? 0);
                  $currentUpgradeIndex = null;
                  $upgradeVariants = array_values($pluginData);

                  foreach ($upgradeVariants as $upgradeIndex => $upgradeVariant) {
                    if (
                      is_array($upgradeVariant)
                      && isset($upgradeVariant["order"])
                      && (int)$upgradeVariant["order"] === $currentUpgradeOrder
                    ) {
                      $currentUpgradeIndex = $upgradeIndex;
                      break;
                    }
                  }

                  if ($currentUpgradeIndex !== null && $currentUpgradeIndex < count($upgradeVariants) - 1) {
                    $buttonUpgradeProduct = \'<button type="button" class="btn btn-sm btn-primary my-2 productUpgrade" data-id="\' . (int)$getLabellastedbuys["lisansID"] . \'">
                      <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                          <path d="M7.646 1.146a.5.5 0 0 1 .708 0l4 4a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L4.354 5.854a.5.5 0 1 1-.708-.708l4-4z"/>
                          <path d="M1 13.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13a.5.5 0 0 1-.5-.5z"/>
                        </svg>
                      </span>\' . _(\'Ürünü Yükselt\') . \'
                    </button>\';
                  }
                }

                if ($smmPanelEnabled && $isLicenseItem) {
                  $buttonUpdates = \'\';
                  $buttonLicenseSettings = \'\';

                  $serviceType = strtolower(trim((string) ($getLabellastedbuys["service_type"] ?? \'\')));
                  $providerId = (int) ($getLabellastedbuys["provider_id"] ?? 0);
                  $providerServiceId = trim((string) ($getLabellastedbuys["provider_service_id"] ?? \'\'));
                  $isSmmLicense = in_array($serviceType, [\'manual\', \'provider\'], true);
                  $isAutomaticSmm = ($serviceType === \'provider\') && $providerId > 0 && $providerServiceId !== \'\';

                  if ($isSmmLicense) {
                    $licenseId = (int) ($getLabellastedbuys["lisansID"] ?? 0);
                    $minQuantity = max(0, (int) ($getLabellastedbuys["min_quantity"] ?? 0));
                    $maxQuantity = max(0, (int) ($getLabellastedbuys["max_quantity"] ?? 0));
                    $deliveryQuantity = (int) ($getLabellastedbuys["quantity"] ?? 0);
                    if ($deliveryQuantity <= 0) {
                      $deliveryQuantity = $minQuantity > 0 ? $minQuantity : 1;
                    }

                    $progressPercent = max(0, min(100, (int) ($getLabellastedbuys["smm_progress_percent"] ?? 0)));
                    $progressText = ($progressPercent >= 100)
                      ? _(\'Gönderim tamamlandı.\')
                      : _(\'Başlatılmayı bekliyor.\');

                    if ($isAutomaticSmm) {
                      $buttonExpirity = \'<button type="button" class="btn btn-sm btn-primary smmStartProcess" data-id="\' . $licenseId . \'" data-progress-id="smm_progress_\' . $licenseId . \'" data-text-id="smm_progress_text_\' . $licenseId . \'">
                                            \' . _(\'İşlem Başlat\') . \'
                                          </button>\';

                      $bodyStatus = ($bodyStatus ?? \'\') . \'
                        <div class="col-12 px-3 mt-3">
                          <div class="border border-gray-300 border-dashed rounded p-3 text-start">
                            <span class="badge badge-light-primary mb-2">\' . _(\'Otomatik Gönderim\') . \'</span>
                            <div class="row g-2 mb-3">
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Gönderim\') . \'</small><span class="fw-bold">\' . $deliveryQuantity . \'</span></div>
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Min\') . \'</small><span class="fw-bold">\' . ($minQuantity > 0 ? $minQuantity : \'-\') . \'</span></div>
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Max\') . \'</small><span class="fw-bold">\' . ($maxQuantity > 0 ? $maxQuantity : \'-\') . \'</span></div>
                            </div>
                            <div class="progress h-8px mb-1">
                              <div id="smm_progress_\' . $licenseId . \'" class="progress-bar bg-primary" role="progressbar" style="width:\' . $progressPercent . \'%;" aria-valuenow="\' . $progressPercent . \'" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small id="smm_progress_text_\' . $licenseId . \'" class="text-muted">%\' . $progressPercent . \' - \' . $progressText . \'</small>
                          </div>
                        </div>\';
                    } else {
                      $buttonExpirity = \'\';
                      $bodyStatus = ($bodyStatus ?? \'\') . \'
                        <div class="col-12 px-3 mt-3">
                          <div class="border border-gray-300 border-dashed rounded p-3 text-start">
                            <span class="badge badge-light-warning mb-2">\' . _(\'İşlem Onay Bekliyor\') . \'</span>
                            <div class="row g-2">
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Gönderim\') . \'</small><span class="fw-bold">\' . $deliveryQuantity . \'</span></div>
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Min\') . \'</small><span class="fw-bold">\' . ($minQuantity > 0 ? $minQuantity : \'-\') . \'</span></div>
                              <div class="col-4"><small class="text-muted d-block">\' . _(\'Max\') . \'</small><span class="fw-bold">\' . ($maxQuantity > 0 ? $maxQuantity : \'-\') . \'</span></div>
                            </div>
                          </div>
                        </div>\';
                    }
                  }
                }
                ',
    ],
    'value_imagestatus_source' => [
        'kind' => 'php',
        'code' => 'echo $imageStatus; ',
    ],
    'value_mainstatus' => [
        'kind' => 'php',
        'code' => 'echo $mainStatus; ',
    ],
    'value_getlabellastedbuys_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getLabellastedbuys["created_at"], 0, true); ',
    ],
    'value_getlabellastedbuys_server_id_getlabellastedbuys_custom_title' => [
        'kind' => 'php',
        'code' => 'echo isset($getLabellastedbuys[\'server_id\'])
                              ? mc2html($getLabellastedbuys[\'custom_title\'])
                              : (
                                in_array($getLabellastedbuys["gametype"], [1, 2, 3])
                                && isset($selectedProduct["name"])
                                ? htmlspecialchars($selectedProduct["name"])
                                : htmlspecialchars($getLabellastedbuys["name"])
                              ); ',
    ],
    'value_listlastversion_version' => [
        'kind' => 'php',
        'code' => 'echo $listLastVersion["version"]; ',
    ],
    'if_has_getlabellastedbuys_server_id' => [
        'kind' => 'php',
        'code' => 'if (isset($getLabellastedbuys[\'server_id\'])): ',
    ],
    'value_getlabellastedbuys_description' => [
        'kind' => 'echo',
        'code' => ' mc2html($getLabellastedbuys[\'description\']) ',
    ],
    'if_getlabellastedbuys_buyer_user_id' => [
        'kind' => 'php',
        'code' => 'if ($getLabellastedbuys["buyer_user_id"]): ',
    ],
    'if_getlabellastedbuys_creator_id_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getLabellastedbuys[\'creator_id\'] == $getAccount["id"]): ',
    ],
    'prepare_uid_avatarurl_frameurl' => [
        'kind' => 'php',
        'code' => '  $uid        = $getLabellastedbuys[\'buyer_user_id\'];
  $avatarUrl  = getUserAvatar($uid);
  $frameUrl   = getUserAvatarFrameUrl($uid) ?? \'\';
',
    ],
    'value_avatarurl_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarUrl) ',
    ],
    'if_not_empty_frameurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($frameUrl)): ',
    ],
    'value_frameurl_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frameUrl) ',
    ],
    'end_not_empty_frameurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_uid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($uid) ',
    ],
    'end_getlabellastedbuys_creator_id_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getlabellastedbuys_buyer_user_id_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getLabellastedbuys[\'buyer_user_id\'] == $getAccount["id"]): ',
    ],
    'if_getlabellastedbuys_creator_id_not_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getLabellastedbuys[\'creator_id\'] != $getAccount["id"]): ',
    ],
    'prepare_uid_avatarurl_frameurl_primary' => [
        'kind' => 'php',
        'code' => '  $uid        = $getLabellastedbuys[\'creator_id\'];
  $avatarUrl  = getUserAvatar($uid);
  $frameUrl   = getUserAvatarFrameUrl($uid) ?? \'\';
',
    ],
    'value_avatarurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarUrl) ',
    ],
    'if_not_empty_frameurl_primary' => [
        'kind' => 'php',
        'code' => 'if (!empty($frameUrl)): ',
    ],
    'value_frameurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frameUrl) ',
    ],
    'end_not_empty_frameurl_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_uid_primary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($uid) ',
    ],
    'end_getlabellastedbuys_creator_id_not_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getlabellastedbuys_buyer_user_id_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_getlabellastedbuys_buyer_user_id' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'if_getlabellastedbuys_creator_id_not_equal_getaccount_id_primary' => [
        'kind' => 'php',
        'code' => 'if ($getLabellastedbuys[\'creator_id\'] != $getAccount["id"]): ',
    ],
    'prepare_uid_avatarurl_frameurl_tertiary' => [
        'kind' => 'php',
        'code' => '  $uid        = $getLabellastedbuys[\'buyer_user_id\'];
  $avatarUrl  = getUserAvatar($uid);
  $frameUrl   = getUserAvatarFrameUrl($uid) ?? \'\';
',
    ],
    'value_avatarurl_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarUrl) ',
    ],
    'if_not_empty_frameurl_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!empty($frameUrl)): ',
    ],
    'value_frameurl_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frameUrl) ',
    ],
    'end_not_empty_frameurl_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_uid_tertiary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($uid) ',
    ],
    'end_getlabellastedbuys_creator_id_not_equal_getaccount_id_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getlabellastedbuys_buyer_user_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_enchs_enchantmentnames_key_name' => [
        'kind' => 'php',
        'code' => '                                  $enchs = !empty($getLabellastedbuys[\'enchantments\'])
                                    ? explode(\',\', $getLabellastedbuys[\'enchantments\'])
                                    : [];
                                  $enchantmentNames = [
                                    \'PROTECTION\'           => _(\'Koruma\'),
                                    \'FIRE_PROTECTION\'      => _(\'Ateş Koruması\'),
                                    \'FEATHER_FALLING\'      => _(\'Yumuşak İniş\'),
                                    \'BLAST_PROTECTION\'     => _(\'Patlama Koruması\'),
                                    \'PROJECTILE_PROTECTION\' => _(\'Fırlatma Koruması\'),
                                    \'RESPIRATION\'          => _(\'Solungaç\'),
                                    \'AQUA_AFFINITY\'        => _(\'Su İştahı\'),
                                    \'THORNS\'               => _(\'Dikenler\'),
                                    \'DEPTH_STRIDER\'        => _(\'Derin Adım\'),
                                    \'FROST_WALKER\'         => _(\'Buz Yürüyüşü\'),
                                    \'SHARPNESS\'            => _(\'Keskinlik\'),
                                    \'SMITE\'                => _(\'Elem\'),
                                    \'BANE_OF_ARTHROPODS\'   => _(\'Eklem Bacaklı Avcısı\'),
                                    \'KNOCKBACK\'            => _(\'Geri Tepme\'),
                                    \'FIRE_ASPECT\'          => _(\'Alevden Çehre\'),
                                    \'LOOTING\'              => _(\'Yağma\'),
                                    \'SWEEPING_EDGE\'        => _(\'Süpürücü Kenar\'),
                                    \'EFFICIENCY\'           => _(\'Verimlilik\'),
                                    \'SILK_TOUCH\'           => _(\'İpeksi Dokunuş\'),
                                    \'UNBREAKING\'           => _(\'Dayanıklılık\'),
                                    \'FORTUNE\'              => _(\'Talih\'),
                                    \'POWER\'                => _(\'Güç\'),
                                    \'PUNCH\'                => _(\'Darbe\'),
                                    \'FLAME\'                => _(\'Alev\'),
                                    \'INFINITY\'             => _(\'Sonsuzluk\'),
                                    \'LURE\'                 => _(\'Çekim\'),
                                    \'LUCK_OF_THE_SEA\'      => _(\'Deniz Şansı\'),
                                    \'MENDING\'              => _(\'Onarım\'),
                                    \'PIERCING\'             => _(\'Delici\'),
                                    \'QUICK_CHARGE\'         => _(\'Hızlı Şarj\'),
                                    \'MULTISHOT\'            => _(\'Çoklu Atış\'),
                                    \'CHANNELING\'           => _(\'Yönlendirme\'),
                                    \'IMPALING\'             => _(\'Saplama\'),
                                    \'RIPTIDE\'              => _(\'Akıntı\'),
                                    \'LOYALTY\'              => _(\'Sadakat\'),
                                    \'VANISHING_CURSE\'      => _(\'Kaybolma Laneti\'),
                                    \'BINDING_CURSE\'        => _(\'Bağlanma Laneti\'),
                                  ];
                                  if ($enchs):
                                    foreach ($enchs as $e):
                                      list($key, $lvl) = explode(\':\', $e);
                                      $key  = strtoupper($key);
                                      $name = $enchantmentNames[$key]
                                        ?? ucwords(strtolower(str_replace(\'_\', \' \', $key)));
                                  ',
    ],
    'value_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($name) ',
    ],
    'value_lvl' => [
        'kind' => 'echo',
        'code' => ' intval($lvl) ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => '                                    endforeach;
                                  else:
                                    ',
    ],
    'end_combineditems_as_getlabellastedbuys' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getlabellastedbuys_quantity' => [
        'kind' => 'echo',
        'code' => ' intval($getLabellastedbuys[\'quantity\'] ?? 1) ',
    ],
    'value_getlabellastedbuys_credit_cost' => [
        'kind' => 'php',
        'code' => 'echo formatPrice($getLabellastedbuys[\'credit_cost\']); ',
    ],
    'else_labellastedbuys_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'run_if_in_array_isset_emoji' => [
        'kind' => 'php',
        'code' => '                              if (
                                !in_array($getLabellastedbuys["gametype"], [1, 2, 3])
                                && isset($selectedProduct["details"])
                              ) {
                                echo emoji(limitText(strip_tags($selectedProduct["details"]), 120));
                              } else {
                                echo emoji(limitText(strip_tags($getLabellastedbuys["details"]), 120));
                              }
                              ',
    ],
    'end_run_in_array_isset_emoji' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_bodystatus' => [
        'kind' => 'php',
        'code' => 'echo $bodyStatus; ',
    ],
    'value_buttonexpirity' => [
        'kind' => 'php',
        'code' => 'echo $buttonExpirity; ',
    ],
    'value_buttonsuspended' => [
        'kind' => 'php',
        'code' => 'echo $buttonSuspended; ',
    ],
    'value_buttonupdates' => [
        'kind' => 'php',
        'code' => 'echo $buttonUpdates; ',
    ],
    'value_buttonmoveproduct' => [
        'kind' => 'php',
        'code' => 'echo $buttonMoveProduct; ',
    ],
    'value_buttonupgradeproduct' => [
        'kind' => 'php',
        'code' => 'echo $buttonUpgradeProduct; ',
    ],
    'value_buttonlicensesettings' => [
        'kind' => 'php',
        'code' => 'echo $buttonLicenseSettings; ',
    ],
    'end_labellastedbuys_rowcount' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_reviewstatus_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ((int)($getSettings["licenseStatus"] ?? 0) === 1 && (int)($getSettings["reviewStatus"] ?? 0) === 1): ',
    ],
    'end_getsettings_reviewstatus_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'moveProducts\'); ',
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'productUpgrade\'); ',
    ],
    'if_labellastedbuys_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ((int)($getSettings["licenseStatus"] ?? 0) === 1 && (int)($getSettings["reviewStatus"] ?? 0) === 1 && $labellastedbuys->rowCount() > 0) : ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_review_for_product\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_product_reviews' => [
        'kind' => 'php',
        'code' => 'echo ($yorumForUrun->rowCount() == 0) ? "disabled" : null; ',
    ],
    'if_product_reviews_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($yorumForUrun->rowCount() > 0) : ',
    ],
    'loop_product_reviews_as_get_product_reviews' => [
        'kind' => 'php',
        'code' => 'foreach ($yorumForUrun as $getYorumForUrun) : ',
    ],
    'prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.myproducts/data/load_user_product_review\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_my_product_reviews_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($yorumumUrunleri->rowCount() > 0) : ',
    ],
    'else_my_product_reviews_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_get_product_reviews_product_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getYorumForUrun["urunProduct"]; ',
    ],
    'value_get_product_reviews_name' => [
        'kind' => 'php',
        'code' => 'echo $getYorumForUrun["name"]; ',
    ],
    'end_my_product_reviews_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_product_reviews_as_get_product_reviews' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_product_reviews_as_get_product_reviews' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'insertReviews\'); ',
    ],
    'end_product_reviews_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
