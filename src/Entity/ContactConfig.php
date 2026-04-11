<?php

namespace App\Entity;

use App\Repository\ContactConfigRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactConfigRepository::class)]
class ContactConfig
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $address = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $hotline = null;

    #[ORM\Column(length: 255)]
    private ?string $zalo = null;

    #[ORM\Column(length: 255)]
    private ?string $facebook = null;

    #[ORM\Column(length: 255)]
    private ?string $tiktok = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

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

    public function getHotline(): ?string
    {
        return $this->hotline;
    }

    public function setHotline(string $hotline): static
    {
        $this->hotline = $hotline;

        return $this;
    }

    public function getZalo(): ?string
    {
        return $this->zalo;
    }

    public function setZalo(string $zalo): static
    {
        $this->zalo = $zalo;

        return $this;
    }

    public function getFacebook(): ?string
    {
        return $this->facebook;
    }

    public function setFacebook(string $facebook): static
    {
        $this->facebook = $facebook;

        return $this;
    }

    public function getTiktok(): ?string
    {
        return $this->tiktok;
    }

    public function setTiktok(string $tiktok): static
    {
        $this->tiktok = $tiktok;

        return $this;
    }
}
