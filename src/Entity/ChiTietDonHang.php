<?php

namespace App\Entity;

use App\Repository\ChiTietDonHangRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChiTietDonHangRepository::class)]
class ChiTietDonHang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $soLuong = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $donGia = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $thanhTien = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayThem = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayCapNhat = null;

    #[ORM\ManyToOne(inversedBy: 'chiTietDonHangs')]
    private ?DonHang $donHang = null;

    #[ORM\ManyToOne(inversedBy: 'chiTietDonHangs')]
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

    public function setDonGia(string $donGia): static
    {
        $this->donGia = $donGia;

        return $this;
    }

    public function getThanhTien(): ?string
    {
        return $this->thanhTien;
    }

    public function setThanhTien(string $thanhTien): static
    {
        $this->thanhTien = $thanhTien;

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

    public function getDonHang(): ?DonHang
    {
        return $this->donHang;
    }

    public function setDonHang(?DonHang $donHang): static
    {
        $this->donHang = $donHang;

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
