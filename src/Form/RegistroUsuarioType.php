<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class RegistroUsuarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name',TextType::class, [
                'label' => 'Nombre',
                'attr' => ['placeholder' => 'Nombre'],
                'required' => true,
            ])
            ->add('apellido',TextType::class, [
                'label' => 'Apellido',
                'attr' => ['placeholder' => 'Apellido'],
                'required' => false,
            ])
            ->add('email',EmailType::class, [
                'label' => 'Email',
                'attr' => ['placeholder' => 'Email'],
                'required' => true,
            ])
            ->add('usuario',TextType::class, [
                'label' => 'Nombre de usuario',
                'attr' => ['placeholder' => 'Nombre de usuario'],
                'required' => false,
            ])
            ->add('clave',PasswordType::class, [
                'label' => 'Password',
                'attr' => ['placeholder' => 'Password'],
                'required' => true,
            ])
            ->add('clave2',PasswordType::class, [
                'label' => 'Confirmar Password',
                'attr' => ['placeholder' => 'Confirmar Password'],
                'required' => true,
            ])
            ->add('aceptaCondiciones',CheckboxType::class, [
                'label' => 'Acepto condiciones',
                'attr' => ['placeholder' => 'Acepto condiciones'],
                'required' => true,
                'mapped' => false,
            ]);



    }
}
