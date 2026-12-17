<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'app_user')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public const ROLE_GESTIONNAIRE = 'ROLE_GESTIONNAIRE';
    public const ROLE_VISITEUR = 'ROLE_VISITEUR';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    private string $email = '';

    #[ORM\Column]
    private string $password = '';

    #[ORM\Column]
    private array $roles = [];

    #[ORM\OneToOne(mappedBy: 'user', targetEntity: Visitor::class)]
    private ?Visitor $visitor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = strtolower(trim($email));

        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getRoles(): array
    {
        return array_values(array_unique([...$this->roles, 'ROLE_USER']));
    }

    public function setRoles(array $roles): self
    {
        $allowedRoles = [self::ROLE_GESTIONNAIRE, self::ROLE_VISITEUR];
        if (count($roles) !== 1) {
            throw new \InvalidArgumentException('Un compte doit avoir exactement un role applicatif.');
        }

        foreach ($roles as $role) {
            if (!is_string($role) || !in_array($role, $allowedRoles, true)) {
                throw new \InvalidArgumentException('Role utilisateur invalide.');
            }
        }

        if ($this->visitor !== null && !in_array(self::ROLE_VISITEUR, $roles, true)) {
            throw new \LogicException('Un compte associe a un visiteur doit conserver le role visiteur.');
        }

        $this->roles = array_values(array_unique($roles));

        return $this;
    }

    public function getVisitor(): ?Visitor
    {
        return $this->visitor;
    }

    public function setVisitor(Visitor $visitor): self
    {
        if ($this->visitor === $visitor) {
            return $this;
        }

        if ($this->visitor !== null) {
            throw new \LogicException('Cet utilisateur est deja associe a un visiteur medical.');
        }

        $this->visitor = $visitor;

        if ($visitor->getUser() !== $this) {
            $visitor->setUser($this);
        }

        return $this;
    }

    public function eraseCredentials(): void
    {
    }
}
