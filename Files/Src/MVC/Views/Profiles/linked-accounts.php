<?php
require_once __DIR__.'/../../I18n/Runtime.php';

require_once __ROOT__.'/Files/Src/MVC/Services/LinkedAccountService.php';
use Zonely\MVC\Services\LinkedAccountService;
if(empty($GLOBALS['getAccount']['id'])){http_response_code(401);echo ('<div class="alert alert-info">'.htmlspecialchars(\mvc_i18n_label('ui_decfc021b065b048'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</div>');return;}
if(!LinkedAccountService::available()){http_response_code(404);echo ('<div class="alert alert-info">'.htmlspecialchars(\mvc_i18n_label('ui_72d525d52c0c7d2f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</div>');return;}
$e=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
try{$linkedAccounts=LinkedAccountService::rows();}catch(Throwable $error){error_log('[Linked accounts] '.$error->getMessage());echo ('<div class="alert alert-danger">'.htmlspecialchars(\mvc_i18n_label('ui_578bd540a323a3f3'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</div>');return;}
?>
<div class="container-xxl zn-linked-accounts" data-linked-accounts>
 <div class="card"><div class="card-header"><h3 class="card-title"><?= htmlspecialchars(\mvc_i18n_label('ui_8bee924cf55b96cd'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3></div><div class="card-body">
 <?php \p2_load_ZonelyPrivacy();
 $allowedLinks=\ZonelyPrivacy::activeServices($GLOBALS['db']??$db??null,true);
 foreach($linkedAccounts as $provider):
 if(empty($provider['linked'])&&empty($allowedLinks[$provider['id']]))continue; ?>
  <div class="zn-linked-account" data-linked-provider="<?= $e($provider['id']) ?>">
   <div class="d-flex align-items-center gap-3"><span class="zn-linked-icon"><i data-feather="<?= $e($provider['icon']) ?>"></i></span><div><strong><?= $e($provider['name']) ?></strong><?php if($provider['linked']&&$provider['label']!==''): ?><span class="zn-linked-name"><?= $e($provider['label']) ?></span><?php endif; ?></div></div>
   <?php if($provider['linked']): ?><span class="zn-linked-state"><i data-feather="check-circle"></i> <?= htmlspecialchars(\mvc_i18n_label('ui_1cdd3f7abeb32117'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
   <?php else: ?><button type="button" class="btn btn-light" data-linked-connect data-linked-url="/Files/Api/social-start.php?<?= $e(http_build_query(['provider'=>$provider['id'],'flow'=>'link','link_token'=>LinkedAccountService::token()])) ?>" onclick="var popup=window.open(this.dataset.linkedUrl,'socialPopup','width=600,height=900');if(popup){popup.focus();}else if(window.toastr){toastr.error('Hesap bağlantısı için açılır pencereye izin verin.');}return false;"><?= htmlspecialchars(\mvc_i18n_label('ui_6c05be8559077bf3'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><?php endif; ?>
  </div>
 <?php endforeach; ?>
 </div></div>
</div>
<style data-zonely-spa-style="linked-accounts">
.zn-linked-accounts{padding-block:24px}.zn-linked-account{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;border-bottom:1px solid var(--zn-account-border,var(--bs-border-color))}.zn-linked-account:first-child{padding-top:0}.zn-linked-account:last-child{padding-bottom:0;border-bottom:0}.zn-linked-account strong{color:var(--zn-account-text,var(--bs-body-color))}.zn-linked-icon{display:grid;place-items:center;width:44px;height:44px;border-radius:10px;background:var(--zn-account-surface-soft,var(--bs-tertiary-bg));color:var(--zn-account-text,var(--bs-body-color))}.zn-linked-name{display:block;margin-top:5px;color:var(--zn-account-muted,var(--bs-secondary-color));overflow-wrap:anywhere}.zn-linked-state{display:inline-flex;align-items:center;gap:8px;color:var(--zn-account-text,var(--bs-body-color));white-space:nowrap}@media(max-width:575px){.zn-linked-account{gap:12px;flex-wrap:wrap}.zn-linked-account .btn{padding:10px 14px}}
</style>
