<?php

namespace App\Controller;

use App\Entity\Salarie;
use App\Form\SalarieType;
use App\Repository\SalarieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/salarie')]
class SalarieController extends AbstractController
{
    #[Route('/', name: 'salarie_index')]
    public function index(SalarieRepository $salarieRepository): Response
    {
        $salaries = $salarieRepository->findAll();

        return $this->render('salarie/index.html.twig', [
            'salaries' => $salaries,
        ]);
    }

    #[Route('/nouveau', name: 'salarie_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $entityManager): Response
    {
        $salarie = new Salarie();
        $formulaire = $this->createForm(SalarieType::class, $salarie);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->persist($salarie);
            $entityManager->flush();

            $this->addFlash('success', 'Salarié créé avec succès');
            return $this->redirectToRoute('salarie_index');
        }

        return $this->render('salarie/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Nouveau salarié'
        ]);
    }

    #[Route('/{id}/modifier', name: 'salarie_modifier')]
    public function modifier(Request $request, Salarie $salarie, EntityManagerInterface $entityManager): Response
    {
        $formulaire = $this->createForm(SalarieType::class, $salarie);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Salarié modifié avec succès');
            return $this->redirectToRoute('salarie_index');
        }

        return $this->render('salarie/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Modifier le salarié'
        ]);
    }

    #[Route('/{id}/supprimer', name: 'salarie_supprimer', methods: ['POST'])]
    public function supprimer(Request $request, Salarie $salarie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $salarie->getIdSalarie(), $request->request->get('_token'))) {
            $entityManager->remove($salarie);
            $entityManager->flush();

            $this->addFlash('success', 'Salarié supprimé avec succès');
        }

        return $this->redirectToRoute('salarie_index');
    }
}
