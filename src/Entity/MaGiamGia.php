<?php

namespace App\Entity;

use App\Repository\MaGiamGiaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MaGiamGiaRepository::class)]
class MaGiamGia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(length: 20)]
    private ?string $loaiGiam = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $giaTri = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayBatDau = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayKetThuc = null;

    #[ORM\Column(length: 20)]
    private ?string $trangThai = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getLoaiGiam(): ?string
    {
        return $this->loaiGiam;
    }

    public function setLoaiGiam(string $loaiGiam): static
    {
        $this->loaiGiam = $loaiGiam;

        return $this;
    }

    public function getGiaTri(): ?string
    {
        return $this->giaTri;
    }

    public function setGiaTri(string $giaTri): static
    {
        $this->giaTri = $giaTri;

        return $this;
    }

    public function getNgayBatDau(): ?\DateTimeImmutable
    {
        return $this->ngayBatDau;
    }

    public function setNgayBatDau(\DateTimeImmutable $ngayBatDau): static
    {
        $this->ngayBatDau = $ngayBatDau;

        return $this;
    }

    public function getNgayKetThuc(): ?\DateTimeImmutable
    {
        return $this->ngayKetThuc;
    }

    public function setNgayKetThuc(\DateTimeImmutable $ngayKetThuc): static
    {
        $this->ngayKetThuc = $ngayKetThuc;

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
}
