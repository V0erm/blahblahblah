<?php

namespace Classes\Controllers;

use Ramsey\Uuid\Uuid;


/**
 * @OA\Info(
 *     title="My API",
 *     version="1.0.0",
 *     description="API documentation for my site"
 * )
 */

/**
 * @OA\Schema(
 *     schema="AboutMe",
 *     type="object",
 *     title="AboutMe",
 *     required={"id", "name", "age", "favgames", "description"},
 *     @OA\Property(property="id", type="string", description="Unique ID"),
 *     @OA\Property(property="name", type="string", description="User name"),
 *     @OA\Property(property="age", type="string", description="User age"),
 *     @OA\Property(property="favgames", type="string", description="Favorite games"),
 *     @OA\Property(property="description", type="string", description="About me description")
 * )
 */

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