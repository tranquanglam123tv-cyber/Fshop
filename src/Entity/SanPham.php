<?php

namespace App\Entity;

use App\Repository\SanPhamRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SanPhamRepository::class)]
class SanPham
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $maSP = null;

    #[ORM\Column(length: 255)]
    private ?string $tenSP = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $giaSP = null;

    #[ORM\Column(length: 50)]
    private ?string $donViTinh = null;

    #[ORM\Column(length: 255)]
    private ?string $xuatXu = null;

    #[ORM\Column(length: 255)]
    private ?string $giongLoai = null;

    #[ORM\Column(length: 255)]
    private ?string $khoiLuong = null;

    #[ORM\Column(length: 255)]
    private ?string $baoQuan = null;

    #[ORM\Column]
    private ?\DateTime $hanSuDung = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $moTa = null;

    #[ORM\Column(length: 255)]
    private ?string $hinhAnh = null;

    #[ORM\Column]
    private ?\DateTime $ngayTao = null;

    #[ORM\Column]
private ?int $soLuong = 0;

    #[ORM\Column]
    private ?\DateTime $ngayCapNhat = null;

    #[ORM\ManyToOne(inversedBy: 'sanPhams')]
    #[ORM\JoinColumn(nullable: false)]
    private ?DanhMuc $danhMuc = null;

    /**
     * @var Collection<int, ChiTietGioHang>
     */
    #[ORM\OneToMany(targetEntity: ChiTietGioHang::class, mappedBy: 'sanPham')]
    private Collection $chiTietGioHangs;

    /**
     * @var Collection<int, ChiTietDonHang>
     */
    #[ORM\OneToMany(targetEntity: ChiTietDonHang::class, mappedBy: 'sanPham')]
    private Collection $chiTietDonHangs;

    /**
     * @var Collection<int, AnhSanPham>
     */
    #[ORM\OneToMany(targetEntity: AnhSanPham::class, mappedBy: 'sanPham')]
    private Collection $anhSanPhams;

    public function __construct()
    {
        $this->chiTietGioHangs = new ArrayCollection();
        $this->chiTietDonHangs = new ArrayCollection();
        $this->anhSanPhams = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMaSP(): ?string
    {
        return $this->maSP;
    }

    public function setMaSP(string $maSP): static
    {
        $this->maSP = $maSP;

        return $this;
    }

    public function getTenSP(): ?string
    {
        return $this->tenSP;
    }

    public function setTenSP(string $tenSP): static
    {
        $this->tenSP = $tenSP;

        return $this;
    }

    public function getGiaSP(): ?string
    {
        return $this->giaSP;
    }

    public function setGiaSP(string $giaSP): static
    {
        $this->giaSP = $giaSP;

        return $this;
    }

    public function getDonViTinh(): ?string
    {
        return $this->donViTinh;
    }

    public function setDonViTinh(string $donViTinh): static
    {
        $this->donViTinh = $donViTinh;

        return $this;
    }

    public function getXuatXu(): ?string
    {
        return $this->xuatXu;
    }

    public function setXuatXu(string $xuatXu): static
    {
        $this->xuatXu = $xuatXu;

        return $this;
    }

    public function getGiongLoai(): ?string
    {
        return $this->giongLoai;
    }

    public function setGiongLoai(string $giongLoai): static
    {
        $this->giongLoai = $giongLoai;

        return $this;
    }

    public function getKhoiLuong(): ?string
    {
        return $this->khoiLuong;
    }

    public function setKhoiLuong(string $khoiLuong): static
    {
        $this->khoiLuong = $khoiLuong;

        return $this;
    }

    public function getBaoQuan(): ?string
    {
        return $this->baoQuan;
    }

    public function setBaoQuan(string $baoQuan): static
    {
        $this->baoQuan = $baoQuan;

        return $this;
    }

    public function getHanSuDung(): ?\DateTime
    {
        return $this->hanSuDung;
    }

    public function setHanSuDung(\DateTime $hanSuDung): static
    {
        $this->hanSuDung = $hanSuDung;

        return $this;
    }

    public function getMoTa(): ?string
    {
        return $this->moTa;
    }

    public function setMoTa(string $moTa): static
    {
        $this->moTa = $moTa;

        return $this;
    }

    public function getHinhAnh(): ?string
    {
        return $this->hinhAnh;
    }

    public function setHinhAnh(string $hinhAnh): static
    {
        $this->hinhAnh = $hinhAnh;

        return $this;
    }

    public function getNgayTao(): ?\DateTime
    {
        return $this->ngayTao;
    }

    public function setNgayTao(\DateTime $ngayTao): static
    {
        $this->ngayTao = $ngayTao;

        return $this;
    }

    public function getNgayCapNhat(): ?\DateTime
    {
        return $this->ngayCapNhat;
    }

    public function setNgayCapNhat(\DateTime $ngayCapNhat): static
    {
        $this->ngayCapNhat = $ngayCapNhat;

        return $this;
    }

    public function getDanhMuc(): ?DanhMuc
    {
        return $this->danhMuc;
    }

    public function setDanhMuc(?DanhMuc $danhMuc): static
    {
        $this->danhMuc = $danhMuc;

        return $this;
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
            $chiTietGioHang->setSanPham($this);
        }

        return $this;
    }

    public function removeChiTietGioHang(ChiTietGioHang $chiTietGioHang): static
    {
        if ($this->chiTietGioHangs->removeElement($chiTietGioHang)) {
            // set the owning side to null (unless already changed)
            if ($chiTietGioHang->getSanPham() === $this) {
                $chiTietGioHang->setSanPham(null);
            }
        }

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
            $chiTietDonHang->setSanPham($this);
        }

        return $this;
    }

    public function removeChiTietDonHang(ChiTietDonHang $chiTietDonHang): static
    {
        if ($this->chiTietDonHangs->removeElement($chiTietDonHang)) {
            // set the owning side to null (unless already changed)
            if ($chiTietDonHang->getSanPham() === $this) {
                $chiTietDonHang->setSanPham(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, AnhSanPham>
     */
    public function getAnhSanPhams(): Collection
    {
        return $this->anhSanPhams;
    }

    public function addAnhSanPham(AnhSanPham $anhSanPham): static
    {
        if (!$this->anhSanPhams->contains($anhSanPham)) {
            $this->anhSanPhams->add($anhSanPham);
            $anhSanPham->setSanPham($this);
        }

        return $this;
    }

    public function removeAnhSanPham(AnhSanPham $anhSanPham): static
    {
        if ($this->anhSanPhams->removeElement($anhSanPham)) {
            // set the owning side to null (unless already changed)
            if ($anhSanPham->getSanPham() === $this) {
                $anhSanPham->setSanPham(null);
            }
        }

        return $this;
    }


public function filterProducts(
    ?string $keyword,
    ?int $danhMucId,
    ?string $xuatXu,
    ?string $priceRange
) {
    $qb = $this->createQueryBuilder('sp')
        ->leftJoin('sp.danhMuc', 'dm')
        ->addSelect('dm');

    if ($keyword) {
        $qb->andWhere('sp.tenSP LIKE :kw OR sp.maSP LIKE :kw')
        ->setParameter('kw', '%' . $keyword . '%');
    }

    if ($danhMucId) {
        $qb->andWhere('dm.id = :dm')
        ->setParameter('dm', $danhMucId);
    }

    if ($xuatXu) {
        $qb->andWhere('sp.xuatXu = :xx')
        ->setParameter('xx', $xuatXu);
    }

    if ($priceRange) {
        if ($priceRange === 'low') {
            $qb->andWhere('sp.giaSP < 50000');
        } elseif ($priceRange === 'mid') {
            $qb->andWhere('sp.giaSP BETWEEN 50000 AND 150000');
        } elseif ($priceRange === 'high') {
            $qb->andWhere('sp.giaSP > 150000');
        }
    }

    return $qb->orderBy('sp.ngayTao', 'DESC')
            ->getQuery()
            ->getResult();
}
}
