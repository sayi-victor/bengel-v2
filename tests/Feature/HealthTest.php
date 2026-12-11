<?php

it('reports a healthy v1 api', function (): void {
    $this->getJson('/api/v1/health')
        ->assertOk()
        ->assertExactJson([
            'status' => 'ok',
            'message' => 'API is up and running',
            'version' => '1',
        ]);
});
