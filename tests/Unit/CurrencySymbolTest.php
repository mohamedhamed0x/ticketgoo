<?php

it('returns correct symbol for USD', function () {
    expect(currency_symbol('USD'))->toBe('$');
});

it('returns correct symbol for EUR', function () {
    expect(currency_symbol('EUR'))->toBe('€');
});

it('returns correct symbol for GBP', function () {
    expect(currency_symbol('GBP'))->toBe('£');
});

it('returns empty string when code is unknown', function () {
    expect(currency_symbol('JPY'))->toBe('');
});
