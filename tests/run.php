<?php

use Grav\Plugin\PlandalfElements as Elements;

if (PHP_SAPI !== 'cli') {
    exit;
}
require dirname(__DIR__) . '/Elements.php';

$count = 0;
function check(bool $ok, string $message): void
{
    global $count;
    if (!$ok) {
        throw new RuntimeException($message);
    }
    ++$count;
}

$button = Elements::expand('<p>[plandalf-checkout slug="a" label="A &amp; B" class="" frame="bad" mode="bad"]</p>', 'test');
check($button === '<button type="button" data-plandalf-present="a" data-plandalf-mode="test" data-plandalf-frame="modal">A &amp; B</button>', 'Button fallback');
check(Elements::expand('<p>[plandalf-embed slug=a mode=test]</p>', 'live') === '<div data-plandalf-mount="a" data-plandalf-mode="test"></div>', 'Embed');
check(Elements::expand("<p>[plandalf-timer slug='x' frame=bad]</p>", 'live') === '<div data-plandalf-promo="x" data-plandalf-frame="inline"></div>', 'Timer');
check(Elements::render('checkout', [], 'live') === '', 'Missing slug');
$sample = '<pre><code>[plandalf-timer slug=x]</code></pre>';
check(Elements::expand($sample, 'test') === $sample, 'Example');
foreach (['slug', 'class', 'label', 'size', 'timer'] as $field) {
    $html = Elements::render('checkout', [$field => '"><img>', 'offer' => 'x'], 'live');
    check(strpos($html, '&quot;&gt;&lt;img&gt;') !== false, $field);
}
$page = '<body>' . $button . '</body>';
foreach (['', 'plandalf.dev', '.plandalf.dev', 'shop.plandalf.dev.evil', 'shop.plandalf.dev/', 'a.b.plandalf.dev', 'https://shop.plandalf.dev', "x.plandalf.dev\n"] as $bad) {
    check(Elements::load($page, ['host' => $bad]) === $page, 'Host ' . $bad);
}
$empty = '<body></body>';
check(Elements::load($empty, []) === $empty, 'Opt in');
$loaded = Elements::load($empty, ['sitewide' => true, 'host' => 'shop.plandalf.dev']);
check(strpos($loaded, '<script async src="https://shop.plandalf.dev/js/plandalf-sdk.js"></script>') !== false, 'Sitewide');
check(Elements::load($page, []) !== $page, 'Conditional');
check(Elements::load(Elements::load($page, []), []) === Elements::load($page, []), 'Once');

foreach (array_slice($argv, 1) as $url) {
    foreach (['/', '/twig', '/typography', '/'] as $route) {
        $html = file_get_contents($url . $route);
        check($html !== false && strpos($html, '<title>') !== false, $route);
        $expected = $route === '/typography' ? 0 : 1;
        foreach (['data-plandalf-present=', 'data-plandalf-mount=', 'data-plandalf-promo=', '<script async src="https://admin.plandalf.dev/js/plandalf-sdk.js"'] as $tag) {
            check(substr_count($html, $tag) === $expected, "$url$route $tag");
        }
    }
}
echo "$count checks passed\n";
