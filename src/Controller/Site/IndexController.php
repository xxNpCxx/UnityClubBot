<?php

namespace App\Controller\Site;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{

    #[Route('/')]
    public function homepage(): Response
    {
        return $this->render('home/welcome.twig',[
            'title' => ' Юнити клаб - клуб друзей'
        ]);
    }
}
