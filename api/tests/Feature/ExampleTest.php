<?php

test('the home page redirects to the api docs', function () {
    $response = $this->get('/');

    $response->assertRedirect('/api-docs');
});
