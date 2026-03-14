<?php

namespace App\Entity;

use App\Repository\ThongTinGiaoHangRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ThongTinGiaoHangRepository::class)]
class ThongTinGiaoHang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $hoTen = null;

    #[ORM\Column(length: 20)]
    private ?string $soDienThoai = null;

    #[ORM\Column(length: 255)]
    private ?string $diaChi = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ghiChu = null;

    #[ORM\ManyToOne(inversedBy: 'thongTinGiaoHangs')]
    private ?DonHang $donHang = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHoTen(): ?string
    {
        return $this->hoTen;
    }

    public function setHoTen(string $hoTen): static
    {
        $this->hoTen = $hoTen;

        return $this;
    }

    public function getSoDienThoai(): ?string
    {
        return $this->soDienThoai;
    }

    public function setSoDienThoai(string $soDienThoai): static
    {
        $this->soDienThoai = $soDienThoai;

        return $this;
    }

    public function getDiaChi(): ?string
    {
        return $this->diaChi;
    }

    public function setDiaChi(string $diaChi): static
    {
        $this->diaChi = $diaChi;

        return $this;
    }

    public function getGhiChu(): ?string
    {
        return $this->ghiChu;
    }

    public function setGhiChu(?string $ghiChu): static
    {
        $this->ghiChu = $ghiChu;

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
