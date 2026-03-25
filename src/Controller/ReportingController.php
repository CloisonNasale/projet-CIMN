<?php

namespace App\Controller;

use App\Repository\MissionRepository;
use App\Repository\ClientRepository;
use App\Repository\TypeMissionRepository;
use App\Repository\EtatMissionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reporting')]
class ReportingController extends AbstractController
{
    #[Route('/', name: 'reporting_index')]
    public function index(
        MissionRepository $missionRepository,
        ClientRepository $clientRepository,
        TypeMissionRepository $typeMissionRepository,
        EtatMissionRepository $etatMissionRepository
    ): Response {
        $missions = $missionRepository->findAll();

        $totalMissions = count($missions);
        $budgetTotal = 0;
        $missionsParEtat = [];
        $missionsParType = [];
        $missionsParClient = [];

        foreach ($missions as $mission) {
            $budgetTotal += (float) $mission->getBudget();

            $etat = $mission->getEtatMission()->getLibelleEtatMission();
            if (!isset($missionsParEtat[$etat])) {
                $missionsParEtat[$etat] = 0;
            }
            $missionsParEtat[$etat]++;

            $type = $mission->getTypeMission()->getLibelleTypeMission();
            if (!isset($missionsParType[$type])) {
                $missionsParType[$type] = ['nombre' => 0, 'budget' => 0];
            }
            $missionsParType[$type]['nombre']++;
            $missionsParType[$type]['budget'] += (float) $mission->getBudget();

            $client = $mission->getClient()->getNomClient();
            if (!isset($missionsParClient[$client])) {
                $missionsParClient[$client] = ['nombre' => 0, 'budget' => 0];
            }
            $missionsParClient[$client]['nombre']++;
            $missionsParClient[$client]['budget'] += (float) $mission->getBudget();
        }

        $budgetMoyen = $totalMissions > 0 ? $budgetTotal / $totalMissions : 0;

        return $this->render('reporting/index.html.twig', [
            'totalMissions' => $totalMissions,
            'budgetTotal' => $budgetTotal,
            'budgetMoyen' => $budgetMoyen,
            'missionsParEtat' => $missionsParEtat,
            'missionsParType' => $missionsParType,
            'missionsParClient' => $missionsParClient,
            'missions' => $missions,
        ]);
    }
}
