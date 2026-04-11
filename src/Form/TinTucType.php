<?php

namespace App\Form;

use App\Entity\TinTuc;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType; // Thêm dòng này
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File; // Để ràng buộc định dạng file

class TinTucType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tieuDe')
            ->add('ngayDang')
            ->add('hinhAnh', FileType::class, [
                'label' => 'Hình ảnh đại diện',
                'mapped' => false, // Quan trọng: Để Symfony không tự lưu Object vào DB
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        'mimeTypesMessage' => 'Vui lòng upload định dạng ảnh hợp lệ (JPG, PNG, WEBP)',
                    ])
                ],
            ])
            ->add('noiDung')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TinTuc::class,
        ]);
    }
}