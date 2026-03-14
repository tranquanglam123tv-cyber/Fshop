<?php

namespace App\Entity;

use App\Repository\ThanhToanRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ThanhToanRepository::class)]
class ThanhToan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $phuongThuc = null;

    #[ORM\Column(length: 255)]
    private ?string $trangThaiThanhToan = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayThanhToan = null;

    #[ORM\ManyToOne(inversedBy: 'thanhToans')]
    private ?DonHang $donHang = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhuongThuc(): ?string
    {
        return $this->phuongThuc;
    }

    public function setPhuongThuc(string $phuongThuc): static
    {
        $this->phuongThuc = $phuongThuc;

        return $this;
    }

    public function getTrangThaiThanhToan(): ?string
    {
        return $this->trangThaiThanhToan;
    }

    public function setTrangThaiThanhToan(string $trangThaiThanhToan): static
    {
        $this->trangThaiThanhToan = $trangThaiThanhToan;

        return $this;
    }

    public function getNgayThanhToan(): ?\DateTimeImmutable
    {
        return $this->ngayThanhToan;
    }

    public function setNgayThanhToan(\DateTimeImmutable $ngayThanhToan): static
    {
        $this->ngayThanhToan = $ngayThanhToan;

        return $this;
    }

    public function getDonHang(): ?DonHang
    {
        return $this->donHang;
    }

    public function setDonHang(?DonHang $donHang): static
    {
        $this->donHang = $donHang;

        return $this;
    }
}
