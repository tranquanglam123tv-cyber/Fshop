<?php

namespace App\Entity;

use App\Repository\DonHangRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonHangRepository::class)]
class DonHang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayDat = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $tongTien = null;

    #[ORM\Column(length: 50)]
    private ?string $trangThai = null;

    #[ORM\Column(length: 255)]
    private ?string $diaChiGiaoHang = null;

    #[ORM\ManyToOne(inversedBy: 'donHangs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?NguoiDung $nguoiDung = null;

    /**
     * @var Collection<int, ChiTietDonHang>
     */
    #[ORM\OneToMany(targetEntity: ChiTietDonHang::class, mappedBy: 'donHang')]
    private Collection $chiTietDonHangs;

    /**
     * @var Collection<int, ThanhToan>
     */
    #[ORM\OneToMany(targetEntity: ThanhToan::class, mappedBy: 'donHang')]
    private Collection $thanhToans;

    /**
     * @var Collection<int, ThongTinGiaoHang>
     */
    #[ORM\OneToMany(targetEntity: ThongTinGiaoHang::class, mappedBy: 'donHang')]
    private Collection $thongTinGiaoHangs;

    public function __construct()
    {
        $this->chiTietDonHangs = new ArrayCollection();
        $this->thanhToans = new ArrayCollection();
        $this->thongTinGiaoHangs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNgayDat(): ?\DateTimeImmutable
    {
        return $this->ngayDat;
    }

    public function setNgayDat(\DateTimeImmutable $ngayDat): static
    {
        $this->ngayDat = $ngayDat;

        return $this;
    }

    public function getTongTien(): ?string
    {
        return $this->tongTien;
    }

    public function setTongTien(string $tongTien): static
    {
        $this->tongTien = $tongTien;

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

    public function getDiaChiGiaoHang(): ?string
    {
        return $this->diaChiGiaoHang;
    }

    public function setDiaChiGiaoHang(string $diaChiGiaoHang): static
    {
        $this->diaChiGiaoHang = $diaChiGiaoHang;

        return $this;
    }

    public function getNguoiDung(): ?NguoiDung
    {
        return $this->nguoiDung;
    }

    public function setNguoiDung(?NguoiDung $nguoiDung): static
    {
        $this->nguoiDung = $nguoiDung;

        return $this;
    }

    /**
     * @return Collection<int, ChiTietDonHang>
     */
    public function getChiTietDonHangs(): Collection
    {
        return $this->chiTietDonHangs;
    }

    public function addChiTietDonHang(ChiTietDonHang $chiTietDonHang): static
    {
        if (!$this->chiTietDonHangs->contains($chiTietDonHang)) {
            $this->chiTietDonHangs->add($chiTietDonHang);
            $chiTietDonHang->setDonHang($this);
        }

        return $this;
    }

    public function removeChiTietDonHang(ChiTietDonHang $chiTietDonHang): static
    {
        if ($this->chiTietDonHangs->removeElement($chiTietDonHang)) {
            // set the owning side to null (unless already changed)
            if ($chiTietDonHang->getDonHang() === $this) {
                $chiTietDonHang->setDonHang(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ThanhToan>
     */
    public function getThanhToans(): Collection
    {
        return $this->thanhToans;
    }

    public function addThanhToan(ThanhToan $thanhToan): static
    {
        if (!$this->thanhToans->contains($thanhToan)) {
            $this->thanhToans->add($thanhToan);
            $thanhToan->setDonHang($this);
        }

        return $this;
    }

    public function removeThanhToan(ThanhToan $thanhToan): static
    {
        if ($this->thanhToans->removeElement($thanhToan)) {
            // set the owning side to null (unless already changed)
            if ($thanhToan->getDonHang() === $this) {
                $thanhToan->setDonHang(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ThongTinGiaoHang>
     */
    public function getThongTinGiaoHangs(): Collection
    {
        return $this->thongTinGiaoHangs;
    }

    public function addThongTinGiaoHang(ThongTinGiaoHang $thongTinGiaoHang): static
    {
        if (!$this->thongTinGiaoHangs->contains($thongTinGiaoHang)) {
            $this->thongTinGiaoHangs->add($thongTinGiaoHang);
            $thongTinGiaoHang->setDonHang($this);
        }

        return $this;
    }

    public function removeThongTinGiaoHang(ThongTinGiaoHang $thongTinGiaoHang): static
    {
        if ($this->thongTinGiaoHangs->removeElement($thongTinGiaoHang)) {
            // set the owning side to null (unless already changed)
            if ($thongTinGiaoHang->getDonHang() === $this) {
                $thongTinGiaoHang->setDonHang(null);
            }
        }

        return $this;
    }
}
