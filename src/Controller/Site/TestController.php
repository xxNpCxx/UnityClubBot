<?php

namespace App\Controller\Site;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController extends AbstractController
{

    #[Route('/')]
    public function homepage(): Response
    {
        return $this->render('home/welcome.twig',[
            'title' => ' Юнити клаб - клуб друзей'
        ]);
    }

    #[Route('/browse/{slug}')]
    public function browse(string $slug):Response
    {
        return new Response("hi there from browse ".$slug);
    }

    #[Route('/test/twig')]
    public function twig():Response{
        return $this->render('test/twig.html.twig',[
            'title' => 'Test twig title param'
        ]);
    }
}
