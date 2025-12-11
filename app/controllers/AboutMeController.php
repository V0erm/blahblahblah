<?php

namespace Classes;
namespace Classes\Controllers;

use Ramsey\Uuid\Uuid;

/**
 * controllet for the 'about me' page.
 *
 * this controller prepares and passes data to the 'aboutme.php'
 * where info displays to the user.
 */
class AboutMeController
{
    /**
     * renders the 'About Me' page
     * 
     * this function prepares data about the user and makes it available to the view,
     * then, it load the template (aboutme.php),
     * which displays the page to the user.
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