<?php

namespace App\Entity;

use App\Repository\TinTucRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TinTucRepository::class)]
class TinTuc
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $tieuDe = null;

    #[ORM\Column]
    private ?\DateTime $ngayDang = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hinhAnh = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $noiDung = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTieuDe(): ?string
    {
        return $this->tieuDe;
    }

    public function setTieuDe(string $tieuDe): static
    {
        $this->tieuDe = $tieuDe;

        return $this;
    }


    public function getNgayDang(): ?\DateTime
    {
        return $this->ngayDang;
    }

    public function setNgayDang(\DateTime $ngayDang): static
    {
        $this->ngayDang = $ngayDang;

        return $this;
    }

    public function getHinhAnh(): ?string
    {
        return $this->hinhAnh;
    }

    public function setHinhAnh(?string $hinhAnh): static
    {
        $this->hinhAnh = $hinhAnh;

        return $this;
    }

    public function getNoiDung(): ?string
    {
        return $this->noiDung;
    }

    public function setNoiDung(string $noiDung): static
    {
        $this->noiDung = $noiDung;

        return $this;
    }
}
