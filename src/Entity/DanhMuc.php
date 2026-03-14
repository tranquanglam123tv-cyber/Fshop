<?php

namespace App\Entity;

use App\Repository\DanhMucRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DanhMucRepository::class)]
class DanhMuc
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $tenDanhMuc = null;

    /**
     * @var Collection<int, SanPham>
     */
    #[ORM\OneToMany(targetEntity: SanPham::class, mappedBy: 'danhMuc')]
    private Collection $sanPhams;

    public function __construct()
    {
        $this->sanPhams = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTenDanhMuc(): ?string
    {
        return $this->tenDanhMuc;
    }

    public function setTenDanhMuc(string $tenDanhMuc): static
    {
        $this->tenDanhMuc = $tenDanhMuc;

        return $this;
    }

    /**
     * @return Collection<int, SanPham>
     */
    public function getSanPhams(): Collection
    {
        return $this->sanPhams;
    }

    public function addSanPham(SanPham $sanPham): static
    {
        if (!$this->sanPhams->contains($sanPham)) {
            $this->sanPhams->add($sanPham);
            $sanPham->setDanhMuc($this);
        }

        return $this;
    }

    public function removeSanPham(SanPham $sanPham): static
    {
        if ($this->sanPhams->removeElement($sanPham)) {
            // set the owning side to null (unless already changed)
            if ($sanPham->getDanhMuc() === $this) {
                $sanPham->setDanhMuc(null);
            }
        }

        return $this;
    }
}
