
<?php

test('the application redirects guests to students', function () {
    $response = $this->get('/');

    $response->assertRedirect('/students');
});
