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

        $placeholders = [];
        $i = 0;
        $htmlMasked = preg_replace_callback('/<(script|style)\b[^>]*>.*?<\/\1>/is', function ($m) use (&$placeholders, &$i) {
            $key = '___I18N_BLOCK_'.$i.'___';
            $placeholders[$key] = $m[0];
            $i++;

            return $key;
        }, $html);

        if (! is_string($htmlMasked)) {
            return $response;
        }

        uksort($map, function ($a, $b) {
            return mb_strlen((string) $b, 'UTF-8') <=> mb_strlen((string) $a, 'UTF-8');
        });

        $search = [];
        $replace = [];
        foreach ($map as $from => $to) {
            if (! is_string($from) || $from === '' || ! is_string($to)) {
                continue;
            }
            if ($from === $to) {
                continue;
            }

            $search[] = $from;
            $replace[] = $to;
        }

        if ($search === []) {
            return $response;
        }

        $translated = str_replace($search, $replace, $htmlMasked);
        if ($placeholders !== []) {
            $translated = strtr($translated, $placeholders);
        }

        $response->setContent($translated);

        return $response;
    }
}
