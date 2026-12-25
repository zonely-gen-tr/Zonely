<?php
declare(strict_types=1);
namespace Zonely\MVC\Workspace\Services;
require_once __DIR__.'/ThemeShowcase.php';

use RuntimeException;
use Zonely\MVC\Services\ThemeLocator;
use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\ZipGuard;

final class OfficialThemeService
{
    private const INDEX = 'zonely-themes-v1.json';
    private const MAX_INDEX = 2359296;
    private const MAX_ARCHIVE = 31457280;
    private const CONFIG = __DIR__.'/../../Config/';
    private ThemeLocator $locator;
    private string $repository;

    public function __construct()
    {
        $this->locator = new ThemeLocator(Runtime::root(), Runtime::domain());
        $this->repository = getenv('PREMIUM2_THEMES_REPOSITORY') ?: 'zonely-gen-tr/Zonely-Theme-Default';
    }

    public function append(array $list): array
    {
        $seen = [];
        foreach ($list['themes'] as $position=>$row) $seen[strtolower($row['id'])] = $position;
        $locale = class_exists('ZonelyThemeCatalog',false) ? \ZonelyThemeCatalog::requestLocale() : 'tr_TR';
        $entries = $this->available();
        foreach ($entries as $id=>$row) {
            $key = strtolower($id);
            if (isset($seen[$key])) {
                $pos = $seen[$key];
                $local = $list['themes'][$pos];
                if (!empty($local['platformTheme']) && ($local['version'] ?? '') === $row['version']) {
                    foreach (['light'=>'previewLight','dark'=>'previewDark'] as $mode=>$field) {
                        $list['themes'][$pos][$field]=isset($row['repo']) ? $row[$mode] : (ThemeShowcase::url($id, $mode) ?? 'data:image/webp;base64,'.$row[$mode]);
                    }
                    $list['themes'][$pos]['preview']=$list['themes'][$pos]['previewLight'];
                }
                continue;
            }
            if ($this->locator->isVisible($id)) continue;
            $list['themes'][] = [
                'id'=>$id, 'name'=>$row['name'], 'version'=>$row['version'], 'author'=>$row['author'] ?? 'Zonely',
                'description'=>$row['localizedDescriptions'][$locale] ?? $row['description'] ?? '',
                'category'=>$row['category'] ?? 'game', 'active'=>false, 'remote'=>true,
                'platformTheme'=>true, 'canDownload'=>false, 'canManage'=>false, 'protected'=>true,
                'marketplace'=>['canUse'=>true,'pricing'=>'free','owner'=>false],
                'previewLight'=>isset($row['repo']) ? $row['light'] : (ThemeShowcase::url($id, 'light') ?? 'data:image/webp;base64,'.$row['light']),
                'previewDark'=>isset($row['repo']) ? $row['dark'] : (ThemeShowcase::url($id, 'dark') ?? 'data:image/webp;base64,'.$row['dark']),
            ];
        }
        return $list;
    }

    private function verify(string $raw): ?array
    {
        if (!$raw || strlen($raw)>self::MAX_INDEX || !function_exists('sodium_crypto_sign_verify_detached')) return null;
        $doc = json_decode($raw,true,8);
        $public = base64_decode((string)(json_decode((string)@file_get_contents(self::CONFIG.'official-themes-key.json'),true)['publicKey']??''),true);
        if (!is_array($doc) || !is_string($doc['signature']??null) || !is_string($doc['payload']??null)) return null;
        $sig = base64_decode($doc['signature'],true);
        if (strlen((string)$public)!==32 || strlen((string)$sig)!==64 || !sodium_crypto_sign_verify_detached($sig,$doc['payload'],$public)) return null;
        $data = json_decode($doc['payload'],true,32);
        if (($data['format']??'')!=='zonely-themes-v1' || !is_int($data['revision']??null)
            || !is_array($data['themes']??null) || !$data['themes'] || count($data['themes'])>128) return null;
        $rows = $seen = [];
        foreach ($data['themes'] as $row) {
            $id = $row['id']??'';
            if (!preg_match('~^[A-Za-z][A-Za-z0-9_-]{0,63}$~D',$id) || isset($seen[strtolower($id)])
                || in_array(strtolower($id),['drawers'],true)
                || !preg_match('~^[0-9]{1,5}\.[0-9]{1,5}\.[0-9]{1,5}$~D',$row['version']??'')
                || !preg_match('~^[a-f0-9]{64}$~D',$row['sha256']??'')
                || !is_int($row['size']??null) || $row['size']<1 || $row['size']>self::MAX_ARCHIVE
                || ($row['asset']??'')!=='Zonely-'.$id.'-'.$row['version'].'-'.substr($row['sha256'],0,16).'.zip'
                || !is_string($row['name']??null) || !isset($row['light'],$row['dark'])) return null;
            $rows[$id]=$row;
            $seen[strtolower($id)]=true;
        }
        return ['revision'=>$data['revision'],'themes'=>$rows];
    }

    private function catalog(bool $check): array
    {
        $best = $this->verify((string)@file_get_contents(self::CONFIG.'official-themes.json'));
        try {
            $where = PrivateStorage::ensure('themes/catalog').'/'.hash('sha256',$this->repository);
            $cached = $this->verify((string)@file_get_contents($where.'.json',false,null,0,self::MAX_INDEX+1));
            if ($cached && (!$best || $cached['revision']>=$best['revision'])) $best=$cached;
            if ($check && (int)@filemtime($where.'.next')<=time()) {
                $lock = @fopen($where.'.lock','c');
                if ($lock && flock($lock,LOCK_EX|LOCK_NB)) {
                    try {
                        @touch($where.'.next',time()+300);
                        $raw=$this->fetch(self::INDEX,self::MAX_INDEX,true);
                        $new=$this->verify($raw);
                        if ($new && (!$best || $new['revision']>=$best['revision'])) {
                            if (@file_put_contents($where.'.tmp',$raw,LOCK_EX)===strlen($raw)
                                && @rename($where.'.tmp',$where.'.json')) {
                                $best=$new;
                                @touch($where.'.next',time()+3600);
                            }
                        }
                    } finally {flock($lock,LOCK_UN);fclose($lock);}
                } elseif ($lock) fclose($lock);
            }
        } catch (\Throwable $e) {
            // Keep the last verified catalog when the remote source is unavailable.
        }
        return $best['themes']??[];
    }

    private function fetch(string $asset, int $limit, bool $index=false, string $source=''): string
    {
        $failure='Tema sunucusuna ulaşılamadı. Lütfen tekrar deneyin.';
        $mirror=getenv('PREMIUM2_THEME_MIRROR');
        if (is_string($mirror) && $mirror!=='' && !str_contains($mirror,'://')) {
            $data=@file_get_contents(rtrim($mirror,'/\\').'/'.$asset,false,null,0,$limit+1);
            if ($data===false || strlen($data)>$limit) throw new RuntimeException($failure);
            return $data;
        }
        if (!function_exists('curl_init') || !function_exists('curl_exec')) throw new RuntimeException('Tema indirmek için cURL uzantısı gerekiyor.');
        if (!preg_match('~^[A-Za-z0-9][A-Za-z0-9-]{0,38}/[A-Za-z0-9_-][A-Za-z0-9_.-]{0,99}$~D',$this->repository)) throw new RuntimeException('Tema deposu geçersiz.');
        if ($source!=='' && !preg_match('~^https://github\.com/[A-Za-z0-9-]{1,39}/[a-zA-Z0-9_.-]{1,100}/releases/download/v[0-9.]{5,17}/[A-Za-z0-9_-]{1,64}\.zip$~D',$source)) throw new RuntimeException('GitHub adresi geçersiz.');
        $url=$source?:'https://github.com/'.$this->repository.'/releases/download/themes-v1/'.$asset;
        if ($source==='' && $this->repository==='zonely-gen-tr/Zonely-Theme-Default') {
            if ($index) {
                $url='https://github.com/'.$this->repository.'/releases/latest/download/'.self::INDEX;
            } else {
                if (!preg_match('~^Zonely-([A-Za-z][A-Za-z0-9_-]{0,63})-([0-9]{1,5}\.[0-9]{1,5}\.[0-9]{1,5})-[a-f0-9]{16}\.zip$~D',$asset,$target))
                    throw new RuntimeException($failure);
                $url='https://github.com/zonely-gen-tr/Zonely-Theme-'.$target[1].'/releases/download/v'.$target[2].'/'.$asset;
            }
        }
        $deadline=microtime(true)+($index?2.5:24);
        for ($i=0;$i<4;$i++) {
            $parts=parse_url($url);
            $remaining=(int)(($deadline-microtime(true))*1000);
            if ($remaining<=0 || !is_array($parts) || ($parts['scheme']??'')!=='https' || isset($parts['user']) || isset($parts['pass'])
                || ($parts['port']??443)!==443 || !in_array(strtolower($parts['host']??''),['github.com','release-assets.githubusercontent.com','objects.githubusercontent.com'],true)) break;
            $data='';
            $ch=curl_init($url);
            if (PHP_OS_FAMILY==='Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
                curl_setopt($ch,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
            }
            curl_setopt_array($ch,[
                CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,
                CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_CONNECTTIMEOUT_MS=>min(4500,$remaining),
                CURLOPT_TIMEOUT_MS=>$remaining,CURLOPT_USERAGENT=>'Zonely-Premium2-Themes/1',
                CURLOPT_WRITEFUNCTION=>static function($ch,$bytes) use (&$data,$limit) {
                    if (strlen($data)+strlen($bytes)>$limit) return 0;
                    $data.=$bytes;
                    return strlen($bytes);
                }
            ]);
            $ok=curl_exec($ch);
            $status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
            $next=(string)curl_getinfo($ch,CURLINFO_REDIRECT_URL);
            curl_close($ch);
            if (!$ok) break;
            if ($status===200) return $data;
            if (!in_array($status,[301,302,303,307,308],true) || $next==='') break;
            $url=$next;
        }
        throw new RuntimeException($failure);
    }

    private function installDirectory(): string
    {
        $root = $this->locator->coreThemesRoot();
        if (!is_link($root) && is_dir($root) && is_writable($root)) return $root;
        $shared = $this->locator->sharedThemesRoot();
        $dir = Runtime::root();
        foreach (['Files', 'Templates', '_shared', 'Views', 'Themes'] as $segment) {
            $dir .= '/' . $segment;
            if (is_link($dir)) throw new RuntimeException('Tema dizini geçersiz.');
        }
        if ((!is_dir($shared) && !@mkdir($shared, 0755, true) && !is_dir($shared)) || !is_writable($shared)) {
            throw new RuntimeException('PHP için Files/Src/Views/Themes dizinine yazma izni gerekiyor.');
        }
        return $shared;
    }

    public function installIfNeeded(string $id): bool
    {
        if ($this->locator->isVisible($id)) return false;
        $row=$this->available(false)[$id]??null;
        if (!$row) throw new RuntimeException('Tema bulunamadı. Listeyi yenileyin.');
        $dir=PrivateStorage::ensure('themes/activation');
        $lock=@fopen($dir.'/'.strtolower($id).'.lock','c');
        if (!$lock || !flock($lock,LOCK_EX|LOCK_NB)) throw new RuntimeException('Bu tema şu anda kuruluyor.');
        $zip=null;
        try {
            $root=$this->installDirectory();
            $dest=$root.'/'.$id;
            clearstatcache();
            if ($this->locator->isVisible($id)) return false;
            foreach ([$this->locator->coreThemesRoot(),$this->locator->domainThemesRoot(),$this->locator->sharedThemesRoot()] as $folder) {
                if (!is_dir($folder)) continue;
                foreach ((array)@scandir($folder) as $file) {
                    if (strcasecmp((string)$file,$id)===0) throw new RuntimeException('Aynı isimde bir tema klasörü var. Dosyalarınız korundu.');
                }
            }
            if (is_link($root) || !is_writable($root)) throw new RuntimeException('PHP için Files/Src/Views/Themes dizinine yazma izni gerekiyor.');
            $zip=$this->archive($row,$dir);
            $this->unpack($zip,$row,$dest);
            return true;
        } finally {
            if ($zip && is_file($zip)) @unlink($zip);
            flock($lock,LOCK_UN);
            fclose($lock);
        }
    }

    private function files(string $zip): iterable
    {
        if (class_exists('ZipArchive')) {
            $allowed=['tpl','json','css','js','txt','png','webp','avif','jpeg','jpg','svg','woff','woff2'];
            foreach ((new ZipGuard())->inspect($zip,$allowed,false) as $entry) yield $entry['name']=>$entry['content'];
            return;
        }
        if (!class_exists('PharData')) throw new RuntimeException('Tema kurmak için PHP ZIP uzantısı gerekiyor.');
        $archive=new \PharData($zip);
        $prefix='phar://'.str_replace('\\','/',$zip).'/';
        foreach (new \RecursiveIteratorIterator($archive) as $item) {
            $path=str_replace('\\','/',$item->getPathname());
            if (!str_starts_with($path,$prefix) || $item->isLink() || !$item->isFile() || $item->getSize()>12582912) throw new RuntimeException('Tema arşivi geçersiz.');
            yield substr($path,strlen($prefix))=>$item->getContent();
        }
    }

    private function unpack(string $zip,array $row,string $dest,array $old=[]): void
    {
        $stage=dirname($dest).'/.theme-'.bin2hex(random_bytes(12));
        if (!@mkdir($stage,0755)) throw new RuntimeException('Tema için geçici klasör oluşturulamadı.');
        $seen=[];
        $total=0;
        $manifest=[];
        try {
            foreach ($this->files($zip) as $name=>$body) {
                $total+=strlen($body);
                if (isset($row['repo'])) {
                    $prefix=$row['id'].'/';
                    if (str_starts_with($name,$prefix)) $name=substr($name,strlen($prefix));
                    if (preg_match('~^(?:preview|screenshot)(?:-(?:light|dark))?\.(?:png|jpe?g|webp|avif)$~iD',$name)) continue;
                }
                if ($total>self::MAX_ARCHIVE || count($seen)>=3000 || strlen($body)>12582912
                    || !preg_match('~^(?:theme\.json|(?:Pages|Navigations|Styles|Scripts|Icons)/[a-zA-Z0-9_./-]+\.tpl|Assets/(?:[a-zA-Z0-9_./-]+\.(?:css|js|txt|svg|png|webp|jpg|jpeg|woff2?)|vendor/BOOTSTRAP-LICENSE))$~D',$name)
                    || $name!==PathGuard::normalizeRelative($name) || preg_match('~\.(?:php[0-9]*|phtml|phar)(?:\.|/|$)~i',$name)
                    || isset($seen[strtolower($name)])) throw new RuntimeException('Tema paketinde geçersiz dosya bulundu.');
                $seen[strtolower($name)]=true;
                if ($name==='theme.json') $manifest=json_decode($body,true,32);
                if (str_ends_with($name,'.tpl')) $name=substr($name,0,-4).'.php';
                PathGuard::assertSafeUploadContent($name,$body,'theme');
                $file=PathGuard::joinInside($stage,$name);
                if (!is_dir(dirname($file)) && !@mkdir(dirname($file),0755,true)) throw new RuntimeException('Tema klasörü oluşturulamadı.');
                if (@file_put_contents($file,$body,LOCK_EX)!==strlen($body)) throw new RuntimeException('Tema dosyaları kaydedilemedi.');
            }
            if (($manifest['id']??'')!==$row['id'] || ($manifest['version']??'')!==$row['version']
                || (!empty($manifest['base']) !== ($row['id']==='Default')) || !in_array($manifest['extends']??'',['','Default'],true)
                || (!isset($row['repo']) && ($manifest['public']??false)!==true) || !isset($seen['pages/main/main.home.tpl'])
                || !is_file($stage.'/Pages/Main/main.home.php')) throw new RuntimeException('Tema kimliği veya sürümü uyuşmuyor.');
            if (isset($row['repo'])) {
                $safe=array_intersect_key($manifest,array_flip(['id','version','base','extends','name','description','category','supports','storageMode','assetMode','public']));
                $safe['public']=true; $safe['name']=$row['id']; $safe['author']=$row['author']; $safe['source']='community';
                $encoded=json_encode($safe,JSON_THROW_ON_ERROR);
                if (file_put_contents($stage.'/theme.json',$encoded)!==strlen($encoded)) throw new RuntimeException('Manifest kaydedilemedi.');
            }
            $this->commit($stage,$dest,$row,$old);
            clearstatcache();
        } finally {
            if (is_dir($stage)) {
                $it=new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($stage,\FilesystemIterator::SKIP_DOTS),\RecursiveIteratorIterator::CHILD_FIRST);
                foreach ($it as $file) {
                    if ($file->isDir() && !$file->isLink()) @rmdir($file->getPathname());
                    else @unlink($file->getPathname());
                }
                @rmdir($stage);
            }
        }
    }

    public function available(bool $refresh=true): array
    {
        $rows=$this->catalog($refresh);
        $ids=array_change_key_case($rows, CASE_LOWER);
        if (class_exists(CommunityCatalog::class)) {
            foreach (CommunityCatalog::approved('theme') as $id=>$item) {
                if (!isset($ids[strtolower($id)])) $rows[$id]=$item;
            }
        }
        return $rows;
    }

    private function origin(array $row): string
    {
        return isset($row['repo']) ? 'github:'.$row['repo'] : 'official';
    }

    public function archive(array $row,string $dir): string
    {
        $limit=$row['size']??self::MAX_ARCHIVE;
        $raw=$this->fetch($row['asset']??($row['id'].'.zip'),$limit,false,$row['url']??'');
        if ((isset($row['size']) && strlen($raw)!==$row['size']) || !hash_equals($row['sha256'],hash('sha256',$raw))) {
            throw new RuntimeException('Paket doğrulanamadı. Mevcut dosyalar korundu.');
        }
        $file=$dir.'/'.bin2hex(random_bytes(16)).'.zip';
        if (@file_put_contents($file,$raw,LOCK_EX)!==strlen($raw)) {
            @unlink($file);
            throw new RuntimeException('Paket kaydedilemedi.');
        }
        return $file;
    }

    private function inventory(string $dir): array
    {
        $files=[];
        $it=new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir,\FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile() || $file->isLink()) throw new RuntimeException('Beklenmeyen tema dosyası.');
            $name=str_replace('\\','/',substr($file->getPathname(),strlen($dir)+1));
            $files[$name]=hash_file('sha256',$file->getPathname());
        }
        ksort($files,SORT_STRING);
        return $files;
    }

    private function fingerprint(array $files): string
    {
        return hash('sha256',json_encode($files,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));
    }

    private function state(string $id): string
    {
        return PrivateStorage::ensure('themes/installed').'/'.$id.'.json';
    }

    public function verifiedSharedInstall(string $id, string $version): bool
    {
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{0,63}$/D', $id)) return false;
        $dir = $this->locator->sharedThemesRoot() . '/' . $id;
        if (!is_dir($dir) || is_link($dir)) return false;
        try {
            $file = PrivateStorage::path('themes/installed/' . $id . '.json');
            if (!is_file($file)) return false;
            $state = json_decode(file_get_contents($file), true);
            return ($state['version'] ?? null) === $version
                && ($state['origin'] ?? null) === 'official'
                && hash_equals((string) ($state['hash'] ?? ''), $this->fingerprint($this->inventory($dir)));
        } catch (\Throwable $error) {
            return false;
        }
    }

    public function upgrade(array $row): bool
    {
        $id=$row['id'];
        $dir=$this->locator->coreThemesRoot().'/'.$id;
        if (!is_dir($dir) && is_file($this->state($id))) $dir=$this->locator->sharedThemesRoot().'/'.$id;
        if (!is_file($dir.'/theme.json') || is_link($dir)) return false;
        $manifest=json_decode(file_get_contents($dir.'/theme.json'),true);
        if (($manifest['id']??null)!==$id || !version_compare($row['version'],$manifest['version']??'0','>')) return false;
        $activation=PrivateStorage::ensure('themes/activation');
        $lock=fopen($activation.'/'.strtolower($id).'.lock','c');
        if (!$lock || !flock($lock,LOCK_EX|LOCK_NB)) return false;
        $zip=null;
        try {
            $version=$manifest['version'];
            $state=json_decode((string)@file_get_contents($this->state($id)),true);
            if (!$state && !isset($row['repo'])) {
                $baseline=json_decode((string)@file_get_contents(self::CONFIG.'theme-baselines.json'),true);
                if (isset($baseline[$id][$version])) $state=['origin'=>'official','version'=>$version,'hash'=>$baseline[$id][$version]];
            }
            if (!$state || $state['origin']!==$this->origin($row) || $state['version']!==$version) return false;
            $existing=$this->inventory($dir);
            if (!hash_equals($state['hash'],$this->fingerprint($existing))) throw new RuntimeException('Yerel kaynak değişiklikleri korundu.');
            $zip=$this->archive($row,$activation);
            $this->unpack($zip,$row,$dir,$existing);
            return true;
        } finally {
            if ($zip) @unlink($zip);
            flock($lock,LOCK_UN);
            fclose($lock);
        }
    }

    private function commit(string $stage,string $dest,array $row,array $old): void
    {
        $id=$row['id'];
        $files=$this->inventory($stage);
        $state=$this->state($id);
        $next=$state.'.'.bin2hex(random_bytes(6));
        $raw=json_encode(['version'=>$row['version'],'origin'=>$this->origin($row),'hash'=>$this->fingerprint($files)],JSON_THROW_ON_ERROR);
        if (@file_put_contents($next,$raw,LOCK_EX)!==strlen($raw)) throw new RuntimeException('Sürüm bilgisi yazılamadı.');
        $backup=null;
        try {
            if ($old) {
                if ($old!==$this->inventory($dest)) throw new RuntimeException('Eş zamanlı düzenleme algılandı.');
                foreach ($files as $name=>$hash) {
                    if (!isset($old[$name])) continue;
                    $stamp=filemtime($dest.'/'.$name);
                    $ts=$old[$name]===$hash?$stamp:max(time(),$stamp+1);
                    if (!touch($stage.'/'.$name,$ts)) throw new RuntimeException('Şablon tarihi korunamadı.');
                }
                $path=PrivateStorage::ensure('themes/backups/'.$id).'/'.date('YmdHis').'-'.bin2hex(random_bytes(5));
                if (!@rename($dest,$path)) throw new RuntimeException('Yedek oluşturulamadı.');
                $backup=$path;
            }
            if (file_exists($dest) || is_link($dest) || !@rename($stage,$dest)) throw new RuntimeException('Tema taşınamadı.');
            if (!@rename($next,$state)) {
                if (!@rename($dest,$stage)) throw new RuntimeException('Tema geri alınamadı.');
                throw new RuntimeException('Sürüm kaydedilemedi.');
            }
            clearstatcache();
            if (function_exists('opcache_invalidate')) foreach ($files as $name=>$sha) {
                if (str_ends_with($name,'.php')) @opcache_invalidate($dest.'/'.$name,true);
            }
        } catch (\Throwable $error) {
            if ($backup && !file_exists($dest) && !@rename($backup,$dest)) throw new RuntimeException('Tema yedeği geri alınamadı.');
            throw $error;
        } finally {
            if (is_file($next)) @unlink($next);
        }
    }

}
