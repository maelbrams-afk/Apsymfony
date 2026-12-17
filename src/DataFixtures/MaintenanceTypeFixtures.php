<?php

namespace App\DataFixtures;

use App\Entity\MaintenanceType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MaintenanceTypeFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ([
            'Vidange',
            'Contrôle technique',
            'Changement pneus',
            'Batterie',
            'Freins',
            'Révision',
        ] as $label) {
            if ($manager->getRepository(MaintenanceType::class)->findOneBy(['label' => $label]) !== null) {
                continue;
            }

            $manager->persist((new MaintenanceType())->setLabel($label));
        }

        $manager->flush();
    }
}
