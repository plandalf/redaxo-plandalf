<?php

namespace Plandalf;

final class Module
{
    private const FIELDS = ['link', 'label', 'frame', 'size', 'align', 'class', 'timer', 'mode'];

    public static function source(string $kind, string $action): string
    {
        $args = [];
        foreach (self::FIELDS as $i => $key) {
            $args[] = "'$key' => REX_VALUE[" . ($i + 1) . ' output=html]';
        }
        return "<?php if (class_exists(\\Plandalf\\Module::class)) { \\Plandalf\\Module::$action('$kind', [" . implode(', ', $args) . ']); } ?>';
    }

    public static function t(string $key): string
    {
        return \rex_i18n::msg('plandalf_' . $key);
    }

    public static function field(string $key, string $value, array $options = [], ?string $label = null): void
    {
        $index = array_search($key, self::FIELDS, true);
        $name = false === $index ? $key : 'REX_INPUT_VALUE[' . ($index + 1) . ']';
        $title = self::t($label ?? $key);
        echo '<div class="form-group"><label style="display:block">' . $title;
        if ($options) {
            echo '<select class="form-control" style="font-weight:normal" name="' . $name . '">';
            foreach ($options as $id => $_) {
                echo '<option value="' . rex_escape($id) . '"' . ($id === $value ? ' selected' : '') . '>' . self::t($id ?: 'default') . '</option>';
            }
            echo '</select>';
        } else {
            echo '<input class="form-control" style="font-weight:normal" name="' . $name . '" value="' . rex_escape($value) . '">';
        }
        echo '</label></div>';
    }

    public static function input(string $kind, array $a): void
    {
        if ('timer' !== $kind) {
            self::field('link', $a['link']);
        }
        if ('checkout' === $kind) {
            self::field('label', $a['label'] ?: self::t('buy'));
            self::field('frame', $a['frame'], Markup::OPEN, 'open');
            self::field('size', $a['size'], Markup::SIZE);
            self::field('align', $a['align'], Markup::ALIGN);
            self::field('class', $a['class'] ?: 'plandalf-buy');
            echo self::t('optional');
        }
        if ('embed' !== $kind) {
            self::field('timer', $a['timer'], [], 'slug');
            echo '<p>' . self::t('help') . '</p>';
        }
        if ('timer' === $kind) {
            self::field('frame', $a['frame'], Markup::SHOW, 'show');
        } else {
            self::field('mode', $a['mode'], ['' => ''] + Markup::MODES);
            echo '<p>' . self::t('hint') . '</p>';
        }
    }

    public static function output(string $kind, array $args): void
    {
        $host = \rex_config::get('plandalf', 'host', 'admin.plandalf.dev');
        $html = Markup::host($host) ? Markup::render($kind, $args, \rex_config::get('plandalf', 'mode')) : '';
        echo $html ?: (\rex::isBackend() ? self::t('invalid') : '');
    }
}
