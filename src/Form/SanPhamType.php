<?php

namespace App\Form;

use App\Entity\DanhMuc;
use App\Entity\SanPham;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class SanPhamType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('maSP', TextType::class, ['label' => 'Mã sản phẩm'])
            ->add('tenSP', TextType::class, ['label' => 'Tên sản phẩm'])
            ->add('giaSP', IntegerType::class, ['label' => 'Giá bán'])
            ->add('donViTinh', TextType::class, ['label' => 'Đơn vị tính'])
            ->add('xuatXu', TextType::class, ['label' => 'Xuất xứ'])
            ->add('giongLoai', TextType::class, ['label' => 'Giống loài'])
            ->add('khoiLuong', TextType::class, ['label' => 'Khối lượng'])
            ->add('baoQuan', TextType::class, ['label' => 'Bảo quản'])
            ->add('hanSuDung', null, [
                'widget' => 'single_text',
                'label' => 'Hạn sử dụng'
            ])
            ->add('moTa', TextareaType::class, ['label' => 'Mô tả'])
            ->add('soLuong', IntegerType::class, [
                'label' => 'Số lượng tồn kho'
            ])
            ->add('hinhAnh', FileType::class, [
                'label' => 'Hình ảnh sản phẩm',
                'mapped' => false,
                'required' => false,
                'attr' => ['accept' => 'image/*'],
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Vui lòng upload ảnh JPG, PNG hoặc WEBP',
                    ])
                ],
            ])
            ->add('danhMuc', EntityType::class, [
                'class' => DanhMuc::class,
                'choice_label' => 'tenDanhMuc',
                'placeholder' => '--- Chọn danh mục ---',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SanPham::class,
        ]);
    }
}