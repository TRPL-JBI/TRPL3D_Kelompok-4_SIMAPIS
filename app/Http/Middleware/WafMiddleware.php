<?php

namespace App\Http\Middleware;

use App\Models\WafLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WafMiddleware
{
    private array $rules = [
        // ── SQL Injection ─────────────────────────────────────
        'SQL Injection' => [
            'patterns' => [
                '/(\b(union|select|insert|update|delete|drop|alter|create|truncate|exec|execute)\b\s+\b(from|into|set|table|database|values)\b)/i',
                '/(\bor\b\s+\d+\s*=\s*\d+)/i',
                "/\\b(and|or)\\b\\s+['\"]\\s*=/i",
                '/--\s*$/m',
                '/\bunion\b.*\bselect\b/i',
                '/\bselect\b.*\bfrom\b.*\binformation_schema\b/i',
                '/\bsleep\s*\(\s*\d+\s*\)/i',
                '/\bbenchmark\s*\(/i',
                '/\bwaitfor\b.*\bdelay\b/i',
                "/['\"]\\s*\\b(or|and)\\b\\s+['\"]\\s*['\"]/i",
                '/\b0x[0-9a-fA-F]{6,}\b/i',
                '/\b(CHAR|CONCAT|CAST|CONVERT)\s*\(/i',
            ],
            'severity' => 'CRITICAL',
            'locations' => ['QUERY_STRING', 'REQUEST_BODY', 'REQUEST_URI'],
        ],

        // ── XSS (Cross-Site Scripting) ────────────────────────
        'XSS' => [
            'patterns' => [
                '/<script\b[^>]*>(.*?)<\/script>/is',
                "/\\bon\\w+\\s*=\\s*['\"][^'\"]*['\"]/i",
                '/javascript\s*:/i',
                '/\b(alert|confirm|prompt)\s*\(/i',
                '/<iframe\b/i',
                '/<embed\b/i',
                '/<object\b/i',
                '/<svg\b/i',
                '/onerror\s*=/i',
                '/onload\s*=/i',
                '/onclick\s*=/i',
                '/onmouseover\s*=/i',
                '/onfocus\s*=/i',
                '/onblur\s*=/i',
                '/expression\s*\(/i',
                '/\bdocument\.(cookie|write|location|domain)\b/i',
                '/\bwindow\.\w+\b/i',
                '/\beval\s*\(/i',
            ],
            'severity' => 'CRITICAL',
            'locations' => ['QUERY_STRING', 'REQUEST_BODY', 'REQUEST_URI'],
        ],

        // ── Path Traversal ────────────────────────────────────
        'Path Traversal' => [
            'patterns' => [
                '/\.\.\//',
                '/\.\.\\\\/',
                '/\.\.\%5c/i',
                '/\.\.\%2f/i',
                '/\%2e\%2e\%2f/i',
                '/\%2e\%2e\%5c/i',
                '/\betc\/passwd\b/i',
                '/\bwindows\/win\.ini\b/i',
                '/\bboot\.ini\b/i',
            ],
            'severity' => 'HIGH',
            'locations' => ['REQUEST_URI', 'QUERY_STRING'],
        ],

        // ── Command Injection ─────────────────────────────────
        'Command Injection' => [
            'patterns' => [
                '/[`$]\s*\(/',
                '/\b(cat|whoami|id|uname|ls|pwd|chmod|chown|rm\s+-rf|wget|curl)\s+/i',
                '/\|\s*\b(cat|whoami|id|sh|bash|cmd|powershell)\b/i',
                '/;\s*\b(sh|bash|cmd|powershell)\b/i',
                '/\bexec\s*\(/i',
                '/\bshell_exec\s*\(/i',
                '/\bsystem\s*\(/i',
                '/\bpassthru\s*\(/i',
                '/\bpopen\s*\(/i',
                '/\bproc_open\s*\(/i',
                '/\bassert\s*\(/i',
            ],
            'severity' => 'CRITICAL',
            'locations' => ['QUERY_STRING', 'REQUEST_BODY', 'REQUEST_URI'],
        ],

        // ── File Inclusion (LFI/RFI) ──────────────────────────
        'File Inclusion' => [
            'patterns' => [
                '/\.\.\/.*\.(php|php\d?|phtml|inc|asp|aspx|jsp|cfm)/i',
                '/\b(include|require|include_once|require_once)\s*\(/i',
                '/\b(base64_decode|gzinflate|str_rot13)\s*\(/i',
                '/\bphp:\/\/input\b/i',
                '/\bphp:\/\/filter\b/i',
                '/\bdata:\/\/\b/i',
                '/\bexpect:\/\/\b/i',
            ],
            'severity' => 'CRITICAL',
            'locations' => ['QUERY_STRING', 'REQUEST_BODY'],
        ],

        // ── Spam / Bot Detection ──────────────────────────────
        'Spam/Bot' => [
            'patterns' => [
                "/<a\\s+href\\s*=\\s*[\"'][^\"']*[\"']\\s*>/i",
                '/\[url=.*\]/i',
                '/\b(viagra|casino|buy now|click here)\b/i',
            ],
            'severity' => 'LOW',
            'locations' => ['REQUEST_BODY', 'QUERY_STRING'],
        ],

        // ── Mass Assignment / Parameter Pollution ─────────────
        'Parameter Pollution' => [
            'patterns' => [
                '/\b(admin|root|superuser|is_admin|role_id|user_level)\s*=\s*\d+/i',
                '/\[\s*\]\s*=\s*$/',
                '/\b(grant|revoke|privileges)\b/i',
            ],
            'severity' => 'MEDIUM',
            'locations' => ['REQUEST_BODY', 'QUERY_STRING'],
        ],

        // ── User-Agent / Header Anomaly ──────────────────────
        'Suspicious Header' => [
            'patterns' => [
                '/\b(sqlmap|nikto|nmap|nessus|openvas|acunetix|netsparker|wpscan)\b/i',
                '/\b(burp|zap|fiddler|postman)\s*(suite|intruder)?/i',
                '/\b(dirbuster|gobuster|wfuzz)\b/i',
                '/\bhavij\b/i',
                '/\bpython-requests\b/i',
                '/\bcurl\/\d/i',
                '/\bwget\/\d/i',
            ],
            'severity' => 'MEDIUM',
            'locations' => ['HEADER'],
        ],
    ];

    private array $excludedPaths = [
        '/up',
        '/api/*',
        '/_debugbar/*',
        '/ignition/*',
        '/telescope/*',
        '/waf/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Skip excluded paths
        if ($this->isExcluded($request->path())) {
            return $next($request);
        }

        $ip = $request->ip();
        $method = $request->method();
        $fullUrl = $request->fullUrl();
        $uri = $request->path();
        $queryString = $request->getQueryString() ?: '';
        $userAgent = $request->userAgent() ?? '';
        $userId = auth()->id();

        // Check all locations
        $uriDecoded = urldecode($uri);
        $queryDecoded = urldecode($queryString);
        $bodyRaw = $request->getContent();
        $bodyDecoded = urldecode($bodyRaw);
        $allInputs = json_encode($request->all());
        $allInputsDecoded = urldecode($allInputs);
        $headersRaw = json_encode($request->headers->all());
        $headersDecoded = urldecode($headersRaw);

        $checks = [
            'REQUEST_URI' => $uri.' '.$uriDecoded,
            'QUERY_STRING' => $queryString.' '.$queryDecoded,
            'REQUEST_BODY' => $bodyRaw.' '.$bodyDecoded.' '.$allInputs.' '.$allInputsDecoded,
            'HEADER' => $userAgent.' '.$headersRaw.' '.$headersDecoded,
        ];

        foreach ($this->rules as $attackType => $rule) {
            foreach ($rule['locations'] as $location) {
                $contentToCheck = $checks[$location] ?? '';
                if (empty(trim($contentToCheck))) {
                    continue;
                }

                foreach ($rule['patterns'] as $pattern) {
                    if (preg_match($pattern, $contentToCheck, $matches)) {
                        // Log the attack
                        $this->logAttack([
                            'ip_address' => $ip,
                            'method' => $method,
                            'full_url' => $fullUrl,
                            'uri' => $uri,
                            'query_string' => $queryString,
                            'user_agent' => $userAgent,
                            'attack_type' => $attackType,
                            'attack_pattern' => $pattern,
                            'payload' => substr($matches[0] ?? '', 0, 500),
                            'location' => $location,
                            'severity' => $rule['severity'],
                            'action_taken' => 'BLOCKED',
                            'user_id' => $userId,
                        ]);

                        // For LOW severity, only log but don't block
                        if ($rule['severity'] === 'LOW') {
                            continue;
                        }

                        // Block the request
                        if ($request->expectsJson() || $request->ajax()) {
                            return response()->json([
                                'error' => true,
                                'message' => 'Request diblokir oleh Web Application Firewall (WAF). Deteksi: '.$attackType,
                            ], 403);
                        }

                        abort(403, 'Request diblokir oleh Web Application Firewall (WAF). Deteksi: '.$attackType);
                    }
                }
            }
        }

        return $next($request);
    }

    private function isExcluded(string $path): bool
    {
        $path = ltrim($path, '/');

        foreach ($this->excludedPaths as $excluded) {
            $excluded = ltrim($excluded, '/');

            if (str_ends_with($excluded, '/*')) {
                $prefix = rtrim(substr($excluded, 0, -2), '/');
                if (str_starts_with($path, $prefix)) {
                    return true;
                }
            }
            if ($path === $excluded || str_starts_with($path, $excluded)) {
                return true;
            }
        }

        return false;
    }

    private function logAttack(array $data): void
    {
        try {
            WafLog::create($data);
        } catch (\Throwable $e) {
            // Silently fail — jangan sampai logging mengganggu aplikasi
        }
    }
}
