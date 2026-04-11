<?php

namespace App\Entity;

use App\Repository\NguoiDungRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: NguoiDungRepository::class)]
#[ORM\Table(name: "nguoi_dung")]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: "UNIQ_USERNAME", fields: ["username"])]
#[ORM\UniqueConstraint(name: "UNIQ_EMAIL", fields: ["email"])]
class NguoiDung implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(type: "json")]
    private array $roles = [];

    #[ORM\Column(length: 255, nullable: true, columnDefinition: "NVARCHAR(255) COLLATE Vietnamese_CI_AS")]
    private ?string $fullName = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phoneNumber = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, columnDefinition: "NVARCHAR(MAX) COLLATE Vietnamese_CI_AS")]
    private ?string $diaChi = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $gender = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayTao = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $ngayCapNhat = null;

    // QUAN TRỌNG: Liên kết với GioHang nằm ở đây
    #[ORM\OneToOne(mappedBy: 'nguoiDung', targetEntity: GioHang::class)]
    private ?GioHang $gioHang = null;

    public function __construct()
    {
        $this->ngayTao = new \DateTimeImmutable();
        $this->ngayCapNhat = new \DateTimeImmutable();
        $this->roles = ['ROLE_USER'];
    }

    #[ORM\PreUpdate]
    public function updateTimestamp(): void
    {
        $this->ngayCapNhat = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function eraseCredentials(): void
    {
        // Xóa dữ liệu nhạy cảm nếu có
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): static
    {
        $this->fullName = $fullName ?? '';
        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?string $phoneNumber): static
    {
        $this->phoneNumber = $phoneNumber ?? '';
        return $this;
    }

    public function getDiaChi(): ?string
    {
        return $this->diaChi;
    }

    public function setDiaChi(?string $diaChi): static
    {
        $this->diaChi = $diaChi ?? '';
        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): static
    {
        $this->gender = $gender;
        return $this;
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

    // GETTER/SETTER CHO GIO HANG - ĐÃ ĐƯA VỀ ĐÚNG CHỖ
    public function getGioHang(): ?GioHang
    {
        return $this->gioHang;
    }

    public function setGioHang(?GioHang $gioHang): static
    {
        if ($gioHang === null && $this->gioHang !== null) {
            $this->gioHang->setNguoiDung(null);
        }
        if ($gioHang !== null && $gioHang->getNguoiDung() !== $this) {
            $gioHang->setNguoiDung($this);
        }
        $this->gioHang = $gioHang;
        return $this;
    }
}