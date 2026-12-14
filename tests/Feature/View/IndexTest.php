<?php

it('can render', function () {
    $contents = $this->view('index', [
        //
    ]);

    $contents->assertSee('');
});
