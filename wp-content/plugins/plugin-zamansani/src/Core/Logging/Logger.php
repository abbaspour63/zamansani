<?php
namespace ZamanSani\Admission\Core\Logging;
defined('ABSPATH') || exit;

final class Logger
{
    private string $logFile;

    public function __construct()
    {
        if (!defined('ZS_ADMISSION_PATH')) {
            throw new \RuntimeException(
                'ZamanSani Admission path is not defined.'
            );
        }

        $this->logFile = trailingslashit(ZS_ADMISSION_PATH)
            . 'logs/admission.log';
    }

    public function info(string $message, array $context = []): void
    {
        $this->write('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->write('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    private function write(
        string $level,
        string $message,
        array $context = []
    ): void {

        $directory = dirname($this->logFile);

        if (!is_dir($directory)) {
            if (!wp_mkdir_p($directory)) {
                error_log(
                    '[ZamanSani Admission] Cannot create log directory.'
                );
                return;
            }
        }

        $context = $this->sanitizeContext($context);

        $timestamp = current_time('mysql');

        $line = sprintf(
            "[%s] %s: %s",
            $timestamp,
            $level,
            $message
        );

        if (!empty($context)) {
            $json = wp_json_encode(
                $context,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            if ($json !== false) {
                $line .= ' | Context: ' . $json;
            }
        }

        $line .= PHP_EOL;

        $result = error_log($line, 3, $this->logFile);

        if (!$result) {
            error_log(
                '[ZamanSani Admission] Cannot write to log file.'
            );
        }
    }

    private function sanitizeContext(array $context): array
    {
        $sensitiveKeys = [
            'password',
            'passwd',
            'pwd',
            'token',
            'accesstoken',
            'refreshtoken',
            'secret',
            'clientsecret',
            'authorization',
            'authorizationheader',
            'apikey',
            'privatekey',
            'cardnumber',
            'cvv',
            'cvc',
        ];

        $clean = [];

        foreach ($context as $key => $value) {

            // Normalize key names.
            $normalizedKey = is_string($key)
                ? strtolower(preg_replace('/[^a-z0-9]/i', '', $key))
                : '';

            // Hide sensitive values.
            if (in_array($normalizedKey, $sensitiveKeys, true)) {
                $clean[$key] = '[REDACTED]';
                continue;
            }

            // Recursively sanitize nested arrays.
            if (is_array($value)) {
                $clean[$key] = $this->sanitizeContext($value);
                continue;
            }

            // Allow scalar values and null.
            if (is_scalar($value) || $value === null) {
                $clean[$key] = $value;
                continue;
            }

            $clean[$key] = '[UNSUPPORTED VALUE]';
        }

        return $clean;
    }
}
