<?php

namespace Grav\Plugin;

final class PlandalfElements
{
    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function render(string $type, array $options, $default): string
    {
        $options = array_map('trim', array_filter($options, 'is_string'));
        $slug = $options['slug'] ?? $options['offer'] ?? '';
        if ($slug === '') {
            return '';
        }

        $mode = $options['mode'] ?? '';
        if (!in_array($mode, ['live', 'test'], true)) {
            $mode = $default === 'test' ? 'test' : 'live';
        }
        $frame = $options['frame'] ?? '';
        switch ($type) {
            case 'checkout':
                $attrs = [
                    'class' => $options['class'] ?? 'button',
                    'data-plandalf-present' => $slug,
                    'data-plandalf-mode' => $mode,
                    'data-plandalf-frame' => in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ? $frame : 'modal',
                    'data-plandalf-size' => $options['size'] ?? '',
                    'data-plandalf-apply-promo' => $options['timer'] ?? $options['promo'] ?? '',
                ];
                break;
            case 'embed':
                $attrs = ['data-plandalf-mount' => $slug, 'data-plandalf-mode' => $mode];
                break;
            case 'timer':
                $attrs = [
                    'data-plandalf-promo' => $slug,
                    'data-plandalf-frame' => in_array($frame, ['inline', 'bar', 'banner'], true) ? $frame : 'inline',
                ];
                break;
            default:
                return '';
        }

        $html = '';
        foreach ($attrs as $name => $value) {
            if ($value !== '') {
                $html .= ' ' . $name . '="' . self::escape($value) . '"';
            }
        }
        if ($type === 'checkout') {
            return '<button type="button"' . $html . '>' . self::escape($options['label'] ?? 'Buy now') . '</button>';
        }
        return '<div' . $html . '></div>';
    }

    public static function expand(string $html, $default): string
    {
        // Match only complete Markdown paragraphs. Leave code samples alone.
        return preg_replace_callback(
            '~<p>\s*\[plandalf-(checkout|embed|timer)\s+([^\]<>]+)\]\s*</p>~',
            static function (array $match) use ($default): string {
                $args = html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $options = [];
                $offset = 0;
                while (preg_match('~\G\s*([a-z]+)=(?:"([^"]*)"|\'([^\']*)\'|([^\s"\']+))(?=\s|$)~', $args, $pair, 0, $offset)) {
                    $options[$pair[1]] = end($pair);
                    $offset += strlen($pair[0]);
                }
                return trim(substr($args, $offset)) === '' ? self::render($match[1], $options, $default) : $match[0];
            },
            $html
        ) ?? $html;
    }

    public static function load(string $html, array $config): string
    {
        $host = $config['host'] ?? 'admin.plandalf.dev';
        $end = strripos($html, '</body>');
        if ($end === false || !is_string($host) || !preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.plandalf\.dev$/D', $host)) {
            return $html;
        }
        if (empty($config['sitewide']) && !preg_match('/<(?:button|div)\b[^>]*\sdata-plandalf-(?:present|mount|promo)="/i', $html)) {
            return $html;
        }
        $src = 'https://' . self::escape($host) . '/js/plandalf-sdk.js';
        if (preg_match('~<script\b[^>]*\bsrc=["\']' . preg_quote($src, '~') . '["\']~i', $html)) {
            return $html;
        }
        return substr_replace($html, '<script async src="' . $src . '"></script>' . "\n", $end, 0);
    }
}
