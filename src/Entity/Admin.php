<?php

namespace App\Entity;

use App\Repository\AdminRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
#[ORM\Entity(repositoryClass: AdminRepository::class)]
class Admin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column(length: 255)]
    private ?string $fullName = null;

    #[ORM\Column(length: 255)]
    private ?string $trangThai = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayTao = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayCapNhat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getRoles(): array
{
    $roles = $this->roles;
    $roles[] = 'ROLE_ADMIN';

    return array_unique($roles);
}

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getTrangThai(): ?string
    {
        return $this->trangThai;
    }

    public function setTrangThai(string $trangThai): static
    {
        $this->trangThai = $trangThai;

        return $this;
    }

    public function getNgayTao(): ?\DateTimeImmutable
    {
        return $this->ngayTao;
    }

    public function setNgayTao(\DateTimeImmutable $ngayTao): static
    {
        $this->ngayTao = $ngayTao;

        return $this;
    }

    public function getNgayCapNhat(): ?\DateTimeImmutable
    {
        return $this->ngayCapNhat;
    }

    public function setNgayCapNhat(\DateTimeImmutable $ngayCapNhat): static
    {
        $this->ngayCapNhat = $ngayCapNhat;

        return $this;
    }
}
