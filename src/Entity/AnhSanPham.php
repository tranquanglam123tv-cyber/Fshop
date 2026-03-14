<?php

namespace App\Entity;

use App\Repository\AnhSanPhamRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnhSanPhamRepository::class)]
class AnhSanPham
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 500)]
    private ?string $duongDanAnh = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $moTaAnh = null;

    #[ORM\Column]
    private ?bool $anhChinh = null;

    #[ORM\ManyToOne(inversedBy: 'anhSanPhams')]
    private ?SanPham $sanPham = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDuongDanAnh(): ?string
    {
        return $this->duongDanAnh;
    }

    public function setDuongDanAnh(string $duongDanAnh): static
    {
        $this->duongDanAnh = $duongDanAnh;

        return $this;
    }

    public function getMoTaAnh(): ?string
    {
        return $this->moTaAnh;
    }

    public function setMoTaAnh(?string $moTaAnh): static
    {
        $this->moTaAnh = $moTaAnh;

        return $this;
    }

    public function isAnhChinh(): ?bool
    {
        return $this->anhChinh;
    }

    public function setAnhChinh(bool $anhChinh): static
    {
        $this->anhChinh = $anhChinh;

        return $this;
    }

    public function getSanPham(): ?SanPham
    {
        return $this->sanPham;
    }

    public function setSanPham(?SanPham $sanPham): static
    {
        $this->sanPham = $sanPham;

        return $this;
    }
}
