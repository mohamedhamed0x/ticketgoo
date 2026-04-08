<?php

test('parses legacy stadium map areas', function () {
    $svg = file_get_contents(__DIR__ . '/../Fixtures/legacy-map.svg');

    $doc = new DOMDocument();
    $doc->loadXML($svg);
    $xpath = new DOMXPath($doc);
    $xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');
    $groups = $xpath->query('//svg:g[@class="section" or @id or @data-name]');
    $areas = [];
    foreach ($groups as $g) {
        $id = $g->getAttribute('data-id') ?: $g->getAttribute('id') ?: $g->getAttribute('data-name');
        $labelNode = $xpath->query('.//svg:text', $g)->item(0);
        $label = $labelNode ? trim($labelNode->textContent) : null;
        $label = $label ?: $g->getAttribute('data-name') ?: $g->getAttribute('id');
        if ($id && $label) {
            if (!$g->hasAttribute('data-id')) {
                $g->setAttribute('data-id', $id);
            }
            $areas[$id] = $label;
        }
    }

    expect($areas)->toBe(['A1' => 'A1', 'B2' => 'B2']);
});

test('parses new stadium map areas', function () {
    $svg = file_get_contents(__DIR__ . '/../Fixtures/new-map.svg');

    $doc = new DOMDocument();
    $doc->loadXML($svg);
    $xpath = new DOMXPath($doc);
    $xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');
    $groups = $xpath->query('//svg:g[@class="section" or @id or @data-name]');
    $areas = [];
    foreach ($groups as $g) {
        $id = $g->getAttribute('data-id') ?: $g->getAttribute('id') ?: $g->getAttribute('data-name');
        $labelNode = $xpath->query('.//svg:text', $g)->item(0);
        $label = $labelNode ? trim($labelNode->textContent) : null;
        $label = $label ?: $g->getAttribute('data-name') ?: $g->getAttribute('id');
        if ($id && $label) {
            if (!$g->hasAttribute('data-id')) {
                $g->setAttribute('data-id', $id);
            }
            $areas[$id] = $label;
        }
    }

    expect($areas)->toBe(['C3' => 'C3', 'D4' => 'D4']);
});

