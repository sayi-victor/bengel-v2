<?php

test('web requests return not found', function (string $path) {
    $this->get($path)->assertNotFound();
})->with(['/', '/dashboard', '/home']);
