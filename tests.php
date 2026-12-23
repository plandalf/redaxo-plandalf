<?php

use Plandalf\Markup;
use Plandalf\Module;

require 'lib/Markup.php';
require 'lib/Module.php';

function check(bool $ok): void
{
    if (!$ok) {
        throw new RuntimeException('Failure at line ' . debug_backtrace()[0]['line']);
    }
}
class rex_i18n
{
    public static array $words;
    public static function msg($key) { return rex_escape(self::$words[$key] ?? throw new Exception($key)); }
}
function rex_escape($s) { return htmlspecialchars($s, ENT_QUOTES); }
foreach (glob('lang/*.lang') as $file) {
    rex_i18n::$words = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        [$k, $v] = explode(' = ', $line);
        rex_i18n::$words[$k] = $v;
    }
    foreach (['checkout', 'embed', 'timer'] as $kind) {
        foreach (['input', 'output'] as $action) {
            $source = preg_replace('/REX_VALUE\[\d+ output=html\]/', "''", Module::source($kind, $action));
            token_get_all($source, TOKEN_PARSE);
            if ($action === 'input') {
                ob_start();
                eval('?>' . $source);
                check(str_contains(ob_get_clean(), 'REX_INPUT_VALUE['));
            }
        }
    }
}
$host = 'shop.plandalf.dev';
$args = ['link'=>'https://example.org/x/a-b_1/?q=x','label'=>'<script>', 'class'=>'" onclick="', 'timer'=>'abc'];
$html = Markup::render('checkout', $args, 'test') . Markup::render('embed', $args) . Markup::render('timer', $args);
foreach (['present="a-b_1"', 'mode="test"', 'mount="a-b_1"', 'promo="abc"', '&lt;script&gt;', 'apply-promo="abc"'] as $part) {
    check(str_contains($html, $part));
}
check(!str_contains($html, '" onclick='));
$page = Markup::script($html, $host, false);
check(substr_count($page, 'sdk.js') === 1 && Markup::script($page, $host, true) === $page);
check(Markup::script('plain', $host, false) === 'plain');
check(str_contains(Markup::script('plain', $host, true), 'script async'));
foreach (['evil.org','x.plandalf.dev.evil','a".plandalf.dev','-x.plandalf.dev','plandalf.dev'] as $bad) {
    check(!Markup::host($bad));
}
foreach (['', '../x', 'a"', 'https://x/'] as $bad) {
    check(Markup::render('checkout', ['link'=>$bad]) === '');
    check(Markup::render('timer', ['timer'=>$bad]) === '');
}
echo "OK\n";
