<?php

use function Pest\Laravel\actingAs;

it('lists the panels in the order passed to panels()', function () {
    actingAs(userWithAccessTo(['admin', 'app']));

    expect(array_keys(panelSwitch()->panels(['app', 'admin'])->getPanels()))->toBe(['app', 'admin']);
});

it('skips a listed panel the user cannot access', function () {
    actingAs(userWithAccessTo(['admin']));

    expect(array_keys(panelSwitch()->panels(['admin', 'app'])->getPanels()))->toBe(['admin']);
});

it('throws for a panel id that is not registered', function () {
    actingAs(userWithAccessTo(['admin', 'app']));

    panelSwitch()->panels(['admin', 'missing'])->getPanels();
})->throws(InvalidArgumentException::class);
