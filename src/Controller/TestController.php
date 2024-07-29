<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController
{

    #[Route('/')]
    public function homepage(): Response
    {
        return new Response("hi there");
    }

    #[Route('/browse/{slug}')]
    public function browse(string $slug):Response
    {
        return new Response("hi there from browse ".$slug);
    }
}
