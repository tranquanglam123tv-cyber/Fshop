<?php

namespace App\Entity;

use App\Repository\GioHangRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GioHangRepository::class)]
class GioHang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
private ?MaGiamGia $maGiamGia = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayTao = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayCapNhat = null;

#[ORM\OneToOne(inversedBy: 'gioHang', targetEntity: NguoiDung::class)]
#[ORM\JoinColumn(name: "nguoi_dung_id", referencedColumnName: "id", nullable: false)]
private ?NguoiDung $nguoiDung = null;

    /**
     * @var Collection<int, ChiTietGioHang>
     */
    #[ORM\OneToMany(targetEntity: ChiTietGioHang::class, mappedBy: 'gioHang')]
    private Collection $chiTietGioHangs;

    public function __construct()
    {
        $this->chiTietGioHangs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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
     * @return Collection<int, ChiTietGioHang>
     */
    public function getChiTietGioHangs(): Collection
    {
        return $this->chiTietGioHangs;
    }

    public function addChiTietGioHang(ChiTietGioHang $chiTietGioHang): static
    {
        if (!$this->chiTietGioHangs->contains($chiTietGioHang)) {
            $this->chiTietGioHangs->add($chiTietGioHang);
            $chiTietGioHang->setGioHang($this);
        }

        return $this;
    }

    public function removeChiTietGioHang(ChiTietGioHang $chiTietGioHang): static
    {
        if ($this->chiTietGioHangs->removeElement($chiTietGioHang)) {
            // set the owning side to null (unless already changed)
            if ($chiTietGioHang->getGioHang() === $this) {
                $chiTietGioHang->setGioHang(null);
            }
        }

        return $this;
    }
}
