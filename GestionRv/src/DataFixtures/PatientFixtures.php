<?php
namespace App\DataFixtures;

use App\Entity\Patient;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PatientFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        $patients = [
            ['Khary', 'Gueye', 'GrandYoff', '776477821', 'khary.gueye', 'passer123'],
            ['Bah', 'Hadja', 'Castor', '786543212', 'bah.hadja', 'passer234'],
            ['Ba', 'Dieynaba', 'Keur Massar', '789086754', 'ba.dieynaba', 'passer789'],
            ['Ndoye', 'Oumy', 'BeneTally', '776543212', 'ndoye.oumy', 'passer321'],
            ['Diagne', 'Marie', 'Guédiewaye', '763211234', 'diagne.marie', 'passer654'],
        ];

        foreach ($patients as $patientData) {
            $patient = new Patient();
            $patient->setPrenom($patientData[0]);
            $patient->setNom($patientData[1]);
            $patient->setAdresse($patientData[2]);
            $patient->setTelephone($patientData[3]);
            $patient->setLogin($patientData[4]);
            
            $hashedPassword = $this->passwordHasher->hashPassword(
                $patient, 
                $patientData[5]
            );
            $patient->setPassword($hashedPassword);

            $manager->persist($patient);
        }


        $manager->flush();
    }
}