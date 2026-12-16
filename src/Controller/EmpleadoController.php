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
    #[Route('/empleado', name: 'app_empleado')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/EmpleadoController.php',
        ]);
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
            return $this->redirectToRoute('empleado', ["codigo" => $empleado->getId()]);
        }
        return $this->render('nuevo.html.twig', array('formulario' => $formulario->createView()));
    }
}
