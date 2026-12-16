<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Empleado;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\EmpleadoFormType;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\Exception\FileException;



final class EmpleadoController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(ManagerRegistry $doctrine): Response
    {
       $repository = $doctrine->getRepository(Empleado::class);
       $empleados = $repository->findAll();
       return $this->render('empleado/index.html.twig', ['empleados' => $empleados]);
    }
    
    #[Route('/empleado/nuevo', name: 'nuevo')]
    public function nuevo(ManagerRegistry $doctrine, Request $request)
    {
        $empleado = new empleado();
        $formulario = $this->createForm(empleadoFormType::class, $empleado);
        $formulario->handleRequest($request);

        if ($formulario->isSubmitted() && $formulario->isValid()) {
            $foto = $formulario->get('file')->getData();
            if ($foto) {
                $originalFilename = pathinfo($foto->getClientOriginalName(), PATHINFO_FILENAME);
                // El Slugger hace que el nombre del archivo sea seguro en cuanto a 
                // caracteres especiales como espacios o acentos
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$foto->guessExtension();

                // El servidor almacena el archivo en un directorio temporal y
                // debemos moverlo a su ubicación definitiva, dentro de una ruta que
                // hemos definido en los parámetros de configuración (services.yaml)
                // y que debe existir previamente dentro de la carpeta `public` proyecto
                try {

                    // Primero lo movemos al directorio de imágenes
                    $foto->move(
                        $this->getParameter('images_directory'), $newFilename
                    );
                    $filesystem = new Filesystem();
                    // Y ahora lo duplicamos en el directorio de portfolio
                    $filesystem->copy(
                        $this->getParameter('images_directory') . '/'. $newFilename, 
                        $this->getParameter('portfolio_directory') . '/'.  $newFilename, true);

                } catch (FileException $e) {
                    return new Response("Error al subir el archivo: " . $e->getMessage());
                }

                // asignamos el nombre del archivo, que se llama `file`, a la entidad Image
                $image->setFile($newFilename);
            }
            $empleado = $formulario->getData();
            $entityManager = $doctrine->getManager();
            $entityManager->persist($empleado);
            $entityManager->flush();
            return $this->redirectToRoute('ficha', ["codigo" => $empleado->getId()]);
    
        }
        return $this->render('empleado/nuevo.html.twig', array('formulario' => $formulario->createView()));
    }

    #[Route ('/empleado/{id', name: 'ficha_empleado')]
    public function ficha(ManagerRegistry $doctrine, int $id): Response
    {
        $entityManager = $doctrine->getManager();
        $empleado = $entityManager->find(Empleado::class, $id);

        if (!empleado){
            throw $this->createNotFoundException('Empleado no encontrado');
        }

        return $this->render('empleado/ficha_empleado.html.twig', ['empleado'=>$empleado]);
    }
}
