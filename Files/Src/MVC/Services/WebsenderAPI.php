<?php

declare(strict_types=1);

class WebsenderAPI
{
    public $timeout = 3;
    public $host;
    public $password;
    public $port;
    public $socket = null;

    private $portlessServerId = null;
    private $portlessBridge = null;
    private $readFailed = false;

    public function __construct($host, $password, $port)
    {
        $this->host = trim((string) $host);
        $this->password = (string) $password;
        $validatedPort = filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 65535]]);
        $this->port = $validatedPort === false ? -1 : $validatedPort;
        if ($this->port > 0)
            $this->host = gethostbyname($this->host);
    }

    public function __destruct()
    {
        if (is_resource($this->socket))
            $this->disconnect();
    }

    public function connect()
    {
        $this->portlessServerId = null;
        if ($this->port < 0 || $this->port > 65535)
            return false;
        if ($this->port === 0) {
            $db = $GLOBALS['db'] ?? null;
            if (!($db instanceof PDO))
                return false;
            try {
                if (!class_exists(\Zonely\MVC\Services\WebsenderPortlessBridge::class)) {
                    throw new RuntimeException('WebSender MVC servisi yuklenemedi.');
                }
                $this->portlessBridge = new \Zonely\MVC\Services\WebsenderPortlessBridge($db);
                $this->portlessServerId = $this->portlessBridge->server($this->host, $this->password);
                return $this->portlessServerId !== null && $this->portlessBridge->online($this->portlessServerId);
            } catch (Throwable $error) {
                error_log('[Zonely WebSender] Portsuz baglanti hatasi: ' . $error->getMessage());
                return false;
            }
        }
        $this->socket = @fsockopen($this->host, $this->port, $errno, $errstr, $this->timeout);
        if (!is_resource($this->socket))
            return false;
        $this->readFailed = false;
        stream_set_blocking($this->socket, true);
        stream_set_timeout($this->socket, $this->timeout);
        $this->writeRawByte(1);
        $challenge = $this->readRawInt();
        if ($this->readFailed) {
            $this->disconnect();
            return false;
        }
        $this->writeString(hash('sha512', $challenge . $this->password));
        $read = [$this->socket];
        $write = null;
        $except = null;
        $ready = @stream_select($read, $write, $except, $this->timeout);
        if ($ready === false || $ready === 0) {
            fclose($this->socket);
            $this->socket = null;
            return false;
        }
        $connected = $this->readRawInt() === 1 && !$this->readFailed;
        if (!$connected)
            $this->disconnect();
        return $connected;
    }

    public function sendCommand($command)
    {
        if ($this->port === 0)
            return $this->dispatch('command', (string) $command);
        if (!is_resource($this->socket))
            return false;
        $this->writeRawByte(2);
        $this->writeString(base64_encode((string) $command));
        return $this->readRawInt() === 1 && !$this->readFailed;
    }

    public function sendMessage($message)
    {
        if ($this->port === 0)
            return $this->dispatch('message', (string) $message);
        if (!is_resource($this->socket))
            return false;
        $this->writeRawByte(4);
        $this->writeString(base64_encode((string) $message));
        return $this->readRawInt() === 1 && !$this->readFailed;
    }

    public function disconnect()
    {
        if ($this->port === 0) {
            $this->portlessServerId = null;
            return true;
        }
        if (!is_resource($this->socket))
            return false;
        $this->writeRawByte(3);
        fclose($this->socket);
        $this->socket = null;
        return true;
    }

    private function dispatch(string $type, string $payload): bool
    {
        if (!$this->portlessBridge || !$this->portlessServerId)
            return false;
        try {
            $id = $this->portlessBridge->enqueue($this->portlessServerId, $type, $payload);
            if (!$id)
                return false;
            $deadline = microtime(true) + max(3, (float) $this->timeout);
            while (microtime(true) < $deadline) {
                $result = $this->portlessBridge->result($this->portlessServerId, $id);
                if ($result !== null)
                    return $result;
                usleep(100000);
            }
            $this->portlessBridge->cancelPending($this->portlessServerId, $id);
            return false;
        } catch (Throwable $error) {
            error_log('[Zonely WebSender] Komut hatasi: ' . $error->getMessage());
            return false;
        }
    }

    private function writeRawInt($i): void
    {
        @fwrite($this->socket, pack('N', $i), 4);
    }

    private function writeRawByte($b): void
    {
        @fwrite($this->socket, pack('C', $b));
    }

    private function writeString($value): void
    {
        $bytes = str_split((string) $value);
        $this->writeRawInt(count($bytes));
        foreach ($bytes as $byte) {
            $this->writeRawByte(0);
            $this->writeRawByte(ord($byte));
        }
    }

    private function readRawInt(): int
    {
        $bytes = [];
        for ($index = 0; $index < 4; $index++)
            $bytes[] = $this->readRawByte();
        $value = (($bytes[0] << 24) | ($bytes[1] << 16) | ($bytes[2] << 8) | $bytes[3]);
        return $value >= 2147483648 ? $value - 4294967296 : $value;
    }

    private function readRawByte(): int
    {
        $value = @fread($this->socket, 1);
        if ($value === false || $value === '')
            $this->readFailed = true;
        return $value === false || $value === '' ? 0 : ord($value);
    }
}
