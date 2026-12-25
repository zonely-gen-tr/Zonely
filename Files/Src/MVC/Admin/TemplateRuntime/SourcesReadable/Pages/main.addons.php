<?php

return [
    'legacy_addons_page' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_LEGACY_ADDONS_PAGE'

getMergedPermissionsSelected($getAccount["id"], "addons");
$addons = json_decode($getSettings["addons"], true);
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
?>
<?php if (get("target") == 'addons') : ?>
  <style>
    :root {
      --zn-addon-accent: var(--sq-primary, var(--bs-primary));
      --zn-addon-accent-soft: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 9%, var(--sq-bg-soft, var(--bs-gray-100)));
      --zn-addon-accent-border: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 34%, transparent);
      --zn-addon-text-main: var(--sq-text-main, var(--bs-gray-900));
      --zn-addon-bg-soft: var(--sq-bg-soft, var(--bs-gray-100));
      --zn-addon-border: color-mix(in srgb, var(--sq-text-main, var(--bs-body-color)) 10%, transparent);
    }

    .zn-addons-card {
      background: var(--sq-bg, var(--bs-card-bg));
      border: 0;
      border-radius: 1rem;
    }

    .zn-addons-shell {
      padding: 1.25rem;
    }

    .zn-addons-tabs-wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }

    .zn-addons-tabs {
      border-bottom: 0 !important;
      gap: .35rem;
    }

    .zn-addons-tabs .nav-link {
      border: 0 !important;
      border-radius: .8rem !important;
      padding: .7rem 1rem !important;
      color: var(--bs-gray-600);
    }

    .zn-addons-tabs .nav-link.active {
      color: var(--zn-addon-text-main) !important;
      border-color: var(--zn-addon-accent-border) !important;
      background: var(--zn-addon-accent-soft) !important;
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-addons-tabs .nav-link .badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 22px;
      height: 22px;
      padding: 0 .45rem;
      margin-left: .55rem;
      border-radius: 999px;
      border: 0 !important;
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 10%, transparent) !important;
      color: inherit !important;
      font-size: .78rem;
      font-weight: 800;
      line-height: 1;
    }

    .zn-addons-tabs .nav-link.active .badge {
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 18%, transparent) !important;
      color: var(--zn-addon-text-main) !important;
    }

    .zn-addons-search-wrap {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      min-width: 260px;
    }

    .zn-addons-search-wrap.is-hidden {
      display: none !important;
    }

    .zn-addons-layout {
      display: grid;
      grid-template-columns: 238px minmax(0, 1fr);
      gap: 1rem;
      align-items: start;
    }

    .zn-addons-category-panel {
      position: sticky;
      top: 1rem;
      border: 1px solid var(--zn-addon-border);
      border-radius: .95rem;
      background: var(--sq-bg, var(--bs-card-bg));
      padding: .7rem;
    }

    .zn-addons-category-title {
      display: block;
      color: var(--bs-gray-600);
      font-size: .72rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .06em;
      padding: .35rem .45rem .65rem;
    }

    .zn-addons-category-btn {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      border: 0;
      border-radius: .75rem;
      background: transparent;
      color: var(--bs-gray-700);
      font-weight: 700;
      padding: .65rem .75rem;
      text-align: left;
      transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .zn-addons-category-btn:hover {
      background: var(--zn-addon-bg-soft);
      color: var(--zn-addon-text-main);
    }

    .zn-addons-category-btn.active {
      background: var(--zn-addon-accent-soft);
      color: var(--zn-addon-text-main);
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-addons-category-btn .zn-category-left {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      min-width: 0;
    }

    .zn-addons-category-btn .zn-category-left i {
      width: 18px;
      height: 18px;
      color: var(--zn-addon-accent);
    }

    .zn-addons-category-btn .badge {
      min-width: 28px;
    }

    .zn-addons-list-panel {
      min-width: 0;
    }

    .zn-addons-list-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: .75rem;
    }

    .zn-addons-list-title {
      margin: 0;
      font-size: 1rem;
      font-weight: 800;
      color: var(--zn-addon-text-main);
    }

    .zn-addons-table {
      width: 100% !important;
      margin: 0 !important;
      border-collapse: separate !important;
      border-spacing: 0 .55rem !important;
    }

    .zn-addons-table thead {
      display: none;
    }

    .zn-addons-table tbody tr,
    .zn-addons-table tbody td {
      background: transparent !important;
      border: 0 !important;
      box-shadow: none !important;
    }

    .zn-addons-table tbody td {
      padding: 0 !important;
    }

    .zn-addon-row {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: center;
      gap: .85rem;
      width: 100%;
      min-height: 88px;
      border: 1px solid var(--zn-addon-border);
      border-radius: .95rem;
      background: var(--sq-bg, var(--bs-card-bg));
      padding: .72rem .85rem;
      transition: border-color .15s ease, background-color .15s ease, transform .15s ease;
    }

    .zn-addon-row:hover {
      border-color: var(--zn-addon-accent-border);
      background: var(--zn-addon-bg-soft);
    }

    .zn-addon-main {
      display: flex;
      align-items: center;
      gap: .9rem;
      min-width: 0;
    }

    .zn-addon-icon-wrap {
      width: 62px;
      height: 62px;
      min-width: 62px;
      border-radius: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--zn-addon-accent);
      background: var(--zn-addon-accent-soft);
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
      overflow: hidden;
    }

    .zn-addon-image {
      width: 38px;
      height: 38px;
      object-fit: contain;
      display: block;
    }

    .zn-addon-feather {
      width: 30px;
      height: 30px;
      stroke-width: 2.15;
      display: block;
    }

    .zn-addon-text {
      min-width: 0;
    }

    .zn-addon-title-line {
      display: flex;
      align-items: center;
      gap: .5rem;
      flex-wrap: wrap;
      margin-bottom: .25rem;
    }

    .zn-addon-title {
      color: var(--zn-addon-text-main);
      font-size: 1rem;
      font-weight: 800;
      line-height: 1.2;
    }

    .zn-addon-desc {
      margin: 0;
      color: var(--bs-gray-700);
      font-size: .87rem;
      line-height: 1.38;
      max-width: 760px;
    }

    .zn-addon-meta {
      display: flex;
      align-items: center;
      gap: .42rem;
      flex-wrap: wrap;
      margin-top: .5rem;
    }

    .zn-addon-status-badge {
      border-radius: 999px;
    }

    .zn-addon-status-badge.is-installed {
      background: rgba(80, 205, 137, .14) !important;
      color: var(--bs-success) !important;
    }

    .zn-addon-status-badge.is-not-installed {
      background: var(--bs-gray-100) !important;
      color: var(--bs-gray-600) !important;
    }

    .zn-addon-status-badge.is-settings {
      background: var(--zn-addon-accent-soft) !important;
      color: var(--zn-addon-accent) !important;
    }

    .zn-addon-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: .5rem;
      min-width: 160px;
    }

    .zn-addon-actions .btn {
      border-radius: .75rem;
    }

    .zn-addon-actions .dropdown-menu {
      border-radius: .9rem;
      background-color: var(--variant-bg) !important;
      border-color: var(--zn-addon-border) !important;
      box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
    }

    .zn-addon-actions .dropdown-menu .dropdown-item {
      color: var(--zn-addon-text-main) !important;
      border-radius: .65rem;
      margin: .12rem .35rem;
      width: calc(100% - .7rem);
    }

    .zn-addon-actions .dropdown-menu .dropdown-item:hover,
    .zn-addon-actions .dropdown-menu .dropdown-item:focus {
      background-color: var(--zn-addon-bg-soft) !important;
      color: var(--zn-addon-text-main) !important;
    }

    .zn-addon-actions .dropdown-menu .dropdown-divider {
      border-color: var(--zn-addon-border) !important;
    }

    .zn-marketing-pane .zn-addon-row {
      grid-template-columns: minmax(0, 1fr) auto;
      min-height: 82px;
    }

    .zn-addons-table-wrap .dataTables_info {
      padding-top: .9rem !important;
      color: var(--bs-gray-600) !important;
      font-size: .85rem;
    }

    .zn-addons-table-wrap .dataTables_paginate {
      padding-top: .75rem !important;
    }

    .zn-addons-table-wrap .dataTables_paginate .paginate_button {
      border-radius: .65rem !important;
      border: 0 !important;
    }

    .zn-addons-table-wrap .dataTables_paginate .paginate_button.current,
    .zn-addons-table-wrap .dataTables_paginate .paginate_button.current:hover {
      background: var(--zn-addon-accent-soft) !important;
      color: var(--zn-addon-text-main) !important;
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-progress-path {
      direction: ltr;
      text-align: left;
      font-family: var(--bs-font-monospace, monospace);
      background: var(--zn-addon-bg-soft);
      border: 1px dashed var(--bs-border-color);
      border-radius: .8rem;
      padding: .75rem .85rem;
      color: var(--bs-gray-700);
      word-break: break-all;
    }

    .zn-progress-step {
      color: var(--bs-gray-600);
    }

    .zn-addon-settings-frame {
      min-height: 260px;
      color: var(--sq-text-main, var(--bs-body-color));
      background: transparent;
    }

    .zn-addon-settings-frame #sq-content-breadcrumb,
    .zn-addon-settings-frame .sq-content-breadcrumb {
      display: none !important;
    }

    #addonAjaxSettingsModal .modal-content {
      overflow: hidden;
      border: 1px solid var(--sq-border, var(--bs-border-color)) !important;
      border-radius: 18px !important;
      background: var(--sq-bg-sidebar, var(--bs-body-bg)) !important;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
      box-shadow: 0 24px 70px rgba(0, 0, 0, .28);
    }

    #addonAjaxSettingsModal .modal-header {
      min-height: 76px;
      padding: 18px 22px;
      border-bottom: 1px solid var(--sq-border, var(--bs-border-color));
      background: color-mix(in srgb, var(--sq-bg-sidebar, var(--bs-body-bg)) 96%, var(--sq-primary, var(--bs-primary)) 4%);
    }

    #addonAjaxSettingsModal .modal-body {
      padding: 20px;
      background: var(--sq-bg-body, var(--bs-body-bg));
    }

    #addonAjaxSettingsModal .modal-title,
    .zn-addon-settings-frame .card-title,
    .zn-addon-settings-frame .form-label,
    .zn-addon-settings-frame label {
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    .zn-addon-settings-frame > .card,
    .zn-addon-settings-frame > .container-fluid > .card,
    .zn-addon-settings-frame > .card.show {
      margin: 0 !important;
      border: 0 !important;
      border-radius: 0 !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    .zn-addon-settings-frame > .container-fluid {
      width: 100%;
      max-width: none;
      margin: 0 !important;
      padding: 0 !important;
    }

    .zn-addon-settings-frame > .card > .card-header,
    .zn-addon-settings-frame > .container-fluid > .card > .card-header {
      min-height: 0;
      padding: 0 0 16px !important;
      border-bottom: 1px solid var(--sq-border, var(--bs-border-color)) !important;
      background: transparent !important;
    }

    .zn-addon-settings-frame > .card > .card-body,
    .zn-addon-settings-frame > .container-fluid > .card > .card-body {
      padding: 18px 0 0 !important;
      background: transparent !important;
    }

    .zn-addon-settings-frame .card .card {
      border: 1px solid var(--sq-border, var(--bs-border-color)) !important;
      border-radius: 14px !important;
      background: color-mix(in srgb, var(--sq-bg-soft, var(--bs-tertiary-bg)) 84%, transparent) !important;
      box-shadow: none !important;
    }

    .zn-addon-settings-frame .card .card > .card-header {
      border-bottom-color: var(--sq-border, var(--bs-border-color)) !important;
      background: color-mix(in srgb, var(--sq-bg-soft, var(--bs-tertiary-bg)) 92%, var(--sq-primary, var(--bs-primary)) 8%) !important;
    }

    .zn-addon-settings-frame .card {
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    .zn-addon-settings-frame .card > .card-body {
      border-color: var(--sq-border, var(--bs-border-color)) !important;
      background: transparent !important;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    .zn-addon-settings-frame .card > .card-footer {
      border-color: var(--sq-border, var(--bs-border-color)) !important;
      background: transparent !important;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    .zn-addon-settings-frame > .card > .card-body.border-top,
    .zn-addon-settings-frame > .container-fluid > .card > .card-body.border-top {
      border-top: 0 !important;
    }

    .zn-addon-settings-frame .card :is(h1, h2, h3, h4, h5, h6, .fw-bold, .text-gray-800, .text-gray-900) {
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    .zn-addon-settings-frame .table {
      --bs-table-bg: transparent;
      --bs-table-color: var(--sq-text-main, var(--bs-body-color));
      --bs-table-border-color: var(--sq-border, var(--bs-border-color));
      margin-bottom: 18px;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
      background: transparent !important;
    }

    .zn-addon-settings-frame .table > :not(caption) > * > * {
      padding: 13px 12px !important;
      border-color: var(--sq-border, var(--bs-border-color)) !important;
      background: transparent !important;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
      box-shadow: none !important;
      vertical-align: middle;
    }

    .zn-addon-settings-frame .table tbody tr:first-child > td {
      border-top: 0 !important;
    }

    .zn-addon-settings-frame .table tbody td:first-child {
      color: var(--sq-text-main, var(--bs-body-color)) !important;
      font-weight: 700;
    }

    .zn-addon-settings-frame :is(.form-control, .form-select, .input-group-text, .select2-selection) {
      min-height: 44px;
      border: 1px solid var(--sq-border, var(--bs-border-color)) !important;
      border-radius: 10px !important;
      background: var(--sq-input-bg, var(--sq-bg-soft, var(--bs-body-bg))) !important;
      color: var(--sq-text-main, var(--bs-body-color)) !important;
      box-shadow: none !important;
    }

    .zn-addon-settings-frame :is(.form-control, .form-select):focus {
      border-color: var(--sq-primary, var(--bs-primary)) !important;
      box-shadow: 0 0 0 3px color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 13%, transparent) !important;
    }

    .zn-addon-settings-frame :is(.form-control, .form-select)::placeholder {
      color: var(--sq-text-muted, var(--bs-secondary-color)) !important;
      opacity: .72;
    }

    .zn-addon-settings-frame .text-muted,
    .zn-addon-settings-frame :is(.text-gray-400, .text-gray-500, .text-gray-600, .text-gray-700) {
      color: var(--sq-text-muted, var(--bs-secondary-color)) !important;
    }

    .zn-addon-settings-frame .btn {
      border-radius: 10px !important;
    }

    #addonAjaxSettingsModal #zonelySupportSettings .zs-setting-row {
      border-color: var(--sq-border, var(--bs-border-color)) !important;
      background: color-mix(in srgb, var(--sq-bg-soft, var(--bs-tertiary-bg)) 84%, transparent) !important;
    }

    #addonAjaxSettingsModal #zonelySupportSettings :is(.zs-limit-group, .zs-toggle-panel) {
      border-color: var(--sq-border, var(--bs-border-color)) !important;
      background: var(--sq-input-bg, var(--sq-bg-soft, var(--bs-body-bg))) !important;
    }

    #addonAjaxSettingsModal #zonelySupportSettings .zs-setting-label {
      color: var(--sq-text-main, var(--bs-body-color)) !important;
    }

    #addonAjaxSettingsModal #zonelySupportSettings :is(.zs-support-subtitle, .zs-setting-hint, .zs-token) {
      color: var(--sq-text-muted, var(--bs-secondary-color)) !important;
    }

    #addonAjaxSettingsModal #zonelySupportSettings .zs-token {
      background: color-mix(in srgb, var(--sq-input-bg, var(--bs-body-bg)) 88%, var(--sq-primary, var(--bs-primary)) 12%) !important;
    }

    @media (max-width: 767.98px) {
      #addonAjaxSettingsModal .modal-body {
        padding: 15px;
      }

      .zn-addon-settings-frame .table,
      .zn-addon-settings-frame .table tbody,
      .zn-addon-settings-frame .table tr,
      .zn-addon-settings-frame .table td {
        display: block;
        width: 100% !important;
      }

      .zn-addon-settings-frame .table tbody tr {
        padding: 12px 0;
        border-bottom: 1px solid var(--sq-border, var(--bs-border-color));
      }

      .zn-addon-settings-frame .table tbody td {
        padding: 5px 0 !important;
        border: 0 !important;
      }
    }

    .card-game-button {
      width: 208px;
      height: 400px;
      border: 2px solid transparent;
      position: relative;
    }

    .card-game-bg {
      width: 100%;
      height: 100%;
      background-size: 140%;
      background-position: center bottom;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      transition: background-position .8s ease, box-shadow .3s ease, border .3s ease, transform .15s ease;
      border-radius: .65rem;
      overflow: hidden;
    }

    .card-game-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, .35);
      transition: background .3s ease;
      z-index: 1;
    }

    .card-game-button:hover .card-game-overlay {
      background: rgba(0, 0, 0, .5);
    }

    .game-title {
      z-index: 2;
      color: #fff;
      font-weight: 700;
      text-shadow: 0 0 8px rgba(0, 0, 0, .7);
      text-transform: uppercase;
      font-size: 1.4rem;
      text-align: center;
      padding: 0 .5rem;
      pointer-events: none;
    }

    .btn-check:checked+.card-game-bg {
      background-position: center top;
      border: 2px solid var(--zn-addon-accent);
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
    }

    .selected-badge {
      position: absolute;
      right: .5rem;
      top: .5rem;
      z-index: 3;
      background: rgba(0, 0, 0, .65);
      border-radius: 999px;
      width: 34px;
      height: 34px;
      display: grid;
      place-items: center;
      opacity: 0;
      transition: opacity .2s ease;
    }

    .selected-badge svg {
      width: 18px;
      height: 18px;
      color: #fff;
    }

    .btn-check:checked+.card-game-bg .selected-badge {
      opacity: 1;
    }



    .zn-addon-install.btn-primary,
    .zn-addon-install.btn-primary:hover,
    .zn-addon-install.btn-primary:focus {
      border-color: var(--zn-addon-accent-border) !important;
      background: var(--zn-addon-accent-soft) !important;
      color: var(--zn-addon-text-main) !important;
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border) !important;
    }

    #znAddonProgressBar.progress-bar {
      background-color: var(--zn-addon-accent) !important;
    }

    #znMarketingCountBadge.badge-light-primary {
      border: 1px solid var(--zn-addon-accent-border) !important;
      background: var(--zn-addon-accent-soft) !important;
      color: var(--zn-addon-text-main) !important;
    }

    .zn-modules-pane .zn-modules-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }

    .zn-modules-pane .zn-modules-left,
    .zn-modules-pane .zn-modules-right {
      display: flex;
      align-items: center;
      gap: .65rem;
      flex-wrap: wrap;
    }

    .zn-modules-pane .zn-modules-tabs .btn {
      border-radius: .75rem;
    }

    .zn-modules-pane .zn-modules-tabs .btn.active {
      border-color: var(--zn-addon-accent-border) !important;
      background: var(--zn-addon-accent-soft) !important;
      color: var(--zn-addon-text-main) !important;
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-modules-pane .zn-modules-table {
      width: 100% !important;
    }

    .zn-modules-pane .zn-modules-table th {
      color: var(--bs-gray-600);
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      border-bottom: 0 !important;
    }

    .zn-modules-pane .zn-modules-table td {
      vertical-align: middle;
      border-color: color-mix(in srgb, var(--sq-text-main, var(--bs-body-color)) 9%, transparent) !important;
    }

    .zn-module-main {
      display: flex;
      align-items: flex-start;
      gap: .85rem;
      min-width: 0;
    }

    .zn-module-icon {
      width: 52px;
      height: 52px;
      min-width: 52px;
      border-radius: .95rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--zn-addon-accent-soft);
      color: var(--zn-addon-accent);
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-module-icon i {
      width: 26px;
      height: 26px;
    }

    .zn-module-desc {
      max-width: 560px;
      color: var(--bs-gray-700);
      font-size: .82rem;
      line-height: 1.45;
      white-space: normal;
      word-break: break-word;
    }

    .zn-module-desc a {
      color: var(--zn-addon-accent);
      text-decoration: underline;
    }

    .zn-module-desc .bb-img {
      display: block;
      max-width: 220px;
      max-height: 120px;
      width: auto;
      height: auto;
      object-fit: contain;
      margin-top: 6px;
      border-radius: .75rem;
      background: var(--sq-bg, var(--bs-card-bg));
      box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--sq-text-main, var(--bs-body-color)) 9%, transparent);
    }

    .zn-module-theme-badges {
      display: flex;
      flex-wrap: wrap;
      gap: .35rem;
    }

    .zn-module-actions {
      display: inline-flex;
      justify-content: flex-end;
      gap: .45rem;
      flex-wrap: wrap;
    }

    .zn-module-actions .btn,
    .zn-modules-pane .btn {
      border-radius: .75rem;
    }

    .zn-module-owner-note {
      color: var(--bs-gray-600);
      font-size: .75rem;
      white-space: nowrap;
    }

    .zn-addons-top-actions {
      display: inline-flex;
      align-items: center;
      justify-content: flex-end;
      gap: .75rem;
      margin-left: auto;
      flex-wrap: wrap;
    }

    .zn-addon-zip-upload-open {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      border-radius: .85rem;
    }

    .zn-addon-upload-dropzone {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: .75rem;
      min-height: 220px;
      border-radius: 1.15rem;
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 7%, var(--sq-bg-soft, var(--bs-gray-100)));
      color: var(--sq-text-main, var(--bs-body-color));
      box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 24%, transparent);
      cursor: pointer;
      text-align: center;
      padding: 2rem;
    }

    .zn-addon-upload-dropzone:hover {
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 11%, var(--sq-bg-soft, var(--bs-gray-100)));
    }

    .zn-addon-upload-dropzone .zn-addon-upload-icon {
      width: 64px;
      height: 64px;
      border-radius: 1.25rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 16%, transparent);
      color: var(--sq-primary, var(--bs-primary));
    }

    .zn-addon-upload-dropzone .zn-addon-upload-icon .zn-addon-feather {
      width: 34px;
      height: 34px;
    }


    .zn-module-upload-list {
      max-height: 170px;
      overflow: auto;
      border-radius: .75rem;
      padding: .75rem;
      background: var(--zn-addon-bg-soft);
      font-size: .78rem;
      text-align: left;
      font-family: var(--bs-font-monospace, Consolas, Monaco, monospace);
    }

    .zn-module-upload-list .empty {
      color: var(--bs-gray-600);
      font-family: inherit;
    }

    .zn-module-upload-list .item {
      color: var(--zn-addon-text-main);
      line-height: 1.45;
      margin-bottom: 2px;
    }

    .zn-module-diff-wrap {
      max-height: 60vh;
      overflow: auto;
      border-radius: .8rem;
      padding: .85rem;
      background: #0f1115;
    }

    .zn-module-diff-empty {
      color: #9aa3b2;
      font-size: .8rem;
    }

    .zn-module-diff-item {
      border-left: 3px solid var(--zn-addon-accent);
      padding: .55rem .65rem;
      margin-bottom: .55rem;
      background: rgba(255, 255, 255, .04);
      border-radius: .5rem;
      color: #d7dde8;
      text-align: left;
    }

    .zn-module-diff-add {
      border-left-color: #50cd89;
    }

    .zn-module-diff-remove {
      border-left-color: #f1416c;
    }

    .zn-module-diff-change {
      border-left-color: #ffc700;
    }

    .swal2-container {
      z-index: 2147483647 !important;
    }

    #znAddonsModulesPane {
      display: none !important;
    }

    .zn-addon-row.is-module {
      border-style: dashed;
    }

    .zn-addon-row.is-module .zn-addon-icon-wrap {
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 12%, var(--sq-bg-soft, var(--bs-gray-100)));
    }

    .zn-addon-module-note {
      display: block;
      max-width: 260px;
      white-space: normal;
      line-height: 1.35;
    }

    .zn-addon-actions .dropdown-item:disabled,
    .zn-addon-actions .dropdown-item.disabled {
      opacity: .65;
      cursor: not-allowed;
    }


    .zn-addon-detail-layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 340px;
      gap: 1rem;
      align-items: start;
    }

    .zn-addon-detail-left,
    .zn-addon-detail-info-card,
    .zn-addon-xf-card {
      border: 1px solid var(--zn-addon-border);
      border-radius: 1rem;
      background: var(--sq-bg, var(--bs-card-bg));
    }

    .zn-addon-detail-left {
      padding: 1rem;
    }

    .zn-addon-detail-hero {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      padding: 1rem;
      border-radius: 1rem;
      background: var(--zn-addon-accent-soft);
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-addon-detail-hero .zn-addon-icon-wrap {
      width: 72px;
      height: 72px;
      min-width: 72px;
      background: var(--sq-bg, var(--bs-card-bg));
    }

    .zn-addon-detail-title {
      margin: 0 0 .35rem;
      color: var(--zn-addon-text-main);
      font-size: 1.35rem;
      font-weight: 900;
      line-height: 1.2;
    }

    .zn-addon-detail-desc {
      margin: 0;
      color: var(--bs-gray-700);
      font-size: .92rem;
      line-height: 1.5;
    }

    .zn-addon-xf-card {
      margin-top: 1rem;
      overflow: hidden;
    }

    .zn-addon-xf-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      padding: .85rem 1rem;
      background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 10%, var(--sq-bg-soft, var(--bs-gray-100)));
      border-bottom: 1px solid var(--zn-addon-border);
      color: var(--zn-addon-text-main);
      font-weight: 900;
    }

    .zn-addon-xf-body {
      padding: 1rem;
    }

    .zn-addon-xf-slot {
      display: flex;
      gap: .75rem;
      padding: .85rem;
      border: 1px dashed var(--zn-addon-border);
      border-radius: .9rem;
      background: var(--zn-addon-bg-soft);
      color: var(--bs-gray-700);
    }

    .zn-addon-xf-slot + .zn-addon-xf-slot {
      margin-top: .7rem;
    }

    .zn-addon-xf-slot i {
      width: 20px;
      height: 20px;
      min-width: 20px;
      color: var(--zn-addon-accent);
    }

    .zn-addon-xf-slot strong {
      display: block;
      color: var(--zn-addon-text-main);
      margin-bottom: .15rem;
    }

    .zn-addon-detail-side {
      display: grid;
      gap: 1rem;
    }

    .zn-addon-detail-info-card {
      padding: 1rem;
    }

    .zn-addon-detail-info-title {
      display: flex;
      align-items: center;
      gap: .5rem;
      margin: 0 0 .85rem;
      color: var(--zn-addon-text-main);
      font-size: .95rem;
      font-weight: 900;
    }

    .zn-addon-detail-info-title i {
      width: 18px;
      height: 18px;
      color: var(--zn-addon-accent);
    }

    .zn-addon-info-list {
      display: grid;
      gap: .65rem;
      margin: 0 0 1rem;
      padding: 0;
      list-style: none;
    }

    .zn-addon-info-list li {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      padding-bottom: .55rem;
      border-bottom: 1px solid var(--zn-addon-border);
      color: var(--bs-gray-600);
      font-size: .82rem;
    }

    .zn-addon-info-list li:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }

    .zn-addon-info-list strong {
      color: var(--zn-addon-text-main);
      font-size: .84rem;
      text-align: right;
      word-break: break-word;
    }

    .zn-addon-detail-actions {
      display: grid;
      gap: .55rem;
    }

    .zn-addon-detail-actions .btn {
      border-radius: .8rem;
    }




    .zn-addon-modal-tabs {
      border-bottom: 1px solid var(--zn-addon-border) !important;
      gap: .4rem;
      margin-bottom: 1rem;
    }

    .zn-addon-modal-tabs .nav-link {
      border: 0 !important;
      border-radius: .8rem .8rem 0 0 !important;
      color: var(--bs-gray-600);
      font-weight: 800;
      padding: .72rem 1rem !important;
    }

    .zn-addon-modal-tabs .nav-link.active {
      color: var(--zn-addon-text-main) !important;
      background: var(--zn-addon-accent-soft) !important;
      box-shadow: inset 0 0 0 1px var(--zn-addon-accent-border);
    }

    .zn-addon-updates-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }

    .zn-addon-updates-list {
      display: grid;
      gap: .85rem;
    }


    #znAddonViewModal .modal-dialog {
      max-height: calc(100vh - 1rem);
      margin-top: .5rem;
      margin-bottom: .5rem;
    }

    #znAddonViewModal .modal-content {
      max-height: calc(100vh - 1rem);
      overflow: hidden;
    }

    #znAddonViewModal .modal-body {
      max-height: 100%;
      overflow-y: auto;
    }

    #znAddonViewModal .zn-addon-xf-body,
    #znAddonViewModal .zn-addon-update-desc {
      overflow-wrap: anywhere;
    }

    #znAddonViewModal .zn-addon-xf-body img,
    #znAddonViewModal .zn-addon-update-desc img,
    #znAddonViewModal .gp-addon-topic img {
      max-width: 100% !important;
      height: auto !important;
      border-radius: .85rem;
      display: block;
      margin: .75rem 0;
    }

    #znAddonViewModal .gp-addon-topic figure,
    #znAddonViewModal .zn-addon-xf-body figure,
    #znAddonViewModal .zn-addon-update-desc figure {
      max-width: 100%;
      overflow: hidden;
      border-radius: .9rem;
    }

    .zn-addon-modal-header-actions {
      margin-left: auto;
      display: inline-flex;
      align-items: center;
      gap: .5rem;
    }

    .zn-addon-update-card {
      border: 1px solid var(--zn-addon-border);
      border-radius: 1rem;
      background: var(--sq-bg, var(--bs-card-bg));
      padding: 1rem;
    }

    .zn-addon-update-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: .75rem;
      flex-wrap: wrap;
      margin-bottom: .65rem;
    }

    .zn-addon-update-title {
      margin: 0;
      color: var(--zn-addon-text-main);
      font-size: 1rem;
      font-weight: 900;
    }

    .zn-addon-update-meta {
      display: flex;
      align-items: center;
      gap: .4rem;
      flex-wrap: wrap;
      margin-top: .45rem;
    }

    .zn-addon-update-desc {
      color: var(--bs-gray-700);
      font-size: .86rem;
      line-height: 1.5;
      word-break: break-word;
    }

    .zn-addon-update-desc .bb-img {
      display: block;
      max-width: 100%;
      max-height: 260px;
      width: auto;
      height: auto;
      object-fit: contain;
      margin: .6rem 0;
      border-radius: .75rem;
      background: var(--sq-bg, var(--bs-card-bg));
      box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--sq-text-main, var(--bs-body-color)) 9%, transparent);
    }

    .zn-addon-update-hash {
      direction: ltr;
      text-align: left;
      font-family: var(--bs-font-monospace, Consolas, Monaco, monospace);
      font-size: .75rem;
      color: var(--bs-gray-600);
      word-break: break-all;
      margin-top: .7rem;
      padding: .55rem .7rem;
      border-radius: .65rem;
      background: var(--zn-addon-bg-soft);
    }



    .zn-addon-update-desc .gp-addon-topic h2,
    .zn-addon-xf-body .gp-addon-topic h2 { font-size: 1.45rem; margin: 0 0 .55rem; color: var(--zn-addon-text-main); font-weight: 900; }
    .zn-addon-update-desc .gp-addon-topic h3,
    .zn-addon-xf-body .gp-addon-topic h3 { font-size: 1rem; margin: 1rem 0 .45rem; color: var(--zn-addon-text-main); font-weight: 900; }
    .zn-addon-update-desc .gp-addon-topic p,
    .zn-addon-update-desc .gp-addon-topic li,
    .zn-addon-xf-body .gp-addon-topic p,
    .zn-addon-xf-body .gp-addon-topic li { line-height: 1.65; }
    .zn-addon-update-desc .gp-promo-slot,
    .zn-addon-xf-body .gp-promo-slot { border: 1px dashed var(--zn-addon-border); border-radius: .95rem; padding: 1rem; background: var(--zn-addon-bg-soft); color: var(--bs-gray-700); text-align: center; }

    @media (max-width: 1199.98px) {
      .zn-addons-layout {
        grid-template-columns: 210px minmax(0, 1fr);
      }
    }

    @media (max-width: 991.98px) {
      .zn-addons-shell {
        padding: 1rem;
      }

      .zn-addons-layout {
        grid-template-columns: 1fr;
      }

      .zn-addons-category-panel {
        position: static;
      }

      .zn-addon-row {
        grid-template-columns: 1fr;
      }

      .zn-addon-actions {
        justify-content: flex-start;
        min-width: 0;
      }


      .zn-addon-detail-layout {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 575.98px) {
      .zn-addons-tabs-wrap {
        align-items: stretch;
      }

      .zn-addons-top-actions {
        width: 100%;
        justify-content: flex-start;
      }

      .zn-addons-search-wrap {
        width: 100%;
        min-width: 0;
      }

      .zn-addons-search-wrap .form-control {
        width: 100% !important;
      }

      .zn-addon-icon-wrap {
        width: 54px;
        height: 54px;
        min-width: 54px;
      }

      .zn-addon-image {
        width: 32px;
        height: 32px;
      }

      .zn-addon-feather {
        width: 27px;
        height: 27px;
      }

      .card-game-button {
        width: 90px;
        height: 140px;
      }

      .game-title {
        font-size: .9rem;
      }
    }

    /* Add-on manager: one cohesive theme-aware workspace instead of loose controls. */
    .zn-addons-card {
      overflow: hidden;
      border: 1px solid var(--zn-addon-border) !important;
      background: var(--sq-bg-soft, var(--bs-card-bg, var(--bs-body-bg))) !important;
      box-shadow: none !important;
    }

    .zn-addons-tabs-wrap {
      padding: 8px 10px;
      border: 1px solid var(--zn-addon-border);
      border-radius: .95rem;
      background: var(--sq-input-bg, var(--bs-tertiary-bg, var(--sq-bg-soft))) !important;
    }

    .zn-addons-tabs .nav-link {
      min-height: 42px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
    }

    .zn-addons-search-wrap { min-width: 0; }
    .zn-addons-search-wrap .ze-search-expand:not(.is-open) { width: 42px; }
    .zn-addons-search-wrap .ze-search-expand.is-open { width: min(280px, 34vw); }
    .zn-addons-layout { gap: 14px; }

    .zn-addons-category-panel {
      top: 14px;
      background: var(--sq-input-bg, var(--bs-tertiary-bg, var(--sq-bg-soft))) !important;
    }

    .zn-addons-list-panel {
      min-width: 0;
      padding: 14px;
      border: 1px solid var(--zn-addon-border);
      border-radius: .95rem;
      background: color-mix(in srgb, var(--sq-bg-soft, var(--bs-card-bg)) 97%, var(--zn-addon-accent) 3%);
    }

    .zn-addons-list-toolbar {
      min-height: 38px;
      margin-bottom: 4px;
      padding: 0 2px;
    }

    .zn-addon-row {
      min-height: 82px;
      background: var(--sq-input-bg, var(--bs-tertiary-bg, var(--sq-bg-soft))) !important;
    }

    .zn-addon-row:hover {
      transform: translateY(-1px);
      background: color-mix(in srgb, var(--sq-input-bg, var(--sq-bg-soft)) 94%, var(--zn-addon-accent) 6%) !important;
    }

    .zn-addon-desc,
    .zn-module-desc,
    .zn-addon-detail-desc {
      color: var(--sq-text-muted, var(--bs-secondary-color)) !important;
    }

    .zn-addon-icon-wrap {
      position: relative;
      background: color-mix(in srgb, var(--zn-addon-accent) 10%, var(--sq-bg-soft, var(--bs-card-bg))) !important;
    }

    .zn-addon-icon-wrap :is(img, svg) {
      position: relative;
      z-index: 1;
    }

    .zn-addon-image {
      position: absolute !important;
      inset: 50% auto auto 50%;
      z-index: 2 !important;
      transform: translate(-50%, -50%);
      border-radius: 8px;
      background: var(--sq-input-bg, var(--bs-tertiary-bg));
    }
  /* addon detail readable copy */
#znAddonViewModal .zn-addon-xf-slot span,
#znAddonViewModal .zn-addon-update-desc,
#znAddonViewModal .zn-addon-update-desc :is(p,li){color:var(--sq-text-muted,var(--bs-body-color))!important}
</style>

  <?php
  if (!function_exists('znAddonIconMarkup')) {
    function znAddonIconMarkup($icon = 'box', $imageUrl = '', $imageAlt = '')
    {
      $featherMap = [
        'gamepad' => 'monitor',
        'megaphone' => 'volume-2',
        'chart' => 'bar-chart-2',
        'shield-check' => 'shield',
        'discord' => 'message-circle',
        'messages' => 'message-square',
        'cookie' => 'coffee',
        'coins' => 'dollar-sign',
        'badge' => 'award',
        'file-shield' => 'shield',
        'palette' => 'pen-tool',
        'timer' => 'clock',
        'ban' => 'slash',
        'receipt' => 'file-text',
        'rocket' => 'navigation',
        'bot' => 'cpu',
        'shopping-bag' => 'shopping-bag',
        'user-plus' => 'user-plus',
        'package' => 'package',
        'disc' => 'disc',
        'layers' => 'layers',
        'image' => 'image',
        'folder' => 'folder',
        'activity' => 'activity',
        'bell' => 'bell',
        'inbox' => 'inbox',
        'share' => 'share-2',
        'mail' => 'mail',
        'send' => 'send',
        'smartphone' => 'smartphone',
        'check-square' => 'check-square',
        'credit-card' => 'credit-card',
        'edit' => 'edit-3',
        'smile' => 'smile',
        'trophy' => 'award',
        'mouse-pointer' => 'mouse-pointer',
        'trending-up' => 'trending-up',
        'hexagon' => 'hexagon',
        'grid' => 'grid',
        'archive' => 'archive',
        'key' => 'key',
        'server' => 'server',
        'globe' => 'globe',
      ];

      $featherIcon = $featherMap[$icon] ?? $icon;
      $featherIcon = preg_replace('/[^a-z0-9-]/i', '', (string)$featherIcon);

      if ($featherIcon === '') {
        $featherIcon = 'box';
      }

      if (!empty($imageUrl)) {
        return '<i class="zn-addon-feather" data-feather="' . htmlspecialchars($featherIcon, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"></i>'
          . '<img class="zn-addon-image" src="' . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') . '" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">';
      }

      return '<i class="zn-addon-feather" data-feather="' . htmlspecialchars($featherIcon, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"></i>';
    }
  }

  if (!function_exists('znAddonSlug')) {
    function znAddonSlug($value)
    {
      $value = trim((string)$value);
      $value = str_replace(['ı', 'İ', 'ğ', 'Ğ', 'ü', 'Ü', 'ş', 'Ş', 'ö', 'Ö', 'ç', 'Ç'], ['i', 'i', 'g', 'g', 'u', 'u', 's', 's', 'o', 'o', 'c', 'c'], $value);
      $value = strtolower($value);
      $value = preg_replace('/[^a-z0-9]+/', '-', $value);
      $value = trim($value, '-');
      return $value !== '' ? $value : 'addon';
    }
  }

  $marketingRows = [
    [
      'id' => 'ingame',
      'label' => _('Oyun İçi Pazarlama'),
      'icon' => 'gamepad',
      'category' => 'marketing',
      'checked' => ((int)($addons['ingame'] ?? 0) === 1),
      'settings_modal' => '#settingsModal',
    ],
    [
      'id' => 'licenseStatus',
      'label' => _('Dijital Pazarlama'),
      'icon' => 'key',
      'category' => 'marketing',
      'checked' => ((int)($getSettings['licenseStatus'] ?? 0) === 1),
      'settings_url' => '/admin/addons/license',
    ],
    [
      'id' => 'smmPanel',
      'label' => _('SMM Panel'),
      'icon' => 'instagram',
      'category' => 'marketing',
      'checked' => ((int)($addons['smmPanel'] ?? 0) === 1),
    ],
  ];

  $marketingDescriptions = [
    'ingame' => _('Oyun içi pazarlama aktif edilsin mi?'),
    'licenseStatus' => _('Dijital pazar sektöründe kullanılan lisans sistemini aktif etmek ister misin?'),
    'smmPanel' => _('SMM Paneli aktif etmek ister misin?'),
  ];

  $punishmentSystemChecked = ((int)($addons['punishment_system'] ?? 0) === 1);
  $punishmentAdvancedBanChecked = ((int)($addons['punishment_advancedban'] ?? 0) === 1);
  $punishmentLiteBansChecked = ((int)($addons['punishment_litebans'] ?? 0) === 1);

  if (!$punishmentSystemChecked && !$punishmentAdvancedBanChecked && !$punishmentLiteBansChecked) {
    $punishmentSystemChecked = true;
  }

  $addonDescriptions = [
    'punishment_config' => _('Cezaları yöneteceğiniz veri setini belirlemek ister misiniz?'),
    'support' => _('Siteden canlı destek mi sağlamak istiyorsunuz?'),
    'ai' => _('Canlı destek üzerinde asistana girdiğiniz taslakları otomatik olarak cevaplasın mı? Eğer asistan yardım edemediği zaman desteği yetkili ekibine devreder.'),
    'analyticscheck' => _('Google Analytics ile ziyaretçiler hakkında detaylı bilgi analizi yapın.'),
    'tebexStoreStatus' => _('Tebex Store eklentisi ile sitenize bir mağaza ekleyin ve satışlarınızı artırın.'),
    'shopierStatus' => _('Shopier eklentisi ile sitenize bir mağaza ekleyin ve satışlarınızı artırın.'),
    'moveproduct' => _('Satın alınan ürünü kullanıcı kullanmadığı sürece farklı kullanıcıya taşıyabilsin mi?'),
    'upgradeproduct' => _('Karşılaştırma tablosundaki ürünleri yükseltilebilir hâle getirir. Kullanıcı mevcut ürününün fiyatı ile yükselteceği ürünün fiyatı arasındaki farkı öder.'),
    'discordesle' => _('Rol sisteminde belirlenen discord rollerinde kullanıcılar hesap eşlerse bu roller veya site kullanıcı ismi tanımlansın mı? Discord bot eklentisini öncelikle aktif etmeniz gerekir.'),
    'visitorsupport' => _('Ziyaretçilerin canlı desteğe bağlanmasını mı istiyorsunuz?'),
    'packets' => _('Ürünleri paketli halde satmak mı istiyorsunuz?'),
    'spin_to_win' => _('Üyelerin günlük oynayabileceği bir oyun çark çevrilir şansa ne gelirse ödül verilir.'),
    'choose_to_win' => _('Günlük olarak oynanır. Kartlardan bir joker seçilir 12 kart içinden jokeri bulan kişiye ödül verilir.'),
    'consultations' => _('Üyelerinizin birbiriyle global ortamda mesajlaşmasını ve destek almasını mı istersiniz?'),
    'cookies' => _('Siteye ilk girişte KVKK gereği çerez bilgilendirme kutucuğunu göstermek ister misiniz?'),
    'giveaways' => _('Çekilişler ile daha fazla kullanıcıyı bünyenize almak ister misiniz?'),
    'references' => _('Müşterilerin kendilerinin referans eklemesini etkinleştirmek ister misin?'),
    'reviews' => _('Müşterilerin yorum yapmasına izin verilsin mi?'),
    'tfa_status' => _('Kullanıcılarınızın, 2 faktörlü doğrulama yaparak hesaplarına üst düzey koruma eklemeye ne dersin?'),
    'commentscheck' => _('Duyurulara yorum yapılsın mı?'),
    'dmcaStatus' => _('Footer\'e DMCA logosu yerleştirilsin mi? DMCA, içeriklerinizde telif hakkı ihlallerini önlemeye çalışan bir sistemdir.'),
    'cosmetics' => _('Oyun İçi Pazarlama\'da bulunan kozmetikler sayfası aktif edilsin mi?'),
    'privateAvatars' => _('Üyelerin profil resimlerini değiştirmesine izin verilsin mi?'),
    'videos' => _('Videoları bir sayfada göstermek ister misin?'),
    'forks' => _('Dosyaları bir sayfada göstermek ister misin?'),
    'discord-widget' => _('Discord sunucunuzun bilgisini gösteren widgeti görüntülemek ister misiniz?'),
    'discord_webhook' => _('Discord webhook bildirimlerini aktif ederek sistem olaylarını Discord kanalınıza göndermek ister misiniz?'),
    'countdown' => _('Footer\'de site yüklenmesüre sayacını görüntülemek ister misiniz?'),
    'statusBarH' => _('Sunucunuzun aktifliğini tüm sayfalarda gösteren barı aktif etmek ister misiniz?'),
    'notifications' => _('Kullanıcılarınıza bildirimler gönderin ve bunları canlı olarak görmelerini ister misiniz?'),
    'inboxes' => _('Kullanıcılar gelen kutusundaki mesajları görebilsin mi?'),
    'contentBlock' => _('İçeriklerinizin başka kişiler tarafından çalınmasını engelleyin. Geliştirici modu ve CTRL + A kullanımını engeller.'),
    'social' => _('Kullanıcılar, profilinde sosyal medyalar belirlesin mi?'),
    'birfatura' => _('BirFatura entegrasyonu ile müşterilerinize fatura oluşturabilir ve gönderebilirsiniz.'),
    'parasut' => _('Paraşüt entegrasyonu ile müşterilerinize fatura oluşturabilir ve gönderebilirsiniz.'),
    'mail' => _('Kullanıcılar, hesaplarını ilk girişlerinde mail ile doğrulasın mı?'),
    'pwa' => _('Bu ayar açıkken desteklenen tarayıcılarda sağ altta ve tarayıcıda uygulama bildirimi gösterilir. Unutmayın geç aktif olur.'),
    'remember_me' => _('Bu ayar açıkken onaylanırsa kullanıcı hesabına bir kaç gün boyunca erişebilir.'),
    'credit_load' => _('Bu ayar açıkken kredi yükleme ekranı aktif olur ve kredi yüklenebilir.'),
    'mailupdate' => _('Eğer birisinin maili sistemde yoksa bunu aktif ederseniz mail belirlemesi istenecektir.'),
    'gamechat' => _('Websiteniz üzerinden kullanıcılarınız konuşabilsin mi? Ayrıyeten sunucunuza mesaj veya komut gönderebilsin mi?'),
    'friends' => _('Arkadaşlık sistemi aktif olsun mu? Kullanıcılarınız birbirlerini ekleyebilsinler. Oyun içerisindede eklenebilir.'),
    'reportsystem' => _('Rapor sistemi aktif olsun mu? Kullanıcılarınız birbirlerini raporlayabilsinler. Bunu websitesinden yönetin.'),
    'envanter' => _('Profil bölümünde oyuncularınız birbirlerinin envanterlerini görüntüleyebilsin mi?'),
    'launcher' => _('Minecraft sunucunuza özel launcher etkinleştirilsin mi?'),
    'tournaments' => _('Yapılan maçları ve turnuvaları göstermek ister misiniz?'),
    'webclient' => _('Minecraft sunucunuza özel web siteden girilen client etkinleştirilsin mi?'),
    'afkbot' => _('Minecraft sunucunuz için AFK Bot sistemi. Sayfa tabanlı ve arka plan bir bot ile sunucunuzda AFK olan oyuncuların yerini alır.'),
    'crates' => _('Kasa sistemi aktif olsun mu? Kullanıcılarınız kasaları açabilsinler.'),
    'cursors' => _('Site imleç tiplerine özel resimler belirleyin.'),
    'hunt' => _('Kullanıcıların ekranına tıklanabilir simgeler gelir ve kullanıcılar bu simgeleri tıklayarak ödül kazanabilirler.'),
    'bettings' => _('Ödül avı sistemi aktif olsun mu? Kullanıcılarınız belirlediğiniz oyunlarda bahis yaparak kazansınlar.'),
    'goldStatus' => _('Altın Bankası sistemi aktif olsun mu? Ücretsiz görev yaparak kazandıkları gold ile sizin belirlediğiniz ürünleri satın alabilirler.'),
    'scratch' => _('Kazı Kazan sistemi aktif olsun mu? Kullanıcılarınız sekiz adet kart arasından üçünü kazıyıp tutturursa ödülü alabilir.'),
    'mysteryboxes' => _('Gizemli kutular ile kullanıcınızın ilgisini çekin. Belirlediğiniz kutu sayısına göre kullanıcı bir kutu seçer ve içinden yüklediği kredinin katı kadar kazanır.'),
    'dailychests' => _('Günlük sandıklar ile kullanıcılarınızın günlük olarak sitenize giriş yapmasını teşvik edin. Her gün yeni bir sandık açarak ödüller kazansınlar.'),
    'advertising' => _('Reklamları yönetin. Özel reklam alanları tanımlayın veya Adsense entegrasyonu birleşik kullanın. Kullanıcılar reklam paketlerini satın alıp yayın durumunu ve istatistiklerini takip edebilir.'),
  ];

  $cashName = strip_tags((string)($getSettings['cashName'] ?? _('Kredi')));
  require_once __ROOT__ . '/Files/Src/MVC/Services/DiscordMirrorService.php';
  $discordMirrorInstalled = \Zonely\MVC\Services\DiscordMirrorService::runtime()->status()['installed'];
  $discordIconUrl = 'https://api.iconify.design/simple-icons:discord.svg?color=%235865F2';

  $addonRows = [
    ['type' => 'toggle', 'id' => 'support', 'icon' => 'headphones', 'category' => 'support', 'label' => _('Canlı Destek'), 'checked' => ((int)($addons['support'] ?? 0) === 1), 'settings_url' => '/admin/supportsettings'],
    ['type' => 'toggle', 'id' => 'tebexStoreStatus', 'icon' => 'shopping-bag', 'icon_image' => 'https://www.tebex.io/branding/Tebex_logo_vertical.png', 'category' => 'commerce', 'label' => _('Tebex Store'), 'checked' => ((int)($addons['tebexStoreStatus'] ?? 0) === 1), 'settings_url' => '/admin/addons/tebex-store'],
    ['type' => 'toggle', 'id' => 'shopierStatus', 'icon' => 'shopping-bag', 'icon_image' => 'https://shipink.io/img/logo/shopier-rounded-colored.svg', 'category' => 'commerce', 'label' => _('Shopier OSB'), 'checked' => ((int)($addons['shopierStatus'] ?? 0) === 1), 'settings_url' => '/admin/addons/shopier'],
    ['type' => 'toggle', 'id' => 'visitorsupport', 'icon' => 'user-plus', 'category' => 'support', 'label' => _('Ziyaretçi Destek'), 'checked' => ((int)($addons['visitorsupport'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'discord-widget', 'icon' => 'discord', 'icon_image' => $discordIconUrl, 'category' => 'social', 'label' => _('Discord Aktiflik Widget'), 'checked' => ((int)($addons['discord-widget'] ?? 0) === 1), 'settings_url' => '/admin/addons/discord-widget'],
    ['type' => 'settings-only', 'id' => 'discord_bot', 'icon' => 'bot', 'icon_image' => $discordIconUrl, 'category' => 'social', 'label' => _('Discord Bot'), 'settings_url' => '/admin/discord-bot'],
    ['type' => 'toggle', 'id' => 'discord_mirror', 'slug' => 'discord-chat', 'icon' => 'message-square', 'category' => 'social', 'label' => \Zonely\MVC\Services\DiscordMirrorI18n::text('title'), 'description' => \Zonely\MVC\Services\DiscordMirrorI18n::text('description'), 'settings_url' => '/admin/addons/discord-mirror', 'checked' => $discordMirrorInstalled],
    ['type' => 'toggle', 'id' => 'discord_webhook', 'icon' => 'discord', 'icon_image' => $discordIconUrl, 'category' => 'social', 'label' => _('Discord Webhook'), 'checked' => (!isset($addons['discord_webhook']) || (int)$addons['discord_webhook'] === 1), 'settings_url' => '/admin/webhooks', 'settings_target' => '_blank'],
    ['type' => 'toggle', 'id' => 'ai', 'icon' => 'cpu', 'category' => 'support', 'label' => _('Destek AI Asistanı'), 'checked' => ((int)($addons['ai'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'moveproduct', 'icon' => 'move', 'category' => 'commerce', 'label' => _('Ürün Taşıma'), 'checked' => ((int)($addons['moveproduct'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'upgradeproduct', 'icon' => 'trending-up', 'category' => 'commerce', 'label' => _('Ürün Yükseltme'), 'checked' => ((int)($addons['upgradeproduct'] ?? 0) === 1)],
    ['type' => 'settings-only', 'id' => 'punishment_config', 'icon' => 'ban', 'category' => 'system', 'label' => _('Ceza Yapılandırması'), 'settings_modal' => '#punishmentConfigModal'],
    ['type' => 'toggle', 'id' => 'notifications', 'icon' => 'bell', 'category' => 'system', 'label' => _('Bildirimler'), 'checked' => ((int)($addons['notifications'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'inboxes', 'icon' => 'inbox', 'category' => 'system', 'label' => _('Gelen Kutusu'), 'checked' => ((int)($addons['inboxes'] ?? 0) === 1)],
    ['type' => 'settings-only', 'id' => 'account_linking', 'icon' => 'users', 'icon_image' => 'https://api.iconify.design/fluent:people-link-24-filled.svg?color=%238991A6', 'category' => 'social', 'label' => _('Bağlı Hesaplar'), 'settings_url' => '/admin/addons/account-linking'],
    ['type' => 'toggle', 'id' => 'discordesle', 'icon' => 'discord', 'icon_image' => $discordIconUrl, 'category' => 'social', 'label' => _('Discord Eşleme'), 'checked' => ((int)($addons['discordesle'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'mail', 'icon' => 'mail', 'category' => 'system', 'label' => _('Mail Doğrulama'), 'checked' => ((int)($addons['mail'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'friends', 'icon' => 'smile', 'category' => 'social', 'label' => _('Arkadaşlar'), 'checked' => ((int)($addons['friends'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'tfa_status', 'icon' => 'lock', 'category' => 'security', 'label' => _('2 Aşamalı Doğrulama'), 'checked' => ((int)($addons['tfa_status'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'remember_me', 'icon' => 'check-square', 'category' => 'system', 'label' => _('Beni Hatırla'), 'checked' => ((int)($addons['remember_me'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'mailupdate', 'icon' => 'edit', 'category' => 'system', 'label' => _('Mail Belirleme Onayı'), 'checked' => ((int)($addons['mailupdate'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'privateAvatars', 'icon' => 'image', 'category' => 'social', 'label' => _('Profil Resimleri'), 'checked' => ((int)($addons['privateAvatars'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'contentBlock', 'icon' => 'ban', 'category' => 'security', 'label' => _('İçerik Koruması'), 'checked' => ((int)($addons['contentBlock'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'packets', 'icon' => 'package', 'category' => 'commerce', 'label' => _('Ürün Paketleme'), 'checked' => ((int)($addons['packets'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'credit_load', 'icon' => 'credit-card', 'category' => 'commerce', 'label' => _('Kredi Yükleme'), 'checked' => (!isset($addons['credit_load']) || (int)$addons['credit_load'] === 1)],
    ['type' => 'toggle', 'id' => 'creditGive', 'icon' => 'send', 'category' => 'commerce', 'label' => $cashName . ' ' . _('Gönderimi'), 'checked' => (!isset($addons['creditGive']) || (int)$addons['creditGive'] === 1)],
    ['type' => 'toggle', 'id' => 'birfatura', 'icon' => 'receipt', 'category' => 'commerce', 'label' => _('BirFatura'), 'checked' => ((int)($addons['birfatura'] ?? 0) === 1), 'settings_url' => '/admin/addons/birfatura'],
    ['type' => 'toggle', 'id' => 'parasut', 'icon' => 'receipt', 'category' => 'commerce', 'label' => _('Paraşüt'), 'checked' => ((int)($addons['parasut'] ?? 0) === 1), 'settings_url' => '/admin/addons/parasut'],
    ['type' => 'toggle', 'id' => 'giveaways', 'icon' => 'gift', 'category' => 'engagement', 'label' => _('Çekilişler'), 'checked' => ((int)($addons['giveaways'] ?? 0) === 1), 'settings_url' => '/admin/addons/giveaways'],
    ['type' => 'toggle', 'id' => 'gamechat', 'icon' => 'message-square', 'category' => 'social', 'label' => _('Genel Sohbet'), 'checked' => ((int)($addons['gamechat'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'consultations', 'icon' => 'messages', 'category' => 'social', 'label' => zonely_community_label('İstişare'), 'checked' => ((int)($addons['consultations'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'reviews', 'icon' => 'star', 'category' => 'social', 'label' => _('Müşteri Yorumları'), 'checked' => ((int)($addons['reviews'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'references', 'icon' => 'badge', 'category' => 'social', 'label' => _('Müşteri Referansları'), 'checked' => ((int)($addons['references'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'social', 'icon' => 'share', 'category' => 'social', 'label' => _('Sosyal Medyalar'), 'checked' => ((int)($addons['social'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'videos', 'icon' => 'video', 'category' => 'content', 'label' => _('Videolar'), 'checked' => ((int)($addons['videos'] ?? 0) === 1), 'settings_url' => '/admin/addons/videos'],
    ['type' => 'toggle', 'id' => 'forks', 'icon' => 'folder', 'category' => 'content', 'label' => _('Dosyalar'), 'checked' => ((int)($addons['forks'] ?? 0) === 1), 'settings_url' => '/admin/addons/files'],
    ['type' => 'toggle', 'id' => 'cosmetics', 'icon' => 'palette', 'category' => 'game', 'label' => _('Kozmetikler'), 'checked' => ((int)($addons['cosmetics'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'envanter', 'icon' => 'package', 'icon_image' => 'https://mc-heads.net/avatar/Creeper/64', 'category' => 'game', 'label' => _('Envanter Görüntüleyici'), 'checked' => ((int)($addons['envanter'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'launcher', 'icon' => 'rocket', 'icon_image' => 'https://cdn.iconscout.com/icon/free/png-256/free-shortcut-logo-icon-svg-download-png-5300198.png', 'category' => 'game', 'label' => _('Oyun Launcheri'), 'checked' => ((int)($addons['launcher'] ?? 0) === 1), 'settings_url' => '/admin/launcher'],
    ['type' => 'toggle', 'id' => 'reportsystem', 'icon' => 'package', 'icon_image' => 'https://cdn.dribbble.com/userupload/37766379/file/original-4b4f73c486046eae567860d5e3e93652.png', 'category' => 'game', 'label' => _('Rapor Sistemi'), 'checked' => ((int)($addons['reportsystem'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'afkbot', 'icon' => 'cpu', 'icon_image' => 'https://images.icon-icons.com/159/PNG/256/minecraft_22400.png', 'category' => 'game', 'label' => _('Minecraft AFK Bot'), 'checked' => ((int)($addons['afkbot'] ?? 0) === 1), 'settings_url' => '/admin/addons/afkbot'],
    ['type' => 'toggle', 'id' => 'analyticscheck', 'icon' => 'chart', 'category' => 'system', 'label' => _('Google Analytics'), 'checked' => ((int)($getSettings['analyticscheck'] ?? 0) === 1), 'settings_url' => '/admin/addons/google-analytics'],
    ['type' => 'toggle', 'id' => 'cookies', 'icon' => 'cookie', 'category' => 'system', 'label' => _('Çerez Onayı'), 'checked' => ((int)($addons['cookies'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'dmcaStatus', 'icon' => 'file-shield', 'category' => 'security', 'label' => 'DMCA', 'checked' => ((int)($getSettings['dmcaStatus'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'statusBarH', 'icon' => 'activity', 'category' => 'system', 'label' => _('Aktiflik Bar'), 'checked' => ((int)($addons['statusBarH'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'countdown', 'icon' => 'timer', 'category' => 'system', 'label' => _('Site Yüklenme Sayacı'), 'checked' => ((int)($addons['countdown'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'pwa', 'icon' => 'smartphone', 'category' => 'system', 'label' => _('Uygulamayı İndir (PWA)'), 'checked' => ((int)($addons['pwa'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'tournaments', 'icon' => 'trophy', 'category' => 'game', 'label' => _('Turnuvalar'), 'checked' => ((int)($addons['tournaments'] ?? 0) === 1)],
    ['type'=>'toggle','id'=>'choose_to_win','icon'=>'layers','category'=>'game','label'=>_('Seç Kazan'),'description'=>_('Profilde sekiz karttan seçim yapılarak oynanır. Kredi/Pas ödüllerini, ağırlıkları, beklemeyi ve son oynayanları yönetin.'),'settings_url'=>'/admin/choosetowin','checked'=>!empty($addons['choose_to_win']??0)],
    ['type'=>'toggle','id'=>'spin_to_win','icon'=>'disc','category'=>'game','label'=>_('Çevir Kazan'),'description'=>_('Profilde ödül çarkı sunun. Kredi/Pas ödüllerini, ağırlıkları, beklemeyi ve son çevirenleri yönetin.'),'settings_url'=>'/admin/spintowin','checked'=>!empty($addons['spin_to_win']??0)],
    ['type' => 'toggle', 'id' => 'crates', 'icon' => 'package', 'category' => 'game', 'label' => _('Kasalar'), 'checked' => ((int)($addons['crates'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'hunt', 'icon' => 'mouse-pointer', 'category' => 'engagement', 'label' => _('Ödül Avı'), 'checked' => ((int)($addons['hunt'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'bettings', 'icon' => 'trending-up', 'category' => 'engagement', 'label' => _('Bahisler'), 'checked' => ((int)($addons['bettings'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'goldStatus', 'icon' => 'hexagon', 'category' => 'commerce', 'label' => _('Altın Bankası'), 'checked' => ((int)($addons['goldStatus'] ?? 0) === 1), 'settings_url' => '/admin/addons/gold'],
    ['type' => 'toggle', 'id' => 'scratch', 'icon' => 'grid', 'category' => 'engagement', 'label' => _('Kazı Kazan'), 'checked' => ((int)($addons['scratch'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'dailychests', 'icon' => 'square', 'category' => 'engagement', 'label' => _('Günlük Sandıklar'), 'checked' => ((int)($addons['dailychests'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'advertising', 'icon' => 'megaphone', 'category' => 'commerce', 'label' => _('Reklam Yöneticisi'), 'checked' => ((int)($addons['advertising'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'mysteryboxes', 'icon' => 'archive', 'category' => 'engagement', 'label' => _('Gizemli Kutular'), 'checked' => ((int)($addons['mysteryboxes'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'cursors', 'icon' => 'send', 'category' => 'content', 'label' => _('İmleçler'), 'checked' => ((int)($addons['cursors'] ?? 0) === 1)],
    ['type' => 'toggle', 'id' => 'webclient', 'icon' => 'rocket', 'icon_image' => 'https://repository-images.githubusercontent.com/1014242259/b8027b17-4728-4af1-954d-01491bf7d734', 'category' => 'game', 'label' => _('Minecraft Web Client'), 'checked' => ((int)($addons['webclient'] ?? 0) === 1)],
  ];

  $lotteryAddonEntry = __ROOT__ . '/Files/Src/MVC/LotteryReview/addon-entry.php';
  if (is_file($lotteryAddonEntry)) {
    $lotteryAddonRow = require $lotteryAddonEntry;
    if (is_array($lotteryAddonRow)) $addonRows[] = $lotteryAddonRow;
  }

  if (($addons['game'] ?? '') === 'roblox') {
    $addonRows[] = [
      'type' => 'settings-only',
      'id' => 'roblox_login',
      'icon' => 'log-in',
      'category' => 'game',
      'label' => _('Roblox Hesap Girişi'),
      'settings_url' => '/admin/addons/roblox-login',
    ];
  }

  $addonOrder = [
    'support' => 20,
    'tebexStoreStatus' => 25,
    'shopierStatus' => 26,
    'moveproduct' => 171,
    'upgradeproduct' => 172,
    'visitorsupport' => 30,
    'discord-widget' => 35,
    'discord_bot' => 37,
    'discord_webhook' => 38,
    'ai' => 40,
    'punishment_config' => 45,
    'notifications' => 50,
    'inboxes' => 60,
    'account_linking' => 70,
    'roblox_login' => 80,
    'discordesle' => 90,
    'mail' => 100,
    'friends' => 100,
    'tfa_status' => 110,
    'remember_me' => 120,
    'mailupdate' => 130,
    'privateAvatars' => 140,
    'contentBlock' => 150,
    'packets' => 170,
    'credit_load' => 180,
    'creditGive' => 190,
    'birfatura' => 200,
    'parasut' => 210,
    'giveaways' => 220,
    'spin_to_win' => 230,
    'choose_to_win' => 240,
    'lottery' => 245,
    'gamechat' => 260,
    'consultations' => 270,
    'reviews' => 280,
    'references' => 290,
    'social' => 300,
    'videos' => 310,
    'forks' => 320,
    'cosmetics' => 330,
    'envanter' => 350,
    'launcher' => 360,
    'reportsystem' => 370,
    'afkbot' => 375,
    'analyticscheck' => 390,
    'cookies' => 410,
    'dmcaStatus' => 420,
    'statusBarH' => 430,
    'countdown' => 440,
    'advertising' => 445,
    'pwa' => 450,
  ];

  usort($addonRows, static function (array $a, array $b) use ($addonOrder): int {
    $keyA = (string)($a['id'] ?? '');
    $keyB = (string)($b['id'] ?? '');

    $priorityA = $addonOrder[$keyA] ?? 9999;
    $priorityB = $addonOrder[$keyB] ?? 9999;

    if ($priorityA !== $priorityB) {
      return $priorityA <=> $priorityB;
    }

    return strcasecmp(strip_tags((string)($a['label'] ?? '')), strip_tags((string)($b['label'] ?? '')));
  });

  $defaultAddonVersion = defined('CURRENT_VERSION') ? CURRENT_VERSION : '1.0.0';
  $addonDevelopers = ['default' => 'Zonely'];
  $addonVersions = [
    'support' => '1.0.0',
    'ai' => '1.0.0',
    'punishment_config' => '1.0.0',
    'tebexStoreStatus' => '1.0.0',
    'shopierStatus' => '1.0.0',
    'discord_webhook' => '1.0.0',
    'afkbot' => '1.0.0',
    'discord_mirror' => '1.0.0',
  ];

  $getAddonDescription = static function (array $row) use ($addonDescriptions, $cashName): string {
    if (!empty($row['description'])) return (string)$row['description'];
    if (!empty($row['id']) && isset($addonDescriptions[$row['id']])) return (string)$addonDescriptions[$row['id']];
    if (($row['id'] ?? '') === 'account_linking') return (string)_('Üyeleriniz Google, Discord ve diğer sosyal hesaplarla giriş yapıp hesaplarını bağlayabilsin.');
    if (($row['id'] ?? '') === 'roblox_login') return (string)_('Kullanıcılar roblox ile giriş sağlayabilsin mi?');
    if (($row['id'] ?? '') === 'creditGive') return (string)(_('Kullanıcılar, birbirine') . ' ' . $cashName . ' ' . _('gönderebilsin mi?'));
    return (string)_('Bu eklenti için açıklama henüz belirlenmedi.');
  };

  $addonVersion = static function (array $row) use ($addonVersions, $defaultAddonVersion): string {
    $key = (string)($row['id'] ?? '');
    return (string)($row['version'] ?? $addonVersions[$key] ?? $defaultAddonVersion);
  };

  $addonDeveloper = static function (array $row) use ($addonDevelopers): string {
    return (string)($row['developer'] ?? $addonDevelopers['default']);
  };

  $categories = [
    'all' => ['label' => _('Tümü'), 'icon' => 'grid'],
    'support' => ['label' => _('Destek'), 'icon' => 'headphones'],
    'commerce' => ['label' => _('Ticaret'), 'icon' => 'shopping-bag'],
    'security' => ['label' => _('Güvenlik'), 'icon' => 'shield'],
    'social' => ['label' => _('Sosyal'), 'icon' => 'message-circle'],
    'engagement' => ['label' => _('Etkileşim'), 'icon' => 'gift'],
    'game' => ['label' => _('Oyun'), 'icon' => 'monitor'],
    'content' => ['label' => _('İçerik'), 'icon' => 'folder'],
    'system' => ['label' => _('Sistem'), 'icon' => 'settings'],
    'other' => ['label' => _('Diğer'), 'icon' => 'box'],
  ];

  $categoryCounts = array_fill_keys(array_keys($categories), 0);
  $installedCount = 0;
  $installableCount = 0;
  $settingsOnlyCount = 0;
  $addonInitialStates = [];
  $addonMetaMap = [];

  foreach ($addonRows as $row) {
    $key = (string)($row['id'] ?? znAddonSlug(strip_tags((string)($row['label'] ?? 'addon'))));
    $type = (string)($row['type'] ?? 'toggle');
    $category = (string)($row['category'] ?? 'system');
    if (!isset($categories[$category])) {
      $category = 'other';
      $row['category'] = 'other';
    }
    $isInstalled = $type === 'settings-only' ? 1 : (!empty($row['checked']) ? 1 : 0);

    if ($type === 'settings-only') {
      $settingsOnlyCount++;
    }

    if ($isInstalled) {
      $installedCount++;
    } else {
      $installableCount++;
      if (isset($categoryCounts[$category])) {
        $categoryCounts[$category]++;
      }
      $categoryCounts['all']++;
    }

    $addonInitialStates[$key] = $isInstalled;
    $addonMetaMap[$key] = [
      'title' => strip_tags((string)($row['label'] ?? '')),
      'slug' => !empty($row['slug']) ? (string)$row['slug'] : znAddonSlug($key),
      'settingsUrl' => (string)($row['settings_url'] ?? ''),
      'settingsModal' => (string)($row['settings_modal'] ?? ''),
      'settingsTarget' => (string)($row['settings_target'] ?? ''),
      'type' => $type,
      'category' => $category,
      'details' => (string)($row['details'] ?? ''),
      'compatibility' => (string)($row['compatibility'] ?? ''),
      'docsUrl' => (string)($row['docs_url'] ?? ''),
      'docsLabel' => (string)($row['docs_label'] ?? ''),
      'banner' => (string)($row['banner'] ?? ''),
    ];
  }

  foreach ($marketingRows as $row) {
    $key = (string)($row['id'] ?? znAddonSlug(strip_tags((string)($row['label'] ?? 'marketing'))));
    $addonInitialStates[$key] = !empty($row['checked']) ? 1 : 0;
    $addonMetaMap[$key] = [
      'title' => strip_tags((string)($row['label'] ?? '')),
      'slug' => !empty($row['slug']) ? (string)$row['slug'] : znAddonSlug($key),
      'settingsUrl' => (string)($row['settings_url'] ?? ''),
      'settingsModal' => (string)($row['settings_modal'] ?? ''),
      'settingsTarget' => (string)($row['settings_target'] ?? ''),
      'type' => 'toggle',
      'category' => 'marketing',
    ];
  }

  $addonInitialStates['punishment_system'] = !empty($punishmentSystemChecked) ? 1 : 0;
  $addonInitialStates['punishment_advancedban'] = !empty($punishmentAdvancedBanChecked) ? 1 : 0;
  $addonInitialStates['punishment_litebans'] = !empty($punishmentLiteBansChecked) ? 1 : 0;

  $marketingEnabledCount = 0;
  foreach ($marketingRows as $marketingRow) {
    if (!empty($marketingRow['checked'])) $marketingEnabledCount++;
  }

  $selectedGame = (string)($addons['game'] ?? 'minecraft');
  if ($selectedGame === '') $selectedGame = 'minecraft';

  $gameOptions = [
    'minecraft' => ['label' => _('Minecraft'), 'image' => '/Files/Assets/img/admin/themes/minecraft.png'],
    'fivem' => ['label' => _('FiveM'), 'image' => '/Files/Assets/img/admin/themes/fivem.png?v=20261128'],
    'gtavi' => ['label' => 'GTA VI', 'image' => '/Files/Assets/img/admin/themes/gta-vi.png'],
    'csgo' => ['label' => _('CS:GO'), 'image' => '/Files/Assets/img/admin/themes/csgo.png'],
    'rust' => ['label' => _('Rust'), 'image' => '/Files/Assets/img/admin/themes/rust.png'],
    'hytale' => ['label' => _('Hytale'), 'image' => '/Files/Assets/img/admin/themes/hytale.png'],
    'arksurvival' => ['label' => _('ARK: Survival'), 'image' => '/Files/Assets/img/admin/themes/arksurvival.png'],
    'roblox' => ['label' => _('Roblox'), 'image' => '/Files/Assets/img/admin/themes/roblox.png'],
    'garrysmod' => ['label' => _('Garry’s Mod'), 'image' => '/Files/Assets/img/admin/themes/garrysmod.png'],
    'unturned' => ['label' => _('Unturned'), 'image' => '/Files/Assets/img/admin/themes/unturned.png'],
  ];

  $renderAddonRow = static function (array $row, string $scope) use ($getAddonDescription, $addonVersion, $addonDeveloper, $addonMetaMap): void {
    $key = (string)($row['id'] ?? znAddonSlug(strip_tags((string)($row['label'] ?? 'addon'))));
    $type = (string)($row['type'] ?? 'toggle');
    $category = (string)($row['category'] ?? 'system');
    $title = strip_tags((string)($row['label'] ?? ''));
    $description = $getAddonDescription($row);
    $version = $addonVersion($row);
    $developer = $addonDeveloper($row);
    $isInstalled = $type === 'settings-only' ? 1 : (!empty($row['checked']) ? 1 : 0);
    $hasSettings = !empty($row['settings_url']) || !empty($row['settings_modal']);
    $searchText = $title . ' ' . strip_tags((string)$description) . ' ' . $developer . ' ' . $version;
    $slug = $addonMetaMap[$key]['slug'] ?? znAddonSlug($key);
  ?>
    <tr data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" data-installed="<?= $isInstalled ? '1' : '0'; ?>" data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
      <td data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="zn-addon-row"
          data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"
          data-addon-type="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?>"
          data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>"
          data-slug="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>"
          data-installed="<?= $isInstalled ? '1' : '0'; ?>"
          data-settings-url="<?= htmlspecialchars((string)($row['settings_url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-settings-modal="<?= htmlspecialchars((string)($row['settings_modal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-settings-target="<?= htmlspecialchars((string)($row['settings_target'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
          <div class="zn-addon-main">
            <span class="zn-addon-icon-wrap"><?= znAddonIconMarkup($row['icon'] ?? 'box', $row['icon_image'] ?? '', $title); ?></span>
            <div class="zn-addon-text">
              <div class="zn-addon-title-line">
                <span class="zn-addon-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php if ($type === 'settings-only'): ?>
                  <span class="badge zn-addon-status-badge is-settings js-addon-status"><?= _('Ayar'); ?></span>
                <?php endif; ?>
              </div>
              <p class="zn-addon-desc"><?= htmlspecialchars((string)$description, ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="zn-addon-meta">
                <span class="badge badge-light"><?= htmlspecialchars($developer, ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="badge badge-dark">v<?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            </div>
          </div>
          <div class="zn-addon-actions">
            <?php if ($type !== 'settings-only'): ?>
              <button type="button" class="btn btn-sm btn-primary js-addon-install <?= $isInstalled ? 'd-none' : ''; ?>" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Görüntüle'); ?></button>
            <?php endif; ?>

            <div class="dropdown js-addon-options <?= ($type === 'settings-only' || $isInstalled) ? '' : 'd-none'; ?>">
              <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><?= _('Seçenekler'); ?></button>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($hasSettings): ?>
                  <li><button type="button" class="dropdown-item js-addon-settings" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Düzenle'); ?></button></li>
                <?php endif; ?>
                <?php if ($type !== 'settings-only'): ?>
                  <?php if ($hasSettings): ?><li>
                      <hr class="dropdown-divider">
                    </li><?php endif; ?>
                  <li><button type="button" class="dropdown-item text-danger js-addon-uninstall" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Kaldır'); ?></button></li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>
      </td>
    </tr>
  <?php
  };

  $renderMarketingRow = static function (array $row) use ($marketingDescriptions, $addonMetaMap): void {
    $key = (string)($row['id'] ?? znAddonSlug(strip_tags((string)($row['label'] ?? 'marketing'))));
    $title = strip_tags((string)($row['label'] ?? ''));
    $description = $marketingDescriptions[$key] ?? '';
    $isInstalled = !empty($row['checked']) ? 1 : 0;
    $hasSettings = !empty($row['settings_url']) || !empty($row['settings_modal']);
    $slug = $addonMetaMap[$key]['slug'] ?? znAddonSlug($key);
  ?>
    <tr data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" data-installed="<?= $isInstalled ? '1' : '0'; ?>" data-category="marketing">
      <td data-search="<?= htmlspecialchars($title . ' ' . strip_tags((string)$description), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="zn-addon-row"
          data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"
          data-addon-type="toggle"
          data-category="marketing"
          data-slug="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>"
          data-installed="<?= $isInstalled ? '1' : '0'; ?>"
          data-settings-url="<?= htmlspecialchars((string)($row['settings_url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-settings-modal="<?= htmlspecialchars((string)($row['settings_modal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-settings-target="<?= htmlspecialchars((string)($row['settings_target'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
          <div class="zn-addon-main">
            <span class="zn-addon-icon-wrap"><?= znAddonIconMarkup($row['icon'] ?? 'megaphone', $row['icon_image'] ?? '', $title); ?></span>
            <div class="zn-addon-text">
              <div class="zn-addon-title-line">
                <span class="zn-addon-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>

              </div>
              <?php if (!empty($description)): ?><p class="zn-addon-desc"><?= htmlspecialchars((string)$description, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
            </div>
          </div>
          <div class="zn-addon-actions">
            <button type="button" class="btn btn-sm btn-primary js-addon-install <?= $isInstalled ? 'd-none' : ''; ?>" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Görüntüle'); ?></button>
            <div class="dropdown js-addon-options <?= $isInstalled ? '' : 'd-none'; ?>">
              <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><?= _('Seçenekler'); ?></button>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($hasSettings): ?>
                  <li><button type="button" class="dropdown-item js-addon-settings" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Düzenle'); ?></button></li>
                <?php endif; ?>
                <?php if ($hasSettings): ?><li>
                    <hr class="dropdown-divider">
                  </li><?php endif; ?>
                <li><button type="button" class="dropdown-item text-danger js-addon-uninstall" data-addon-key="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?= _('Kaldır'); ?></button></li>
              </ul>
            </div>
          </div>
        </div>
      </td>
    </tr>
  <?php
  };
  ?>

  <?php
  if (!function_exists('znAddonModuleSanitizeDomain')) {
    function znAddonModuleSanitizeDomain($domain)
    {
      $domain = trim((string)$domain);
      $domain = strtolower($domain);
      $domain = preg_replace('~^https?://~', '', $domain);
      $domain = preg_replace('~^www\.~', '', $domain);
      $domain = preg_replace('~/.*$~', '', $domain);
      $domain = preg_replace('/[^a-z0-9\.\-]/', '', $domain);
      return $domain;
    }
  }

  if (!function_exists('znAddonModuleSanitizeTheme')) {
    function znAddonModuleSanitizeTheme($theme, $allowAll = false)
    {
      $theme = trim((string)$theme);
      $lower = strtolower($theme);

      if ($allowAll && ($lower === 'all' || $lower === '*')) {
        return 'all';
      }

      $theme = preg_replace('/[^a-zA-Z0-9_\-]/', '', $theme);
      return $theme !== '' ? $theme : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
    }
  }

  if (!function_exists('znAddonModuleDetectSelectedTheme')) {
  function znAddonModuleDetectSelectedTheme($settings)
  {
    $selected = function_exists('mvc_active_theme_name')
      ? (string)mvc_active_theme_name()
      : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
    return znAddonModuleSanitizeTheme($selected);
  }
}

  $znAddonModulesRawHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
  if (strpos($znAddonModulesRawHost, ',') !== false) $znAddonModulesRawHost = trim(explode(',', $znAddonModulesRawHost)[0]);
  $znAddonModulesDomain = znAddonModuleSanitizeDomain($znAddonModulesRawHost);

  $znAddonModulesTemplatesRoot = defined('__ROOT__') ? (__ROOT__ . '/Files/Templates') : '';
  $znAddonModulesAvailableDomains = [];
  if ($znAddonModulesTemplatesRoot && is_dir($znAddonModulesTemplatesRoot)) {
    foreach (scandir($znAddonModulesTemplatesRoot) as $entry) {
      if ($entry === '.' || $entry === '..' || $entry === '_shared' || (isset($entry[0]) && $entry[0] === '.')) continue;
      if (is_dir($znAddonModulesTemplatesRoot . DIRECTORY_SEPARATOR . $entry)) $znAddonModulesAvailableDomains[] = $entry;
    }
  }
  if ($znAddonModulesDomain !== '' && !in_array($znAddonModulesDomain, $znAddonModulesAvailableDomains, true)) {
    $znAddonModulesAvailableDomains[] = $znAddonModulesDomain;
  }

  $znAddonModulesAvailableThemesByLower = [];
  $znAddonModulesThemesRoot = defined('__ROOT__') ? (__ROOT__ . '/Files/Src/Views/Themes') : '';
  if ($znAddonModulesThemesRoot && is_dir($znAddonModulesThemesRoot)) {
    foreach (scandir($znAddonModulesThemesRoot) as $entry) {
      if ($entry === '.' || $entry === '..') continue;
      $fullPath = $znAddonModulesThemesRoot . DIRECTORY_SEPARATOR . $entry;
      if (!is_dir($fullPath)) continue;
      $safeTheme = znAddonModuleSanitizeTheme($entry);
      $safeThemeLower = strtolower($safeTheme);

      if (!isset($znAddonModulesAvailableThemesByLower[$safeThemeLower])) {
        $znAddonModulesAvailableThemesByLower[$safeThemeLower] = $safeTheme;
        continue;
      }

      $existing = (string)$znAddonModulesAvailableThemesByLower[$safeThemeLower];
      if ($existing === strtolower($existing) && $safeTheme !== strtolower($safeTheme)) {
        $znAddonModulesAvailableThemesByLower[$safeThemeLower] = $safeTheme;
      }
    }
  }

  $znAddonModulesSharedThemesRoot = defined('__ROOT__') ? (__ROOT__ . '/Files/Templates/_shared/Views/Themes') : '';
  if ($znAddonModulesSharedThemesRoot && is_dir($znAddonModulesSharedThemesRoot)) {
    foreach (scandir($znAddonModulesSharedThemesRoot) as $entry) {
      if ($entry === '.' || $entry === '..') continue;
      $fullPath = $znAddonModulesSharedThemesRoot . DIRECTORY_SEPARATOR . $entry;
      if (!is_dir($fullPath)) continue;
      $manifest = is_file($fullPath . '/theme.json') ? json_decode((string)@file_get_contents($fullPath . '/theme.json'), true) : array();
      $isPublic = is_array($manifest) && (!empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? '')) === 'public');
      if (!$isPublic) continue;
      $safeTheme = znAddonModuleSanitizeTheme($entry);
      $znAddonModulesAvailableThemesByLower[strtolower($safeTheme)] = $safeTheme;
    }
  }

  $znAddonModulesDomainThemesRoot = defined('__ROOT__') ? (__ROOT__ . '/Files/Templates/' . $znAddonModulesDomain . '/Views/Themes') : '';
  if ($znAddonModulesDomainThemesRoot && is_dir($znAddonModulesDomainThemesRoot)) {
    foreach (scandir($znAddonModulesDomainThemesRoot) as $entry) {
      if ($entry === '.' || $entry === '..') continue;
      $fullPath = $znAddonModulesDomainThemesRoot . DIRECTORY_SEPARATOR . $entry;
      if (!is_dir($fullPath) || !is_file($fullPath . '/theme.json')) continue;
      $manifest = json_decode((string)@file_get_contents($fullPath . '/theme.json'), true);
      $owner = is_array($manifest) ? strtolower(trim((string)($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''))) : '';
      $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
      $ownedCustom = ($owner !== '' && $owner === strtolower($znAddonModulesDomain)) || in_array($source, array('created', 'zip', 'domain', 'custom'), true);
      $isPrivate = is_array($manifest) && !empty($manifest) && empty($manifest['public'])
        && strtolower((string)($manifest['visibility'] ?? 'private')) !== 'public' && $ownedCustom;
      if (!$isPrivate) continue;
      $safeTheme = znAddonModuleSanitizeTheme($entry);
      $znAddonModulesAvailableThemesByLower[strtolower($safeTheme)] = $safeTheme;
    }
  }

  $znAddonModulesSelectedTheme = znAddonModuleDetectSelectedTheme(isset($getSettings) && is_array($getSettings) ? $getSettings : []);
  $znAddonModulesSelectedThemeLower = strtolower($znAddonModulesSelectedTheme);
  if (!isset($znAddonModulesAvailableThemesByLower[$znAddonModulesSelectedThemeLower])) {
    $znAddonModulesAvailableThemesByLower[$znAddonModulesSelectedThemeLower] = $znAddonModulesSelectedTheme;
  }
  $znAddonModulesBaseTheme = function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '';
  if ($znAddonModulesBaseTheme !== '') $znAddonModulesAvailableThemesByLower[strtolower($znAddonModulesBaseTheme)] = $znAddonModulesBaseTheme;
  $znAddonModulesAvailableThemes = array_values($znAddonModulesAvailableThemesByLower);
  usort($znAddonModulesAvailableThemes, 'strnatcasecmp');

  $znAddonModulesCurrentTheme = $znAddonModulesSelectedTheme;
  if (isset($_GET['theme'])) {
    $znAddonModulesCurrentTheme = znAddonModuleSanitizeTheme($_GET['theme'], true);
  }
  if ($znAddonModulesCurrentTheme !== 'all') {
    $znAddonModulesCurrentThemeLower = strtolower($znAddonModulesCurrentTheme);
    $znAddonModulesMatchedTheme = null;

    foreach ($znAddonModulesAvailableThemes as $themeOption) {
      if (strtolower((string)$themeOption) === $znAddonModulesCurrentThemeLower) {
        $znAddonModulesMatchedTheme = (string)$themeOption;
        break;
      }
    }

    $znAddonModulesCurrentTheme = $znAddonModulesMatchedTheme !== null ? $znAddonModulesMatchedTheme : $znAddonModulesSelectedTheme;
  }

  $znAddonModulesListUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesListController'), ENT_QUOTES, 'UTF-8');
  $znAddonModulesUploadUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesUploadController'), ENT_QUOTES, 'UTF-8');
  $znAddonModulesApplyUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesApplyController'), ENT_QUOTES, 'UTF-8');
  $znAddonModulesUpdateUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesUpdateController'), ENT_QUOTES, 'UTF-8');
  $znAddonModuleDiffUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModuleDiffController'), ENT_QUOTES, 'UTF-8');
  $znAddonModulesDownloadUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesDownloadController'), ENT_QUOTES, 'UTF-8');
  $znAddonModulesPublishUrl = htmlspecialchars(getControllers('Templates', 'TemplatesModulesPublishController'), ENT_QUOTES, 'UTF-8');

  $znAddonModuleCurrentUser = [
    'id' => (string)($getAccount['id'] ?? ''),
    'email' => strtolower((string)($getAccount['email'] ?? $getAccount['mail'] ?? '')),
    'username' => strtolower((string)($getAccount['username'] ?? $getAccount['name'] ?? $getAccount['displayName'] ?? '')),
    'handle' => strtolower((string)($getAccount['handle'] ?? '')),
  ];

  $znAddonModulesCsrfHtml = '';
  $znAddonCsrfPath = defined('__ROOT__') ? (__ROOT__ . '/Files/Middlewares/csrf/csrf.php') : '';
  if ($znAddonCsrfPath && is_file($znAddonCsrfPath)) {
    require_once($znAddonCsrfPath);
    if (class_exists('CSRF')) {
      $znAddonModulesCsrf = new CSRF('csrf-sessions', 'csrf-token');
      $znAddonModulesCsrfHtml = $znAddonModulesCsrf->input('updateTemplates');
    }
  }
  ?>

  <form id="addonsEditForm" action="" method="post" enctype="multipart/form-data">
    <div class="zn-addons-card" data-table-scope="addons">
      <div class="zn-addons-shell">
        <div class="zn-addons-tabs-wrap">
          <ul class="nav nav-tabs mb-0 zn-addons-tabs" id="znAddonsTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#znAddonsAllPane" role="tab">
                <?= _('Eklentiler'); ?> <span class="badge badge-light" id="znAllCountBadge"><?= $installableCount; ?></span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#znAddonsInstalledPane" role="tab">
                <?= _('Yüklenenler'); ?> <span class="badge badge-light" id="znInstalledCountBadge"><?= $installedCount; ?></span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#znAddonsMarketingPane" role="tab">
                <?= _('Araçlar'); ?> <span class="badge badge-light-primary" id="znMarketingCountBadge"><?= $marketingEnabledCount; ?>/<?= count($marketingRows); ?></span>
              </button>
            </li>
          </ul>

          <div class="zn-addons-top-actions">
            <button type="button" class="btn btn-light-primary zn-addon-zip-upload-open" data-bs-toggle="modal" data-bs-target="#znAddonZipUploadModal">
              <span><?= _('ZIP Yükle'); ?></span>
            </button>

            <div class="zn-addons-search-wrap" id="znAddonsSearchWrap">
              <input type="text" id="znAddonsSearchInput" class="form-control form-control-solid w-250px" data-zonely-search-expand="true" placeholder="<?= _('Arama Yap'); ?>">
            </div>
          </div>
        </div>

        <div class="tab-content">
          <div class="tab-pane fade show active" id="znAddonsAllPane" role="tabpanel">
            <div class="zn-addons-layout">
              <div class="zn-addons-category-panel">
                <span class="zn-addons-category-title"><?= _('Kategoriler'); ?></span>
                <?php foreach ($categories as $categoryKey => $categoryData): ?>
                  <button type="button" class="zn-addons-category-btn js-addon-category <?= $categoryKey === 'all' ? 'active' : ''; ?>" data-category="<?= htmlspecialchars($categoryKey, ENT_QUOTES, 'UTF-8'); ?>" data-base-count="<?= (int)($categoryCounts[$categoryKey] ?? 0); ?>">
                    <span class="zn-category-left"><i data-feather="<?= htmlspecialchars($categoryData['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i><span><?= htmlspecialchars(strip_tags((string)$categoryData['label']), ENT_QUOTES, 'UTF-8'); ?></span></span>
                    <span class="badge badge-light"><?= (int)($categoryCounts[$categoryKey] ?? 0); ?></span>
                  </button>
                <?php endforeach; ?>
              </div>

              <div class="zn-addons-list-panel">
                <div class="zn-addons-list-toolbar">
                  <div>
                    <h4 class="zn-addons-list-title"><?= _('Eklenti Listesi'); ?></h4>
                  </div>
                </div>

                <div class="zn-addons-table-wrap">
                  <table class="table zn-addons-table" id="znAddonsAllTable">
                    <thead>
                      <tr>
                        <th><?= _('Eklenti'); ?></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($addonRows as $row): ?>
                        <?php $renderAddonRow($row, 'all'); ?>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane fade" id="znAddonsInstalledPane" role="tabpanel">
            <div class="zn-addons-list-panel">
              <div class="zn-addons-list-toolbar">
                <div>
                  <h4 class="zn-addons-list-title"><?= _('Yüklenenler'); ?></h4>
                </div>
              </div>

              <div class="zn-addons-table-wrap">
                <table class="table zn-addons-table" id="znAddonsInstalledTable">
                  <thead>
                    <tr>
                      <th><?= _('Eklenti'); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($addonRows as $row): ?>
                      <?php $renderAddonRow($row, 'installed'); ?>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="tab-pane fade zn-marketing-pane" id="znAddonsMarketingPane" role="tabpanel">
            <div class="zn-addons-list-panel">
              <div class="zn-addons-list-toolbar">
                <div>
                  <h4 class="zn-addons-list-title"><?= _('Pazarlama Sistemleri'); ?></h4>
                </div>
              </div>

              <div class="zn-addons-table-wrap">
                <table class="table zn-addons-table" id="znAddonsMarketingTable">
                  <thead>
                    <tr>
                      <th><?= _('Pazarlama Sistemi'); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($marketingRows as $marketingRow): ?>
                      <?php $renderMarketingRow($marketingRow); ?>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="tab-pane fade zn-modules-pane" id="znAddonsModulesPane" role="tabpanel">
            <div id="znAddonModulesManager"
              data-modules-list-url="<?= $znAddonModulesListUrl; ?>"
              data-modules-upload-url="<?= $znAddonModulesUploadUrl; ?>"
              data-modules-apply-url="<?= $znAddonModulesApplyUrl; ?>"
              data-modules-update-url="<?= $znAddonModulesUpdateUrl; ?>"
              data-module-diff-url="<?= $znAddonModuleDiffUrl; ?>"
              data-modules-download-url="<?= $znAddonModulesDownloadUrl; ?>"
              data-modules-publish-url="<?= $znAddonModulesPublishUrl; ?>"
              data-initial-domain="<?= htmlspecialchars($znAddonModulesDomain, ENT_QUOTES, 'UTF-8'); ?>"
              data-initial-theme="<?= htmlspecialchars($znAddonModulesCurrentTheme, ENT_QUOTES, 'UTF-8'); ?>">
              <div class="zn-modules-toolbar">
                <div class="zn-modules-left">
                  <div class="d-flex flex-wrap gap-2 zn-modules-tabs" id="znAddonModulesTabs">
                    <button type="button" class="btn btn-sm btn-light-primary active" id="znAddonModuleTabMy"><?= _('Yüklediklerim'); ?></button>
                    <button type="button" class="btn btn-sm btn-light" id="znAddonModuleTabCommunity"><?= _('Topluluk'); ?></button>
                  </div>

                  <select id="znAddonModulesThemeSelect" class="form-select form-select-solid form-select-sm w-auto">
                    <option value="all" <?= $znAddonModulesCurrentTheme === 'all' ? 'selected' : ''; ?>><?= _('Tüm Temalar'); ?></option>
                    <?php foreach ($znAddonModulesAvailableThemes as $themeOption): ?>
                      <option value="<?= htmlspecialchars($themeOption, ENT_QUOTES, 'UTF-8'); ?>" <?= strcasecmp($themeOption, $znAddonModulesCurrentTheme) === 0 ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($themeOption, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="zn-modules-right">
                  <input type="text" id="znAddonModulesSearch" class="form-control form-control-solid form-control-sm w-200px" placeholder="<?= _('Diğer ara'); ?>">
                  <label class="btn btn-sm btn-light-primary position-relative overflow-hidden mb-0" id="znAddonModulesUploadLabel">
                    <span class="indicator-label"><?= _('ZIP Yükle'); ?></span>
                    <span class="indicator-progress"><?= _('Yükleniyor...'); ?> <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    <input type="file" id="znAddonModulesUpload" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" accept=".zip">
                  </label>
                </div>
              </div>

              <div class="fs-7 mb-3" id="znAddonModulesStatus"></div>
              <div id="znAddonModulesCsrfForm" class="d-none"><?= $znAddonModulesCsrfHtml; ?></div>

              <div class="table-responsive">
                <table class="table table-row-bordered align-middle zn-modules-table" id="znAddonModulesTable">
                  <thead>
                    <tr>
                      <th><?= _('Diğer'); ?></th>
                      <th class="text-nowrap"><?= _('Sürüm'); ?></th>
                      <th class="text-nowrap"><?= _('Yapımcı'); ?></th>
                      <th class="text-nowrap"><?= _('Uyumlu Temalar'); ?></th>
                      <th class="text-nowrap"><?= _('Durum'); ?></th>
                      <th class="text-end"><?= _('İşlemler'); ?></th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="znAddonZipUploadModal" tabindex="-1" aria-labelledby="znAddonZipUploadModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="znAddonZipUploadModalLabel"><?= _('ZIP Yükle'); ?></h5>
            <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Close">
              <i data-feather="x" class="zn-addon-feather"></i>
            </button>
          </div>
          <div class="modal-body">
            <label class="zn-addon-upload-dropzone mb-0" id="znAddonZipUploadDropzone">
              <span class="zn-addon-upload-icon"><i data-feather="upload-cloud" class="zn-addon-feather"></i></span>
              <span class="fw-bold fs-5"><?= _('Modül ZIP dosyasını seç'); ?></span>
              <span class="text-muted fs-7"><?= _('Seçilen ZIP dosyası Diğer kategorisine yüklenir.'); ?></span>
              <input type="file" id="znAddonZipUploadFile" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" accept=".zip">
            </label>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="punishmentConfigModal" tabindex="-1" aria-labelledby="punishmentConfigModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="punishmentConfigModalLabel" class="modal-title m-0"><?= _('Ceza Yapılandırması'); ?></h5>
            <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Close"><i data-feather="x" class="zn-addon-feather"></i></button>
          </div>
          <div class="modal-body">
            <div class="table-responsive">
              <table class="table table-row-bordered align-middle mb-0">
                <thead>
                  <tr class="fw-bolder text-uppercase fs-8 text-gray-500">
                    <th><?= _('Sağlayıcı'); ?></th>
                    <th class="text-center" style="width: 120px;"><?= _('Durum'); ?></th>
                  </tr>
                </thead>
                <tbody class="fw-semibold text-gray-700">
                  <tr>
                    <td><span class="fw-bold"><?= _('Sistem'); ?></span><small class="d-block text-muted"><?= _('Varsayılan ceza yapılandırması'); ?></small></td>
                    <td class="text-center"><label class="form-check form-switch form-check-custom form-check-solid justify-content-center m-0"><input class="form-check-input punishment-provider-switch js-addon-state-input" type="checkbox" id="punishment_system" data-addon-key="punishment_system" value="1" <?= !empty($punishmentSystemChecked) ? 'checked' : ''; ?> /></label></td>
                  </tr>
                  <tr>
                    <td><span class="fw-bold">AdvancedBan</span><small class="d-block text-muted"><?= _('AdvancedBan eklentisi ile çalışır.'); ?></small></td>
                    <td class="text-center"><label class="form-check form-switch form-check-custom form-check-solid justify-content-center m-0"><input class="form-check-input punishment-provider-switch js-addon-state-input" type="checkbox" id="punishment_advancedban" data-addon-key="punishment_advancedban" value="1" <?= !empty($punishmentAdvancedBanChecked) ? 'checked' : ''; ?> /></label></td>
                  </tr>
                  <tr>
                    <td><span class="fw-bold">LiteBans</span><small class="d-block text-muted"><?= _('LiteBans eklentisi ile çalışır.'); ?></small></td>
                    <td class="text-center"><label class="form-check form-switch form-check-custom form-check-solid justify-content-center m-0"><input class="form-check-input punishment-provider-switch js-addon-state-input" type="checkbox" id="punishment_litebans" data-addon-key="punishment_litebans" value="1" <?= !empty($punishmentLiteBansChecked) ? 'checked' : ''; ?> /></label></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= _('Kapat'); ?></button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="settingsModalLabel" class="modal-title m-0"><?= _('Oyun İçi Pazarlamalar'); ?></h5>
            <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Close"><i data-feather="x" class="zn-addon-feather"></i></button>
          </div>
          <div class="modal-body">
            <div class="d-flex flex-wrap gap-4 mb-6" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
              <?php foreach ($gameOptions as $gameValue => $gameData): ?>
                <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                  <input type="radio" class="btn-check js-game-input" name="game" value="<?= htmlspecialchars($gameValue, ENT_QUOTES, 'UTF-8'); ?>" <?= $selectedGame === $gameValue ? 'checked' : ''; ?>>
                  <div class="card-game-bg card-shadow" style="background-image:url('<?= htmlspecialchars($gameData['image'], ENT_QUOTES, 'UTF-8'); ?>');">
                    <div class="selected-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                      </svg></div>
                    <div class="card-game-overlay"></div>
                    <span class="game-title"><?= htmlspecialchars(strip_tags((string)$gameData['label']), ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="modal-footer flex-wrap gap-3 justify-content-end">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= _('Kapat'); ?></button>
          </div>
        </div>
      </div>
    </div>
  </form>

    <div class="modal fade" id="znAddonProgressModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title m-0" id="znAddonProgressTitle"><?= _('Eklenti İşlemi'); ?></h5>
          </div>
          <div class="modal-body">
            <div class="d-flex align-items-center gap-3 mb-5">
              <span class="spinner-border spinner-border-sm" id="znAddonProgressSpinner" role="status"></span>
              <div>
                <div class="fw-bold" id="znAddonProgressName"></div>
                <div class="zn-progress-step" id="znAddonProgressStep"><?= _('Hazırlanıyor...'); ?></div>
              </div>
            </div>
            <div class="progress h-8px mb-4">
              <div class="progress-bar" id="znAddonProgressBar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="zn-progress-path" id="znAddonProgressPath"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light d-none" id="znAddonProgressClose" data-bs-dismiss="modal"><?= _('Kapat'); ?></button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="znAddonViewModal" tabindex="-1" aria-labelledby="znAddonViewModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="znAddonViewModalLabel" class="modal-title m-0"><?= _('Eklenti Detayı'); ?></h5>
            <div class="zn-addon-modal-header-actions">
              <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Close">
                <i data-feather="x" class="zn-addon-feather"></i>
              </button>
            </div>
          </div>
          <div class="modal-body">
            <ul class="nav nav-tabs zn-addon-modal-tabs" id="znAddonViewTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link active" id="znAddonViewGeneralTab" data-bs-toggle="tab" data-bs-target="#znAddonViewGeneralPane" role="tab" aria-controls="znAddonViewGeneralPane" aria-selected="true"><?= _('Genel'); ?></button>
              </li>
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" id="znAddonViewUpdatesTab" data-bs-toggle="tab" data-bs-target="#znAddonViewUpdatesPane" role="tab" aria-controls="znAddonViewUpdatesPane" aria-selected="false"><?= _('Güncellemeler'); ?></button>
              </li>
            </ul>

            <div class="tab-content" id="znAddonViewTabContent">
              <div class="tab-pane fade show active" id="znAddonViewGeneralPane" role="tabpanel" aria-labelledby="znAddonViewGeneralTab">
                <div class="zn-addon-detail-layout">
                  <div class="zn-addon-detail-left">
                    <div class="zn-addon-detail-hero">
                  <span class="zn-addon-icon-wrap" id="znAddonViewIcon"></span>
                  <div class="min-w-0">
                    <h3 class="zn-addon-detail-title" id="znAddonViewTitle"></h3>
                    <p class="zn-addon-detail-desc" id="znAddonViewDesc"></p>
                  </div>
                </div>

                <div class="zn-addon-xf-card">
                  <div class="zn-addon-xf-head">
                    <span><?= _('Açıklama'); ?></span>
                    <span class="badge badge-light-primary" id="znAddonViewXfStatus"><?= _('Önizleme'); ?></span>
                  </div>
                  <div class="zn-addon-xf-body" id="znAddonViewXfBody">
                    <div class="zn-addon-xf-slot">
                      <i data-feather="message-square"></i>
                      <div>
                        <strong><?= _('Tanıtım / Açıklama'); ?></strong>
                        <span><?= _(''); ?></span>
                      </div>
                    </div>
                    <div class="zn-addon-xf-slot">
                      <i data-feather="check-circle"></i>
                      <div>
                        <strong><?= _('Öne Çıkanlar'); ?></strong>
                        <span><?= _('.'); ?></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="zn-addon-detail-side">
                <div class="zn-addon-detail-info-card">
                  <h4 class="zn-addon-detail-info-title"><i data-feather="info"></i><span><?= _('Bilgilendirme'); ?></span></h4>
                  <ul class="zn-addon-info-list">
                    <li><span><?= _('Yapımcı'); ?></span><strong id="znAddonViewDeveloper">-</strong></li>
                    <li><span><?= _('Sürüm'); ?></span><strong id="znAddonViewVersion">-</strong></li>
                    <li><span><?= _('Kategori'); ?></span><strong id="znAddonViewCategory">-</strong></li>
                    <li><span><?= _('Durum'); ?></span><strong id="znAddonViewStatus">-</strong></li>
                    <li><span><?= _('Dizin'); ?></span><strong id="znAddonViewPath">-</strong></li>
                  </ul>
                  <div class="zn-addon-detail-actions">
                    <button type="button" class="btn btn-primary js-addon-detail-install" id="znAddonViewInstallBtn"><?= _('Kur'); ?></button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= _('Kapat'); ?></button>
                  </div>
                </div>

                <div class="zn-addon-detail-info-card" id="znAddonViewGenericNote">
                  <h4 class="zn-addon-detail-info-title"><i data-feather="shield"></i><span><?= _('Not'); ?></span></h4>
                  <p class="mb-0 text-muted fs-7"><?= _('Bu alan sadece önizleme içindir. Kurulum için Kur butonunu kullanın.'); ?></p>
                </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="znAddonViewUpdatesPane" role="tabpanel" aria-labelledby="znAddonViewUpdatesTab">
                <div class="zn-addon-updates-toolbar">
                  <div>
                    <h4 class="zn-addons-list-title mb-1"><?= _('Güncellemeler'); ?></h4>
                    <div class="text-muted fs-7" id="znAddonUpdatesSubtitle"><?= _('Bu eklenti için yayınlanan güncelleme notları.'); ?></div>
                  </div>
                  <button type="button" class="btn btn-sm btn-light" id="znAddonUpdatesRefreshBtn"><?= _('Yenile'); ?></button>
                </div>
                <div id="znAddonUpdatesStatus" class="text-muted fs-7 mb-3"></div>
                <div id="znAddonUpdatesList" class="zn-addon-updates-list"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="modal fade" id="addonAjaxSettingsModal" tabindex="-1" aria-labelledby="addonAjaxSettingsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="addonAjaxSettingsModalLabel" class="modal-title m-0"><?= _('Eklenti Ayarları'); ?></h5>
            <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Close">
              <i data-feather="x" class="zn-addon-feather"></i>
            </button>
          </div>
          <div class="modal-body">
            <div id="addonAjaxSettingsModalBody" class="zn-addon-settings-frame"></div>
          </div>
        </div>
      </div>
    </div>



  <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
  <script>
    (function($) {
      var addonStates = <?= json_encode($addonInitialStates, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var addonMeta = <?= json_encode($addonMetaMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var activeCategory = 'all';
      var allTable = null;
      var installedTable = null;
      var marketingTable = null;
      var progressBusy = false;
      var addonUpdatesCache = {};
      var addonUpdatesFeedUrl = '/globalplugins/api/feed.php';
      var addonUpdatesLocale = String((window.ZonelyI18n && window.ZonelyI18n.locale) || document.documentElement.lang || 'tr-TR');
      var addonPluginInfoCache = {};
      var znAddonActiveRequestId = 0;

      function znAddonIsCurrentModalKey(key, requestId) {
        var currentKey = $('#znAddonViewModal').attr('data-addon-key') || '';
        if (key !== currentKey) return false;
        if (requestId !== undefined && requestId !== znAddonActiveRequestId) return false;
        return true;
      }


      function znAddonEscapeHtml(value) {
        return (value || '').toString().replace(/[&<>"']/g, function(c) {
          return ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
          })[c];
        });
      }

      function znAddonNormalizeExternalUrl(value) {
        var raw = (value || '').toString().trim();
        if (!raw) return '';
        raw = raw.replace(/&amp;/gi, '&');
        try {
          var parsed = new URL(raw, window.location.origin);
          var protocol = (parsed.protocol || '').toLowerCase();
          if (protocol !== 'http:' && protocol !== 'https:') return '';
          return znAddonEscapeHtml(parsed.toString());
        } catch (error) {
          return '';
        }
      }

      function znAddonSanitizeHtml(value) {
        var raw = (value || '').toString();
        if (!raw) return '';
        var allowedTags = {P:1,BR:1,STRONG:1,B:1,EM:1,I:1,U:1,S:1,UL:1,OL:1,LI:1,BLOCKQUOTE:1,H1:1,H2:1,H3:1,H4:1,H5:1,H6:1,A:1,IMG:1,FIGURE:1,FIGCAPTION:1,TABLE:1,THEAD:1,TBODY:1,TR:1,TH:1,TD:1,CODE:1,PRE:1,HR:1,SPAN:1,DIV:1};
        var tpl = document.createElement('template');
        tpl.innerHTML = raw;
        function walk(node) {
          var children = Array.prototype.slice.call(node.childNodes || []);
          children.forEach(function(child) {
            if (child.nodeType === 1) {
              if (!allowedTags[child.tagName]) {
                child.parentNode.removeChild(child);
                return;
              }
              Array.prototype.slice.call(child.attributes || []).forEach(function(attr) {
                var name = attr.name.toLowerCase();
                var val = attr.value || '';
                if (name.indexOf('on') === 0 || name === 'style') child.removeAttribute(attr.name);
                if ((name === 'href' || name === 'src') && !znAddonNormalizeExternalUrl(val)) child.removeAttribute(attr.name);
                if (name === 'href') { child.setAttribute('target','_blank'); child.setAttribute('rel','noopener noreferrer nofollow'); }
                if (name === 'src') { child.setAttribute('loading','lazy'); child.setAttribute('referrerpolicy','no-referrer'); }
              });
            }
            walk(child);
          });
        }
        walk(tpl.content);
        return tpl.innerHTML;
      }

      function znAddonRenderDescription(value) {
        var raw = (value || '').toString();
        if (!$.trim(raw)) return '<span class="text-muted"><?= _('Henüz açıklama eklenmedi.'); ?></span>';

        if (/<[a-z][\s\S]*>/i.test(raw)) {
          return znAddonSanitizeHtml(raw);
        }

        var html = znAddonEscapeHtml(raw);
        html = html.replace(/\[url=([^\]\r\n]+)\]([\s\S]*?)\[\/url\]/gi, function(match, urlPart, labelPart) {
          var href = znAddonNormalizeExternalUrl(urlPart);
          var label = labelPart && String(labelPart).trim() !== '' ? labelPart : urlPart;
          if (!href) return znAddonEscapeHtml(label);
          return '<a href="' + href + '" target="_blank" rel="noopener noreferrer nofollow">' + label + '</a>';
        });
        html = html.replace(/\[url\]([\s\S]*?)\[\/url\]/gi, function(match, urlPart) {
          var href = znAddonNormalizeExternalUrl(urlPart);
          if (!href) return znAddonEscapeHtml(urlPart);
          return '<a href="' + href + '" target="_blank" rel="noopener noreferrer nofollow">' + urlPart + '</a>';
        });
        html = html.replace(/\[img\]([\s\S]*?)\[\/img\]/gi, function(match, urlPart) {
          var src = znAddonNormalizeExternalUrl(urlPart);
          if (!src) return '';
          return '<img src="' + src + '" alt="update-image" class="bb-img" loading="lazy" referrerpolicy="no-referrer">';
        });
        html = html.replace(/^###\s+(.+)$/gm, '<h5>$1</h5>');
        html = html.replace(/^##\s+(.+)$/gm, '<h4>$1</h4>');
        html = html.replace(/^#\s+(.+)$/gm, '<h3>$1</h3>');
        html = html.replace(/\[b\]([\s\S]*?)\[\/b\]/gi, '<strong>$1</strong>');
        html = html.replace(/\[i\]([\s\S]*?)\[\/i\]/gi, '<em>$1</em>');
        html = html.replace(/\[u\]([\s\S]*?)\[\/u\]/gi, '<u>$1</u>');
        html = html.replace(/\[br\s*\/?\]/gi, '<br>');
        html = html.replace(/\r\n|\r|\n/g, '<br>');
        return html;
      }

      function znAddonSetUpdatesStatus(message, tone) {
        var $status = $('#znAddonUpdatesStatus');
        $status.text(message || '');
        $status.removeClass('text-muted text-success text-danger text-warning');
        if (tone === 'success') $status.addClass('text-success');
        else if (tone === 'error') $status.addClass('text-danger');
        else if (tone === 'warning') $status.addClass('text-warning');
        else $status.addClass('text-muted');
      }

      function znAddonRenderUpdates(key, rows) {
        var $list = $('#znAddonUpdatesList');
        var meta = addonMeta[key] || {};
        $list.empty();
        $('#znAddonUpdatesSubtitle').text((meta.title || key) + ' <?= _('yayınlanan güncelleme notları.'); ?>');

        if (!rows || !rows.length) {
          znAddonSetUpdatesStatus('<?= _('Bu eklenti için güncelleme notu bulunamadı.'); ?>', 'warning');
          return;
        }

        znAddonSetUpdatesStatus(rows.length + ' <?= _('güncelleme notu bulundu.'); ?>', 'success');
        $.each(rows, function(index, row) {
          row = row || {};
          var title = row.title || meta.title || key;
          var version = row.version || '-';
          var developer = row.developer || row.author || 'Zonely';
          var dateText = row.date || row.created_at || '';
          var hash = row.hash || row.sha256 || '';
          var downloadUrl = znAddonNormalizeExternalUrl(row.download_url || row.zip_url || row.file || '');
          var desc = znAddonRenderDescription(row.description || row.changelog || '', key);
          var buttonHtml = downloadUrl ? '<a class="btn btn-sm btn-primary" href="' + downloadUrl + '" target="_blank" rel="noopener noreferrer nofollow"><?= _('İndir'); ?></a>' : '';
          var hashHtml = hash ? '<div class="zn-addon-update-hash">SHA256: ' + znAddonEscapeHtml(hash) + '</div>' : '';

          $list.append(
            '<div class="zn-addon-update-card">' +
              '<div class="zn-addon-update-head">' +
                '<div>' +
                  '<h5 class="zn-addon-update-title">' + znAddonEscapeHtml(title) + '</h5>' +
                  '<div class="zn-addon-update-meta">' +
                    '<span class="badge badge-dark">v' + znAddonEscapeHtml(version) + '</span>' +
                    '<span class="badge badge-light">' + znAddonEscapeHtml(developer) + '</span>' +
                    (dateText ? '<span class="badge badge-light">' + znAddonEscapeHtml(dateText) + '</span>' : '') +
                  '</div>' +
                '</div>' +
                '<div>' + buttonHtml + '</div>' +
              '</div>' +
              '<div class="zn-addon-update-desc">' + desc + '</div>' +
              hashHtml +
            '</div>'
          );
        });
      }

      function znAddonLoadUpdates(key, force) {
        if (!key) return;
        var requestId = znAddonActiveRequestId;

        if (!force && addonUpdatesCache[key]) {
          if (znAddonIsCurrentModalKey(key, requestId)) znAddonRenderUpdates(key, addonUpdatesCache[key]);
          return;
        }

        if (!znAddonIsCurrentModalKey(key, requestId)) return;
        znAddonSetUpdatesStatus('<?= _('Güncelleme notları yükleniyor...'); ?>');
        $('#znAddonUpdatesList').empty();

        $.ajax({
          url: addonUpdatesFeedUrl,
          type: 'GET',
          dataType: 'json',
          cache: false,
          data: {
            addon: key,
            target: key,
            locale: addonUpdatesLocale,
            _ts: Date.now()
          }
        }).done(function(response) {
          if (!znAddonIsCurrentModalKey(key, requestId)) return;

          var rows = [];
          if ($.isArray(response)) rows = response;
          else if (response && $.isArray(response.items)) rows = response.items;
          else if (response && $.isArray(response.updates)) rows = response.updates;

          var pluginInfo = response && (response.plugin || response.addon) ? (response.plugin || response.addon) : null;
          if (pluginInfo) addonPluginInfoCache[key] = pluginInfo;
          if (pluginInfo && pluginInfo.main_content && znAddonIsCurrentModalKey(key, requestId)) {
            $('#znAddonViewXfBody').html('<div class="zn-addon-update-desc">' + znAddonRenderDescription(pluginInfo.main_content, key) + '</div>');
          }
          if (pluginInfo && pluginInfo.latest_version && znAddonIsCurrentModalKey(key, requestId)) {
            $('#znAddonViewVersion').text('v' + pluginInfo.latest_version);
          }

          addonUpdatesCache[key] = rows;
          if (znAddonIsCurrentModalKey(key, requestId)) znAddonRenderUpdates(key, rows);
        }).fail(function() {
          if (!znAddonIsCurrentModalKey(key, requestId)) return;
          znAddonSetUpdatesStatus('<?= _('Güncelleme notları /globalplugins/api/feed.php üzerinden yüklenemedi.'); ?>', 'error');
        });
      }

      function znAddonShowGeneralModalTab() {
        var tabButton = document.getElementById('znAddonViewGeneralTab');
        if (tabButton && window.bootstrap && bootstrap.Tab) {
          bootstrap.Tab.getOrCreateInstance(tabButton).show();
        } else {
          $('#znAddonViewGeneralTab').addClass('active').attr('aria-selected', 'true');
          $('#znAddonViewUpdatesTab').removeClass('active').attr('aria-selected', 'false');
          $('#znAddonViewGeneralPane').addClass('show active');
          $('#znAddonViewUpdatesPane').removeClass('show active');
        }
      }


      function refreshFeatherIcons() {
        if (window.feather && typeof window.feather.replace === 'function') {
          window.feather.replace();
        }
      }

      function getBootstrapModal(element) {
        if (!element || !window.bootstrap || !bootstrap.Modal) {
          return null;
        }

        return bootstrap.Modal.getOrCreateInstance(element);
      }

      function activeTable() {
        var activeTarget = $('#znAddonsTabs .nav-link.active').data('bs-target');

        if (activeTarget === '#znAddonsInstalledPane') return installedTable;
        if (activeTarget === '#znAddonsMarketingPane') return marketingTable;
        if (activeTarget === '#znAddonsModulesPane') return null;

        return allTable;
      }

      function buildPayload() {
        var payload = {};
        var gameVal = $('#addonsEditForm input[type="radio"][name="game"]:checked').val() || null;

        payload.game = gameVal;

        $.each(addonStates, function(key, value) {
          if (key === 'discord_mirror' || key === 'lottery') return;
          payload[key] = value ? 1 : 0;
        });

        return payload;
      }

      function sendPayload() {
        return $.ajax({
          url: '<?= getControllers("Addons", "AddonsUpdateController"); ?>',
          type: 'POST',
          contentType: 'application/json; charset=UTF-8',
        dataType: 'json',
          data: JSON.stringify(buildPayload()),
          processData: false
        }).done(function(response) {
          if (response && response.error) {
            toastr.error('<?= _('Bir hata oluştu:'); ?> ' + (response.message || ''));
          }
        }).fail(function(xhr, status, error) {
          toastr.error('<?= _('Bir hata oluştu:'); ?> ' + (error || status));
        });
      }

      function normalizePunishmentProvider(changedInput) {
        var $switches = $('#punishment_system, #punishment_advancedban, #punishment_litebans').filter(':checkbox');
        if (!$switches.length) return;

        var $changed = changedInput && changedInput.length ? changedInput : $();
        var $checked = $switches.filter(':checked');

        if ($changed.length && $changed.prop('checked')) {
          $switches.not($changed).prop('checked', false);
        } else if ($checked.length === 0) {
          $('#punishment_system').prop('checked', true);
          $switches.not('#punishment_system').prop('checked', false);
        } else if ($checked.length > 1) {
          var $keep = $changed.length ? $changed : $checked.first();
          $switches.not($keep).prop('checked', false);
        }

        $switches.each(function() {
          addonStates[$(this).data('addon-key')] = $(this).prop('checked') ? 1 : 0;
        });
      }

      function redrawTables() {
        if (allTable) allTable.draw();
        if (installedTable) installedTable.draw();
        if (marketingTable) marketingTable.draw();
      }

      function updateCategoryBadges() {
        var counts = {
          all: 0
        };

        $.each(addonMeta, function(key, meta) {
          meta = meta || {};
          var category = meta.category || 'system';
          if (category === 'marketing') return;
          if (addonStates[key]) return;
          counts.all++;
          counts[category] = (counts[category] || 0) + 1;
        });

        if (typeof moduleCache !== 'undefined' && Array.isArray(moduleCache)) {
          $.each(moduleCache, function(index, row) {
            if (!row || row.applied) return;
            counts.all++;
            counts.other = (counts.other || 0) + 1;
          });
        }

        $('.js-addon-category').each(function() {
          var $btn = $(this);
          var category = $btn.data('category') || 'all';
          $btn.find('.badge').text(counts[category] || 0);
        });
      }

      function updateCounters() {
        var installedCount = 0;
        var availableCount = 0;
        var marketingInstalled = 0;
        var marketingTotal = 0;

        $.each(addonMeta, function(key, meta) {
          meta = meta || {};
          if (meta.category === 'marketing') {
            marketingTotal++;
            if (addonStates[key]) marketingInstalled++;
            return;
          }
          if (addonStates[key]) installedCount++;
          else availableCount++;
        });

        if (typeof moduleCache !== 'undefined' && Array.isArray(moduleCache)) {
          $.each(moduleCache, function(index, row) {
            if (!row) return;
            if (row.applied) installedCount++;
            else availableCount++;
          });
        }

        $('#znAllCountBadge').text(availableCount);
        $('#znInstalledCountBadge').text(installedCount);
        $('#znMarketingCountBadge').text(marketingInstalled + '/' + marketingTotal);
        updateCategoryBadges();
      }

      function syncRows(key) {
    var isInstalled = addonStates[key] ? 1 : 0;
    function updateRowNode(rowNode) {
        var $row = $(rowNode);
        if (!$row.length || String($row.attr('data-addon-key') || '').trim() !== key) return;
        $row.attr('data-installed', isInstalled).data('installed', String(isInstalled));
        var $addonRow = $row.find('.zn-addon-row').first();
        $addonRow.attr('data-installed', isInstalled).data('installed', String(isInstalled));
        if ($addonRow.attr('data-addon-type') !== 'settings-only') {
            $addonRow.find('.js-addon-install').toggleClass('d-none', !!isInstalled);
            $addonRow.find('.js-addon-options').toggleClass('d-none', !isInstalled);
        }
    }
    [allTable, installedTable, marketingTable].forEach(function(table) {
        if (!table) return;
        // Update all source rows, including rows currently excluded by category or installed filters.
        if (Array.isArray(table.data)) {
            table.data.forEach(function(row) {
                if (!row || !row.__zeNode) return;
                updateRowNode(row.__zeNode);
                row.__zeCells = Array.from(row.__zeNode.cells).map(function(cell) { return cell.innerHTML; });
            });
        } else {
            table.rows().every(function() {
                updateRowNode(this.node());
                if (typeof this.invalidate === 'function') this.invalidate('dom');
            });
        }
    });
    updateCounters();
    redrawTables();
    refreshFeatherIcons();
}



      function setSearchVisibility() {
        var activeTarget = $('#znAddonsTabs .nav-link.active').data('bs-target');
        $('#znAddonsSearchWrap').toggleClass('is-hidden', activeTarget === '#znAddonsMarketingPane' || activeTarget === '#znAddonsModulesPane');
      }

      function openSettingsForKey(key) {
        if (key === 'lottery') {
          if (typeof window.loadPage === 'function') window.loadPage('/admin/lottery');
          else window.location.assign('/admin/lottery');
          return;
        }
        if (key === 'choose_to_win' || key === 'spin_to_win') {
          var managerUrl = key === 'choose_to_win' ? '/admin/choosetowin' : '/admin/spintowin';
          if (typeof window.loadPage === 'function') window.loadPage(managerUrl); else window.location.assign(managerUrl);
          return;
        }
        var meta = addonMeta[key] || {};

        if (meta.settingsModal) {
          var modalElement = document.querySelector(meta.settingsModal);
          var modalInstance = getBootstrapModal(modalElement);
          if (modalInstance) modalInstance.show();
          return;
        }

        if (meta.settingsUrl) {
          if (meta.settingsTarget === '_blank') {
            window.open(meta.settingsUrl, '_blank', 'noopener,noreferrer');
            return;
          }

          openSettingsModal(meta.settingsUrl, meta.title || '<?= _('Eklenti Ayarları'); ?>');
        }
      }


      function findAddonRowForKey(key) {
        var selector = '.zn-addon-row[data-addon-key="' + key + '"]';
        var $row = $('#znAddonsAllTable').find(selector).first();
        if (!$row.length) $row = $('#znAddonsInstalledTable').find(selector).first();
        if (!$row.length) $row = $('#znAddonsMarketingTable').find(selector).first();
        if (!$row.length) $row = $(selector).first();
        return $row;
      }

      function openAddonViewModal(key) {
        var $row = findAddonRowForKey(key);
        if (!$row.length) return;

        var meta = addonMeta[key] || {};
        var modalElement = document.getElementById('znAddonViewModal');
        var modalInstance = getBootstrapModal(modalElement);
        var title = meta.title || $row.attr('data-title') || key;
        var description = $.trim($row.find('.zn-addon-desc').first().text()) || '<?= _('Bu eklenti için açıklama henüz belirlenmedi.'); ?>';
        var developer = $.trim($row.find('.zn-addon-meta .badge').first().text()) || 'Zonely';
        var version = $.trim($row.find('.zn-addon-meta .badge-dark').first().text()) || '-';
        var category = $row.attr('data-category') || '-';
        var slug = meta.slug || $row.attr('data-slug') || key;
        var installed = addonStates[key] ? 1 : 0;
        var type = $row.attr('data-addon-type') || meta.type || 'toggle';
        var iconHtml = $row.find('.zn-addon-icon-wrap').first().html() || '<i class="zn-addon-feather" data-feather="box"></i>';

        znAddonActiveRequestId++;
        $('#znAddonViewModal').attr('data-addon-key', key);
        $('#znAddonViewModalLabel').text(title);
        $('#znAddonViewIcon').html(iconHtml);
        $('#znAddonViewTitle').text(title);
        $('#znAddonViewDesc').text(description);
        $('#znAddonViewDeveloper').text(developer);
        $('#znAddonViewVersion').text(version);
        $('#znAddonViewCategory').text(category);
        $('#znAddonViewStatus').text(installed ? '<?= _('Yüklü'); ?>' : '<?= _('Kurulu Değil'); ?>');
        $('#znAddonViewPath').text('/Files/Src/Addons/' + slug);
        $('#znAddonViewXfStatus').text(installed ? '<?= _('Yüklü'); ?>' : (key === 'lottery' ? '<?= _('Kurulu Değil'); ?>' : '<?= _('Önizleme'); ?>'));
        $('#znAddonViewXfBody').html(
          '<div class="zn-addon-xf-slot">' +
            '<i data-feather="message-square"></i>' +
            '<div><strong><?= _('Tanıtım / Açıklama Alanı'); ?></strong><span>' + znAddonEscapeHtml(description) + '</span></div>' +
          '</div>' +
          '<div class="zn-addon-xf-slot">' +
            '<i data-feather="check-circle"></i>' +
            '<div><strong><?= _('Öne Çıkanlar'); ?></strong><span><?= _('Bu eklenti için detaylı içerik yükleniyor.'); ?></span></div>' +
          '</div>'
        );
        $('#znAddonUpdatesList').empty();
        znAddonSetUpdatesStatus('');

        $('#znAddonViewInstallBtn')
          .toggleClass('d-none', !!installed || type === 'settings-only')
          .data('addon-key', key);

        $('#znAddonViewSettingsBtn')
          .toggleClass('d-none', !(meta.settingsUrl || meta.settingsModal) || (key === 'discord_mirror' && !installed))
          .data('addon-key', key);

        const lottery = key === 'lottery';
        $('#znAddonViewUpdatesTab').closest('li').toggleClass('d-none', lottery);
        $('#znAddonViewPath').closest('li').toggleClass('d-none', lottery);
        $('#znAddonViewGenericNote').toggleClass('d-none', lottery);
        znAddonShowGeneralModalTab();
        if (lottery) {
          const $body = $('<div>', { class: 'zn-addon-update-desc' });
          if (meta.banner) $('<img>', { src: meta.banner, alt: '', class: 'img-fluid rounded mb-3' }).appendTo($body);
          $('<p>').text(meta.details).appendTo($body);
          $('<p>').text(meta.compatibility).appendTo($body);
          $('<a>', { href: meta.docsUrl, target: '_blank', rel: 'noopener noreferrer', class: 'btn btn-sm btn-light-primary' }).text(meta.docsLabel).appendTo($body);
          $('#znAddonViewXfBody').empty().append($body);
        } else {
          znAddonLoadUpdates(key, false);
        }

        if (modalInstance) modalInstance.show();
        refreshFeatherIcons();
      }

      function hideAddonModal(element, callback) {
    var instance = getBootstrapModal(element);
    if (!instance) { if (callback) callback(); return; }
    var completed = false;
    function done() {
        if (completed) return;
        completed = true;
        element.removeEventListener('hidden.bs.modal', done);
        element.removeEventListener('shown.bs.modal', hide);
        if (callback) callback();
    }
    function hide() { instance.hide(); }
    element.addEventListener('hidden.bs.modal', done, {once:true});
    if (instance._isTransitioning && instance._isShown) element.addEventListener('shown.bs.modal', hide, {once:true});
    else if (element.classList.contains('show') || instance._isShown) hide();
    else if (!instance._isTransitioning) done();
}

function runProgress(key, mode) {
        if (progressBusy) return;

        var meta = addonMeta[key] || {};
        var title = meta.title || key;
        var slug = meta.slug || key;
        var targetState = mode === 'install' ? 1 : 0;
        var modalElement = document.getElementById('znAddonProgressModal');
        var modalInstance = getBootstrapModal(modalElement);
        var progress = 0;
        var steps = mode === 'install' ?
          ['<?= _('Paket hazırlanıyor...'); ?>', '<?= _('Dosyalar oluşturuluyor...'); ?>', '<?= _('Eklenti sisteme bağlanıyor...'); ?>', '<?= _('Kurulum tamamlanıyor...'); ?>'] :
          ['<?= _('Eklenti durduruluyor...'); ?>', '<?= _('Bağlantılar temizleniyor...'); ?>', '<?= _('Dosyalar kaldırılıyor...'); ?>', '<?= _('İşlem tamamlanıyor...'); ?>'];

        progressBusy = true;
        $('#znAddonProgressClose').addClass('d-none');
        $('#znAddonProgressSpinner').removeClass('d-none');
        $('#znAddonProgressTitle').text(mode === 'install' ? '<?= _('Eklenti Kuruluyor'); ?>' : '<?= _('Eklenti Kaldırılıyor'); ?>');
        $('#znAddonProgressName').text(title);
        $('#znAddonProgressStep').text(steps[0]);
        if (key === 'lottery') steps = [mode === 'install' ? '<?= _('Eklenti sisteme bağlanıyor...'); ?>' : '<?= _('Eklenti durduruluyor...'); ?>'];
        $('#znAddonProgressStep').text(steps[0]);
        $('#znAddonProgressPath').toggleClass('d-none', key === 'lottery').text('/Files/Src/Addons/' + slug);
        $('#znAddonProgressBar').css('width', '0%').attr('aria-valuenow', 0);

        if (modalInstance) modalInstance.show();

        var timer = window.setInterval(function() {
          progress += Math.floor(Math.random() * 13) + 8;
          if (progress > 94) progress = 94;

          var stepIndex = Math.min(steps.length - 1, Math.floor(progress / 25));
          $('#znAddonProgressStep').text(steps[stepIndex]);
          $('#znAddonProgressBar').css('width', progress + '%').attr('aria-valuenow', progress);
        }, 260);

    var previousState = addonStates[key];
    addonStates[key] = targetState;
    function finishProgress(success) {
        window.clearInterval(timer);
        if (!success) addonStates[key] = previousState;
        progressBusy = false;
        $('#znAddonProgressSpinner').addClass('d-none');
        $('#znAddonProgressBar').css('width', success ? '100%' : '0%').attr('aria-valuenow', success ? 100 : 0);
        if (success) {
            if (key === 'lottery') {
                document.querySelectorAll('[data-lottery-addon-menu]').forEach(item => {
                    item.hidden = !targetState;
                    item.classList.toggle('d-none', !targetState);
                });
            }
            activeCategory = 'all';
            $('.js-addon-category').removeClass('active').filter('[data-category="all"]').addClass('active');
            $('#znAddonsSearch').val('');
            if (allTable) allTable.search('');
            if (installedTable) installedTable.search('');
        }
        syncRows(key);
        function showDestination() {
            if (!success || mode !== 'install' || !document.getElementById('znAddonsTabs')) {
                redrawTables();
                return;
            }
            var target = '#znAddonsInstalledPane';
            var tab = document.querySelector('#znAddonsTabs [data-bs-target="' + target + '"]');
            if (tab && window.bootstrap && bootstrap.Tab) bootstrap.Tab.getOrCreateInstance(tab).show();
            else if (tab) tab.click();
            redrawTables();
        }
        showDestination();
        hideAddonModal(modalElement);
    }
    if (key === 'discord_mirror' || key === 'lottery') {
        const endpoint = key === 'lottery' ? '/admin/lottery?lottery_addon=' : '/Files/Src/MVC/Http/Endpoints/discord-mirror.php?action=';
        async function installResult(response) {
            const failure = '<?= _('Eklenti kaydedilemedi.'); ?>';
            const needsSession = response.redirected || response.status === 401 || response.status === 403;
            if (needsSession) throw new Error('<?= _('Oturumunuzu kontrol edin ve tekrar deneyin.'); ?>');
            if (!response.headers.get('content-type')?.includes('application/json')) throw new Error(failure);
            const payload = await response.json().catch(() => null);
            if (!response.ok || !payload?.ok || !payload.data) throw new Error(payload?.message || failure);
            return payload.data;
        }
        fetch(endpoint + 'status', {credentials:'same-origin'})
          .then(installResult)
          .then(function(data) {
            return fetch(endpoint + 'install', {method:'POST', credentials:'same-origin',
                headers:{'Content-Type':'application/json'}, body:JSON.stringify({csrf:data.csrf, installed:!!targetState})});
          })
          .then(installResult)
          .then(function(data) { finishProgress(data.installed === !!targetState); })
          .catch(function(error) { finishProgress(false); if (window.toastr) window.toastr.error(error.message); });
        return;
    }
    if (key === 'spin_to_win' || key === 'choose_to_win') {
        var rewardEndpoint = '/Files/Src/MVC/Http/Endpoints/reward-games.php';
        fetch(rewardEndpoint + '?action=admin-list', {credentials:'same-origin'})
          .then(function(response) { if (!response.ok) throw new Error('Eklenti yüklenemedi.'); return response.json(); })
          .then(function(list) {
            if (list.status !== 'success') throw new Error(list.message || 'Eklenti yüklenemedi.');
            return fetch(rewardEndpoint + '?action=toggle', {method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/json'}, body:JSON.stringify({csrf:list.csrf,enabled:!!targetState,mode:key === 'spin_to_win' ? 'SPIN' : 'PICK'})});
          })
          .then(function(response) { if (!response.ok) throw new Error('Eklenti kaydedilemedi.'); return response.json(); })
          .then(function(response) {
            if (response.status !== 'success') throw new Error(response.message || 'Eklenti kaydedilemedi.');
            var enabledModes = response.enabled_modes || {};
            [['spin_to_win', 'SPIN'], ['choose_to_win', 'PICK']].forEach(function(entry) {
              var installed = !!enabledModes[entry[1]];
              addonStates[entry[0]] = installed ? 1 : 0;
              syncRows(entry[0]);
              document.querySelectorAll('[data-reward-addon-menu="' + entry[0] + '"]').forEach(function(item) {
                item.hidden = !installed;
                if (installed) item.style.removeProperty('display');
                else item.style.setProperty('display', 'none', 'important');
              });
            });
            finishProgress(true);
          })
          .catch(function(error) { finishProgress(false); if (window.toastr) window.toastr.error(error.message); });
        return;
    }
    sendPayload().done(function(response) {
        finishProgress(!!response && !response.error && response.status !== 'error' && response.success !== false);
    }).fail(function() { finishProgress(false); });
}

function setSettingsModalLoading(title) {
        $('#addonAjaxSettingsModalLabel').text(title || '<?= _('Eklenti Ayarları'); ?>');
        $('#addonAjaxSettingsModalBody').html(
          '<div class="d-flex align-items-center justify-content-center py-20">' +
          '<div class="spinner-border" role="status"></div>' +
          '<span class="ms-4 text-muted"><?= _('Ayarlar yükleniyor...'); ?></span>' +
          '</div>'
        );
      }

      function setSettingsModalError(message) {
        $('#addonAjaxSettingsModalBody').html('<div class="alert alert-danger mb-0">' + $('<div/>').text(message || '<?= _('Ayarlar yüklenemedi.'); ?>').html() + '</div>');
      }

      function executeExtractedScripts(scripts) {
        $.each(scripts, function(index, script) {
          var src = script.getAttribute ? script.getAttribute('src') : null;

          if (src) {
            var alreadyLoaded = false;

            $('script[src]').each(function() {
              if (this.getAttribute('src') === src || this.src === script.src) {
                alreadyLoaded = true;
                return false;
              }
            });

            if (!alreadyLoaded) {
              var newScript = document.createElement('script');
              newScript.src = src;
              document.body.appendChild(newScript);
            }
            return;
          }

          var code = script.text || script.textContent || script.innerHTML || '';
          if ($.trim(code) !== '') $.globalEval(code);
        });
      }

      function openSettingsModal(url, title) {
        var modalElement = document.getElementById('addonAjaxSettingsModal');
        var modalInstance = getBootstrapModal(modalElement);
        var modalAjax = ($.ajax && $.ajax.__zonelyOriginal) ? $.ajax.__zonelyOriginal : $.ajax;

        setSettingsModalLoading(title);
        if (modalInstance) modalInstance.show();

        modalAjax.call($, {
          url: url,
          type: 'GET',
          dataType: 'html',
          cache: false,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-Zonely-SPA': '1'
          },
          success: function(html) {
            var responseHtml = String(html || '');
            var parsedDoc = new DOMParser().parseFromString(responseHtml, 'text/html');
            var contentNode = parsedDoc.getElementById('zonely_content');
            var $content = contentNode ? $(contentNode) : $();

            // Some addon routes can return a valid settings fragment without the
            // admin shell. Keep those fragments usable inside the settings modal.
            if (!$content.length) {
              var settingsForm = parsedDoc.getElementById('settingsForm');
              if (settingsForm) {
                var fallbackNode = settingsForm.closest('.card') || settingsForm.parentElement;
                if (fallbackNode) {
                  var fallbackHolder = parsedDoc.createElement('div');
                  fallbackHolder.appendChild(fallbackNode);
                  $content = $(fallbackHolder);
                }
              }
            }

            if (!$content.length) {
              var genericForm = parsedDoc.querySelector('form');
              var genericNode = genericForm ? (genericForm.closest('.card') || genericForm.parentElement || genericForm) : null;
              if (genericNode) {
                var genericHolder = parsedDoc.createElement('div');
                genericHolder.appendChild(genericNode);
                $content = $(genericHolder);
              }
            }

            if (!$content.length) {
              setSettingsModalError('<?= _('Eklenti ayarları yüklenemedi.'); ?>');
              return;
            }

            $content.find('#sq-content-breadcrumb, .sq-content-breadcrumb').remove();

            var scripts = [];
            $content.find('script').each(function() {
              scripts.push(this);
              $(this).remove();
            });

            $content.find('form').each(function() {
              var $form = $(this);
              if (!$form.attr('action')) $form.attr('action', url);
            });

            $('#addonAjaxSettingsModalBody').html($content.html());
            executeExtractedScripts(scripts);
            refreshFeatherIcons();
          },
          error: function(xhr, status, error) {
            setSettingsModalError(error || status || '<?= _('Ayarlar yüklenemedi.'); ?>');
          }
        });
      }

      var addonTableFilter = function(settings, data, dataIndex) {
        var tableId = settings.nTable ? settings.nTable.id : '';

        if (tableId !== 'znAddonsAllTable' && tableId !== 'znAddonsInstalledTable') {
          return true;
        }

        var sourceData = arguments.length > 3 ? arguments[3] : null;
        var rowData = settings.aoData && settings.aoData[dataIndex] ? settings.aoData[dataIndex] : null;
        var row = rowData ? (rowData.nTr || (rowData.anCells && rowData.anCells[0] ? rowData.anCells[0].parentNode : null)) : null;

        if (!row && sourceData && sourceData.__zeNode) {
          row = sourceData.__zeNode;
        }

        var $row = $(row);
        var $addon = $row.find('.zn-addon-row').first();
        var cellHtml = sourceData && sourceData.__zeCells ? sourceData.__zeCells[0] : (data && data[0] ? data[0] : '');

        if (!$addon.length && cellHtml) {
          $addon = $('<div>').html(cellHtml).find('.zn-addon-row').first();
        }

        var category = $row.attr('data-category') || $addon.attr('data-category') || 'system';
        var addonKey = $row.attr('data-addon-key') || $addon.attr('data-addon-key') || '';
        var installedValue = $row.attr('data-installed');
        if (installedValue == null) installedValue = $addon.attr('data-installed');
        var installed = addonKey && Object.prototype.hasOwnProperty.call(addonStates, addonKey)
          ? !!addonStates[addonKey]
          : installedValue === '1';
        if (tableId === 'znAddonsAllTable') {
          if (installed) return false;
          if (activeCategory !== 'all' && category !== activeCategory) return false;
          return true;
        }

        if (tableId === 'znAddonsInstalledTable') {
          return installed;
        }

        return true;
      };

      if (window.znAddonTableFilter) {
        for (var filterIndex = $.fn.dataTable.ext.search.length - 1; filterIndex >= 0; filterIndex--) {
          if ($.fn.dataTable.ext.search[filterIndex] === window.znAddonTableFilter) {
            $.fn.dataTable.ext.search.splice(filterIndex, 1);
          }
        }
      }
      window.znAddonTableFilter = addonTableFilter;
      $.fn.dataTable.ext.search.push(addonTableFilter);

      $(document).on('click', '.js-addon-category', function() {
        activeCategory = $(this).data('category') || 'all';
        $('.js-addon-category').removeClass('active');
        $('.js-addon-category[data-category="' + activeCategory + '"]').addClass('active');
        redrawTables();
        refreshFeatherIcons();
      });

      $(document).on('click', '.js-addon-install', function() {
        openAddonViewModal($(this).data('addon-key'));
      });

      $(document).on('click', '.js-addon-detail-install', function() {
    var key = $(this).data('addon-key') || $('#znAddonViewModal').attr('data-addon-key');
    hideAddonModal(document.getElementById('znAddonViewModal'), function() {
        if (document.getElementById('znAddonsTabs')) runProgress(key, 'install');
    });
});

$(document).on('click', '.js-addon-detail-settings', function() {
        var key = $(this).data('addon-key') || $('#znAddonViewModal').attr('data-addon-key');
        var modalElement = document.getElementById('znAddonViewModal');
        var modalInstance = getBootstrapModal(modalElement);
        if (modalInstance) modalInstance.hide();
        window.setTimeout(function() {
          openSettingsForKey(key);
        }, 180);
      });

      $(document).on('click', '.js-addon-uninstall', function() {
        runProgress($(this).data('addon-key'), 'uninstall');
      });

      $(document).on('click', '.js-addon-settings', function() {
        openSettingsForKey($(this).data('addon-key'));
      });


      $(document).on('click', '#znAddonUpdatesRefreshBtn', function() {
        var key = $('#znAddonViewModal').attr('data-addon-key') || '';
        if (key) znAddonLoadUpdates(key, true);
      });

      $(document).on('shown.bs.tab', '#znAddonViewUpdatesTab', function() {
        var key = $('#znAddonViewModal').attr('data-addon-key') || '';
        if (key) znAddonLoadUpdates(key, false);
      });

      $(document).on('change', '.punishment-provider-switch', function() {
        normalizePunishmentProvider($(this));
        sendPayload();
      });

      $(document).on('change', '.js-addon-state-input', function() {
        addonStates[$(this).data('addon-key')] = $(this).prop('checked') ? 1 : 0;
      });

      $(document).on('change', '.js-game-input', function() {
        sendPayload();
      });

      $(document).on('shown.bs.tab', '#znAddonsTabs .nav-link', function() {
        $('#znAddonsSearchInput').val('');
        if (allTable) allTable.search('');
        if (installedTable) installedTable.search('');
        if (marketingTable) marketingTable.search('');
        setSearchVisibility();
        redrawTables();
        refreshFeatherIcons();
      });

      $('#znAddonsSearchInput').on('keyup input', function() {
        var table = activeTable();
        if (table) table.search($(this).val() || '').draw();
      });

      $('#znAddonProgressModal').on('hide.bs.modal', function(e) {
        if (progressBusy) {
          e.preventDefault();
          e.stopImmediatePropagation();
          return false;
        }
      });

      $(function() {
        if ($.fn && $.fn.DataTable) {
          allTable = $('#znAddonsAllTable').DataTable({
            pageLength: 12,
            lengthChange: false,
            order: [],
            dom: 'rtip',
            columnDefs: [{
              orderable: false,
              targets: [0]
            }],
            language: {
              emptyTable: '<?= _('Kayıt bulunamadı.'); ?>',
              info: '<?= _('_TOTAL_ eklenti içinden _START_ - _END_ arası'); ?>',
              infoEmpty: '<?= _('Eklenti bulunamadı.'); ?>',
              zeroRecords: '<?= _('Eşleşen eklenti bulunamadı.'); ?>',
              paginate: {
                previous: '<?= _('Önceki'); ?>',
                next: '<?= _('Sonraki'); ?>'
              }
            },
            drawCallback: refreshFeatherIcons
          });

          installedTable = $('#znAddonsInstalledTable').DataTable({
            pageLength: 12,
            lengthChange: false,
            order: [],
            dom: 'rtip',
            columnDefs: [{
              orderable: false,
              targets: [0]
            }],
            language: {
              emptyTable: '<?= _('Yüklenen eklenti bulunamadı.'); ?>',
              info: '<?= _('_TOTAL_ yüklü eklenti içinden _START_ - _END_ arası'); ?>',
              infoEmpty: '<?= _('Yüklenen eklenti bulunamadı.'); ?>',
              zeroRecords: '<?= _('Eşleşen yüklü eklenti bulunamadı.'); ?>',
              paginate: {
                previous: '<?= _('Önceki'); ?>',
                next: '<?= _('Sonraki'); ?>'
              }
            },
            drawCallback: refreshFeatherIcons
          });

          marketingTable = $('#znAddonsMarketingTable').DataTable({
            pageLength: 12,
            lengthChange: false,
            order: [],
            dom: 'rtip',
            columnDefs: [{
              orderable: false,
              targets: [0]
            }],
            language: {
              emptyTable: '<?= _('Pazarlama sistemi bulunamadı.'); ?>',
              info: '<?= _('_TOTAL_ pazarlama sistemi içinden _START_ - _END_ arası'); ?>',
              infoEmpty: '<?= _('Pazarlama sistemi bulunamadı.'); ?>',
              zeroRecords: '<?= _('Eşleşen pazarlama sistemi bulunamadı.'); ?>',
              paginate: {
                previous: '<?= _('Önceki'); ?>',
                next: '<?= _('Sonraki'); ?>'
              }
            },
            drawCallback: refreshFeatherIcons
          });
        }

        normalizePunishmentProvider();
        setSearchVisibility();
        updateCounters();
        redrawTables();
        refreshFeatherIcons();
      });

      window.znAddonSyncCounters = updateCounters;
      window.znAddonRedrawAddonTables = redrawTables;
      window.znAddonRefreshFeatherIcons = refreshFeatherIcons;
    })(jQuery);
  </script>


  <script>
    (function($) {
      var manager = document.getElementById('znAddonModulesManager');
      if (!manager) return;

      var currentUser = <?= json_encode($znAddonModuleCurrentUser, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var currentDomain = sanitizeDomain(manager.getAttribute('data-initial-domain') || window.location.hostname || '');
      var currentTheme = sanitizeTheme(manager.getAttribute('data-initial-theme') || 'all', true) || 'all';
      var currentModuleTab = 'my';
      var moduleCache = [];
      var modulesTable = null;

      var config = {
        listUrl: manager.getAttribute('data-modules-list-url') || '',
        uploadUrl: manager.getAttribute('data-modules-upload-url') || '',
        applyUrl: manager.getAttribute('data-modules-apply-url') || '',
        updateUrl: manager.getAttribute('data-modules-update-url') || '',
        diffUrl: manager.getAttribute('data-module-diff-url') || '',
        downloadUrl: manager.getAttribute('data-modules-download-url') || '',
        publishUrl: manager.getAttribute('data-modules-publish-url') || ''
      };

      var texts = {
        noData: '<?= _('Kayıtlı modül bulunamadı.'); ?>',
        loadError: '<?= _('Liste yüklenemedi.'); ?>',
        uploadSuccess: '<?= _('Öğe yüklendi.'); ?>',
        uploadError: '<?= _('Öğe yüklenemedi.'); ?>',
        applySuccess: '<?= _('Değişiklikler uygulandı.'); ?>',
        applyError: '<?= _('Öğe uygulanamadı.'); ?>',
        disableSuccess: '<?= _('Öğe devre dışı bırakıldı.'); ?>',
        disableError: '<?= _('Öğe devre dışı bırakılamadı.'); ?>',
        disableConfirm: '<?= _('Bu öğeyi devre dışı bırakmak istiyor musunuz?'); ?>',
        updateSuccess: '<?= _('Öğe güncellendi.'); ?>',
        updateError: '<?= _('Öğe güncellenemedi.'); ?>',
        alreadyUpdated: '<?= _('Öğe zaten güncel.'); ?>',
        publishSuccess: '<?= _('Yayın isteği gönderildi.'); ?>',
        publishError: '<?= _('Yayın isteği başarısız.'); ?>',
        diffError: '<?= _('Satır farkı yüklenemedi.'); ?>',
        compatAllThemes: '<?= _('Tüm temalar'); ?>',
        compatAdmin: 'AdminCP',
        hidden: '<?= _('Gizli'); ?>',
        published: '<?= _('Yayında'); ?>',
        ownerOnly: '<?= _('Yapımcıya özel'); ?>',
        uploadTitle: '<?= _('Yükleme Durumu'); ?>',
        phaseTransfer: '<?= _('Dosyalar yükleniyor'); ?>',
        phaseIntegrate: '<?= _('Sisteme entegre ediliyor'); ?>',
        phaseDone: '<?= _('Yükleme tamamlandı'); ?>',
        transferred: '<?= _('Aktarılan Dosyalar'); ?>',
        integrated: '<?= _('Entegre Edilen Şablonlar'); ?>',
        waitFiles: '<?= _('Dosya listesi bekleniyor...'); ?>',
        diff: '<?= _('Farkı Göster'); ?>',
        ok: '<?= _('Tamam'); ?>',
        yes: '<?= _('Evet'); ?>',
        cancel: '<?= _('Vazgeç'); ?>',
        uploadZipOnly: '<?= _('Yalnızca ZIP dosyası kabul edilir.'); ?>'
      };

      function sanitizeDomain(v) {
        return (v || '').toString().trim().toLowerCase().replace(/^https?:\/\//, '').replace(/^www\./, '').replace(/\/.*$/, '').replace(/[^a-z0-9\.\-]/g, '');
      }

      function sanitizeTheme(v, allowAll) {
        var raw = (v || '').toString().trim();
        var lower = raw.toLowerCase();
        if (allowAll && (lower === 'all' || lower === '*')) return 'all';
        return raw.replace(/[^a-zA-Z0-9_\-]/g, '') || '';
      }

      function escapeHtml(s) {
        return (s || '').toString().replace(/[&<>"']/g, function(c) {
          return ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
          })[c];
        });
      }

      function normalizeUrl(value) {
        var raw = (value || '').toString().trim();
        if (!raw) return '';
        var decoded = raw.replace(/&amp;/gi, '&');
        try {
          var parsed = new URL(decoded, window.location.origin);
          var protocol = (parsed.protocol || '').toLowerCase();
          if (protocol !== 'http:' && protocol !== 'https:') return '';
          return escapeHtml(decoded);
        } catch (error) {
          return '';
        }
      }

      function renderModuleDescription(value) {
        var raw = (value || '').toString();
        if (!raw.trim()) return '<span class="text-muted"><?= _('Henüz açıklama eklenmedi.'); ?></span>';

        var html = escapeHtml(raw);
        html = html.replace(/\[url=([^\]\r\n]+)\]([\s\S]*?)\[\/url\]/gi, function(match, urlPart, labelPart) {
          var href = normalizeUrl(urlPart);
          var label = labelPart && String(labelPart).trim() !== '' ? labelPart : urlPart;
          if (!href) return label;
          return '<a href="' + href + '" target="_blank" rel="noopener noreferrer nofollow">' + label + '</a>';
        });
        html = html.replace(/\[url\]([\s\S]*?)\[\/url\]/gi, function(match, urlPart) {
          var href = normalizeUrl(urlPart);
          if (!href) return urlPart;
          return '<a href="' + href + '" target="_blank" rel="noopener noreferrer nofollow">' + urlPart + '</a>';
        });
        html = html.replace(/\[img\]([\s\S]*?)\[\/img\]/gi, function(match, urlPart) {
          var src = normalizeUrl(urlPart);
          if (!src) return '';
          return '<img src="' + src + '" alt="module-image" class="bb-img" loading="lazy" referrerpolicy="no-referrer">';
        });
        html = html.replace(/\[b\]([\s\S]*?)\[\/b\]/gi, '<strong>$1</strong>');
        html = html.replace(/\[i\]([\s\S]*?)\[\/i\]/gi, '<em>$1</em>');
        html = html.replace(/\[u\]([\s\S]*?)\[\/u\]/gi, '<u>$1</u>');
        html = html.replace(/\[s\]([\s\S]*?)\[\/s\]/gi, '<s>$1</s>');
        html = html.replace(/\[br\s*\/?\]/gi, '<br>');
        html = html.replace(/\r\n|\r|\n/g, '<br>');
        return html;
      }

      function buildUrl(base, params) {
        if (!base) return '';
        try {
          var url = new URL(base, window.location.origin);
          $.each(params || {}, function(key, value) {
            if (value !== undefined && value !== null && value !== '') url.searchParams.set(key, value);
          });
          return url.toString();
        } catch (error) {
          var query = $.param(params || {});
          return base + (query ? (base.indexOf('?') === -1 ? '?' : '&') + query : '');
        }
      }

      function csrfTokenValue() {
        var input = document.querySelector('#znAddonModulesCsrfForm input[name="csrf-token"], #znAddonModulesCsrfForm input[name="csrf_token"]');
        return input ? (input.value || '') : '';
      }

      function readErrorMessage(response) {
        if (!response || typeof response.clone !== 'function') return Promise.resolve(null);
        var clone = response.clone();
        var type = (clone.headers.get('Content-Type') || '').toLowerCase();
        if (type.indexOf('application/json') !== -1) {
          return clone.json().then(function(data) {
            return data && data.message ? data.message : null;
          }).catch(function() {
            return null;
          });
        }
        return clone.text().then(function(text) {
          return text ? text.substring(0, 200) : null;
        }).catch(function() {
          return null;
        });
      }

      function postFormJson(url, dataObj) {
        var body = new URLSearchParams();
        $.each(dataObj || {}, function(key, value) {
          if (value !== undefined && value !== null) body.append(key, value);
        });

        return fetch(url, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
          },
          body: body.toString()
        }).then(function(response) {
          return response.clone().json().catch(function() {
            return {};
          }).then(function(payload) {
            if (!response.ok) {
              return readErrorMessage(response).then(function(message) {
                throw new Error((payload && payload.message) || message || 'Request failed');
              });
            }
            return payload || {};
          });
        });
      }

      function setStatus(message, tone) {
        var el = document.getElementById('znAddonModulesStatus');
        if (!el) return;
        el.textContent = message || '';
        el.classList.remove('text-success', 'text-danger', 'text-warning', 'text-gray-600', 'text-muted');
        if (!message) {
          el.classList.add('text-gray-600');
        } else if (tone === 'success') {
          el.classList.add('text-success');
        } else if (tone === 'error') {
          el.classList.add('text-danger');
        } else if (tone === 'warning') {
          el.classList.add('text-warning');
        } else {
          el.classList.add('text-gray-600');
        }
      }

      function currentUserValues() {
        var values = [];
        $.each(currentUser || {}, function(key, value) {
          if (value !== undefined && value !== null && String(value).trim() !== '') values.push(String(value).trim().toLowerCase());
        });
        return values;
      }

      function isModuleOwner(row) {
        if (!row) return false;
        if (row.ownedByMe === true || row.isOwner === true || row.isMine === true || row.canPublish === true || row.canManageCloud === true) return true;
        var users = currentUserValues();
        if (!users.length) return false;

        var idFields = ['ownerId', 'authorId', 'makerId', 'userId', 'accountId', 'creatorId', 'createdBy', 'publisherId', 'developerId'];
        for (var i = 0; i < idFields.length; i++) {
          var v = row[idFields[i]];
          if (v !== undefined && v !== null && users.indexOf(String(v).trim().toLowerCase()) !== -1) return true;
        }

        var emailFields = ['ownerEmail', 'authorEmail', 'makerEmail', 'developerEmail', 'createdByEmail', 'publisherEmail'];
        for (var j = 0; j < emailFields.length; j++) {
          var e = row[emailFields[j]];
          if (e !== undefined && e !== null && users.indexOf(String(e).trim().toLowerCase()) !== -1) return true;
        }

        return false;
      }

      function visibilityValue(value) {
        return String(value || 'hidden').toLowerCase() === 'published' ? 'published' : 'hidden';
      }

      function visibilityLabel(value) {
        return visibilityValue(value) === 'published' ? texts.published : texts.hidden;
      }

      function renderThemeBadges(targetThemes, row) {
        var themes = Array.isArray(targetThemes) ? targetThemes.filter(Boolean) : [];
        var badges = [];
        if (!themes.length) {
          badges.push('<span class="badge badge-light-secondary">' + escapeHtml(texts.compatAllThemes) + '</span>');
        } else {
          $.each(themes, function(_, themeName) {
            badges.push('<span class="badge badge-light-info">' + escapeHtml(String(themeName)) + '</span>');
          });
        }
        if (row && (row.supportsAdmin || (row.integration && row.integration.supportsAdmin))) {
          badges.push('<span class="badge badge-light-primary">' + escapeHtml(texts.compatAdmin) + '</span>');
        }
        return '<div class="zn-module-theme-badges">' + badges.join('') + '</div>';
      }

      function visibleModulesForTab(rows) {
        var source = Array.isArray(rows) ? rows : [];
        if (currentModuleTab === 'community') return source.filter(function(row) { return !row.readOnly; });
        return source.filter(function(row) {
          return !!(row && row.localInstalled);
        });
      }

      function updateTabButtons() {
        var my = currentModuleTab === 'my';
        $('#znAddonModuleTabMy').toggleClass('active btn-light-primary', my).toggleClass('btn-light', !my);
        $('#znAddonModuleTabCommunity').toggleClass('active btn-light-primary', !my).toggleClass('btn-light', my);
        $('#znAddonModulesUploadLabel').toggleClass('d-none', !my);
      }

      function updateModulesCounter() {
        var count = visibleModulesForTab(moduleCache).length;
        $('#znModulesCountBadge').text(count);
      }

      function moduleAuthorName(row) {
        return (row && (row.author || row.maker || row.developer || row.ownerName || row.createdBy || row.publisherName)) ? String(row.author || row.maker || row.developer || row.ownerName || row.createdBy || row.publisherName) : 'Bilinmiyor';
      }

      function moduleVersionText(row) {
        return (row && (row.localVersion || row.version || row.cloudVersion)) ? String(row.localVersion || row.version || row.cloudVersion) : '1.0.0';
      }

      function moduleDateText(row, index) {
        if (row && (row.createdAt || row.created_at || row.updatedAt || row.updated_at || row.date)) {
          return String(row.createdAt || row.created_at || row.updatedAt || row.updated_at || row.date).substring(0, 10);
        }
        return '';
      }

      function renderModuleAddonRow(row, index) {
        var rawId = row && row.id ? String(row.id) : ('module-' + index);
        var moduleId = escapeHtml(rawId);
        var title = escapeHtml((row && (row.name || row.title || row.id)) ? String(row.name || row.title || row.id) : 'Diğer');
        var desc = renderModuleDescription(row && row.description ? row.description : '');
        var templateCount = Number((row && (row.templateCount || (Array.isArray(row.templates) ? row.templates.length : 0))) || 0);
        var localInstalled = !!(row && row.localInstalled);
        var applied = !!(row && row.applied);
        var installed = applied;
        var cloudAvailable = !Boolean(row && row.cloudMissing);
        var visibility = visibilityValue(row && row.visibility);
        var isPublished = visibility === 'published';
        var updateAvailable = !!(row && row.updateAvailable);
        var owner = isModuleOwner(row);
        var author = moduleAuthorName(row);
        var version = moduleVersionText(row);
        var firstPath = Array.isArray(row && row.templates) && row.templates.length ? (row.templates[0].path || '') : '';
        var safeFirstPath = escapeHtml(firstPath);
        var search = title + ' ' + escapeHtml(author) + ' ' + escapeHtml(version) + ' diger diğer eklenti ' + (applied ? 'aktif yüklü kurulu' : (localInstalled ? 'kurulmadı aktifleştir kur' : 'kur'));
        var statusBadge = applied ?
          '<span class="badge badge-light-success ms-2"><?= _('Aktif'); ?></span>' :
          (localInstalled ? '<span class="badge badge-light-warning ms-2"><?= _('Kurulmadı'); ?></span>' : '');
        var options = '';

        if (row.readOnly) {
          options = '<span class="badge badge-light"><?= _('Çalışma alanından yönetilir'); ?></span>';
        } else if (!applied) {
          options = '<button type="button" class="btn btn-sm btn-primary zn-module-apply" data-module-id="' + moduleId + '">' + (localInstalled ? '<?= _('Aktifleştir'); ?>' : '<?= _('Kur'); ?>') + '</button>';
        } else {
          options = '' +
            '<div class="dropdown js-addon-options">' +
            '  <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><?= _('Seçenekler'); ?></button>' +
            '  <ul class="dropdown-menu dropdown-menu-end">' +
            '    <li><button type="button" class="dropdown-item text-warning zn-module-disable" data-module-id="' + moduleId + '"><?= _('Devre Dışı'); ?></button></li>' +
            (cloudAvailable && updateAvailable ? '    <li><button type="button" class="dropdown-item zn-module-update" data-module-id="' + moduleId + '"><?= _('Güncelle'); ?></button></li>' : '') +
            (firstPath ? '    <li><button type="button" class="dropdown-item zn-module-diff" data-module-id="' + moduleId + '" data-path="' + safeFirstPath + '"><?= _('Farkı Göster'); ?></button></li>' : '') +
            (owner && cloudAvailable && !isPublished ? '    <li><hr class="dropdown-divider"></li><li><button type="button" class="dropdown-item zn-module-public" data-module-id="' + moduleId + '"><?= _('Herkese Açık Yap'); ?></button></li>' : '') +
            (owner && cloudAvailable ? '    <li><button type="button" class="dropdown-item text-danger zn-module-remove" data-module-id="' + moduleId + '"><?= _('Kaldır / Sil'); ?></button></li>' : '') +
            '  </ul>' +
            '</div>';
        }

        return '' +
          '<tr data-module-row="1" data-addon-key="module-' + moduleId + '" data-installed="' + (installed ? '1' : '0') + '" data-category="other">' +
          '  <td data-search="' + search.replace(/"/g, '&quot;') + '">' +
          '    <div class="zn-addon-row is-module" data-addon-key="module-' + moduleId + '" data-addon-type="module" data-category="other" data-installed="' + (installed ? '1' : '0') + '" data-title="' + title.replace(/"/g, '&quot;') + '">' +
          '      <div class="zn-addon-main">' +
          '        <span class="zn-addon-icon-wrap"><i class="zn-addon-feather" data-feather="box"></i></span>' +
          '        <div class="zn-addon-text">' +
          '          <div class="zn-addon-title-line"><span class="zn-addon-title">' + title + '</span>' + statusBadge + '</div>' +
          '          <div class="zn-addon-desc">' + desc + '</div>' +
          '          <div class="zn-addon-meta">' +
          '            <span class="badge badge-light">' + escapeHtml(author) + '</span>' +
          '            <span class="badge badge-dark">v' + escapeHtml(version) + '</span>' +
          '            <span class="badge badge-light-secondary">' + templateCount + ' <?= _('şablon'); ?></span>' +
          '          </div>' +
          '        </div>' +
          '      </div>' +
          '      <div class="zn-addon-actions">' + options + '</div>' +
          '    </div>' +
          '  </td>' +
          '</tr>';
      }

      function syncModulesIntoAddonTables() {
        if (!($.fn && $.fn.DataTable)) return;
        var allExists = $.fn.DataTable.isDataTable('#znAddonsAllTable');
        var installedExists = $.fn.DataTable.isDataTable('#znAddonsInstalledTable');
        var allDt = allExists ? $('#znAddonsAllTable').DataTable() : null;
        var installedDt = installedExists ? $('#znAddonsInstalledTable').DataTable() : null;
        var rows = Array.isArray(moduleCache) ? moduleCache : [];

        function removeModuleRows(dt) {
          if (!dt) return;
          dt.rows(function(idx, data, node) {
            return node && node.getAttribute && node.getAttribute('data-module-row') === '1';
          }).remove();
        }

        removeModuleRows(allDt);
        removeModuleRows(installedDt);

        $.each(rows, function(index, row) {
          if (!row) return;
          var isApplied = !!row.applied;
          var html = renderModuleAddonRow(row, index);

          if (allDt && !isApplied) {
            allDt.row.add($(html)[0]);
          }

          if (installedDt && isApplied) {
            installedDt.row.add($(html)[0]);
          }
        });

        if (allDt) allDt.draw(false);
        if (installedDt) installedDt.draw(false);
        if (window.znAddonSyncCounters) window.znAddonSyncCounters();
        if (window.znAddonRefreshFeatherIcons) window.znAddonRefreshFeatherIcons();
        else if (window.feather && typeof window.feather.replace === 'function') window.feather.replace();
      }

      function renderModulesTable() {
        updateTabButtons();
        updateModulesCounter();
        if (modulesTable) {
          modulesTable.clear();
          modulesTable.rows.add(visibleModulesForTab(moduleCache));
          modulesTable.draw(false);
        }
        syncModulesIntoAddonTables();
        if (window.feather && typeof window.feather.replace === 'function') window.feather.replace();
      }

      function loadModules() {
        if (!config.listUrl || !currentDomain) return;
        var url = buildUrl(config.listUrl, {
          domain: currentDomain,
          _: Date.now()
        });
        return fetch(url, {
            credentials: 'same-origin'
          })
          .then(function(response) {
            return response.json().then(function(payload) {
              if (!response.ok || !payload || payload.status !== 'success') {
                throw new Error((payload && payload.message) ? payload.message : texts.loadError);
              }
              var incomingModules = [];
              var seenModules = {};

              function pushIncomingModules(list) {
                if (!list) return;

                if (!Array.isArray(list)) {
                  if (typeof list === 'object') {
                    if (list.id || list.module_id || list.slug || list.name || list.title) {
                      list = [list];
                    } else {
                      list = Object.keys(list).map(function(key) {
                        var item = list[key];
                        if (item && typeof item === 'object' && !item.id && !item.module_id && !item.slug) {
                          item.id = key;
                        }
                        return item;
                      });
                    }
                  } else {
                    return;
                  }
                }

                $.each(list, function(_, item) {
                  if (!item) return;
                  var id = item.id || item.module_id || item.slug || item.name || item.title || ('row-' + incomingModules.length);
                  id = String(id);
                  if (seenModules[id]) return;
                  seenModules[id] = true;
                  incomingModules.push(item);
                });
              }

              pushIncomingModules(payload.modules);
              pushIncomingModules(payload.items);
              pushIncomingModules(payload.data);
              pushIncomingModules(payload.localModules);
              pushIncomingModules(payload.cloudModules);
              pushIncomingModules(payload.communityModules);

              if (payload.modules && !Array.isArray(payload.modules)) {
                pushIncomingModules(payload.modules.local);
                pushIncomingModules(payload.modules.cloud);
                pushIncomingModules(payload.modules.community);
                pushIncomingModules(payload.modules.items);
              }

              moduleCache = incomingModules;
              renderModulesTable();
              var meta = payload && payload.meta ? payload.meta : {};
              if (meta && meta.cloudAvailable === false) {
                setStatus(meta.message ? String(meta.message) : '<?= _('Bulut erişimi yok, yerel modüller gösteriliyor.'); ?>', 'warning');
              } else {
                setStatus('', 'muted');
              }
            });
          })
          .catch(function(error) {
            moduleCache = [];
            renderModulesTable();
            var message = error && error.message ? error.message : texts.loadError;
            setStatus(message, 'error');
            if (window.toastr) toastr.error(message);
          });
      }

      function sweetConfirm(message, opts) {
        opts = opts || {};
        return new Promise(function(resolve) {
          if (window.Swal && typeof Swal.fire === 'function') {
            Swal.fire({
              title: opts.title || '<?= _('Onay gerekli'); ?>',
              text: message,
              icon: opts.icon || 'warning',
              showCancelButton: true,
              confirmButtonText: opts.okText || texts.yes,
              cancelButtonText: opts.cancelText || texts.cancel,
              reverseButtons: true,
              allowOutsideClick: false,
              allowEscapeKey: true
            }).then(function(r) {
              resolve(!!r.isConfirmed);
            });
            return;
          }
          resolve(window.confirm(message));
        });
      }

      function renderDiffHtml(model) {
        var diff = model && model.diff ? model.diff : null;
        var summary = diff && diff.summary ? diff.summary : {
          added: 0,
          removed: 0,
          changed: 0
        };
        var rows = diff && Array.isArray(diff.lines) ? diff.lines : [];
        var changedRows = rows.filter(function(row) {
          var type = row && row.type ? String(row.type).toLowerCase() : 'context';
          return type === 'add' || type === 'remove' || type === 'change';
        });
        var titlePath = model && model.path ? model.path : '';
        var html = '<div class="text-start mb-3"><div class="fw-semibold">' + escapeHtml(titlePath) + '</div>';
        html += '<div class="fs-8 text-muted">Eklenen: ' + Number(summary.added || 0) + ' | Silinen: ' + Number(summary.removed || 0) + ' | Değişen: ' + Number(summary.changed || 0) + '</div></div>';
        html += '<div class="zn-module-diff-wrap">';
        if (!changedRows.length) {
          html += '<div class="zn-module-diff-empty"><?= _('Bu şablonda satır farkı bulunamadı.'); ?></div>';
        } else {
          $.each(changedRows, function(_, row) {
            var type = row && row.type ? String(row.type).toLowerCase() : 'change';
            var rowClass = type === 'add' ? 'zn-module-diff-add' : (type === 'remove' ? 'zn-module-diff-remove' : 'zn-module-diff-change');
            var label = type === 'add' ? '<?= _('Eklendi'); ?>' : (type === 'remove' ? '<?= _('Silindi'); ?>' : '<?= _('Değiştirildi'); ?>');
            html += '<div class="zn-module-diff-item ' + rowClass + '">';
            html += '<div class="d-flex flex-wrap justify-content-between gap-2"><span class="badge badge-light-primary">' + escapeHtml(label) + '</span>';
            html += '<span class="fs-8 text-muted">' + escapeHtml(String(row.targetLine || row.baseLine || '-')) + '</span></div>';
            html += '<div class="fs-8 text-muted mt-1"><?= _('Backend kod bloğu gizlendi.'); ?></div>';
            html += '</div>';
          });
        }
        html += '</div>';
        return html;
      }

      function openModuleDiff(moduleId, path) {
        if (!config.diffUrl || !moduleId || !path) {
          if (window.toastr) toastr.error(texts.diffError);
          return Promise.resolve();
        }
        var url = buildUrl(config.diffUrl, {
          module_id: moduleId,
          domain: currentDomain,
          theme: currentTheme,
          path: path,
          max_lines: 2000,
          _: Date.now()
        });
        return fetch(url, {
            credentials: 'same-origin'
          })
          .then(function(response) {
            return response.json().then(function(payload) {
              if (!response.ok || !payload || payload.status !== 'success' || !payload.diff) {
                throw new Error((payload && payload.message) ? payload.message : texts.diffError);
              }
              var html = renderDiffHtml(payload.diff);
              var title = (payload.diff.moduleName ? payload.diff.moduleName + ' - ' : '') + texts.diff;
              if (window.Swal && typeof Swal.fire === 'function') {
                Swal.fire({
                  title: title,
                  html: html,
                  width: 900,
                  showConfirmButton: true,
                  confirmButtonText: texts.ok
                });
              }
            });
          });
      }

      var uploadView = (function() {
        var ids = {
          phase: 'znModuleUploadPhase',
          percent: 'znModuleUploadPercent',
          bar: 'znModuleUploadBar',
          transfer: 'znModuleUploadTransferredList',
          integrated: 'znModuleUploadIntegratedList'
        };

        function el(id) {
          return document.getElementById(id);
        }

        function setProgress(percent, phaseText) {
          var safe = Math.max(0, Math.min(100, Number(percent) || 0));
          var bar = el(ids.bar);
          if (bar) {
            bar.style.width = safe + '%';
            bar.setAttribute('aria-valuenow', String(safe));
            bar.textContent = safe + '%';
          }
          if (el(ids.percent)) el(ids.percent).textContent = safe + '%';
          if (el(ids.phase) && phaseText) el(ids.phase).textContent = phaseText;
        }

        function renderList(id, items, emptyText) {
          var target = el(id);
          if (!target) return;
          var rows = Array.isArray(items) ? items.filter(Boolean) : [];
          if (!rows.length) {
            target.innerHTML = '<div class="empty">' + escapeHtml(emptyText || texts.waitFiles) + '</div>';
            return;
          }
          target.innerHTML = rows.map(function(row) {
            return '<div class="item">' + escapeHtml(String(row)) + '</div>';
          }).join('');
        }

        function animateList(id, items, fromProgress, toProgress) {
          return new Promise(function(resolve) {
            var target = el(id);
            var rows = Array.isArray(items) ? items.filter(Boolean) : [];
            if (!target || !rows.length) {
              renderList(id, rows, texts.waitFiles);
              resolve();
              return;
            }
            target.innerHTML = '';
            var idx = 0;
            var step = rows.length > 0 ? (Math.max(0, toProgress - fromProgress) / rows.length) : 0;

            function tick() {
              var row = document.createElement('div');
              row.className = 'item';
              row.textContent = String(rows[idx]);
              target.appendChild(row);
              idx += 1;
              setProgress(fromProgress + (idx * step), idx >= rows.length ? texts.phaseIntegrate : null);
              if (idx < rows.length) setTimeout(tick, 35);
              else resolve();
            }
            tick();
          });
        }

        function open(filename) {
          if (!(window.Swal && typeof Swal.fire === 'function')) return false;
          var html = '' +
            '<div class="text-start mb-3"><div class="fw-semibold text-gray-900">' + escapeHtml(filename || '') + '</div><div class="text-muted fs-8" id="' + ids.phase + '">' + escapeHtml(texts.phaseTransfer) + '</div></div>' +
            '<div class="progress h-20px mb-2"><div id="' + ids.bar + '" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width:0%" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">0%</div></div>' +
            '<div class="text-muted fs-8 mb-3" id="' + ids.percent + '">0%</div>' +
            '<div class="row g-3"><div class="col-12 col-lg-6 text-start"><div class="fw-semibold fs-7 mb-2">' + escapeHtml(texts.transferred) + '</div><div id="' + ids.transfer + '" class="zn-module-upload-list"><div class="empty">' + escapeHtml(texts.waitFiles) + '</div></div></div>' +
            '<div class="col-12 col-lg-6 text-start"><div class="fw-semibold fs-7 mb-2">' + escapeHtml(texts.integrated) + '</div><div id="' + ids.integrated + '" class="zn-module-upload-list"><div class="empty">' + escapeHtml(texts.waitFiles) + '</div></div></div></div>';
          Swal.fire({
            title: texts.uploadTitle,
            html: html,
            width: 980,
            showConfirmButton: false,
            allowEscapeKey: false,
            allowOutsideClick: false
          });
          return true;
        }

        function finish(phaseText) {
          setProgress(100, phaseText || texts.phaseDone);
          if (window.Swal && typeof Swal.update === 'function') {
            Swal.update({
              showConfirmButton: true,
              confirmButtonText: texts.ok,
              allowOutsideClick: true,
              allowEscapeKey: true
            });
          }
        }
        return {
          open: open,
          setProgress: setProgress,
          renderList: renderList,
          animateList: animateList,
          finish: finish
        };
      })();

      function uploadArchiveWithProgress(url, formData, onProgress, onUploaded) {
        return new Promise(function(resolve, reject) {
          var xhr = new XMLHttpRequest();
          var waitTimer = null;
          var waitProgress = 82;

          function clearWaitTimer() {
            if (waitTimer) {
              clearInterval(waitTimer);
              waitTimer = null;
            }
          }
          xhr.open('POST', url, true);
          xhr.withCredentials = true;
          xhr.upload.onprogress = function(event) {
            if (!event.lengthComputable) return;
            onProgress(Math.round((event.loaded / event.total) * 80), texts.phaseTransfer);
          };
          xhr.upload.onload = function() {
            onProgress(82, texts.phaseIntegrate);
            onUploaded();
            waitTimer = setInterval(function() {
              waitProgress = Math.min(95, waitProgress + 1);
              onProgress(waitProgress, texts.phaseIntegrate);
              if (waitProgress >= 95) clearWaitTimer();
            }, 220);
          };
          xhr.onerror = function() {
            clearWaitTimer();
            reject(new Error(texts.uploadError));
          };
          xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4) return;
            clearWaitTimer();
            var payload = null;
            try {
              payload = JSON.parse(xhr.responseText || '{}');
            } catch (error) {}
            if (xhr.status >= 200 && xhr.status < 300 && payload && payload.status === 'success') {
              resolve(payload);
              return;
            }
            var error = new Error((payload && payload.message) ? payload.message : texts.uploadError);
            if (payload && Array.isArray(payload.errors)) error.details = payload.errors;
            reject(error);
          };
          xhr.send(formData);
        });
      }

      function initModulesTable() {
        if (!($.fn && $.fn.DataTable)) return;
        modulesTable = $('#znAddonModulesTable').DataTable({
          processing: false,
          serverSide: false,
          deferRender: true,
          ordering: true,
          order: [
            [0, 'asc']
          ],
          searching: true,
          paging: true,
          pageLength: 10,
          lengthChange: false,
          data: [],
          dom: 'rtip',
          columns: [{
              data: null,
              orderable: true,
              render: function(data, type, row) {
                var moduleId = escapeHtml(row.id || '');
                var name = escapeHtml(row.name || row.id || '');
                var description = renderModuleDescription(row.description || '');
                var templateCount = Number(row.templateCount || (Array.isArray(row.templates) ? row.templates.length : 0));
                var sourceBadge = row.cloudMissing ? '<span class="badge badge-light-warning ms-2"><?= _('Yerel'); ?></span>' : '<span class="badge badge-light-success ms-2"><?= _('Bulut'); ?></span>';
                return '' +
                  '<div class="zn-module-main">' +
                  '  <span class="zn-module-icon"><i data-feather="box"></i></span>' +
                  '  <div class="min-w-0">' +
                  '    <div class="fw-bold text-gray-900">' + name + sourceBadge + '</div>' +
                  '    <div class="zn-module-desc">' + description + '</div>' +
                  '    <div class="fs-8 text-muted mt-1">' + templateCount + ' <?= _('şablon değişikliği'); ?> · ' + moduleId + '</div>' +
                  '  </div>' +
                  '</div>';
              }
            },
            {
              data: null,
              className: 'text-nowrap',
              orderable: true,
              render: function(data, type, row) {
                var current = escapeHtml(row.localVersion || row.version || '-');
                var latest = escapeHtml(row.cloudVersion || row.version || '-');
                var state = (row.versionState || '').toString();
                if (state === 'update-available') return '<div class="fw-semibold text-warning">' + current + ' → ' + latest + '</div><div class="fs-8 text-muted"><?= _('GÜNCELLEME VAR'); ?></div>';
                if (state === 'up-to-date') return '<div class="fw-semibold">' + current + '</div><div class="fs-8 text-success"><?= _('GÜNCEL'); ?></div>';
                if (state === 'local-newer') return '<div class="fw-semibold">' + current + '</div><div class="fs-8 text-info"><?= _('YEREL DAHA YENİ'); ?></div>';
                return '<div class="fw-semibold">' + current + '</div><div class="fs-8 text-muted"><?= _('Bulut'); ?>: ' + latest + '</div>';
              }
            },
            {
              data: null,
              className: 'text-nowrap',
              orderable: true,
              render: function(data, type, row) {
                return escapeHtml(row.author || row.maker || row.developer || '-');
              }
            },
            {
              data: null,
              orderable: false,
              render: function(data, type, row) {
                return renderThemeBadges(row.targetThemes || [], row);
              }
            },
            {
              data: null,
              className: 'text-nowrap',
              orderable: false,
              render: function(data, type, row) {
                var moduleId = escapeHtml(row.id || '');
                var isApplied = !!row.applied;
                var cloudAvailable = !Boolean(row.cloudMissing);
                var visibility = visibilityValue(row.visibility);
                var statusBadge = isApplied ? '<span class="badge badge-light-success"><?= _('Uygulandı'); ?></span>' : '<span class="badge badge-light-warning"><?= _('Taslak'); ?></span>';
                var owner = isModuleOwner(row);
                var checked = visibility === 'published' ? ' checked' : '';
                var visibilityHtml = '';
                if (owner && cloudAvailable) {
                  visibilityHtml = '' +
                    '<div class="form-check form-switch module-visibility-wrap mb-0">' +
                    '  <input class="form-check-input zn-module-visibility-toggle" type="checkbox" role="switch" data-module-id="' + moduleId + '"' + checked + '>' +
                    '  <label class="form-check-label fs-8 text-muted ms-1">' + escapeHtml(visibilityLabel(visibility)) + '</label>' +
                    '</div>';
                } else {
                  visibilityHtml = '<div class="zn-module-owner-note">' + escapeHtml(owner ? visibilityLabel(visibility) : texts.ownerOnly) + '</div>';
                }
                return '<div class="d-flex flex-column gap-2">' + statusBadge + visibilityHtml + '</div>';
              }
            },
            {
              data: null,
              className: 'text-end',
              orderable: false,
              render: function(data, type, row) {
                var moduleId = escapeHtml(row.id || '');
                var cloudAvailable = !Boolean(row.cloudMissing);
                var localInstalled = !!row.localInstalled;
                var isApplied = !!row.applied;
                var firstPath = Array.isArray(row.templates) && row.templates.length ? (row.templates[0].path || '') : '';
                var safeFirstPath = escapeHtml(firstPath);
                var visibility = visibilityValue(row.visibility);
                var isPublished = visibility === 'published';
                var updateAvailable = !!row.updateAvailable;
                var owner = isModuleOwner(row);
                if (row.readOnly) return '<span class="badge badge-light"><?= _('Çalışma alanından yönetilir'); ?></span>';
                var buttons = [];
                buttons.push('<button type="button" class="btn btn-sm btn-light-primary zn-module-apply" data-module-id="' + moduleId + '">' + (localInstalled ? '<?= _('Uygula'); ?>' : '<?= _('Yükle'); ?>') + '</button>');
                if (localInstalled && isApplied) buttons.push('<button type="button" class="btn btn-sm btn-light-danger zn-module-disable" data-module-id="' + moduleId + '"><?= _('Devre Dışı'); ?></button>');
                buttons.push('<button type="button" class="btn btn-sm btn-light-warning zn-module-update" data-module-id="' + moduleId + '"' + ((cloudAvailable && updateAvailable) ? '' : ' disabled') + '>' + (updateAvailable ? '<?= _('GÜNCELLE'); ?>' : '<?= _('GÜNCEL'); ?>') + '</button>');
                buttons.push('<button type="button" class="btn btn-sm btn-light-secondary zn-module-download" data-module-id="' + moduleId + '"' + (cloudAvailable ? '' : ' disabled') + '><?= _('İndir'); ?></button>');
                buttons.push('<button type="button" class="btn btn-sm btn-light-info zn-module-diff" data-module-id="' + moduleId + '" data-path="' + safeFirstPath + '"' + (firstPath ? '' : ' disabled') + '><?= _('Farkı Göster'); ?></button>');
                if (owner) {
                  buttons.push('<button type="button" class="btn btn-sm btn-light-success zn-module-public" data-module-id="' + moduleId + '"' + ((cloudAvailable && !isPublished) ? '' : ' disabled') + '>' + (isPublished ? '<?= _('YAYINDA'); ?>' : '<?= _('HERKESE AÇIK'); ?>') + '</button>');
                  buttons.push('<button type="button" class="btn btn-sm btn-light-danger zn-module-remove" data-module-id="' + moduleId + '"' + (cloudAvailable ? '' : ' disabled') + '><?= _('Sil'); ?></button>');
                } else {
                  buttons.push('<button type="button" class="btn btn-sm btn-light" disabled title="' + escapeHtml(texts.ownerOnly) + '">' + escapeHtml(texts.ownerOnly) + '</button>');
                }
                return '<div class="zn-module-actions">' + buttons.join('') + '</div>';
              }
            }
          ],
          language: {
            emptyTable: texts.noData,
            zeroRecords: texts.noData,
            info: '<?= _('_TOTAL_ modül içinden _START_ - _END_ arası'); ?>',
            infoEmpty: texts.noData,
            paginate: {
              previous: '<?= _('Önceki'); ?>',
              next: '<?= _('Sonraki'); ?>'
            }
          },
          createdRow: function(row, data) {
            row.setAttribute('data-module-id', data.id || '');
          },
          drawCallback: function() {
            if (window.feather && typeof window.feather.replace === 'function') window.feather.replace();
          }
        });
      }

      $('#znAddonModuleTabMy').on('click', function() {
        currentModuleTab = 'my';
        renderModulesTable();
      });
      $('#znAddonModuleTabCommunity').on('click', function() {
        currentModuleTab = 'community';
        renderModulesTable();
      });
      $('#znAddonModulesSearch').on('keyup input', function() {
        if (modulesTable) modulesTable.search($(this).val() || '').draw();
      });
      $('#znAddonModulesThemeSelect').on('change', function() {
        currentTheme = sanitizeTheme(this.value || 'all', true) || 'all';
        setStatus('', 'muted');
        loadModules();
      });

      $('#znAddonZipUploadModal').on('shown.bs.modal', function() {
        if (window.feather && typeof window.feather.replace === 'function') window.feather.replace();
      });

      $('#znAddonModulesUpload, #znAddonZipUploadFile').on('change', function() {
        var input = this;
        var file = input.files && input.files[0];
        if (!file) return;
        if (!config.uploadUrl) {
          setStatus(texts.uploadError, 'error');
          input.value = '';
          return;
        }
        if (!/\.zip$/i.test(file.name || '')) {
          setStatus(texts.uploadZipOnly, 'warning');
          input.value = '';
          return;
        }

        var formData = new FormData();
        formData.append('archive', file);
        formData.append('domain', currentDomain);
        formData.append('visibility', 'hidden');
        var csrf = csrfTokenValue();
        if (csrf) formData.append('csrf_token', csrf);

        var label = (input.id === 'znAddonZipUploadFile') ? document.getElementById('znAddonZipUploadDropzone') : document.getElementById('znAddonModulesUploadLabel');
        if (label) label.classList.add('disabled');
        var zipModalEl = document.getElementById('znAddonZipUploadModal');
        if (input.id === 'znAddonZipUploadFile' && zipModalEl && window.bootstrap && bootstrap.Modal) {
          bootstrap.Modal.getOrCreateInstance(zipModalEl).hide();
        }
        input.disabled = true;
        setStatus('<?= _('Öğe yükleniyor...'); ?>', 'muted');
        var modalOpened = uploadView.open(file.name || 'module.zip');
        uploadView.setProgress(1, texts.phaseTransfer);

        uploadArchiveWithProgress(config.uploadUrl, formData, function(percent, phaseText) {
          if (modalOpened) uploadView.setProgress(percent, phaseText);
        }, function() {
          if (modalOpened) uploadView.setProgress(82, texts.phaseIntegrate);
        }).then(function(payload) {
          var transferred = (payload && payload.module && Array.isArray(payload.module.templates)) ? payload.module.templates.map(function(item) {
            return item.path || item.source || '';
          }).filter(Boolean) : [];
          var integrated = (payload && payload.apply && Array.isArray(payload.apply.imported)) ? payload.apply.imported.slice() : [];
          var skipped = (payload && payload.apply && Array.isArray(payload.apply.skipped)) ? payload.apply.skipped.map(function(item) {
            return '[ATLANDI] ' + item;
          }) : [];
          var errors = (payload && payload.apply && Array.isArray(payload.apply.errors)) ? payload.apply.errors.map(function(item) {
            return '[HATA] ' + item;
          }) : [];
          var integratedRows = integrated.concat(skipped).concat(errors);
          var p = Promise.resolve();
          if (modalOpened) {
            p = p.then(function() {
              return transferred.length ? uploadView.animateList('znModuleUploadTransferredList', transferred, 84, 93) : uploadView.renderList('znModuleUploadTransferredList', [], texts.waitFiles);
            });
            p = p.then(function() {
              return integratedRows.length ? uploadView.animateList('znModuleUploadIntegratedList', integratedRows, 93, 99) : uploadView.renderList('znModuleUploadIntegratedList', [], texts.waitFiles);
            });
            p = p.then(function() {
              uploadView.finish(texts.phaseDone);
            });
          }
          return p.then(function() {
            var message = payload && payload.message ? payload.message : texts.uploadSuccess;
            setStatus(message, 'success');
            if (window.toastr) toastr.success(message);
            loadModules();
          });
        }).catch(function(error) {
          var message = error && error.message ? error.message : texts.uploadError;
          if (modalOpened) {
            uploadView.setProgress(100, message);
            if (error && Array.isArray(error.details) && error.details.length) {
              uploadView.renderList('znModuleUploadIntegratedList', error.details.map(function(item) {
                return '[HATA] ' + String(item);
              }), texts.waitFiles);
            }
            uploadView.finish(message);
          }
          setStatus(message, 'error');
          if (window.toastr) toastr.error(message);
        }).finally(function() {
          input.disabled = false;
          input.value = '';
          if (label) label.classList.remove('disabled');
        });
      });

      $(document).on('click', '.zn-module-apply, .zn-module-disable, .zn-module-download, .zn-module-update, .zn-module-public, .zn-module-remove, .zn-module-diff', function() {
        var button = this;
        var moduleId = button.getAttribute('data-module-id') || '';
        if (!moduleId) return;

        if (button.classList.contains('zn-module-apply')) {
          if (!config.applyUrl) return;
          button.disabled = true;
          setStatus('<?= _('Öğe uygulanıyor...'); ?>', 'muted');
          postFormJson(config.applyUrl, {
              module_id: moduleId,
              domain: currentDomain,
              csrf_token: csrfTokenValue()
            })
            .then(function(payload) {
              var status = payload && payload.status ? String(payload.status).toLowerCase() : 'success';
              var message = payload && payload.message ? payload.message : texts.applySuccess;
              if (status === 'error') throw new Error(message || texts.applyError);
              setStatus(message, status === 'partial' ? 'warning' : 'success');
              if (window.toastr)(status === 'partial' ? toastr.warning(message) : toastr.success(message));
              loadModules();
            })
            .catch(function(error) {
              var message = error && error.message ? error.message : texts.applyError;
              setStatus(message, 'error');
              if (window.toastr) toastr.error(message);
            })
            .finally(function() {
              button.disabled = false;
            });
          return;
        }

        if (button.classList.contains('zn-module-disable')) {
          if (!config.applyUrl) return;
          sweetConfirm(texts.disableConfirm, {
            okText: '<?= _('Devre Dışı Bırak'); ?>',
            cancelText: '<?= _('İptal'); ?>'
          }).then(function(ok) {
            if (!ok) return;
            button.disabled = true;
            setStatus('<?= _('Öğe devre dışı bırakılıyor...'); ?>', 'muted');
            postFormJson(config.applyUrl, {
                module_id: moduleId,
                domain: currentDomain,
                operation: 'disable',
                csrf_token: csrfTokenValue()
              })
              .then(function(payload) {
                var status = payload && payload.status ? String(payload.status).toLowerCase() : 'success';
                var message = payload && payload.message ? payload.message : (status === 'error' ? texts.disableError : texts.disableSuccess);
                if (status === 'error') throw new Error(message || texts.disableError);
                setStatus(message, status === 'partial' ? 'warning' : 'success');
                if (window.toastr)(status === 'partial' ? toastr.warning(message) : toastr.success(message));
                loadModules();
              })
              .catch(function(error) {
                var message = error && error.message ? error.message : texts.disableError;
                setStatus(message, 'error');
                if (window.toastr) toastr.error(message);
              })
              .finally(function() {
                button.disabled = false;
              });
          });
          return;
        }

        if (button.classList.contains('zn-module-download')) {
          if (!config.downloadUrl) return;
          window.open(buildUrl(config.downloadUrl, {
            module_id: moduleId,
            domain: currentDomain,
            _: Date.now()
          }), '_blank');
          return;
        }

        if (button.classList.contains('zn-module-update')) {
          if (!config.updateUrl) return;
          button.disabled = true;
          setStatus('<?= _('Öğe güncelleniyor...'); ?>', 'muted');
          postFormJson(config.updateUrl, {
              module_id: moduleId,
              domain: currentDomain,
              csrf_token: csrfTokenValue()
            })
            .then(function(payload) {
              var status = payload && payload.status ? String(payload.status).toLowerCase() : 'success';
              var message = payload && payload.message ? payload.message : (status === 'up_to_date' ? texts.alreadyUpdated : texts.updateSuccess);
              if (status === 'error') throw new Error(message || texts.updateError);
              setStatus(message, (status === 'up_to_date' || status === 'partial') ? 'warning' : 'success');
              if (window.toastr)((status === 'up_to_date' || status === 'partial') ? toastr.warning(message) : toastr.success(message));
              loadModules();
            })
            .catch(function(error) {
              var message = error && error.message ? error.message : texts.updateError;
              setStatus(message, 'error');
              if (window.toastr) toastr.error(message);
            })
            .finally(function() {
              button.disabled = false;
            });
          return;
        }

        if (button.classList.contains('zn-module-public')) {
          if (!config.publishUrl) return;
          button.disabled = true;
          setStatus('<?= _('Öğe herkese açılıyor...'); ?>', 'muted');
          postFormJson(config.publishUrl, {
              module_id: moduleId,
              domain: currentDomain,
              action: 'publish',
              csrf_token: csrfTokenValue()
            })
            .then(function(payload) {
              var message = payload && payload.message ? payload.message : '<?= _('Öğe herkese açıldı.'); ?>';
              setStatus(message, 'success');
              if (window.toastr) toastr.success(message);
              loadModules();
            })
            .catch(function(error) {
              var message = error && error.message ? error.message : texts.publishError;
              setStatus(message, 'error');
              if (window.toastr) toastr.error(message);
            })
            .finally(function() {
              button.disabled = false;
            });
          return;
        }

        if (button.classList.contains('zn-module-remove')) {
          if (!config.publishUrl) return;
          sweetConfirm('<?= _('Öğe bulut ve yerel kayıtlardan silinecek. Devam edilsin mi?'); ?>', {
            okText: '<?= _('Sil'); ?>',
            cancelText: '<?= _('İptal'); ?>'
          }).then(function(ok) {
            if (!ok) return;
            button.disabled = true;
            setStatus('<?= _('Öğe siliniyor...'); ?>', 'muted');
            postFormJson(config.publishUrl, {
                module_id: moduleId,
                domain: currentDomain,
                action: 'delete',
                csrf_token: csrfTokenValue()
              })
              .then(function(payload) {
                var message = payload && payload.message ? payload.message : '<?= _('Öğe silindi.'); ?>';
                setStatus(message, 'success');
                if (window.toastr) toastr.success(message);
                loadModules();
              })
              .catch(function(error) {
                var message = error && error.message ? error.message : texts.publishError;
                setStatus(message, 'error');
                if (window.toastr) toastr.error(message);
              })
              .finally(function() {
                button.disabled = false;
              });
          });
          return;
        }

        if (button.classList.contains('zn-module-diff')) {
          var path = button.getAttribute('data-path') || '';
          if (!path) {
            if (window.toastr) toastr.warning(texts.diffError);
            return;
          }
          button.disabled = true;
          openModuleDiff(moduleId, path)
            .catch(function(error) {
              var message = error && error.message ? error.message : texts.diffError;
              if (window.toastr) toastr.error(message);
            })
            .finally(function() {
              button.disabled = false;
            });
        }
      });

      $(document).on('change', '.zn-module-visibility-toggle', function() {
        var toggle = this;
        var moduleId = toggle.getAttribute('data-module-id') || '';
        if (!moduleId || !config.publishUrl) return;
        var wrap = toggle.closest('.module-visibility-wrap');
        var label = wrap ? wrap.querySelector('.form-check-label') : null;
        var previousChecked = !toggle.checked;
        var nextVisibility = toggle.checked ? 'published' : 'hidden';
        if (label) label.textContent = visibilityLabel(nextVisibility);
        toggle.disabled = true;
        setStatus('<?= _('Görünürlük güncelleniyor...'); ?>', 'muted');
        postFormJson(config.publishUrl, {
            module_id: moduleId,
            domain: currentDomain,
            action: 'visibility',
            visibility: nextVisibility,
            csrf_token: csrfTokenValue()
          })
          .then(function(payload) {
            var message = payload && payload.message ? payload.message : texts.publishSuccess;
            setStatus(message, 'success');
            if (window.toastr) toastr.success(message);
            loadModules();
          })
          .catch(function(error) {
            toggle.checked = previousChecked;
            if (label) label.textContent = visibilityLabel(previousChecked ? 'published' : 'hidden');
            var message = error && error.message ? error.message : texts.publishError;
            setStatus(message, 'error');
            if (window.toastr) toastr.error(message);
          })
          .finally(function() {
            toggle.disabled = false;
          });
      });

      $(function() {
        initModulesTable();
        updateTabButtons();
        loadModules();
      });
    })(jQuery);
  </script>

<?php elseif (get("target") == 'giveaways') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Çekiliş Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Sürekli Çekiliş Sistemi"); ?>:
              </td>
              <td class=" align-middle">
                <label class="form-check form-switch form-check-custom form-check-solid">
                  <input class="form-check-input" type="checkbox" id="checkttl21" name="giveawayStatus" onclick="toggleGiveawayOptions()" value="1" <?php echo ($getSettings["giveawayStatus"] == 1) ? 'checked' : ''; ?> />

                </label>
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start" id="giveawayStatusRow" style="<?php echo ($getSettings["giveawayStatus"] === '1') ? null : "display: none;"; ?>">
              <td class="align-middle col-3">
                <?= _("Çekiliş Süresi"); ?>:
              </td>
              <td class=" align-middle">
                <select class="form-select" data-control="select2" name="giveawayTime" data-placeholder="<?php echo _('Seçiminizi yapın.'); ?>">
                  <option></option>
                  <option value="1" <?php echo ($getSettings["giveawayTime"] == 1) ? 'selected="selected"' : null; ?>><?= _("Haftalık"); ?></option>
                  <option value="2" <?php echo ($getSettings["giveawayTime"] == 2) ? 'selected="selected"' : null; ?>><?= _("Aylık"); ?></option>
                  <option value="3" <?php echo ($getSettings["giveawayTime"] == 3) ? 'selected="selected"' : null; ?>><?= _("3 Aylık"); ?></option>
                  <option value="4" <?php echo ($getSettings["giveawayTime"] == 4) ? 'selected="selected"' : null; ?>><?= _("Yıllık"); ?></option>
                </select>
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Discord Çekiliş Bilgilendirme Kanal ID"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="uptimeURL" class="form-control form-control-solid" name="giveawayInfoWebhook" value="<?php echo ($getSettings["giveawayInfoWebhook"]); ?>" />
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Çekiliş Katılımcı Discord Kanal ID"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="uptimeURL" class="form-control form-control-solid" name="giveawayInfoAccountWebhook" value="<?php echo $getSettings["giveawayInfoAccountWebhook"]; ?>" />
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateGiveawayAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    function toggleGiveawayOptions() {
      var checkbox = document.getElementById('checkttl21');
      var giveawayStatusRow = document.getElementById('giveawayStatusRow');
      if (!checkbox || !giveawayStatusRow) return;
      if (checkbox.checked) {
        giveawayStatusRow.style.display = 'table-row';
      } else {
        giveawayStatusRow.style.display = 'none';
      }
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', toggleGiveawayOptions, { once: true });
    } else {
      toggleGiveawayOptions();
    }
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "GiveawayAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'gold') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Gold Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="linkvertise">
              <td class="align-middle col-3">
                <?= _("Linkvertise ID"); ?>:
              </td>
              <td class="pe-0 text-end align-middle col-9">
                <input type="text" id="selectGoogleClientSecret" class="form-control form-control-solid" name="linkvertise" placeholder="<?= _("Linkvertise ID girin."); ?>" value="<?php echo ($getSettings['linkvertise'] != '0') ? $getSettings['linkvertise'] : ''; ?>">
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="goldServersTable">
              <td class="align-middle col-3">
                <?= _("Gold Sistemi"); ?> <?= _("Discord Sunucuları:"); ?>
              </td>
              <td class=" align-middle">
                <div class="table-responsive">
                  <table id="myCustomTable" class="table table-sm table-hover table-nowrap array-table">
                    <thead>
                      <tr>
                        <th><?= _("Discord ID"); ?></th>
                        <th><?= _("Discord URL"); ?></th>
                        <th class="text-center pt-0 pb-0 align-middle"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $data = json_decode($getSettings["golServers"], true);
                      ?>
                      <tr>
                        <td>
                          <input type="text" class="form-control" name="tableTitles[]" value="<?php echo $getGiveawayServers['discord_id']; ?>" placeholder="<?= _("Discord sunucusunun ID'sini giriniz."); ?>">
                        </td>
                        <td>
                          <input type="text" class="form-control" name="tableData[]" value="<?php echo $getGiveawayServers['discord_url']; ?>" placeholder="<?= _("Discord sunucusunun URL'sini giriniz."); ?>">
                        </td>
                        <td class="text-center align-middle">
                          <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem">
                            <?= _("Kaldır"); ?>
                          </button>
                          <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem">
                            <?= _("Ekle"); ?>
                          </button>
                        </td>
                      </tr>
                      <?php foreach ($data as $getGiveawayServers): ?>
                        <tr>
                          <td>
                            <input type="text" class="form-control" name="tableTitles[]" value="<?php echo $getGiveawayServers['discord_id']; ?>" placeholder="<?= _("Discord sunucusunun ID'sini giriniz."); ?>">
                          </td>
                          <td>
                            <input type="text" class="form-control" name="tableData[]" value="<?php echo $getGiveawayServers['discord_url']; ?>" placeholder="<?= _("Discord sunucusunun URL'sini giriniz."); ?>">
                          </td>
                          <td class="text-center align-middle">
                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem">
                              <?= _("Kaldır"); ?>
                            </button>
                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem">
                              <?= _("Ekle"); ?>
                            </button>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateGoldAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateGoldAddon"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    const myCustomTable = document.getElementById("myCustomTable");
    myCustomTable.addEventListener("click", function(event) {
      if (event.target && event.target.classList.contains("addTableItem")) {
        const tbody = myCustomTable.querySelector("tbody");
        const firstRow = tbody.querySelector("tr:nth-child(1)");
        const clonedRow = firstRow.cloneNode(true);
        tbody.appendChild(clonedRow);
        clonedRow.querySelectorAll("input").forEach(input => {
          input.value = "";
        });
      }
      if (event.target && event.target.classList.contains("deleteTableItem")) {
        const row = event.target.closest("tr");
        const tbody = myCustomTable.querySelector("tbody");
        const rowCount = tbody.querySelectorAll("tr").length;
        if (rowCount > 1) {
          row.remove();
        } else {
          row.querySelectorAll("input").forEach(input => {
            input.value = "";
          });
        }
      }
    });
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "GoldAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'domain') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Alan Adı Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="cfGlobalKey">
              <td class="align-middle col-3">
                Cloudflare Global Key:
              </td>
              <td class=" align-middle">
                <input type="text" id="cfGlobalKey" class="form-control form-control-solid" name="cfGlobalKey" placeholder="<?= _("Cloudflare'den aldığınız GLOBAL anahtarı giriniz."); ?>" value="<?php echo ($getSettings["domainCreator"] != '0') ? $getSettings["domainCreator"] : null; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateDomainAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "DomainAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'birfatura') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("BirFatura Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="birfaturaForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="token">
              <td class="align-middle col-3">
                Token:
              </td>
              <td class=" align-middle">
                <input type="text" id="token" class="form-control form-control-solid" name="token" placeholder="<?= _("BirFatura'dan aldığınız tokeni giriniz."); ?>" value="<?php echo htmlspecialchars($getSettings['birfatura']); ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateBirFaturaAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#birfaturaForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "BirFaturaAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'parasut') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Paraşüt Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="parasutForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr>
              <td class="col-3">Client ID:</td>
              <td>
                <input
                  type="text"
                  name="client_id"
                  class="form-control form-control-solid"
                  placeholder="<?= _("Paraşüt client ID giriniz."); ?>"
                  value="<?= htmlspecialchars($getSettings['client_id'] ?? '') ?>">
              </td>
            </tr>

            <tr>
              <td><?= _("Client Secret"); ?>:</td>
              <td>
                <input
                  type="password"
                  name="client_secret"
                  class="form-control form-control-solid"
                  placeholder="<?= _("Paraşüt client secret giriniz."); ?>"
                  value="<?= htmlspecialchars($getSettings['client_secret'] ?? '') ?>">
              </td>
            </tr>

            <tr>
              <td><?= _("Firma ID"); ?>:</td>
              <td>
                <input
                  type="text"
                  name="firma_id"
                  class="form-control form-control-solid"
                  placeholder="<?= _("Paraşüt firma ID giriniz."); ?>"
                  value="<?= htmlspecialchars($getSettings['firma_id'] ?? '') ?>">
              </td>
            </tr>

            <tr>
              <td><?= _("Kasa & Banka ID"); ?>:</td>
              <td>
                <input
                  type="number"
                  name="kasa_banka_id"
                  class="form-control form-control-solid"
                  placeholder="0"
                  value="<?= htmlspecialchars($getSettings['kasa_banka_id'] ?? 0) ?>">
              </td>
            </tr>
            <tr>
              <td><?= _("Ürün"); ?> ID:</td>
              <td>
                <input
                  type="number"
                  name="urun_id"
                  class="form-control form-control-solid"
                  placeholder="0"
                  value="<?= htmlspecialchars($getSettings['urun_id'] ?? 0) ?>">
              </td>
            </tr>

            <tr>
              <td><?= _("Doğrulama"); ?> <?= _("Türü"); ?>:</td>
              <td>
                <select
                  id="verification_type"
                  name="verification_type"
                  class="form-select form-select-solid">
                  <option
                    value="email-password"
                    <?= ($getSettings['verification_type'] ?? '') === 'email-password' ? 'selected' : '' ?>><?= _("Email ve Şifre"); ?></option>
                  <option
                    value="oauth"
                    <?= ($getSettings['verification_type'] ?? '') === 'oauth' ? 'selected' : '' ?>>OAuth</option>
                </select>
              </td>
            </tr>

            <tr id="row-email">
              <td><?= _("E-posta"); ?>:</td>
              <td>
                <input
                  type="email"
                  name="email"
                  class="form-control form-control-solid"
                  placeholder="<?= _("Mail adresini giriniz."); ?>"
                  value="<?= htmlspecialchars($getSettings['email'] ?? '') ?>">
              </td>
            </tr>

            <tr id="row-password">
              <td><?= _("Şifre"); ?>:</td>
              <td>
                <input
                  type="password"
                  name="password"
                  class="form-control form-control-solid"
                  placeholder="<?= _("Şifreyi giriniz."); ?>"
                  value="<?= htmlspecialchars($getSettings['password'] ?? '') ?>">
              </td>
            </tr>

            <tr>
              <td><?= _("Geliştirme Modu"); ?>:</td>
              <td>
                <div class="form-check form-check-inline">
                  <input
                    class="form-check-input"
                    type="radio"
                    name="dev_mode"
                    id="dev_on"
                    value="1"
                    <?= !empty($getSettings['dev_mode']) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="dev_on"><?= _("Etkin"); ?></label>
                </div>
                <div class="form-check form-check-inline">
                  <input
                    class="form-check-input"
                    type="radio"
                    name="dev_mode"
                    id="dev_off"
                    value="0"
                    <?= empty($getSettings['dev_mode']) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="dev_off"><?= _("Devre Dışı"); ?></label>
                </div>
              </td>
            </tr>

          </tbody>
        </table>
        <?php echo $csrf->input('updateParasutAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      const sel = document.getElementById('verification_type');
      const rowEmail = document.getElementById('row-email');
      const rowPass = document.getElementById('row-password');

      function toggleFields() {
        if (sel.value === 'email-password') {
          rowEmail.style.display = '';
          rowPass.style.display = '';
        } else {
          rowEmail.style.display = 'none';
          rowPass.style.display = 'none';
        }
      }

      toggleFields();

      sel.addEventListener('change', toggleFields);
    });
  </script>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#parasutForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "ParasutAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'google-analytics') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Google Analytics Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="analyticsoptions">
              <td class="align-middle col-3">
                <?= _("Google Analytics Public Key"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClients" class="form-control form-control-solid" name="analitycsPublicKey" placeholder="<?= _("Google Analytics Public Key giriniz."); ?>" <?php echo ($getSettings["analitycsPublicKey"] == '0' || $getSettings["analitycsPublicKey"] == '0') ? 'checked' : null; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateGoogleAnalyticsAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "GoogleAnalyticsAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'cloudflare-turnstile') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Cloudflare Turnstile Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="turnstilesitekey">
              <td class="align-middle col-3">
                <?= _("Turnstile Site Key"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClient" class="form-control form-control-solid" name="recaptchaPublicKey" value="<?php echo htmlspecialchars($getSettings['turnstilesitekey']); ?>" />
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="turnstilesecretkey">
              <td class="align-middle col-3">
                <?= _("Turnstile Secret Key"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusPrivate" class="form-control form-control-solid" name="recaptchaPrivateKey" value="<?php echo htmlspecialchars($getSettings['turnstilesecretkey']); ?>" />
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateCloudflareTurnstilesAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "CloudflareTurnstilesAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'afkbot') : ?>
  <?php
  $afkBotSettingsUrl = getControllers("AFKBot", "AFKBotSettingsController");
  $afkBotSettingsSaveUrl = getControllers("AFKBot", "AFKBotSettingsSaveController");
  $afkBotServiceTestUrl = getControllers("AFKBot", "AFKBotServiceTestController");
  ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center d-flex justify-content-between">
      <div>
        <h3 class="card-title mb-0"><?= _("Minecraft AFK Bot Ayarları"); ?></h3>
      </div>
    </div>
    <div class="card-body">
      
<div data-service-panel="afk" data-afk-installer hidden>
        <div data-panel-body></div>
        <div data-panel-status role="status" hidden></div>
      </div>
      <form id="afkBotSettingsForm" method="post">
        <div class="row align-items-center gy-2 pb-3">
          <div class="col-md-3 fw-semibold" id="afkModeLabel">Çalışma modu</div>
          <div class="col-md-9 d-flex align-items-center flex-wrap gap-4" role="radiogroup" aria-labelledby="afkModeLabel">
            <label class="d-inline-flex align-items-center gap-2 m-0"><input type="radio" class="form-check-input m-0" name="mode" value="browser" checked disabled>Hazır proxy</label>
            <label class="d-inline-flex align-items-center gap-2 m-0"><input type="radio" class="form-check-input m-0" name="mode" value="api" disabled>Özel sunucu</label>
          </div>
        </div>
        <div class="alert alert-warning py-2" data-afk-stop-note hidden>Kaydederseniz özel sunucudaki botlar durdurulup kaldırılır.</div>
        <div class="border-top py-3" data-afkbot-api-row hidden>
          <input type="hidden" name="service_scheme" value="https" disabled>
          <div class="row g-3">
            <label class="col-sm-8">Sunucu adresi<input name="service_host" class="form-control form-control-solid mt-1" placeholder="afk.ornek.com" autocomplete="off" required disabled></label>
            <label class="col-sm-4">Port<input type="number" name="service_port" class="form-control form-control-solid mt-1" min="1" max="65535" placeholder="443" disabled></label>
            <label class="col-12">API anahtarı<input type="password" name="api_token" autocomplete="new-password" class="form-control form-control-solid mt-1" disabled></label>
          </div>
        </div>
        <div class="row align-items-center gy-2 border-top py-3">
          <label class="col-md-3 fw-semibold" for="afkSlots">Varsayılan slot</label>
          <div class="col-md-9"><input class="form-control form-control-solid" id="afkSlots" name="default_slots" type="number" min="1" max="100" value="10" required disabled></div>
        </div>
        <?php echo $csrf->input('afkBotSettings'); ?>
        <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
          <div class="me-auto" data-afkbot-status role="status" hidden></div>
          <button type="button" class="btn btn-light-info btn-rounded" data-afkbot-test hidden disabled>Bağlantıyı kontrol et</button>
          <button type="submit" class="btn btn-rounded btn-dark" disabled><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    (function() {
      var settingsUrl = <?= json_encode($afkBotSettingsUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var saveUrl = <?= json_encode($afkBotSettingsSaveUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var testUrl = <?= json_encode($afkBotServiceTestUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
      var form = document.getElementById('afkBotSettingsForm');
      if (!form || form.dataset.p2AfkBound) return;
      form.dataset.p2AfkBound='1';

      function field(name) { return form.elements.namedItem(name); }
      function parseResponse(response) { return typeof response === 'string' ? JSON.parse(response) : response; }
      function setStatus(message, tone) {
        var node=form.querySelector('[data-afkbot-status]');
        node.className='fs-7 text-'+(tone||'muted');
        node.textContent=message||'';
        node.hidden=!message;
      }
      var stopNote=form.querySelector('[data-afk-stop-note]');
      var testButton=form.querySelector('[data-afkbot-test]');
      var submitButtonEl=form.querySelector('button[type="submit"]');
      var savedMode='',checking=false,revision=0;
      var downloads=document.querySelector('[data-afk-installer]');
      function syncMode() {
        var isApi=field('mode').value==='api';
        form.querySelectorAll('[data-afkbot-api-row]').forEach(function(row){
          row.hidden=!isApi;
          row.querySelectorAll('input,button').forEach(function(el){el.disabled=!isApi||!savedMode;});
        });
        stopNote.hidden=savedMode!=='api'||isApi;
        testButton.hidden=!isApi;
        testButton.disabled=!isApi||!savedMode||checking;
        if(downloads){
          downloads.hidden=!isApi;
          if(isApi&&!downloads.dataset.fetched)downloads.dispatchEvent(new CustomEvent('zonely:afk-installer',{bubbles:true}));
        }
      }
      form.addEventListener('input',function(){revision++;setStatus('');syncMode();});
      form.addEventListener('change',function(event){
        if(event.target.name==='mode'){setStatus('');syncMode();}
      });
      function fillSettings(data) {
        savedMode=data.mode==='api'?'api':'browser';
        field('mode').value=savedMode;
        field('service_host').value=data.service_host||'';
        field('service_port').value=data.service_port||'';
        field('default_slots').value=data.default_slots||10;
        field('api_token').value='';
        
        form.querySelectorAll('[name="mode"],[name="default_slots"]').forEach(function(el){el.disabled=false;});
        submitButtonEl.disabled=false;
        syncMode();
        setStatus('');
      }
      function payloadMessage(xhr, fallback) {
        try {
          var payload = parseResponse(xhr.responseText);
          if (payload && payload.message) return payload.message;
        } catch (ignored) {}
        return fallback;
      }

      $.get(settingsUrl, function(response) {
        var payload = parseResponse(response);
        if (payload && payload.status === 'success') fillSettings(payload.data || {});
        else setStatus(payload && payload.message ? payload.message : '<?= _("Ayarlar yüklenemedi."); ?>', 'danger');
      }).fail(function() { setStatus('<?= _("Ayarlar yüklenemedi."); ?>', 'danger'); });

      $(testButton).on('click', function() {
        if(checking||submitButtonEl.disabled||field('mode').value!=='api')return;
        var inputs=form.querySelectorAll('[data-afkbot-api-row] input');
        for(var i=0;i<inputs.length;i++)if(!inputs[i].reportValidity())return;
        var version=revision;
        checking=true;
        submitButtonEl.disabled=true;
        setStatus('');
        syncMode();
        $.ajax({url:testUrl,method:'POST',data:new FormData(form),dataType:'json',processData:false,contentType:false})
          .done(function(payload){
            if(version===revision)setStatus(payload.message,payload.status==='success'?'success':'danger');
          })
          .fail(function(xhr){
            if(version===revision)setStatus(payloadMessage(xhr,'Bağlantı kurulamadı.'),'danger');
          })
          .always(function(){checking=false;submitButtonEl.disabled=false;syncMode();});
      });

      syncMode();

      $(form).on('submit', function(event) {
        event.preventDefault();
        if(checking)return;
        var submitButton = $(this).find('button[type="submit"]');
        var oldText = submitButton.html();
        submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
        if (window.NProgress) NProgress.start();
        $.ajax({
          url: saveUrl,
          method: 'POST',
          data: new FormData(this),
          processData: false,
          contentType: false,
          success: function(response) {
            var payload = parseResponse(response);
            if (payload && payload.status === 'success') {
              setStatus('', 'muted');
              if (window.toastr) toastr.success(payload.message || '<?= _("Ayarlar kaydedildi."); ?>');
              $.get(settingsUrl, function(nextResponse) {
                var nextPayload = parseResponse(nextResponse);
                if (nextPayload && nextPayload.status === 'success') fillSettings(nextPayload.data || {});
              });
            } else {
              var msg = payload && payload.message ? payload.message : '<?= _("Ayarlar kaydedilemedi."); ?>';
              setStatus(msg, 'danger');
              if (window.toastr) toastr.error(msg);
            }
          },
          error: function(xhr) {
            var msg = payloadMessage(xhr, '<?= _("Ayarlar kaydedilemedi."); ?>');
            setStatus(msg, 'danger');
            if (window.toastr) toastr.error(msg);
          },
          complete: function() {
            submitButton.prop('disabled', false).html(oldText);
            if (window.NProgress) NProgress.done();
          }
        });
      });
    })();
  </script>
<?php elseif (get("target") == 'tebex-store') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center d-flex justify-content-between">
      <h3 class="card-title mb-0"><?= _("Tebex Store Ayarları"); ?></h3>

      
    </div>

    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="turnstilesitekey">
              <td class="align-middle col-3">
                <?= _("Public Token"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClient" class="form-control form-control-solid" name="tebexPublic" value="<?php echo htmlspecialchars($getSettings['tebexPublic']); ?>" />
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="turnstilesecretkey">
              <td class="align-middle col-3">
                <?= _("TEBEX Secret Key"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusPrivate" class="form-control form-control-solid" name="tebexSecret" value="<?php echo htmlspecialchars($getSettings['tebexSecret']); ?>" />
              </td>
            </tr>
          </tbody>
        </table>

        <?php echo $csrf->input('updateTebexStoreAddon'); ?>

        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "TebexStoreAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'shopier') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center d-flex justify-content-between">
      <h3 class="card-title mb-0"><?= _("Shopier Ayarları"); ?></h3>

      
    </div>

    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="turnstilesitekey">
              <td class="align-middle col-3">
                <?= _("Dükkan Linki"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClient" class="form-control form-control-solid" name="shopierShopUrl" value="<?php echo htmlspecialchars($getSettings['shopierShopUrl']); ?>" />
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start" id="turnstilesitekey">
              <td class="align-middle col-3">
                <?= _("Kişisel Erişim Anahtarı"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClient" class="form-control form-control-solid" name="shopierApiToken" value="<?php echo htmlspecialchars($getSettings['shopierApiToken']); ?>" />
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start" id="turnstilesitekey">
              <td class="align-middle col-3">
                <?= _("OSB KULLANICI ADI"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusClient" class="form-control form-control-solid" name="shopierUserName" value="<?php echo htmlspecialchars($getSettings['shopierUserName']); ?>" />
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="turnstilesecretkey">
              <td class="align-middle col-3">
                <?= _("OSB ŞİFRESİ"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="turnstileStatusPrivate" class="form-control form-control-solid" name="shopierPassword" value="<?php echo htmlspecialchars($getSettings['shopierPassword']); ?>" />
              </td>
            </tr>
          </tbody>
        </table>

        <?php echo $csrf->input('updateShopierAddon'); ?>

        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "ShopierAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'discord-webhook') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Discord Webhook Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Discord Bilgilendirme Kanalı Webhook URL"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="webhookURL" class="form-control form-control-solid" name="webhookURL" placeholder="<?= _("Ana bilgilendirme mesajlarının gideceği kanal webhook URL adresini girin."); ?>" value="<?php echo ($getSettings["webhookURL"] != '0') ? $getSettings["webhookURL"] : null; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateDiscordWebhookAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "DiscordWebhookAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'discord-widget') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Discord Widget Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Discord Sunucu ID"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="discordIDwidget" class="form-control form-control-solid" name="discordIDwidget" placeholder="<?= _("Discord sunucunuzun ID'sini girin."); ?>" value="<?php echo ($getSettings["discordIDwidget"] != '0') ? $getSettings["discordIDwidget"] : null; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateDiscordWidgetAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "DiscordWidgetAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'roblox-login') : ?>
  <?php
  $rawHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
  if (strpos($rawHost, ',') !== false) $rawHost = trim(explode(',', $rawHost)[0]);
  $callbackParts = parse_url('http://' . trim($rawHost));
  $callbackHost = strtolower($callbackParts['host'] ?? 'localhost');
  $callbackIp = trim($callbackHost, '[]');
  if (!filter_var($callbackIp, FILTER_VALIDATE_IP) && !filter_var($callbackHost, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
    $callbackHost = 'localhost';
  }
  $callbackPort = (int)($callbackParts['port'] ?? 0);
  $callbackAuthority = $callbackHost . ($callbackPort > 0 && $callbackPort <= 65535 ? ':' . $callbackPort : '');
  $callbackScheme = ((!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443) ? 'https' : 'http';
  $callbackUrl = $callbackScheme . '://' . $callbackAuthority . '/Files/Api/roblox-login.php?action=callback';
  ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Roblox Hesap Eşleme Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Roblox Client ID"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="discordIDwidget" class="form-control form-control-solid" name="client_id" placeholder="<?= _("Robloxdan aldığınız id'yi girin."); ?>" value="<?php echo $getSettings["ROBLOX_CLIENT_ID"]; ?>">
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Roblox Secret Key"); ?>:
              </td>
              <td class=" align-middle">
                <input type="text" id="discordIDwidget" class="form-control form-control-solid" name="secret_key" placeholder="<?= _("Robloxdan aldığınız gizli şifreyi girin."); ?>" value="<?php echo $getSettings["ROBLOX_CLIENT_SECRET"]; ?>">
              </td>
            </tr>
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle col-3">
                <?= _("Yönlendirme URL"); ?>:
              </td>
              <td class=" align-middle">
                <div class="badge badge-light-info badge-lg">
                  <?php echo htmlspecialchars($callbackUrl, ENT_QUOTES, 'UTF-8'); ?>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateDiscordWidgetAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "RobloxAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'account-linking') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Social"); ?> <?= _("Giriş"); ?> <?= _("Ayarlar"); ?></h3>
    </div>

    <div class="card-body">
      <style>
        .verify-row-left {
          display: flex;
          align-items: center;
          gap: 12px
        }

        .verify-icon {
          width: 34px;
          height: 34px;
          border-radius: 10px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          background: rgba(0, 0, 0, .04);
          overflow: hidden;
        }

        .verify-icon svg {
          width: 22px;
          height: 22px;
          display: block
        }

        .verify-icon img {
          width: 22px;
          height: 22px;
          display: block
        }
      </style>

      <form id="addonsEditForm" action="" method="post">
        <table class="table table-row-bordered align-middle mb-0">
          <thead class="d-none">
            <tr>
              <th>&nbsp;</th>
              <th>&nbsp;</th>
            </tr>
          </thead>

          <tbody class="fw-bold text-gray-600">

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/google.svg"
                      data-color="#4285F4"
                      aria-label="Google"></span>
                  </span>
                  <span>Google</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="google-verify" data-key="google-verify" value="1"
                    <?php echo (!empty($addons["google-verify"]) && $addons["google-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/discord.svg"
                      data-color="#5865F2"
                      aria-label="Discord"></span>
                  </span>
                  <span>Discord</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="discord-verify" data-key="discord-verify" value="1"
                    <?php echo (!empty($addons["discord-verify"]) && $addons["discord-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/steam.svg"
                      data-color="#171A21"
                      aria-label="Steam"></span>
                  </span>
                  <span>Steam</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="steam-verify" data-key="steam-verify" value="1"
                    <?php echo (!empty($addons["steam-verify"]) && $addons["steam-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/fivem.svg"
                      data-color="#F40552"
                      aria-label="CFX"></span>
                  </span>
                  <span>CFX</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="cfx-verify" data-key="cfx-verify" value="1"
                    <?php echo (!empty($addons["cfx-verify"]) && $addons["cfx-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/microsoft.svg"
                      data-color="#00A4EF"
                      aria-label="Microsoft"></span>
                  </span>
                  <span>Microsoft</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="microsoft-verify" data-key="microsoft-verify" value="1"
                    <?php echo (!empty($addons["microsoft-verify"]) && $addons["microsoft-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>

            <tr class="text-start">
              <td class="col-8">
                <div class="verify-row-left">
                  <span class="verify-icon">
                    <span class="svg-icon"
                      src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/xbox.svg"
                      data-color="#107C10"
                      aria-label="Xbox"></span>
                  </span>
                  <span>Xbox</span>
                </div>
              </td>
              <td class="col-4 text-end">
                <label class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                  <input class="form-check-input" type="checkbox"
                    id="xbox-verify" data-key="xbox-verify" value="1"
                    <?php echo (!empty($addons["xbox-verify"]) && $addons["xbox-verify"] == 1) ? 'checked' : ''; ?> />
                </label>
              </td>
            </tr>
          </tbody>
        </table>

        <?php echo $csrf->input('updateDiscordLoginAddon'); ?>
      </form>
    </div>
  </div>

  <script>
    (function($) {
      function buildPayload() {
        var payload = {};

        var gameVal = $('#addonsEditForm input[type="radio"][name="game"]:checked').val() || null;
        payload.game = gameVal;

        $('#addonsEditForm input[type="checkbox"]').each(function() {
          var id = $(this).attr('id') || $(this).attr('name') || 'cb_' + Math.random().toString(36).slice(2, 9);
          payload[id] = $(this).prop('checked') ? 1 : 0;
        });

        return payload;
      }

      function sendPayload(payload) {
        $.ajax({
          url: '<?= getControllers("Addons", "AddonsUpdateController"); ?>',
          type: 'POST',
          contentType: 'application/json; charset=UTF-8',
          data: JSON.stringify(payload),
          processData: false,
          success: function(response) {
            if (response && response.error) {
              toastr.error('<?= _("Bir hata oluştu:"); ?> ' + (response.message || ''));
            }
          },
          error: function(xhr, status, error) {
            toastr.error('<?= _("Bir hata oluştu:"); ?> ' + (error || status));
          }
        });
      }

      $(document).on('click', '.open-linked-modal', function(e) {
        e.preventDefault();

        var targetModalSelector = $(this).data('target-modal');
        var currentModalSelector = $(this).data('current-modal');
        var targetModalEl = document.querySelector(targetModalSelector);
        var currentModalEl = document.querySelector(currentModalSelector);

        if (!targetModalEl || !window.bootstrap || !bootstrap.Modal) {
          return;
        }

        var openTargetModal = function() {
          bootstrap.Modal.getOrCreateInstance(targetModalEl).show();
        };

        if (!currentModalEl) {
          openTargetModal();
          return;
        }

        currentModalEl.addEventListener('hidden.bs.modal', function onHidden() {
          currentModalEl.removeEventListener('hidden.bs.modal', onHidden);
          openTargetModal();
        });

        bootstrap.Modal.getOrCreateInstance(currentModalEl).hide();
      });

      $(document).on('change', '#addonsEditForm input[type="radio"][name="game"], #addonsEditForm input[type="checkbox"]', function() {
        sendPayload(buildPayload());
      });

      $(function() {
        if ($.fn && $.fn.DataTable && !$.fn.DataTable.isDataTable('#addonsDataTable')) {
          $('#addonsDataTable').DataTable({
            pageLength: 25,
            order: [],
            columnDefs: [{
              orderable: false,
              targets: [1, 2, 3, 4]
            }]
          });
        }

        var hasChecked = $('#addonsEditForm input[type="radio"][name="game"]:checked').length > 0;
        if (!hasChecked) {
          $('#addonsEditForm input[type="radio"][name="game"][value="minecraft"]').prop('checked', true).trigger('change');
        }
      });
    })(jQuery);
  </script>
<?php elseif (get("target") == 'google-verify') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Google Hesap Eşleme Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="selectGoogleKeyClientID">
              <td class="align-middle col-3">
                <?= _("CLIENT_ID"); ?>:
              </td>
              <td class="pe-0 text-end align-middle col-9">
                <input type="text" id="selectGoogleClientID" class="form-control form-control-solid" name="LOGIN_GOOGLE_CLIENT_ID" placeholder="<?= _("Google'den aldığınız veriyi girin."); ?>" value="<?php echo ($getSettings['LOGIN_GOOGLE_CLIENT_ID'] != '0') ? $getSettings['LOGIN_GOOGLE_CLIENT_ID'] : ''; ?>">
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="selectGoogleKeyClientSecret">
              <td class="align-middle col-3">
                <?= _("CLIENT_SECRET"); ?>:
              </td>
              <td class="pe-0 text-end align-middle col-9">
                <input type="text" id="selectGoogleClientSecret" class="form-control form-control-solid" name="LOGIN_GOOGLE_CLIENT_SECRET" placeholder="<?= _("Google'den aldığınız veriyi girin."); ?>" value="<?php echo ($getSettings['LOGIN_GOOGLE_CLIENT_SECRET'] != '0') ? $getSettings['LOGIN_GOOGLE_CLIENT_SECRET'] : ''; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateGoogleLoginAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "GoogleLoginAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'discord-role') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Discord Rol Ayarları"); ?></h3>
      <a href="/admin/discord-bot" class="btn btn-primary"><?= _("Discord botunu yönet"); ?></a>
    </div>
  </div>
<?php elseif (get("target") == 'license') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Lisans Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">

            <tr class="align-items-center justify-content-between text-start" id="selectLicenseBroadcasts">
              <td class="align-middle col-3">
                <?= _("Lisans Duyuruları"); ?>:
              </td>
              <td class=" align-middle">
                <div class="table-responsive">
                  <table id="myCustomTable5" class="table table-sm table-hover table-nowrap array-table">
                    <thead>
                      <tr>
                        <th><?= _("Mesaj"); ?></th>
                        <th class="text-center pt-0 pb-0 align-middle"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <input type="text" class="form-control" name="licenseBroadcasts[]" placeholder="<?= _("Lisans duyurusunu giriniz."); ?>">
                        </td>
                        <td class="text-center align-middle">
                          <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem">
                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                              <?= _("Kaldır"); ?>
                            </span>
                          </button>
                          <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem">
                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                              <?= _("Ekle"); ?>
                            </span>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateLicenseAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    const myCustomTable2 = document.getElementById("myCustomTable5");
    myCustomTable2.addEventListener("click", function(event) {
      if (event.target && event.target.classList.contains("addTableItem")) {
        const tbody = myCustomTable2.querySelector("tbody");
        const firstRow = tbody.querySelector("tr:nth-child(1)");
        const clonedRow = firstRow.cloneNode(true);
        tbody.appendChild(clonedRow);
        clonedRow.querySelectorAll("input").forEach(input => {
          input.value = "";
        });
      }
      if (event.target && event.target.classList.contains("deleteTableItem")) {
        const row = event.target.closest("tr");
        const tbody = myCustomTable2.querySelector("tbody");
        const rowCount = tbody.querySelectorAll("tr").length;
        if (rowCount > 1) {
          row.remove();
        } else {
          row.querySelectorAll("input").forEach(input => {
            input.value = "";
          });
        }
      }
    });
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "LicenseAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'hosting') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Hosting Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start" id="selectHostingStatusLogo">
              <td class="align-middle col-3">
                <?= _("Pterodactyl Panel Logosu"); ?>:
              </td>
              <td class=" align-middle">
                <div class="image-input image-input-outline" data-zonely-image-input="true" style="background-image: url(/Files/Assets/img/logo/<?php echo $getSettings["pterodactyl"]; ?>.<?php echo $getSettings["pterodactylType"]; ?>);">
                  <div class="image-input-wrapper w-125px h-125px" style="background-image: url(<?php echo (file_exists(__ROOT__ . "/Files/Assets/img/extras/pterodactyl.png")) ? "/Files/Assets/img/extras/pterodactyl.png" : null; ?>);"></div>
                  <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="<?php echo _('Değiştir'); ?>">
                    <i class="fa fa-edit"></i>
                    <input type="file" name="pterodactyl" accept="image/*" />
                    <input type="hidden" name="avatar_remove" />
                  </label>
                  <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="<?php echo _('İptal'); ?>">
                    <i class="fa fa-trash"></i>
                  </span>
                  <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="<?php echo _('Kaldır'); ?>">
                    <i class="fa fa-remove"></i>
                  </span>
                </div>
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="selectHostingStatusKey">
              <td class="align-middle col-3">
                <?= _("Pterodactyl Panel Anahtarı"); ?>:
              </td>
              <td class="pe-0 text-end align-middle col-9">
                <input type="text" id="selectPterodactylKey" class="form-control form-control-solid" name="PTERODACTYL_KEY" placeholder="<?= _("Pterodactyl Panel'den aldığınız veriyi girin."); ?>" value="<?php echo ($getSettings['PTERODACTYL_KEY'] != '0') ? $getSettings['PTERODACTYL_KEY'] : ''; ?>">
              </td>
            </tr>

            <tr class="align-items-center justify-content-between text-start" id="selectHostingStatusURL">
              <td class="align-middle col-3">
                <?= _("Pterodactyl Panel URL"); ?>:
              </td>
              <td class="pe-0 text-end align-middle col-9">
                <input type="text" id="selectPterodactylURL" class="form-control form-control-solid" name="PTERODACTYL_URL" placeholder="<?= _("Pterodactyl Panel'den aldığınız veriyi girin."); ?>" value="<?php echo ($getSettings['PTERODACTYL_URL'] != '0') ? $getSettings['PTERODACTYL_URL'] : ''; ?>">
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateHostingAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "HostingAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'videos') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Video Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">
            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle">
                <?= _("Ekip Videoları"); ?>:
              </td>
              <td class="pe-0 text-end align-middle">
                <div class="table-responsive">
                  <table id="myCustomTableYoutube" class="table table-sm table-hover table-nowrap array-table">
                    <thead>
                      <tr>
                        <th><?= _("Youtube URL"); ?></th>
                        <th><?= _("Video Resmi URL"); ?></th>
                        <th class="text-center pt-0 pb-0 align-middle"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $queryPages = $db->query("SELECT * FROM pages");
                      $getPages = $queryPages->fetch();
                      $jsonData = $getPages["videos"];
                      $data = json_decode($jsonData, true);
                      $videoUrls = $data['video_url'];
                      $videoImageUrls = $data['video_image'];
                      ?>
                      <?php if (!isset($getPages["videos"])): ?>
                        <tr>
                          <td>
                            <input type="text" class="form-control" name="tableDataYoutube[]" placeholder="<?= _("Youtube video URL'sini giriniz."); ?>">
                          </td>
                          <td>
                            <input type="text" class="form-control" name="videoImageUrls[]" placeholder="<?= _("Video resmi URL'sini giriniz."); ?>">
                          </td>
                          <td class="text-center align-middle">
                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItemYoutube">
                              <?= _("Sil"); ?>
                            </button>
                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItemYoutube">
                              <?= _("Ekle"); ?>
                            </button>
                          </td>
                        </tr>
                      <?php else: ?>
                        <?php
                        for ($i = 0; $i < count($videoUrls); $i++) {
                          echo '<tr>';
                          echo '<td><input type="text" class="form-control" name="tableDataYoutube[]" placeholder="' . _("Youtube video URLsini giriniz.") . '" value="' . htmlspecialchars($videoUrls[$i]) . '"></td>';
                          echo '<td><input type="text" class="form-control" name="videoImageUrls[]" placeholder="' . _("Video resmi URLsini giriniz.") . '" value="' . htmlspecialchars($videoImageUrls[$i]) . '"></td>';
                          echo '<td class="text-center align-middle">
                        <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItemYoutube">
                            ' . _("Kaldır") . '
                        </button>
                        <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItemYoutube">
                            ' . _("Ekle") . '
                        </button>
                      </td>';
                          echo '</tr>';
                        }
                        ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateVideosAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    function initMyCustomTableEvents() {

      const myCustomTableYoutube = document.getElementById("myCustomTableYoutube");
      if (myCustomTableYoutube) {
        myCustomTableYoutube.addEventListener("click", function(event) {
          if (event.target && event.target.classList.contains("addTableItemYoutube")) {
            const tbody = myCustomTableYoutube.querySelector("tbody");
            const firstRow = tbody.querySelector("tr:nth-child(1)");
            const clonedRow = firstRow.cloneNode(true);
            tbody.appendChild(clonedRow);
            clonedRow.querySelectorAll("input").forEach(input => {
              input.value = "";
            });
          }
          if (event.target && event.target.classList.contains("deleteTableItemYoutube")) {
            const row = event.target.closest("tr");
            const tbody = myCustomTableYoutube.querySelector("tbody");
            const rowCount = tbody.querySelectorAll("tr").length;
            if (rowCount > 1) {
              row.remove();
            } else {
              row.querySelectorAll("input").forEach(input => {
                input.value = "";
              });
            }
          }
        });
      }
    }
    initMyCustomTableEvents();
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "VideosAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php elseif (get("target") == 'files') : ?>
  <div class="card shadow-sm">
    <div class="card-header align-items-center">
      <h3 class="card-title"><?= _("Dosya Ayarları"); ?></h3>
    </div>
    <div class="card-body">
      <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
        <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
          <thead class="d-none">
            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
              <th class="min-w-100px">&nbsp;</th>
              <th class="d-flex justefy-content-end">&nbsp;</th>
            </tr>
          </thead>
          <tbody class="fw-bold text-gray-600">

            <tr class="align-items-center justify-content-between text-start">
              <td class="align-middle"><?= _("Forklar"); ?>:</td>
              <td class="pe-0 text-end align-middle">
                <div class="table-responsive">
                  <table id="myCustomTableFork" class="table table-sm table-hover table-nowrap array-table">
                    <thead>
                      <tr>
                        <th><?= _("Fork Adı"); ?></th>
                        <th><?= _("Fork Bilgisi"); ?></th>
                        <th><?= _("Fork Resmi"); ?></th>
                        <th><?= _("Fork Bağlantısı"); ?></th>
                        <th class="text-center pt-0 pb-0 align-middle"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $query = $db->query("SELECT * FROM forks");
                      $forks = $query->fetchAll();

                      if (count($forks) > 0) {
                        foreach ($forks as $fork) {
                          echo '<tr>';
                          echo '<td><input type="text" class="form-control" name="forkName[]" value="' . htmlspecialchars($fork['forkName']) . '" placeholder="' . _("Fork adını giriniz.") . '"></td>';
                          echo '<td><input type="text" class="form-control" name="forkDescription[]" value="' . htmlspecialchars($fork['forkDescription']) . '" placeholder="' . _("Fork bilgisini giriniz.") . '"></td>';
                          echo '<td><input type="text" class="form-control" name="forkImageURL[]" value="' . htmlspecialchars($fork['forkImage']) . '" placeholder="' . _("Fork resim URL giriniz.") . '"></td>';
                          echo '<td><input type="text" class="form-control" name="forkDownloadURL[]" value="' . htmlspecialchars($fork['forkURL']) . '" placeholder="' . _("Fork indirme URL giriniz.") . '"></td>';
                          echo '<td class="text-center align-middle">';
                          echo '<button type="button" class="btn  btn-light-danger deleteTableItemFork">
											' .  _("Sil") . '</button>';
                          echo '<button type="button" class="btn btn-sm  btn-light-primary addTableItemFork">
											' . _("Ekle") . '
										</button>';
                          echo '</td>';
                          echo '</tr>';
                        }
                      } else {
                        echo '<tr>';
                        echo '<td><input type="text" class="form-control" name="forkName[]" placeholder="' . _("Fork adını giriniz.") . '"></td>';
                        echo '<td><input type="text" class="form-control" name="forkDescription[]" placeholder="' . _("Fork bilgisini giriniz.") . '"></td>';
                        echo '<td><input type="text" class="form-control" name="forkImageURL[]" placeholder="' . _("Fork resim URL giriniz.") . '"></td>';
                        echo '<td><input type="text" class="form-control" name="forkDownloadURL[]" placeholder="' . _("Fork indirme URL giriniz.") . '"></td>';
                        echo '<td class="text-center align-middle">';
                        echo '<button type="button" class="btn btn-sm  btn-light-danger deleteTableItemFork">
											' . _("Sil") . '
										</button>';
                        echo '<button type="button" class="btn btn-sm  btn-light-primary addTableItemFork">
											' . _("Ekle") . '
										</button>';
                        echo '</td>';
                        echo '</tr>';
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <?php echo $csrf->input('updateFilesAddon'); ?>
        <div class="d-flex justify-content-end gap-4">
          <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings"><?= _("Kaydet"); ?></button>
        </div>
      </form>
    </div>
  </div>
  <script>
    function initMyCustomTableEvents() {
      const myCustomTableFork = document.getElementById("myCustomTableFork");
      if (myCustomTableFork) {
        myCustomTableFork.addEventListener("click", function(event) {
          if (event.target && event.target.classList.contains("addTableItemFork")) {
            const tbody = myCustomTableFork.querySelector("tbody");
            const firstRow = tbody.querySelector("tr:nth-child(1)");
            const clonedRow = firstRow.cloneNode(true);
            tbody.appendChild(clonedRow);
            clonedRow.querySelectorAll("input").forEach(input => {
              input.value = "";
            });
          }
          if (event.target && event.target.classList.contains("deleteTableItemFork")) {
            const row = event.target.closest("tr");
            const tbody = myCustomTableFork.querySelector("tbody");
            const rowCount = tbody.querySelectorAll("tr").length;
            if (rowCount > 1) {
              row.remove();
            } else {
              row.querySelectorAll("input").forEach(input => {
                input.value = "";
              });
            }
          }
        });
      }
    }
    initMyCustomTableEvents();
    $(document).ready(function() {
      var isProcessing = false;

      $('#settingsForm').submit(function(e) {
        e.preventDefault();
        if (isProcessing) {
          toastr.warning('<?= _("Lütfen tekrar kullanmak için biraz bekleyin."); ?>');
          return;
        }
        isProcessing = true;
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> <?= _("Yükleniyor.."); ?>.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
          url: '<?php echo getControllers("Addons", "FilesAddonsUpdateController"); ?>',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            var data = JSON.parse(response);
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);

            if (data.status == 'success') {
              toastr.success(data.message);
              loadPage("/admin/addons");
            } else {
              toastr.error(data.message);
            }
          },
          error: function() {
            setTimeout(function() {
              submitButton.html(originalButtonText);
              isProcessing = false;
              NProgress.done();
            }, 500);
            toastr.error('<?= _("Bir hata oluştu, lütfen tekrar deneyin."); ?>');
          }
        });
      });
    });
  </script>
<?php else : ?>
  <?php load('/404'); ?>
<?php endif; 
ZONELY_LEGACY_ADDONS_PAGE,
    ],
];
