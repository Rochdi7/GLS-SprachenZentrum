<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Blade prints the text that sits between a child view's directives
 * (@extends, @php, @section…) before the layout, so HTML pages started with
 * blank lines (and a UTF-8 BOM) ahead of <!doctype html>. SEO checkers flag
 * this ("Doctype is not in the first line"). Strip that leading whitespace
 * from HTML responses only; downloads and streams are left untouched.
 */
class TrimLeadingHtmlWhitespace
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse) {
            return $response;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();

        if (! is_string($content) || $content === '') {
            return $response;
        }

        $trimmed = preg_replace('/^(?:\xEF\xBB\xBF|\s)+/', '', $content);

        if (is_string($trimmed) && $trimmed !== $content) {
            $response->setContent($trimmed);

            if ($response->headers->has('Content-Length')) {
                $response->headers->set('Content-Length', (string) strlen($trimmed));
            }
        }

        return $response;
    }
}
