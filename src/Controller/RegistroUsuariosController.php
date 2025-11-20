<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormTypeInterface;
use App\Form\RegistroUsuarioType;



final class RegistroUsuariosController extends AbstractController
{
    protected $requestStack;

    public function index(Request $request, RequestStack $requestStack): Response
    {
        $this->requestStack = $requestStack;

        $form = $this->createForm(RegistroUsuarioType::class);

        $form->handleRequest($request);


//        nombre, apellidos, email, usuario, contraseña y repetición de contraseña, y un checkbox para
//        aceptar las condiciones


        if ($form->isSubmitted() && $form->isValid()) {
            // Obtener los datos enviados
            $data = $form->getData();
            $name=$data['nombre'];
            $apellido=$data['apellido'];
            $email = $data['email'];
            $usuario = $data['username'];
            $clave = $data['password'];
            $clave2 = $data['password2'];
            $aceptaCondiciones = $data['aceptaCondiciones'];


        }

        return $this->render('registro_usuarios/index.html.twig', [
            'form'=> $form->createview(),
        ]);
    }
}
