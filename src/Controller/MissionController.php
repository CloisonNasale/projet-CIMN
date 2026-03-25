<?php

namespace App\Controller;

use App\Entity\Mission;
use App\Form\MissionType;
use App\Repository\MissionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/mission')]
class MissionController extends AbstractController
{
    #[Route('/', name: 'mission_index')]
    public function index(MissionRepository $missionRepository): Response
    {
        $missions = $missionRepository->findAll();

        return $this->render('mission/index.html.twig', [
            'missions' => $missions,
        ]);
    }

    #[Route('/nouvelle', name: 'mission_nouvelle')]
    public function nouvelle(Request $request, EntityManagerInterface $entityManager): Response
    {
        $mission = new Mission();
        $formulaire = $this->createForm(MissionType::class, $mission);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->persist($mission);
            $entityManager->flush();

            $this->addFlash('success', 'Mission créée avec succès');
            return $this->redirectToRoute('mission_index');
        }

        return $this->render('mission/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Nouvelle mission'
        ]);
    }

    #[Route('/{id}/modifier', name: 'mission_modifier')]
    public function modifier(Request $request, Mission $mission, EntityManagerInterface $entityManager): Response
    {
        $formulaire = $this->createForm(MissionType::class, $mission);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Mission modifiée avec succès');
            return $this->redirectToRoute('mission_index');
        }

        return $this->render('mission/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Modifier la mission'
        ]);
    }

    #[Route('/{id}/supprimer', name: 'mission_supprimer', methods: ['POST'])]
    public function supprimer(Request $request, Mission $mission, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $mission->getIdMission(), $request->request->get('_token'))) {
            $entityManager->remove($mission);
            $entityManager->flush();

            $this->addFlash('success', 'Mission supprimée avec succès');
        }

        return $this->redirectToRoute('mission_index');
    }
}
