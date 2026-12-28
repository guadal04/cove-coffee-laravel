<?php

test('the admin dashboard renders sample data successfully', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Cove Coffee');
    $response->assertSee('Total Sales');
    $response->assertSee('Recent Orders');
    $response->assertSee('Popular Products');
    $response->assertSee('Sample data');
});
