<?php

require_once __DIR__ . '/lib/Module.php';
foreach (['checkout', 'embed', 'timer'] as $kind) {
    $key = 'plandalf_' . $kind;
    $table = rex::getTable('module');
    $sql = rex_sql::factory();
    if ($sql->getArray("SELECT id FROM $table WHERE `key` = ?", [$key])) {
        continue;
    }
    $sql->setTable($table);
    $sql->setValue('key', $key);
    $sql->setValue('name', 'Plandalf ' . rex_i18n::msg($key) . ' - ' . rex_i18n::msg('plandalf_desc_' . $kind));
    foreach (['input', 'output'] as $action) {
        $sql->setValue($action, Plandalf\Module::source($kind, $action));
    }
    $sql->addGlobalCreateFields();
    $sql->addGlobalUpdateFields();
    $sql->insert();
    rex_module_cache::delete((int) $sql->getLastId());
}
