<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

use App\Entity\Empleado;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\EmpleadoFormType;



final class EmpleadoController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(ManageRegistry $doctrine): Response
    {
       $repository = $doctrine->getRepository (Empleado::class);
       $empleados = $repositorio->findAll();
       return $this->render('empleado/index.html.twig', ['empleado' => $empleados]);
}
    
    #[Route('/empleado/nuevo', name: 'nuevo')]
    public function nuevo(ManagerRegistry $doctrine, Request $request)
    {
        $empleado = new empleado();
        $formulario = $this->createForm(empleadoFormType::class, $empleado);
        $formulario->handleRequest($request);

        if ($formulario->isSubmitted() && $formulario->isValid()) {
            $empleado = $formulario->getData();
            $entityManager = $doctrine->getManager();
            $entityManager->persist($empleado);
            $entityManager->flush();
            return $this->redirectToRoute('ficha', ["codigo" => $empleado->getId()]);
        }
        return $this->render('nuevo.html.twig', array('formulario' => $formulario->createView()));
    }

    #[Route ('/empleado/{id', name: 'ficha_empleado')]
    public function ficha(ManagerRegistry $doctrine, int $id): Response
    {
        $entityManager = $doctrine->getManager();
        $empleado = $entityManager->find(Empleado::class, $id);

        if (!empleado){
            throw $this->createNotFoundException('Empleado no encontrado');
        }

        return $this->render('ficha_empleado.html.twig', ['empleado'=>$empleado]);
    }
}
