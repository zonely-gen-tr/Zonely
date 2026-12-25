<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM menus WHERE id = ?");
  $product->execute([get("id")]);
  $getMenu = $product->fetch();

  if (!$getMenu) {
    echo _("Menü bulunamadı!");
    exit;
  }

  $buttonArray = [];
  if (!empty($getMenu['button_json'])) {
    $buttonArray = json_decode($getMenu['button_json'], true) ?? [];
  }
ZONELY_MVC_CODE,
    ],
    'value_get_menu' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getMenu['id'];
ZONELY_MVC_CODE,
    ],
    'value_get_menu_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getMenu['title']);
ZONELY_MVC_CODE,
    ],
    'value_get_menu_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getMenu['icon'] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_get_menu_menu_type_link_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['menu_type'] === 'link') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'if_get_menu_menu_type_modal_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['menu_type'] === 'modal') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'value_get_menu_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getMenu['menu_type'] === 'modal') ? '' : 'display:none;';
ZONELY_MVC_CODE,
    ],
    'if_get_menu_modal_type_text_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['modal_type'] === 'text') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'if_get_menu_modal_type_buttons_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['modal_type'] === 'buttons') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'value_get_menu_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getMenu['modal_type'] === 'text') ? '' : 'display:none;';
ZONELY_MVC_CODE,
    ],
    'value_get_menu_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getMenu['modal_text']);
ZONELY_MVC_CODE,
    ],
    'value_get_menu_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getMenu['modal_type'] === 'buttons') ? '' : 'display:none;';
ZONELY_MVC_CODE,
    ],
    'loop_foreach_button_array_as_btn' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($buttonArray as $btn):
ZONELY_MVC_CODE,
    ],
    'value_btn' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($btn['title']);
ZONELY_MVC_CODE,
    ],
    'value_btn_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($btn['url']);
ZONELY_MVC_CODE,
    ],
    'value_btn_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($btn['color']);
ZONELY_MVC_CODE,
    ],
    'end_loop_menus_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_menu_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getMenu['menu_type'] === 'modal') ? 'display:none;' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_menu_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getMenu['link']);
ZONELY_MVC_CODE,
    ],
    'value_get_menu_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getMenu['menu_type'] === 'modal') ? 'display:none;' : '';
ZONELY_MVC_CODE,
    ],
    'if_get_menu_target_self_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['target'] === '_self') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'if_get_menu_target_blank_echo_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getMenu['target'] === '_blank') echo 'selected';
ZONELY_MVC_CODE,
    ],
    'value_get_menu_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getMenu['description']);
ZONELY_MVC_CODE,
    ],
    'prepare_menus' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$menus = $db->query("SELECT * FROM menus ORDER BY id DESC");
              foreach ($menus as $m):
                if ($m['id'] == $getMenu['id']) continue;
                $sel = ($getMenu['parent_id'] == $m['id']) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_m' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $m['id'];
ZONELY_MVC_CODE,
    ],
    'value_sel' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sel;
ZONELY_MVC_CODE,
    ],
    'value_m_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $m['title'];
ZONELY_MVC_CODE,
    ],
    'end_loop_menus_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_rgb_checked' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rgbChecked = (!isset($getMenu['rgb']) || (string)$getMenu['rgb'] === '1');
ZONELY_MVC_CODE,
    ],
    'value_rgb_checked' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $rgbChecked ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
          $csrf = new CSRF('csrf-sessions', 'csrf-token');
          echo $csrf->input('updatemenus');
ZONELY_MVC_CODE,
    ],
    'end_if_menus_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
