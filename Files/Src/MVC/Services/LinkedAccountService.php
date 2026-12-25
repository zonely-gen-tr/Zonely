<?php
declare(strict_types=1);
namespace Zonely\MVC\Services;
require_once __DIR__.'/../I18n/Runtime.php';

final class LinkedAccountService
{
    public static function addons():array{$a=$GLOBALS['getSettings']['addons']??$GLOBALS['addons']??[];return is_string($a)?(json_decode($a,true)?:[]):(is_array($a)?$a:[]);}
    private static function on($v):bool{return in_array($v,[true,1,'1','true','on'],true);}
    public static function providers():array{
        $a=self::addons();foreach(['account_linking','account-linking','linked_accounts']as $master)if(array_key_exists($master,$a)&&!self::on($a[$master]))return [];
        $out=[];foreach(['google'=>['Google',['google-verify','google_verify','google'],'globe',['google_id']], 'discord'=>['Discord',['discord-verify','discord_verify','discord'],'message-circle',['discord_id']], 'steam'=>['Steam',['steam-verify','steam_verify','steam'],'monitor',['steam_id']], 'cfx'=>['Cfx.re',['cfx-verify','cfx_verify','fivem-verify','fivem_verify','cfx'],'server',['cfxre_id','cfx_id']], 'microsoft'=>['Microsoft',['microsoft-verify','microsoft_verify','microsoft'],'grid',['microsoft_id','ms_id','xbox_id']], 'xbox'=>['Xbox',['xbox-verify','xbox_verify','xbox'],'box',['xbox_id','microsoft_id','ms_id']]]as $id=>$p){$enabled=$id==='discord'&&self::on($a['discordesle']??0);if(!$enabled)foreach($p[1]as $key)if(array_key_exists($key,$a)){$enabled=self::on($a[$key]);break;}if($enabled)$out[$id]=['id'=>$id,'name'=>$p[0],'icon'=>$p[2],'columns'=>$p[3]];}
        return $out;
    }
    public static function bridgeAddons():array
    {
        $addons=self::addons();if(self::on($addons['discordesle']??0)&&isset(self::providers()['discord']))$addons['discord-verify']=1;return $addons;
    }
    public static function discordMenu():void
    {
        if(empty($GLOBALS['getAccount']['id'])||!self::on(self::addons()['discordesle']??0)||!isset(self::providers()['discord'])||!empty($GLOBALS['getAccount']['discord_id']))return;
        $url='/Files/Api/social-start.php?'.http_build_query(['provider'=>'discord','flow'=>'link','link_token'=>self::token()]);
        $url=htmlspecialchars($url,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        ?>
        <div class="menu-item py-1"><button type="button" class="menu-link py-2 px-3 fs-6 border-0 bg-transparent w-100 text-start" data-discord-link data-linked-url="<?= $url ?>" onclick="var popup=window.open(this.dataset.linkedUrl,'socialPopup','width=600,height=900');if(popup){popup.focus();}else if(window.toastr){toastr.error('Hesap bağlantısı için açılır pencereye izin verin.');}return false;"><span class="menu-title"><?= htmlspecialchars(\mvc_i18n_label('ui_5cbeab25f3143953'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></button></div>
        <?php
    }
    public static function available():bool{return !empty($GLOBALS['getAccount']['id'])&&self::providers()!==[];}
    public static function token():string{if(empty($_SESSION['linked_accounts_csrf']))$_SESSION['linked_accounts_csrf']=bin2hex(random_bytes(32));return $_SESSION['linked_accounts_csrf'];}
    public static function secret():string{foreach(['SAAS_BRIDGE_SECRET','SOCIAL_BRIDGE_SECRET','BRIDGE_SECRET','GOOGLE_MAIL_BRIDGE_KEY','GOOGLE_MAIL_BUNDLE_KEY']as $key){$v=trim((string)($GLOBALS['getSettings'][$key]??getenv($key)?:''));if($v!=='')return $v;}return '';}
    public static function rows():array{
        $id=(int)($GLOBALS['getAccount']['id']??0);if(!$id)return [];$account=$GLOBALS['getAccount'];
        if(!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])){foreach($GLOBALS['demoData']['userslist']??[]as $user)if((int)$user['id']===$id)$account=$user+$account;}
        elseif(isset($GLOBALS['db'])){$s=$GLOBALS['db']->prepare('SELECT * FROM userslist WHERE id=? LIMIT 1');$s->execute([$id]);$account=$s->fetch(\PDO::FETCH_ASSOC)?:$account;}
        $rows=[];foreach(self::providers()as $provider){$linked=false;foreach($provider['columns']as $key)if(trim((string)($account[$key]??''))!==''&&trim((string)($account[$key]??''))!=='0')$linked=true;$keys=$provider['id']==='cfx'?['cfxre_username','cfx_username']:[$provider['id'].'_username',$provider['id'].'_user'];$label='';foreach($keys as $key)if(!empty($account[$key])){$label=mb_substr(strip_tags((string)$account[$key]),0,100);break;}unset($provider['columns']);$rows[]=$provider+['linked'=>$linked,'label'=>$label];}return $rows;
    }
    public static function guardStart(string $provider,string $token):int
    {
        $id=(int)($GLOBALS['getAccount']['id']??0);
        if(!$id)throw new \RuntimeException(\mvc_i18n_label('ui_decfc021b065b048'));
        if(!isset(self::providers()[$provider]))throw new \RuntimeException(\mvc_i18n_label('ui_a54e17e430edb31b'));
        if(!isset($_SESSION['linked_accounts_csrf'])||!hash_equals($_SESSION['linked_accounts_csrf'],$token))throw new \RuntimeException(\mvc_i18n_label('ui_2115bca25a60a714'));
        $_SESSION['linked_account_pending'][$provider]=['user'=>$id,'created'=>time(),'verifier'=>bin2hex(random_bytes(32))];
        $_SESSION['user_id']=$id;return $id;
    }
    public static function challenge(string $provider):string
    {
        $pending=$_SESSION['linked_account_pending'][$provider]??[];
        if(!preg_match('/^[a-f0-9]{64}$/D',(string)($pending['verifier']??'')))throw new \RuntimeException(\mvc_i18n_label('ui_13003a9f7ac8864c'));
        return hash('sha256',$pending['verifier']);
    }
    private static function linkHost():string
    {
        return strtolower((string)preg_replace('/:\d+$/','',(string)($_SERVER['HTTP_HOST']??'')));
    }
    public static function claim(string $provider,string $exchange):array
    {
        $id=(int)($GLOBALS['getAccount']['id']??0);$pending=$_SESSION['linked_account_pending'][$provider]??[];
        if(!$id||!isset(self::providers()[$provider])||($pending['user']??0)!==$id||($pending['created']??0)<time()-900||!preg_match('/^[a-f0-9]{64}$/D',$exchange))throw new \RuntimeException(\mvc_i18n_label('ui_13003a9f7ac8864c'));
        self::challenge($provider);
        $body='';$ch=curl_init('https://zonely.gen.tr/Files/Api/social-bridge.php?action=link_claim');
        curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>http_build_query(['exchange_id'=>$exchange,'verifier'=>$pending['verifier'],'provider'=>$provider,'tenant_domain'=>self::linkHost(),'user_id'=>$id]),CURLOPT_HTTPHEADER=>['Content-Type: application/x-www-form-urlencoded','Accept: application/json'],CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_WRITEFUNCTION=>static function($ch,$chunk)use(&$body){if(strlen($body)+strlen($chunk)>65536)return 0;$body.=$chunk;return strlen($chunk);}]);
        if(PHP_OS_FAMILY==='Windows'&&defined('CURLSSLOPT_NATIVE_CA'))curl_setopt($ch,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
        $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);$result=$ok!==false?json_decode($body,true):null;
        if($status!==200||!is_array($result)||($result['ok']??0)!==1||!is_string($result['encoded']??null))throw new \RuntimeException(\mvc_i18n_label('ui_e9801d9baa6a44fb'));
        $encoded=$result['encoded'];$raw=strtr($encoded,'-_','+/');$raw.=str_repeat('=',(4-strlen($raw)%4)%4);$decoded=base64_decode($raw,true);$payload=$decoded===false?null:json_decode($decoded,true);
        if(!is_array($payload)||($payload['flow']??'')!=='link'||($payload['provider']??'')!==$provider||(int)($payload['link_user_id']??0)!==$id||strtolower((string)($payload['tenant_domain']??''))!==self::linkHost()||!hash_equals(self::challenge($provider),(string)($payload['nonce']??''))||(int)($payload['exp']??0)<time()||(int)$payload['exp']>time()+900)throw new \RuntimeException(\mvc_i18n_label('ui_e9801d9baa6a44fb'));
        $_SESSION['linked_account_receipts'][hash('sha256',$encoded)]=['user'=>$id,'provider'=>$provider,'exp'=>(int)$payload['exp']];
        return ['encoded'=>$encoded,'signature'=>(string)($result['signature']??'')];
    }
    public static function guardCallback(array $payload,string $encoded,string $signature):int
    {
        $id=(int)($GLOBALS['getAccount']['id']??0);$provider=(string)($payload['provider']??'');$pending=$_SESSION['linked_account_pending'][$provider]??[];$secret=self::secret();
        if(!$id||!isset(self::providers()[$provider])||($pending['user']??0)!==$id||($pending['created']??0)<time()-900||(int)($payload['link_user_id']??0)!==$id||($payload['flow']??'')!=='link')throw new \RuntimeException(\mvc_i18n_label('ui_13003a9f7ac8864c'));
        if((int)($payload['exp']??0)<time()||(int)($payload['exp']??0)>time()+900)throw new \RuntimeException(\mvc_i18n_label('ui_1e17b7731bb09a5e'));
        if(self::linkHost()===''||strtolower((string)($payload['tenant_domain']??''))!==self::linkHost())throw new \RuntimeException(\mvc_i18n_label('ui_b0d20b2a49cc6dfa'));
        if(!empty($pending['verifier'])&&!hash_equals(self::challenge($provider),(string)($payload['nonce']??'')))throw new \RuntimeException(\mvc_i18n_label('ui_e9801d9baa6a44fb'));
        $digest=hash('sha256',$encoded);$receipt=$_SESSION['linked_account_receipts'][$digest]??[];
        $claimed=($receipt['user']??0)===$id&&($receipt['provider']??'')===$provider&&($receipt['exp']??0)>=time();
        $signed=$secret!==''&&hash_equals(hash_hmac('sha256',$encoded,$secret),$signature);
        if(!$claimed&&!$signed)throw new \RuntimeException(\mvc_i18n_label('ui_e9801d9baa6a44fb'));
        if(isset($_SESSION['linked_account_used'][$digest]))throw new \RuntimeException(\mvc_i18n_label('ui_cc59a81b9616103f'));
        return $id;
    }
    public static function complete(string $provider,string $encoded):void
    {
        unset($_SESSION['linked_account_pending'][$provider],$_SESSION['linked_account_receipts'][hash('sha256',$encoded)]);
        $_SESSION['linked_account_used']=[hash('sha256',$encoded)=>time()];
    }

    public static function attach($db,array $columns,int $id,string $provider,string $providerId,string $username):void{
        $definition=self::providers()[$provider]??null;if(!$definition)throw new \RuntimeException(\mvc_i18n_label('ui_a54e17e430edb31b'));$column=null;foreach($definition['columns']as $candidate)if(in_array($candidate,$columns,true)){$column=$candidate;break;}if(!$column)throw new \RuntimeException(\mvc_i18n_label('ui_2940f6ebaf1b3473'));
        $q=$db->prepare('SELECT id FROM userslist WHERE `'.$column.'`=? AND id<>? LIMIT 1');$q->execute([$providerId,$id]);if($q->fetchColumn())throw new \RuntimeException(\mvc_i18n_label('ui_5996904c4dd52ebb'));
        $sets=['`'.$column.'`=?'];$args=[$providerId];$names=$provider==='cfx'?['cfxre_username','cfx_username']:[$provider.'_username',$provider.'_user'];foreach($names as $name)if(in_array($name,$columns,true)){$sets[]='`'.$name.'`=?';$args[]=mb_substr(strip_tags($username),0,191);break;}$args[]=$id;$q=$db->prepare('UPDATE userslist SET '.implode(',',$sets).' WHERE id=?');$q->execute($args);
    }
    public static function ensureProvider($db,array $columns,string $provider):array{
        $definition=self::providers()[$provider]??null;if(!$definition)throw new \RuntimeException(\mvc_i18n_label('ui_a54e17e430edb31b'));foreach($definition['columns']as $column)if(in_array($column,$columns,true))return $columns;
        $column=$definition['columns'][0];$name=$provider==='cfx'?'cfxre_username':$provider.'_username';
        try{$db->exec('ALTER TABLE userslist ADD COLUMN `'.$column.'` VARCHAR(191) NULL DEFAULT NULL, ADD COLUMN `'.$name.'` VARCHAR(191) NULL DEFAULT NULL, ADD UNIQUE KEY `zn_link_'.$column.'` (`'.$column.'`)');}
        catch(\Throwable $e){if((string)$e->getCode()!=='42S21')throw $e;}
        return array_column($db->query('DESCRIBE userslist')->fetchAll(\PDO::FETCH_ASSOC),'Field');
    }
    public static function menu():void{if(!self::available())return;echo '<div class="menu-item py-1"><a class="menu-link py-2 px-3 fs-6'.(($_GET['route']??'')==='profiles.linked-accounts'?' active':'').('" href="/profile/linked-accounts"><span class="menu-title">'.htmlspecialchars(\mvc_i18n_label('ui_8bee924cf55b96cd'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</span></a></div>');}
}
