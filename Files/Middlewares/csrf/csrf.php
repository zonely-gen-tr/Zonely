<?php
/**
 * php-csrf v1.0.3 (sessionless patched)
 *
 * Session kullanmaz. Double-Submit Cookie mantığı:
 * - Tarayıcıya HttpOnly cookie set edilir (csrf_cookie).
 * - Form içine aynı değer hidden input olarak basılır.
 * - POST/GET geldiğinde cookie == form token ise geçer.
 *
 * Artıları:
 * - Session drift / ajax drawer / token tüketildi sorunu yok.
 * - Aynı formu 100 kere gönder, token değişmeden çalışır.
 *
 * Not:
 * - XSS'e karşı koruma değildir.
 * - CSRF'yi engeller, çünkü başka origin cookie+form token eşleşmesini üretemez.
 */

class CSRF {

	private $name;         // kept for compatibility (unused)
	private $hashTime2Live;
	private $hashSize;
	private $inputName;

	// Sessionless settings
	private $cookieName = 'csrf_cookie';
	private $cookiePath = '/';
	private $sameSite   = 'Lax'; // Lax genelde yeterli, Strict daha katı
	private $secure;
	private $httpOnly   = true;

	/**
	 * Initialize a CSRF instance (sessionless)
	 * @param string  $session_name  kept for compatibility
	 * @param string  $input_name    form input name, e.g. csrf-token
	 * @param integer $hashTime2Live cookie ttl seconds (0 => default 3600)
	 * @param integer $hashSize      token bytes*2 hex length (default 64 chars)
	 */
	function __construct ($session_name='csrf-lib', $input_name='key-awesome', $hashTime2Live=0, $hashSize=64) {
		$this->name = $session_name;
		$this->inputName = $input_name;

		$this->hashTime2Live = (int)$hashTime2Live;
		$this->hashSize = (int)$hashSize;

		$this->secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

		$this->_ensureCookieToken();
	}

	/**
	 * Ensure cookie token exists
	 */
	private function _ensureCookieToken () {
        if (class_exists('ZonelyApiAccess', false) && ZonelyApiAccess::authenticated()) return;
		if (!empty($_COOKIE[$this->cookieName])) {
			return;
		}

		$ttl = $this->hashTime2Live > 0 ? $this->hashTime2Live : 3600;

		// hashSize is chars, we need bytes for random_bytes. 64 chars => 32 bytes
		$bytes = max(16, (int)($this->hashSize / 2));
		$token = bin2hex(random_bytes($bytes));

		// PHP 7.3+ supports options array
		setcookie($this->cookieName, $token, [
			'expires'  => time() + $ttl,
			'path'     => $this->cookiePath,
			'secure'   => $this->secure,
			'httponly' => $this->httpOnly,
			'samesite' => $this->sameSite,
		]);

		// same request can read it
		$_COOKIE[$this->cookieName] = $token;
	}

	/**
	 * Generate an input html element
	 * context param kept for compatibility, not used in sessionless mode
	 */
	public function input ($context='', $time2Live=-1, $max_hashes=5) {
		$token = $_COOKIE[$this->cookieName] ?? '';
		return '<input type="hidden" name="' . htmlspecialchars($this->inputName) . '" value="' . htmlspecialchars($token) . '"/>';
	}

	/**
	 * Generate a script html element with the hash variable
	 */
	public function script ($context='', $name='', $declaration='var', $time2Live=-1, $max_hashes=5) {
		$token = $_COOKIE[$this->cookieName] ?? '';
		if (strlen($name) === 0) {
			$name = $this->inputName;
		}
		return '<script type="text/javascript">' . $declaration . ' ' . $name . ' = ' . json_encode($token) . ';</script>';
	}

	/**
	 * Generate a javascript variable with the hash
	 */
	public function javascript ($context='', $name='', $declaration='var', $time2Live=-1, $max_hashes=5) {
		$token = $_COOKIE[$this->cookieName] ?? '';
		if (strlen($name) === 0) {
			$name = $this->inputName;
		}
		return $declaration . ' ' . $name . ' = ' . json_encode($token) . ';';
	}

	/**
	 * Generate a string hash
	 */
	public function string ($context='', $time2Live=-1, $max_hashes=5) {
		return $_COOKIE[$this->cookieName] ?? '';
	}

	/**
	 * Validate token
	 * context param kept for compatibility, not used in sessionless mode
	 */
	public function validate ($context='', $hash = null) {
        if (class_exists('ZonelyApiAccess', false) && ZonelyApiAccess::authenticated()) return true;
		// token from request
		if (is_null($hash)) {
			if (isset($_POST[$this->inputName])) {
				$hash = $_POST[$this->inputName];
			}
			else if (isset($_GET[$this->inputName])) {
				$hash = $_GET[$this->inputName];
			}
			else {
				return false;
			}
		}

		$cookieToken = $_COOKIE[$this->cookieName] ?? '';

		if (!$cookieToken || !$hash) return false;

		// timing-safe compare
		return hash_equals($cookieToken, (string)$hash);
	}

	/**
	 * Optional: rotate token manually (if you want after login etc.)
	 */
	public function rotate() {
		// delete cookie then regenerate
		setcookie($this->cookieName, '', [
			'expires'  => time() - 3600,
			'path'     => $this->cookiePath,
			'secure'   => $this->secure,
			'httponly' => $this->httpOnly,
			'samesite' => $this->sameSite,
		]);
		unset($_COOKIE[$this->cookieName]);
		$this->_ensureCookieToken();
	}
}

/**
 * Dummy class kept only for backward compatibility with your old file structure.
 * Not used in sessionless mode.
 */
class CSRF_Hash {}