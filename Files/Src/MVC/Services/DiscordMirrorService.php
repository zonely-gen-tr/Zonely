<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/DiscordMirrorApi.php';

final class DiscordMirrorService
{
    private const ADMIN = 1 << 3;
    private const MANAGE_GUILD = 1 << 5;
    private const VIEW = 1 << 10;
    private const SEND = 1 << 11;
    private const HISTORY = 1 << 16;
    private const CONNECT = 1 << 20;
    private const WEBHOOKS = 1 << 29;
    private const MANAGE_THREADS = 1 << 34;
    private const SEND_IN_THREADS = 1 << 38;
    private const CHAT_TYPES = [0, 2, 5, 10, 11, 12, 13];
    private const THREAD_TYPES = [10, 11, 12];
    private const FORUM_TYPES = [15, 16];

    public function __construct(
        private DiscordMirrorStore $store,
        private DiscordMirrorApi $api
    ) {}

    public static function runtime(): self
    {
        $store = DiscordMirrorStore::runtime();
        return new self($store, new DiscordMirrorApi($store));
    }

    public static function canManage(array $account): bool
    {
        if (empty($account['id']) || !function_exists('getMergedPermissions'))
            return false;
        $permissions = \getMergedPermissions((int) $account['id']);
        if (is_string($permissions))
            $permissions = json_decode($permissions, true);
        return is_array($permissions) && in_array('settings', $permissions, true);
    }

    public static function id(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[1-9][0-9]{14,19}$/D', $value) === 1;
    }

    public function status(): array
    {
        $config = $this->store->read('config');
        return [
            'installed' => $config['installed'] ?? !empty($config['enabled']),
            'enabled' => $config['enabled'] ?? false,
            'connected' => isset($config['secret']),
            'guild' => $config['guild'] ?? '',
            'name' => $config['name'] ?? '',
            'posting' => $config['posting'] ?? false,
        ];
    }

    public function setInstalled(bool $installed): array
    {
        return $this->store->locked('config', function () use ($installed) {
            $config = $this->store->read('config');
            $config['installed'] = $installed;
            if (!$installed)
                $config['enabled'] = false;
            $this->store->write('config', $config);
            return $this->status();
        });
    }

    public function configure(array $body, array $account): array
    {
        return $this->store->locked('config', function () use ($body, $account) {
            $config = $this->store->read('config');
            if (!($config['installed'] ?? !empty($config['enabled']))) {
                throw new DiscordMirrorError('install_first', 409);
            }
            if (($body['enabled'] ?? false) !== true) {
                $config['installed'] = true;
                $config['enabled'] = false;
                $this->store->write('config', $config);
                return $this->status();
            }
            $guildId = trim(is_string($body['guild'] ?? null) ? $body['guild'] : '');
            if (!self::id($guildId))
                throw new DiscordMirrorError('invalid_guild', 422);
            $token = trim(is_string($body['token'] ?? null) ? $body['token'] : '');
            $replacingToken = $token !== '';
            if (!$replacingToken && isset($config['secret']))
                $token = $this->store->open($config['secret']);
            if (!preg_match('/^[A-Za-z0-9_-]{12,100}\.[A-Za-z0-9_-]{4,30}\.[A-Za-z0-9_-]{12,150}$/D', $token)) {
                throw new DiscordMirrorError('invalid_token', 422);
            }
            $application = $this->api->request($token, '/applications/@me');
            if (((int) ($application['flags'] ?? 0) & ((1 << 18) | (1 << 19))) === 0) {
                throw new DiscordMirrorError('message_intent', 422);
            }
            $bot = $this->api->request($token, '/users/@me');
            if (empty($bot['bot']) || !self::id($bot['id'] ?? null))
                throw new DiscordMirrorError('invalid_token', 422);
            $guild = $this->api->request($token, '/guilds/' . $guildId);
            $member = $this->member($token, $guildId, $account);
            if ((self::permissions($guild, $member) & self::MANAGE_GUILD) === 0) {
                throw new DiscordMirrorError('manage_guild', 403);
            }
            $sameConnection = !$replacingToken && ($config['guild'] ?? '') === $guildId;
            $this->store->write('config', [
                'installed' => true,
                'enabled' => true,
                'guild' => $guildId,
                'name' => (string) $guild['name'],
                'bot' => $bot['id'],
                'secret' => $sameConnection ? $config['secret'] : $this->store->seal($token),
                'posting' => ($body['posting'] ?? false) === true,
            ]);
            return $this->status();
        });
    }

    public function catalog(array $account): array
    {
        [$config, $token, $guild, $member, $bot] = $this->context($account);
        $guildPath = '/guilds/' . $config['guild'];
        $channels = $this->api->request($token, $guildPath . '/channels');
        $visible = [];
        $categories = [];
        foreach ($channels as $channel) {
            if ((int) $channel['type'] === 4)
                $categories[$channel['id']] = $channel;
            if (!empty($channel['nsfw']) || ((int) $channel['type'] === 4))
                continue;
            if (!in_array((int) $channel['type'], array_merge(self::CHAT_TYPES, self::FORUM_TYPES), true))
                continue;
            $permissions = self::permissions($guild, $member, $channel) & self::permissions($guild, $bot, $channel);
            if (($permissions & self::VIEW) === 0)
                continue;
            $visible[$channel['id']] = self::channelLabel($channel);
        }
        foreach ($visible as $channel) {
            if (isset($categories[$channel['parent']])) {
                $category = $categories[$channel['parent']];
                if (empty($category['nsfw']))
                    $visible[$category['id']] = self::channelLabel($category);
            }
        }
        $parents = array_column($channels, null, 'id');
        $active = $this->api->request($token, $guildPath . '/threads/active');
        foreach ($active['threads'] ?? [] as $thread) {
            $parent = $parents[$thread['parent_id'] ?? ''] ?? null;
            if ($parent === null || !isset($visible[$parent['id']]))
                continue;
            if ((int) $thread['type'] === 12 && (self::permissions($guild, $member, $parent) & self::MANAGE_THREADS) === 0)
                continue;
            $visible[$thread['id']] = self::channelLabel($thread);
        }
        $channels = array_values($visible);
        usort($channels, static fn($a, $b) => [$a['position'], $a['id']] <=> [$b['position'], $b['id']]);
        $emojis = [];
        foreach ($guild['emojis'] ?? [] as $emoji) {
            if (empty($emoji['available']) || !self::id($emoji['id'] ?? null))
                continue;
            if (!empty($emoji['roles']) && !array_intersect($emoji['roles'], $member['roles'] ?? []))
                continue;
            $emojis[] = ['id' => $emoji['id'], 'name' => $emoji['name'], 'animated' => (bool) ($emoji['animated'] ?? false)];
        }
        $icon = $guild['icon'] ?? '';
        return [
            'guild' => ['id' => $config['guild'], 'name' => $guild['name'], 'icon' => preg_match('/^(?:a_)?[a-f0-9]{32}$/D', $icon)
                ? 'https://cdn.discordapp.com/icons/' . $config['guild'] . '/' . $icon . '.webp?size=128'
                : ''],
            'channels' => $channels,
            'emojis' => $emojis,
        ];
    }

    public function messages(array $account, string $channelId, string $before): array
    {
        [$config, $token, $guild, $member, $bot, $channel, $parent, $permissions] = $this->channel($account, $channelId);
        $label = self::channelLabel($channel);
        $result = ['channel' => $label, 'messages' => [], 'threads' => [], 'writable' => false, 'more' => false];
        if (in_array($label['type'], self::FORUM_TYPES, true)) {
            $threads = $this->api->request($token, '/channels/' . $channelId . '/threads/archived/public?limit=25');
            $result['threads'] = array_map(self::channelLabel(...), $threads['threads'] ?? []);
            return $result;
        }
        if (!in_array($label['type'], self::CHAT_TYPES, true))
            throw new DiscordMirrorError('no_messages', 404);
        $query = '?limit=30' . (self::id($before) ? '&before=' . $before : '');
        $messages = $this->api->request($token, '/channels/' . $channelId . '/messages' . $query);
        $result['messages'] = array_map(self::message(...), array_reverse($messages));
        $result['more'] = count($messages) === 30;
        $result['writable'] = $this->canPost($account, $config, $guild, $member, $bot, $channel, $parent, $permissions);
        return $result;
    }

    private function context(array $account): array
    {
        $config = $this->store->read('config');
        if (empty($config['enabled']))
            throw new DiscordMirrorError('disabled', 404);
        if (!self::id($account['discord_id'] ?? null)) {
            throw new DiscordMirrorError('link_account', 403);
        }
        $token = $this->store->open($config['secret']);
        $path = '/guilds/' . $config['guild'];
        $member = $this->member($token, $config['guild'], $account);
        $guild = $this->api->request($token, $path);
        $bot = $this->api->request($token, $path . '/members/' . $config['bot']);
        return [$config, $token, $guild, $member, $bot];
    }

    private function member(string $token, string $guild, array $account): array
    {
        $id = $account['discord_id'] ?? null;
        if (empty($account['id']) || !self::id($id))
            throw new DiscordMirrorError('link_account', 403);
        try {
            $member = $this->api->request($token, '/guilds/' . $guild . '/members/' . $id);
        } catch (DiscordMirrorError $error) {
            if ($error->getCode() !== 404)
                throw $error;
            throw new DiscordMirrorError('join_guild', 403);
        }
        if (($member['user']['id'] ?? null) !== $id || !empty($member['pending'])) {
            throw new DiscordMirrorError('guild_membership', 403);
        }
        return $member;
    }

    private function channel(array $account, string $id): array
    {
        if (!self::id($id))
            throw new DiscordMirrorError('channel_missing', 404);
        [$config, $token, $guild, $member, $bot] = $this->context($account);
        $channel = $this->api->request($token, '/channels/' . $id);
        $thread = in_array((int) $channel['type'], self::THREAD_TYPES, true);
        if (($channel['guild_id'] ?? '') !== $config['guild'] || ($thread && !self::id($channel['parent_id'] ?? null))) {
            throw new DiscordMirrorError('channel_missing', 404);
        }
        $parent = $thread ? $this->api->request($token, '/channels/' . $channel['parent_id']) : $channel;
        $permissions = self::permissions($guild, $member, $parent);
        $required = self::VIEW | self::HISTORY;
        if (in_array((int) $channel['type'], [2, 13], true))
            $required |= self::CONNECT;
        if (($parent['guild_id'] ?? '') !== $config['guild'] ||
                !empty($parent['nsfw']) ||
                !empty($channel['nsfw']) ||
                (($permissions & self::permissions($guild, $bot, $parent) & $required) !== $required)) {
            throw new DiscordMirrorError('read_access', 403);
        }
        if ((int) $channel['type'] === 12 && ($permissions & self::MANAGE_THREADS) === 0) {
            try {
                $this->api->request($token, '/channels/' . $id . '/thread-members/' . $member['user']['id']);
            } catch (DiscordMirrorError $error) {
                if (!in_array($error->getCode(), [403, 404], true))
                    throw $error;
                throw new DiscordMirrorError('read_access', 403);
            }
        }
        return [$config, $token, $guild, $member, $bot, $channel, $parent, $permissions];
    }

    public static function permissions(array $guild, array $member, array $channel = []): int
    {
        $id = $member['user']['id'] ?? '';
        if ($id === ($guild['owner_id'] ?? null))
            return PHP_INT_MAX;
        $guildId = $guild['id'];
        $roles = array_fill_keys($member['roles'] ?? [], true);
        $permissions = 0;
        foreach ($guild['roles'] as $role) {
            if ($role['id'] === $guildId || isset($roles[$role['id']]))
                $permissions |= (int) $role['permissions'];
        }
        if (($permissions & self::ADMIN) !== 0)
            return PHP_INT_MAX;
        $roleDeny = $roleAllow = $memberDeny = $memberAllow = 0;
        foreach ($channel['permission_overwrites'] ?? [] as $overwrite) {
            $target = $overwrite['id'];
            $deny = (int) $overwrite['deny'];
            $allow = (int) $overwrite['allow'];
            if ($target === $guildId && (int) $overwrite['type'] === 0) {
                $permissions = ($permissions & ~$deny) | $allow;
            } elseif ((int) $overwrite['type'] === 0 && isset($roles[$target])) {
                $roleDeny |= $deny;
                $roleAllow |= $allow;
            } elseif ((int) $overwrite['type'] === 1 && $target === $id) {
                $memberDeny = $deny;
                $memberAllow = $allow;
            }
        }
        $permissions = ($permissions & ~$roleDeny) | $roleAllow;
        return ($permissions & ~$memberDeny) | $memberAllow;
    }

    private static function channelLabel(array $channel): array
    {
        return ['id' => $channel['id'], 'name' => $channel['name'], 'type' => (int) $channel['type'],
            'parent' => $channel['parent_id'] ?? '', 'position' => (int) ($channel['position'] ?? 0)];
    }

    private function canPost(array $account, array $config, array $guild, array $member, array $bot,
        array $channel, array $parent, int $permissions): bool
    {
        $thread = in_array((int) $channel['type'], self::THREAD_TYPES, true);
        $send = $thread ? self::SEND_IN_THREADS : self::SEND;
        $moderation = self::WEBHOOKS | $send;
        return $config['posting'] &&
            self::canManage($account) &&
            (strtotime($member['communication_disabled_until'] ?? '') ?: 0) <= time() &&
            empty($channel['thread_metadata']['archived']) &&
            empty($channel['thread_metadata']['locked']) &&
            ($permissions & $moderation) === $moderation &&
            (self::permissions($guild, $bot, $parent) & self::WEBHOOKS) !== 0;
    }

    public function post(array $account, string $id, string $content, string $requestId): array
    {
        $content = trim($content);
        if ($content === '' || mb_strlen($content) > 2000 || !preg_match('/^[a-f0-9]{32}$/D', $requestId)) {
            throw new DiscordMirrorError('message_length', 422);
        }
        return $this->store->locked('config', function () use ($account, $id, $content, $requestId) {
            [$config, $token, $guild, $member, $bot, $channel, $parent, $permissions] = $this->channel($account, $id);
            if (!in_array((int) $channel['type'], self::CHAT_TYPES, true) ||
                    !$this->canPost($account, $config, $guild, $member, $bot, $channel, $parent, $permissions)) {
                throw new DiscordMirrorError('send_access', 403);
            }
            $now = time();
            $state = $this->store->read('posting');
            $limits = array_filter($state['limits'] ?? [], static fn($until) => $until > $now);
            $requests = array_filter($state['requests'] ?? [], static fn($record) => $record['expires'] > $now);
            $user = 'user:' . (int) $account['id'];
            $target = 'channel:' . $id;
            $slowmode = $user . ':' . $id;
            $receipt = $user . ':' . $requestId;
            if (isset($requests[$receipt])) {
                if (isset($requests[$receipt]['sent']))
                    return ['sent' => true];
                throw new DiscordMirrorError('duplicate_message', 409);
            }
            $wait = max($limits[$user] ?? 0, $limits[$target] ?? 0, $limits[$slowmode] ?? 0) - $now;
            if ($wait > 0)
                throw new DiscordMirrorError('wait_message', 429, $wait);

            $webhook = $this->webhook($config, $token, $parent['id']);
            $path = '/webhooks/' . $webhook . '?wait=true' . ($parent['id'] === $id ? '' : '&thread_id=' . $id);
            $limits[$user] = $now + 5;
            $limits[$target] = $now + 2;
            $limits[$slowmode] = $now + max(0, (int) ($channel['rate_limit_per_user'] ?? 0));
            $requests[$receipt] = ['expires' => $now + 600];
            $this->store->write('posting', ['limits' => $limits, 'requests' => $requests]);
            $name = (string) ($member['nick'] ?? $member['user']['global_name'] ?? $member['user']['username'] ?? DiscordMirrorI18n::text('member'));
            $name = trim((string) preg_replace('/[\x00-\x1F\x7F]/u', '', $name));
            $name = str_ireplace(['discord', 'clyde'], DiscordMirrorI18n::text('member'), $name);
            try {
                $this->api->request('', $path, [
                    'content' => $content,
                    'username' => mb_substr($name, 0, 64) . ' · Zonely',
                    'allowed_mentions' => ['parse' => []],
                    'flags' => 1 << 12,
                ]);
            } catch (DiscordMirrorError $error) {
                if ($error->getCode() === 429) {
                    unset($requests[$receipt], $limits[$user], $limits[$target], $limits[$slowmode]);
                    $this->store->write('posting', ['limits' => $limits, 'requests' => $requests]);
                }
                throw $error;
            }
            $requests[$receipt]['sent'] = true;
            $this->store->write('posting', ['limits' => $limits, 'requests' => $requests]);
            return ['sent' => true];
        });
    }

    private function webhook(array $config, string $token, string $channel): string
    {
        $path = '/channels/' . $channel . '/webhooks';
        $name = 'Zonely Web Sohbeti';
        $hooks = $this->api->request($token, $path);
        $hook = null;
        foreach ($hooks as $existing) {
            if (($existing['user']['id'] ?? null) === $config['bot'] &&
                    ($existing['name'] ?? '') === $name &&
                    (int) ($existing['type'] ?? 0) === 1 &&
                    !empty($existing['token'])) {
                $hook = $existing;
                break;
            }
        }
        if ($hook === null)
            $hook = $this->api->request($token, $path, ['name' => $name]);
        if (($hook['channel_id'] ?? '') !== $channel ||
                ($hook['guild_id'] ?? '') !== $config['guild'] ||
                !self::id($hook['id'] ?? null) ||
                !preg_match('/^[A-Za-z0-9_-]{30,150}$/D', $hook['token'] ?? '')) {
            throw new DiscordMirrorError('webhook_unverified', 502);
        }
        return $hook['id'] . '/' . $hook['token'];
    }

    private static function mediaUrl(mixed $url): string
    {
        if (!is_string($url) || strlen($url) > 2500 || str_contains($url, '\\') || preg_match('/[\x00-\x20\x7F]/', $url))
            return '';
        $parts = parse_url($url);
        $host = $parts['host'] ?? '';
        if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port']))
            return '';
        if (in_array($host, ['cdn.discordapp.com', 'media.discordapp.net', 'media.tenor.com', 'c.tenor.com',
            'media.giphy.com', 'i.giphy.com'], true) || preg_match('/^media[0-9]+\.giphy\.com$/D', $host))
            return $url;
        return '';
    }

    private static function message(array $message): array
    {
        $user = $message['author'] ?? [];
        $avatar = (string) ($user['avatar'] ?? '');
        $avatarUrl = self::id($user['id'] ?? null) && preg_match('/^(?:a_)?[a-f0-9]{32}$/D', $avatar)
            ? 'https://cdn.discordapp.com/avatars/' . $user['id'] . '/' . $avatar . '.webp?size=80'
            : '';
        $media = [];
        $text = array_filter([$message['content'] ?? ''], static fn($text) => $text !== '');
        foreach ($message['attachments'] ?? [] as $item) {
            $url = self::mediaUrl($item['url'] ?? null);
            if ($url === '')
                continue;
            $mime = $item['content_type'] ?? '';
            $kind = preg_match('~^image/(?:png|jpeg|webp|gif|avif)(?:;|$)~i', $mime)
                ? 'image'
                : (preg_match('~^video/(?:mp4|webm)(?:;|$)~i', $mime) ? 'video' : 'file');
            if (str_starts_with($item['filename'] ?? '', 'SPOILER_'))
                $kind = 'file';
            $media[$url] = ['url' => $url, 'kind' => $kind, 'name' => $item['description'] ?? $item['filename'] ?? DiscordMirrorI18n::text('attachment')];
        }
        foreach ($message['embeds'] ?? [] as $embed) {
            $video = $embed['video'] ?? [];
            $image = $embed['image'] ?? $embed['thumbnail'] ?? [];
            $url = self::mediaUrl($video['proxy_url'] ?? $video['url'] ?? null);
            if ($url !== '' && in_array($embed['type'] ?? '', ['gifv', 'video'], true)) {
                $media[$url] = ['url' => $url, 'kind' => ($embed['type'] === 'gifv' ? 'gif' : 'video'), 'name' => $embed['title'] ?? 'GIF'];
                continue;
            }
            $url = self::mediaUrl($image['proxy_url'] ?? $image['url'] ?? null);
            if ($url !== '')
                $media[$url] = ['url' => $url, 'kind' => 'image', 'name' => $embed['title'] ?? DiscordMirrorI18n::text('image')];
        }
        foreach ($message['sticker_items'] ?? [] as $sticker) {
            $format = (int) ($sticker['format_type'] ?? 0);
            if (!self::id($sticker['id'] ?? null) || !in_array($format, [1, 2, 4], true))
                continue;
            $url = 'https://media.discordapp.net/stickers/' . $sticker['id'] . ($format === 4 ? '.gif' : '.png');
            $media[$url] = ['url' => $url, 'kind' => 'image', 'name' => $sticker['name'] ?? DiscordMirrorI18n::text('sticker')];
        }
        if ((((int) ($message['flags'] ?? 0)) & (1 << 15)) !== 0) {
            self::componentContent($message['components'] ?? [], $text, $media);
        }
        $reactions = [];
        foreach (array_slice($message['reactions'] ?? [], 0, 20) as $reaction) {
            $emoji = $reaction['emoji'];
            $reactions[] = ['id' => self::id($emoji['id'] ?? null) ? $emoji['id'] : '', 'name' => $emoji['name'] ?? '',
                'animated' => (bool) ($emoji['animated'] ?? false), 'count' => (int) $reaction['count']];
        }
        $mentions = [];
        foreach ($message['mentions'] ?? [] as $mention) {
            $mentions[$mention['id']] = $mention['global_name'] ?? $mention['username'] ?? DiscordMirrorI18n::text('member');
        }
        return [
            'id' => $message['id'],
            'content' => implode("\n", $text),
            'time' => $message['timestamp'] ?? '',
            'author' => ['name' => $message['member']['nick'] ?? $user['global_name'] ?? $user['username'] ?? 'Discord',
                'avatar' => $avatarUrl, 'webhook' => !empty($message['webhook_id'])],
            'media' => array_slice(array_values($media), 0, 12),
            'reactions' => $reactions,
            'mentions' => (object) $mentions,
        ];
    }

    private static function componentContent(array $components, array &$text, array &$media): void
    {
        foreach ($components as $component) {
            $type = (int) ($component['type'] ?? 0);
            if ($type === 10 && is_string($component['content'] ?? null))
                $text[] = $component['content'];
            if ($type === 9 || $type === 17)
                self::componentContent($component['components'] ?? [], $text, $media);
            if ($type === 9 && (int) ($component['accessory']['type'] ?? 0) === 11) {
                self::componentContent([$component['accessory']], $text, $media);
            }
            $items = match ($type) {
                11 => [$component],
                12 => $component['items'] ?? [],
                default => []
            };
            foreach ($items as $item) {
                $asset = $item['media'] ?? [];
                $url = self::mediaUrl($asset['proxy_url'] ?? $asset['url'] ?? null);
                if ($url === '')
                    continue;
                $mime = $asset['content_type'] ?? '';
                $kind = str_starts_with($mime, 'video/') ? 'video' : 'image';
                if (!empty($item['spoiler']))
                    $kind = 'file';
                $media[$url] = ['url' => $url, 'kind' => $kind, 'name' => $item['description'] ?? DiscordMirrorI18n::text('media')];
            }
        }
    }
}
