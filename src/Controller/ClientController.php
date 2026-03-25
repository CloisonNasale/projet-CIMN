<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\ClientType;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/client')]
class ClientController extends AbstractController
{
    #[Route('/', name: 'client_index')]
    public function index(ClientRepository $clientRepository): Response
    {
        $clients = $clientRepository->findAll();

        return $this->render('client/index.html.twig', [
            'clients' => $clients,
        ]);
    }

    #[Route('/nouveau', name: 'client_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $entityManager): Response
    {
        $client = new Client();
        $formulaire = $this->createForm(ClientType::class, $client);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->persist($client);
            $entityManager->flush();

            $this->addFlash('success', 'Client créé avec succès');
            return $this->redirectToRoute('client_index');
        }

        return $this->render('client/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Nouveau client'
        ]);
    }

    #[Route('/{id}/modifier', name: 'client_modifier')]
    public function modifier(Request $request, Client $client, EntityManagerInterface $entityManager): Response
    {
        $formulaire = $this->createForm(ClientType::class, $client);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Client modifié avec succès');
            return $this->redirectToRoute('client_index');
        }

        return $this->render('client/formulaire.html.twig', [
            'formulaire' => $formulaire,
            'titre' => 'Modifier le client'
        ]);
    }

    #[Route('/{id}/supprimer', name: 'client_supprimer', methods: ['POST'])]
    public function supprimer(Request $request, Client $client, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $client->getIdClient(), $request->request->get('_token'))) {
            $entityManager->remove($client);
            $entityManager->flush();

            $this->addFlash('success', 'Client supprimé avec succès');
        }

        return $this->redirectToRoute('client_index');
    }
}
