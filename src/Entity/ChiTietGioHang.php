<?php

namespace App\Entity;

use App\Repository\ChiTietGioHangRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChiTietGioHangRepository::class)]
class ChiTietGioHang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $soLuong = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $donGia = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayThem = null;

#[ORM\Column(nullable: true)] // Thêm nullable: true ở đây
private ?\DateTimeImmutable $ngayCapNhat = null;

    #[ORM\ManyToOne(targetEntity: GioHang::class, inversedBy: 'chiTietGioHangs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GioHang $gioHang = null;

    #[ORM\ManyToOne(targetEntity: SanPham::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?SanPham $sanPham = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSoLuong(): ?int
    {
        return $this->soLuong;
    }

    public function setSoLuong(int $soLuong): static
    {
        $this->soLuong = $soLuong;
        return $this;
    }

    public function getDonGia(): ?string
    {
        return $this->donGia;
    }

    public function setDonGia(?string $donGia): static
    {
        $this->donGia = $donGia;
        return $this;
    }

    public function getNgayThem(): ?\DateTimeImmutable
    {
        return $this->ngayThem;
    }

    public function setNgayThem(\DateTimeImmutable $ngayThem): static
    {
        $this->ngayThem = $ngayThem;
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

    public function getGioHang(): ?GioHang
    {
        return $this->gioHang;
    }

    public function setGioHang(?GioHang $gioHang): static
    {
        $this->gioHang = $gioHang;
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