<?php

if (!rex::isBackend()) {
    rex_extension::register('OUTPUT_FILTER', static function (rex_extension_point $ep) {
        return Plandalf\Markup::script($ep->getSubject(), rex_config::get('plandalf', 'host', 'admin.plandalf.dev'), (bool) rex_config::get('plandalf', 'always'));
    });
}
