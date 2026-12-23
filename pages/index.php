<?php

use Plandalf\Markup;
use Plandalf\Module;

if (!rex::getUser()?->isAdmin()) {
    return;
}
$token = rex_csrf_token::factory('plandalf');
if ('POST' === $_SERVER['REQUEST_METHOD']) {
    $host = strtolower(trim(rex_post('host', 'string')));
    $mode = rex_post('default_mode', 'string');
    if (!$token->isValid()) {
        echo rex_view::error(rex_i18n::msg('csrf_token_invalid'));
    } elseif (!Markup::host($host) || !isset(Markup::MODES[$mode])) {
        echo rex_view::error(Module::t('error'));
    } else {
        rex_config::set('plandalf', ['host' => $host, 'mode' => $mode, 'always' => rex_post('always', 'int') === 1]);
        echo rex_view::success(Module::t('saved'));
    }
}
echo rex_view::title('Plandalf');
echo '<form method="post">' . $token->getHiddenField();
Module::field('host', rex_config::get('plandalf', 'host', 'admin.plandalf.dev'));
echo '<p>' . Module::t('help') . '</p>';
Module::field('default_mode', rex_config::get('plandalf', 'mode', 'live'), Markup::MODES, 'mode');
echo '<p>' . Module::t('hint') . '</p>';
echo '<label><input type="checkbox" name="always" value="1"' . (rex_config::get('plandalf', 'always') ? ' checked' : '') . '> ' . Module::t('always') . '</label>';
echo '<p><button class="btn btn-primary">' . Module::t('save') . '</button></p></form>';
