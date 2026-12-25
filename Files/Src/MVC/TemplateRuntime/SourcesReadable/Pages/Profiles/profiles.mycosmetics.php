<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/prepare/csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_label_loop_license_history\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_labellastedbuys\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_licenseitems_combineditems_anull_bnull' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_licenses_combineditems_anull_bnull\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            $licenses->execute([$getAccount["id"]]);
            $licenseItems = $licenses->fetchAll(PDO::FETCH_ASSOC);


            $combinedItems = array_merge($licenseItems);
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
            $verticalHeader = _("Kozmetik Ürünü Sağlanmadı!");
            $verticalBody = _("Hesabınızda bulunan kozmetik ürünleri listelenemedi.");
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
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_product_type\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_selectedskintop_selectedskinbadgename_selectedbutton' => [
        'kind' => 'php',
        'code' => '                if ($getLabellastedbuys["selectedSkin"] != 1) {
                  $selectedSkinTop = "danger";
                  $selectedSkinBadgeName = _("Seçilmedi!");
                  $selectedButton = \' <div class="col-12 px-6 py-3"><button type="button"  class="col-12 btn btn-light-primary my-2 gameSelect" data-id="\' . $getLabellastedbuys["lisansID"] . \'">\' . _(\'Skini Seç\') . \'</button>\';
                } else {
                  $selectedSkinTop = "success";
                  $selectedSkinBadgeName = _("Seçildi!");
                  $selectedButton = \' <div class="col-12 px-6 py-3"><button type="button"  class="col-12 btn btn-light-success my-2 gameSelect" data-id="\' . $getLabellastedbuys["lisansID"] . \'">\' . _(\'Skinin Seçimini Kaldır\') . \'</button>\';
                }
                ',
    ],
    'value_getlabellastedbuys_license_id_data_id' => [
        'kind' => 'echo',
        'code' => ' $getLabellastedbuys["lisansID"] ',
    ],
    'value_selectedskintop_css_class' => [
        'kind' => 'echo',
        'code' => ' $selectedSkinTop ',
    ],
    'value_imagestatus' => [
        'kind' => 'echo',
        'code' => ' $imageStatus; ',
    ],
    'value_selectedskintop' => [
        'kind' => 'echo',
        'code' => ' $selectedSkinTop ',
    ],
    'value_selectedskinbadgename' => [
        'kind' => 'echo',
        'code' => ' $selectedSkinBadgeName; ',
    ],
    'value_getlabellastedbuys_created_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($getLabellastedbuys["created_at"], 0, true); ',
    ],
    'value_getlabellastedbuys_selectedskin_css_class' => [
        'kind' => 'echo',
        'code' => ' $getLabellastedbuys["selectedSkin"] != 1 ? \'btn-light-primary\' : \'btn-light-success\' ',
    ],
    'value_getlabellastedbuys_license_id' => [
        'kind' => 'echo',
        'code' => ' $getLabellastedbuys["lisansID"] ',
    ],
    'text_skin_select' => [
        'kind' => 'echo',
        'code' => ' $getLabellastedbuys["selectedSkin"] != 1 ? _(\'Skini Seç\') : _(\'Skinin Seçimini Kaldır\') ',
    ],
    'end_prepare_selectedskintop_selectedskinbadgename_selectedbutton' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mcname_mvcfragmentvars_rowcos_usercos_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '
      $mcName = getMinecraftRealName($getAccount["id"]);
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_stmt_cos\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

      $stmtCos->execute([$mcName]);
      $rowCos = $stmtCos->fetch(PDO::FETCH_ASSOC);
      $userCos = $rowCos
        ? json_decode($rowCos[\'cosmetics\'], true)
        : [
          \'balloon\' => [],
          \'anımated_hat\' => [],
          \'gadget\' => [],
          \'companıon\' => [],
          \'partıcle\' => [],
          \'banner\' => [],
          \'hat\' => [],
          \'morph\' => [],
          \'pet\' => [],
          \'clothes\' => []
        ];
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.mycosmetics/data/load_licenses_mcname_rowcos_usercos\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

      $licenses->execute([$getAccount["id"]]);
      $licenseItems = $licenses->fetchAll(PDO::FETCH_ASSOC);

      usort($licenseItems, function ($a, $b) {
        $aNull = is_null($a[\'sort_order\']);
        $bNull = is_null($b[\'sort_order\']);
        if ($aNull && !$bNull) return 1;
        if (!$aNull && $bNull) return -1;
        if ($a[\'sort_order\'] == $b[\'sort_order\']) {
          return strtotime($b[\'licenseCreatedAt\']) - strtotime($a[\'licenseCreatedAt\']);
        }
        return $a[\'sort_order\'] <=> $b[\'sort_order\'];
      });

      $categories = [
        \'hat\'          => _(\'Şapkalarım\'),
        \'balloon\'      => _(\'Balonlarım\'),
        \'companıon\'    => _(\'Maskotlarım\'),
        \'banner\'       => _(\'Afişlerim\'),
        \'anımated_hat\' => _(\'Tepkilerim\'),
        \'clothes\'      => _(\'Kostümlerim\'),
        \'partıcle\'     => _(\'Efektlerim\'),
        \'morph\'        => _(\'Dönüşümlerim\'),
        \'pet\'          => _(\'Hayvanlarım\'),
        \'gadget\'       => _(\'Oyuncaklarım\'),
      ];

      $keyMap = [
        \'hat\' => \'hat\',
        \'balloon\' => \'balloon\',
        \'animatedhat\' => \\mvc_i18n_label(\'ui_c183aa3ad77f4207\'),
        \'clothes\' => \'clothes\',
        \'gadget\' => \'gadget\',
        \'companion\' => \\mvc_i18n_label(\'ui_ba04e80218a3c988\'),
        \'particle\' => \\mvc_i18n_label(\'ui_9f83542e3b55d5b9\'),
        \'banner\' => \'banner\',
        \'morphe\' => \'morph\',
        \'pet\' => \'pet\'
      ];
      ',
    ],
    'prepare_catkey_hasatleastone_skindata_selected_type_jsonkey' => [
        'kind' => 'php',
        'code' => 'foreach ($categories as $catKey => $catTitle):
        $hasAtLeastOne = false;
        foreach ($licenseItems as $item) {
          $skinData = json_decode($item[\'cosmetic_data\'], true);
          $selected = is_array($skinData) && count($skinData) > 0 ? $skinData[0] : null;
          if (!$selected) continue;

          $type = $selected[\'cosmetic_type\'];
          $jsonKey = $keyMap[$type] ?? $type;
          if ($jsonKey !== $catKey) continue;

          if (!empty($userCos[$jsonKey])) {
            $hasAtLeastOne = true;
            break;
          }
        }

        if (!$hasAtLeastOne) continue;
      ',
    ],
    'value_cattitle' => [
        'kind' => 'echo',
        'code' => ' $catTitle ',
    ],
    'prepare_hasitem_skindata_selected_type_jsonkey_idx' => [
        'kind' => 'php',
        'code' => '            $hasItem = false;
            foreach ($licenseItems as $item):
              $skinData = json_decode($item[\'cosmetic_data\'], true);
              $selected = is_array($skinData) && count($skinData) > 0 ? $skinData[0] : null;

              if (!$selected) continue;

              $type = $selected[\'cosmetic_type\'];
              $jsonKey = $keyMap[$type] ?? $type;

              if ($jsonKey !== $catKey) continue;

              $idx = intval($skinData[0]["cosmetic_id"]) - 1;
              $containers = \'<div id="cosmetic_container_\' . $item[\'lisansID\'] . \'_\' . $idx . \'" \'
                . \'data-id="\' . $idx . \'" data-type="\' . $type . \'" \'
                . \'class="cosmetic-container" \'
                . \'style="position:relative; display:inline-block; zoom:60%; height:400px;">\'
                . \'<img id="lead-img" src="/Files/Assets/img/lead.png" \'
                . \'style="position:absolute; display:none; width:32px; height:78px;" />\'
                . \'</div>\';

              $sel = ($item[\'selectedSkin\'] ?? 0) == 1;
              $hasItem = true;
            ',
    ],
    'value_item_license_id_data_id' => [
        'kind' => 'echo',
        'code' => ' $item[\'lisansID\'] ',
    ],
    'value_sel_css_class' => [
        'kind' => 'echo',
        'code' => ' $sel ? \'success\' : \'danger\' ',
    ],
    'value_containers' => [
        'kind' => 'echo',
        'code' => ' $containers; ',
    ],
    'value_sel' => [
        'kind' => 'echo',
        'code' => ' $sel ? \'success\' : \'danger\' ',
    ],
    'text_selected' => [
        'kind' => 'echo',
        'code' => ' $sel ? _(\'Seçildi!\') : _(\'Seçilmedi!\'); ',
    ],
    'value_item_created_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($item[\'created_at\'], 0, true); ',
    ],
    'prepare_typelabels_selectlabel_unselectlabel' => [
        'kind' => 'php',
        'code' => '                      $typeLabels = [
                        \'hat\' => _(\'Şapkayı Seç\'),
                        \'balloon\' => _(\'Balonu Seç\'),
                        \'animatedhat\' => _(\'Tepkiyi Seç\'),
                        \'clothes\' => _(\'Kostümü Seç\'),
                        \'gadget\' => _(\'Oyuncağı Seç\'),
                        \'companion\' => _(\'Maskotu Seç\'),
                        \'particle\' => _(\'Efekti Seç\'),
                        \'banner\' => _(\'Afişi Seç\'),
                        \'morphe\' => _(\'Dönüşümü Seç\'),
                        \'pet\' => _(\'Hayvanı Seç\')
                      ];

                      $selectLabel = $typeLabels[$type] ?? _(\'Kozmetiği Seç\');
                      $unselectLabel = $typeLabels[$type] ? str_replace(_(\'Seç\'), _(\'Kaldır\'), $typeLabels[$type]) : _(\'Seçimi Kaldır\');
                      ',
    ],
    'value_sel_primary' => [
        'kind' => 'echo',
        'code' => ' $sel ? \'btn-light-success\' : \'btn-light-primary\' ',
    ],
    'value_item_license_id' => [
        'kind' => 'echo',
        'code' => ' $item[\'lisansID\'] ',
    ],
    'value_type_data_name' => [
        'kind' => 'echo',
        'code' => ' $type ',
    ],
    'value_idx_data_cosmetic_id' => [
        'kind' => 'echo',
        'code' => ' $idx ',
    ],
    'value_sel_unselectlabel_selectlabel' => [
        'kind' => 'echo',
        'code' => ' $sel ? $unselectLabel : $selectLabel ',
    ],
    'end_prepare_catkey_hasatleastone_skindata_selected_type_jsonkey' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_not_hasitem' => [
        'kind' => 'php',
        'code' => 'if (!$hasItem): ',
    ],
    'end_not_hasitem' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_combineditems_as_getlabellastedbuys' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
];
