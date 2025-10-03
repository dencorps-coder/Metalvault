<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Créer un ADMIN
        $admin = new User();
        $admin->setEmail('admin@metalvault.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // 2. Créer un CLIENT
        $client = new User();
        $client->setEmail('client@metalvault.com');
        $client->setRoles(['ROLE_CLIENT']);
        $client->setPassword($this->passwordHasher->hashPassword($client, 'client123'));
        $manager->persist($client);

        // 3. Créer 2 USERS normaux
        $user1 = new User();
        $user1->setEmail('user1@metalvault.com');
        $user1->setRoles(['ROLE_USER']);
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'user123'));
        $manager->persist($user1);

        $user2 = new User();
        $user2->setEmail('user2@metalvault.com');
        $user2->setRoles(['ROLE_USER']);
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'user123'));
        $manager->persist($user2);

        $manager->flush();

        // Ajouter des références pour pouvoir les utiliser dans d'autres fixtures
        // Correction : la classe doit étendre Fixture ET implémenter l'interface DependentFixtureInterface pour utiliser addReference
        // Ici, il suffit d'étendre la classe Fixture, qui fournit addReference
        parent::addReference('admin', $admin);
        parent::addReference('client', $client);
        parent::addReference('user1', $user1);
        parent::addReference('user2', $user2);
}
