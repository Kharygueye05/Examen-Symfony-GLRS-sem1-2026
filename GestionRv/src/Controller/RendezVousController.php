<?php
namespace App\Controller;

use App\DTO\RendezVousListDto;
use App\DTO\RendezVousSearchDto;
use App\Entity\Enum\StatutRV;
use App\Entity\Enum\TypeRV;
use App\Entity\Enum\Specialite;
use App\Entity\Enum\Prestation;
use App\Entity\Patient;
use App\Repository\PatientRepository;
use App\Service\RendezVousService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/rendezvous')]
final class RendezVousController extends AbstractController
{
    #[Route(name: 'app_rendezvous_index', methods: ['GET'])]
    public function index(
        RendezVousService $service,
        PatientRepository $patientRepository,
        Request $request
    ): Response {
        $searchDto = new RendezVousSearchDto();
        
        if ($request->query->get('patient')) {
            $searchDto->patient = $patientRepository->find($request->query->get('patient'));
        }
        
        if ($request->query->get('statut')) {
            $searchDto->statut = StatutRV::from($request->query->get('statut'));
        }
        
        if ($request->query->get('typeRV')) {
            $searchDto->typeRV = TypeRV::from($request->query->get('typeRV'));
        }
        
        $searchDto->dateDebut = $request->query->get('dateDebut');
        $searchDto->dateFin = $request->query->get('dateFin');

        $rendezvous = $service->listerRendezVous($searchDto);
        $patients = $patientRepository->findAll();
        $stats = $service->getStats();

        return $this->render('rendezvous/index.html.twig', [
            'rendezvous' => RendezVousListDto::fromEntities($rendezvous),
            'patients' => $patients,
            'statuts' => StatutRV::cases(),
            'typesRV' => TypeRV::cases(),
            'search' => $searchDto,
            'stats' => $stats
        ]);
    }

    #[Route('/new', name: 'app_rendezvous_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        RendezVousService $service,
        PatientRepository $patientRepository
    ): Response {
        if ($request->isMethod('POST')) {
            $data = $request->request->all();
            
            $patient = $patientRepository->find($data['patient_id']);
            $dateRV = new \DateTime($data['date_rv']);
            
            $rv = $service->creerRendezVous($dateRV, $patient, $data);
            
            $this->addFlash('success', 'Rendez-vous créé avec succès');
            return $this->redirectToRoute('app_rendezvous_index');
        }

        return $this->render('rendezvous/new.html.twig', [
            'patients' => $patientRepository->findAll(),
            'specialites' => Specialite::cases(),
            'prestations' => Prestation::cases(),
            'typesRV' => TypeRV::cases()
        ]);
    }

    #[Route('/{id}/valider', name: 'app_rendezvous_valider', methods: ['POST'])]
    public function valider(int $id, RendezVousService $service): Response
    {
        $service->validerRendezVous($id);
        $this->addFlash('success', 'Rendez-vous validé');
        return $this->redirectToRoute('app_rendezvous_index');
    }

    #[Route('/{id}/annuler', name: 'app_rendezvous_annuler', methods: ['POST'])]
    public function annuler(int $id, RendezVousService $service): Response
    {
        $service->annulerRendezVous($id);
        $this->addFlash('success', 'Rendez-vous annulé');
        return $this->redirectToRoute('app_rendezvous_index');
    }
}