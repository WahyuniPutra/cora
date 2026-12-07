<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TranslateHtmlResponse
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response instanceof Response) {
            return $response;
        }

        $contentType = $response->headers->get('Content-Type', '');
        if (! is_string($contentType) || stripos($contentType, 'text/html') === false) {
            return $response;
        }

        $locale = app()->getLocale();
        if (! is_string($locale) || $locale === '' || $locale === 'id') {
            return $response;
        }

        $jsonPath = base_path('lang'.DIRECTORY_SEPARATOR.$locale.'.json');
        if (! is_string($jsonPath) || ! file_exists($jsonPath)) {
            return $response;
        }

        $raw = file_get_contents($jsonPath);
        if (! is_string($raw) || trim($raw) === '') {
            return $response;
        }

        $map = json_decode($raw, true);
        if (! is_array($map) || $map === []) {
            return $response;
        }

        $html = $response->getContent();
        if (! is_string($html) || $html === '') {
            return $response;
        }

        // Mask <script>, <style>, and <textarea> contents so code and user-entered values are never altered
        $placeholders = [];
        $i = 0;
        $htmlMasked = preg_replace_callback('/<(script|style|textarea)\b[^>]*>.*?<\/\1>/is', function ($m) use (&$placeholders, &$i) {
            // Still translate placeholder attribute on <textarea ...> opening tag if present
            $full = $m[0];
            $key = '___I18N_BLOCK_'.$i.'___';
            $placeholders[$key] = $full;
            $i++;

            return $key;
        }, $html);

        if (! is_string($htmlMasked)) {
            return $response;
        }

        // Build normalized dictionary (longest keys first; ignore keys with :placeholders)
        $cleanMap = [];
        foreach ($map as $from => $to) {
            if (! is_string($from) || $from === '' || ! is_string($to) || $from === $to) {
                continue;
            }
            // Skip Laravel parameterized strings (e.g. ":name", ":time") since those are translated via __()
            if (preg_match('/:[a-z_]+/', $from)) {
                continue;
            }
            $cleanMap[$from] = $to;

            // Also map HTML-escaped ampersand variant so "A & B" matches "A &amp; B" in Blade output
            if (str_contains($from, '&') && ! str_contains($from, '&amp;')) {
                $escapedFrom = str_replace('&', '&amp;', $from);
                $escapedTo = str_contains($to, '&amp;') ? $to : str_replace('&', '&amp;', $to);
                if (! isset($cleanMap[$escapedFrom])) {
                    $cleanMap[$escapedFrom] = $escapedTo;
                }
            }
        }

        if ($cleanMap === []) {
            return $response;
        }

        uksort($cleanMap, function ($a, $b) {
            return mb_strlen((string) $b, 'UTF-8') <=> mb_strlen((string) $a, 'UTF-8');
        });

        // Split HTML into tags (<...>) and text nodes so we never corrupt tag/class/url names
        $parts = preg_split('/(<[^>]+>)/s', $htmlMasked, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            return $response;
        }

        $regexChunks = $this->buildWordSafeRegexChunks(array_keys($cleanMap));

        foreach ($parts as $idx => $part) {
            if ($part === '') {
                continue;
            }

            if ($part[0] === '<') {
                // Only translate user-facing HTML attributes (placeholder, title, aria-label)
                $parts[$idx] = preg_replace_callback(
                    '/\b(placeholder|title|aria-label)=(["\'])(.*?)\2/is',
                    function ($attrMatch) use ($regexChunks, $cleanMap) {
                        $attrValue = $attrMatch[3];
                        $translatedVal = $this->applyTranslation($attrValue, $regexChunks, $cleanMap);

                        return $attrMatch[1].'='.$attrMatch[2].$translatedVal.$attrMatch[2];
                    },
                    $part
                ) ?? $part;
            } else {
                $parts[$idx] = $this->applyTranslation($part, $regexChunks, $cleanMap);
            }
        }

        $translated = implode('', $parts);

        // Also translate placeholder/title attributes on masked <textarea ...> opening tags
        foreach ($placeholders as $key => $block) {
            if (stripos($block, '<textarea') === 0) {
                $placeholders[$key] = preg_replace_callback(
                    '/^<textarea\b[^>]*>/is',
                    function ($openTagMatch) use ($regexChunks, $cleanMap) {
                        return preg_replace_callback(
                            '/\b(placeholder|title|aria-label)=(["\'])(.*?)\2/is',
                            function ($attrMatch) use ($regexChunks, $cleanMap) {
                                $translatedVal = $this->applyTranslation($attrMatch[3], $regexChunks, $cleanMap);

                                return $attrMatch[1].'='.$attrMatch[2].$translatedVal.$attrMatch[2];
                            },
                            $openTagMatch[0]
                        ) ?? $openTagMatch[0];
                    },
                    $block
                ) ?? $block;
            }
        }

        if ($placeholders !== []) {
            $translated = strtr($translated, $placeholders);
        }

        $response->setContent($translated);

        return $response;
    }

    /**
     * Build word-boundary-safe regex chunks so partial words (e.g. "Profil" inside "Profile")
     * are NEVER matched, and each chunk runs in a single pass.
     *
     * @param  array<int, string>  $keys
     * @return array<int, string>
     */
    protected function buildWordSafeRegexChunks(array $keys): array
    {
        $chunks = [];
        $current = [];
        $currentLen = 0;

        foreach ($keys as $key) {
            // Skip keys that contain HTML tags (those are matched via Blade __() directly)
            if (str_contains($key, '<')) {
                continue;
            }

            $quoted = preg_quote($key, '/');
            $startsWord = (bool) preg_match('/^[\p{L}\p{N}_]/u', $key);
            $endsWord = (bool) preg_match('/[\p{L}\p{N}_]$/u', $key);

            $pattern = ($startsWord ? '(?<![\p{L}\p{N}_])' : '')
                .$quoted
                .($endsWord ? '(?![\p{L}\p{N}_])' : '');

            $len = strlen($pattern) + 1;
            if ($current !== [] && ($currentLen + $len) > 12000) {
                $chunks[] = '/(?:'.implode('|', $current).')/u';
                $current = [];
                $currentLen = 0;
            }

            $current[] = $pattern;
            $currentLen += $len;
        }

        if ($current !== []) {
            $chunks[] = '/(?:'.implode('|', $current).')/u';
        }

        return $chunks;
    }

    /**
     * Apply single-pass replacement per text segment, protecting already-replaced spans
     * with temporary tokens so earlier translations are never double-translated by later chunks.
     *
     * @param  array<int, string>  $regexChunks
     * @param  array<string, string>  $cleanMap
     */
    protected function applyTranslation(string $text, array $regexChunks, array $cleanMap): string
    {
        if (trim($text) === '') {
            return $text;
        }

        $tokens = [];
        $tokenIdx = 0;
        $working = $text;

        foreach ($regexChunks as $regex) {
            $result = preg_replace_callback($regex, function ($m) use ($cleanMap, &$tokens, &$tokenIdx) {
                $matched = $m[0];
                if (! isset($cleanMap[$matched])) {
                    return $matched;
                }
                $token = "\x01I18N_T{$tokenIdx}\x02";
                $tokens[$token] = $cleanMap[$matched];
                $tokenIdx++;

                return $token;
            }, $working);

            if (is_string($result)) {
                $working = $result;
            }
        }

        return $tokens !== [] ? strtr($working, $tokens) : $working;
    }
}
