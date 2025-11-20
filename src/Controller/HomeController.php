<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{

    public function index(SessionInterface $session): Response
    {
        // 1. Obtener el valor de la sesión
        $username = $session->get('username');

        // 2. Comprobar si existe (el valor por defecto es null si no existe)
        if ($username !== null) {
            // El usuario ha iniciado sesión
            $mensaje = "¡Bienvenido de nuevo, " . $username . "!";
        } else {
            // El usuario NO ha iniciado sesión
            $mensaje = "Debes iniciar sesión para ver esta página.";

            // Opcional: Redirigir al login
            $this->addFlash('warning', $mensaje);

            return $this->render('login/index.html.twig', [

            ]);
        }
        return $this->render('home/index.html.twig', [
            'mensaje' => $mensaje,
        ]);

    }
}
