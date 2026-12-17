<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:user:create', description: 'Creer un compte gestionnaire ou visiteur')]
class CreateUserCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::OPTIONAL, 'Adresse e-mail du compte')
            ->addArgument('role', InputArgument::OPTIONAL, 'ROLE_GESTIONNAIRE ou ROLE_VISITEUR');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var QuestionHelper $helper */
        $helper = $this->getHelper('question');
        $email = $input->getArgument('email');
        if ($email === null) {
            $email = $helper->ask($input, $output, new Question('Adresse e-mail : '));
        }

        if (!is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $output->writeln('<error>Adresse e-mail invalide.</error>');

            return Command::FAILURE;
        }

        if ($this->entityManager->getRepository(User::class)->findOneBy(['email' => strtolower(trim($email))]) !== null) {
            $output->writeln('<error>Un compte utilise deja cette adresse e-mail.</error>');

            return Command::FAILURE;
        }

        $role = $input->getArgument('role');
        if ($role === null) {
            $question = new ChoiceQuestion('Role du compte', [User::ROLE_GESTIONNAIRE, User::ROLE_VISITEUR]);
            $role = $helper->ask($input, $output, $question);
        }

        if (!in_array($role, [User::ROLE_GESTIONNAIRE, User::ROLE_VISITEUR], true)) {
            $output->writeln('<error>Role utilisateur invalide.</error>');

            return Command::FAILURE;
        }

        $passwordQuestion = new Question('Mot de passe (12 caracteres minimum) : ');
        $passwordQuestion->setHidden(true);
        $passwordQuestion->setHiddenFallback(false);
        $passwordQuestion->setValidator(static function ($password): string {
            if (!is_string($password) || strlen($password) < 12) {
                throw new \RuntimeException('Le mot de passe doit contenir au moins 12 caracteres.');
            }

            return $password;
        });
        $password = $helper->ask($input, $output, $passwordQuestion);

        $user = (new User())
            ->setEmail($email)
            ->setRoles([$role]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $output->writeln(sprintf('<info>Compte %s cree avec le role %s.</info>', $user->getEmail(), $role));

        return Command::SUCCESS;
    }
}
