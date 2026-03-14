<?php

namespace App\Form;

use App\Entity\DanhMuc;
use App\Entity\SanPham;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class SanPhamType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('maSP')
            ->add('tenSP')
            ->add('giaSP')
            ->add('donViTinh')
            ->add('xuatXu')
            ->add('giongLoai')
            ->add('khoiLuong')
            ->add('baoQuan')
            ->add('hanSuDung')
            ->add('moTa')
             ->add('soLuong', IntegerType::class, [
        'label' => 'Số lượng tồn kho'
    ])
            ->add('hinhAnh', FileType::class, [
    'label' => false,
    'mapped' => false,
    'required' => false,
    'attr' => [
        'accept' => 'image/*'
    ],
    'constraints' => [
        new File([
            'maxSize' => '5M',
            'mimeTypes' => [
                'image/jpeg',
                'image/png',
                'image/webp'
            ],
            'mimeTypesMessage' => 'Vui lòng upload ảnh JPG, PNG hoặc WEBP',
        ])
    ],
])
            ->add('danhMuc', EntityType::class, [
    'class' => DanhMuc::class,
    'choice_label' => 'tenDanhMuc', // 👈 đổi ở đây
    'placeholder' => '--- Chọn danh mục ---',
    'required' => true,
])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SanPham::class,
        ]);
    }
}
