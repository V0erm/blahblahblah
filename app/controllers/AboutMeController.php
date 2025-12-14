<?php

namespace Classes\Controllers;

use Ramsey\Uuid\Uuid;

class AboutMeController
{
    /**
     * Show "About Me" page
     *
     * This endpoint renders the About Me page.
     * It prepares a user info array and passes it to the view.
     *
     * @route GET /aboutme
     * @response 200 HTML page (aboutme.php)
     * 
     * @return void
     */
    public function show(): void
    {
        $data = [
            'id' => Uuid::uuid4()->toString(),
            'name' => 'R0gv1',
            'age' => '19',
            'favgames' => 'Half Life 2, WoW, Resident Evil 2 remake',
            'description' => 'thats the text desc of my about-me page.'
        ];

        // making it available to the view
        extract($data);

        require __DIR__ . '/../views/aboutme.php';
    }
}
