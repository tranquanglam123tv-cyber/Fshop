<?php

namespace App\Form;

use App\Entity\MaGiamGia;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaGiamGiaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'attr' => ['placeholder' => 'VD: KM_HE2026']
            ])
            ->add('loaiGiam', ChoiceType::class, [
                'choices'  => [
                    'Phần trăm (%)' => 'percent', // Khớp với logic check trong Twig của bạn
                    'Tiền mặt (đ)' => 'money',
                ],
                'attr' => ['class' => 'form-select rounded-3']
            ])
            ->add('giaTri', NumberType::class, [
                'attr' => ['placeholder' => 'VD: 10 hoặc 50000']
            ])
            ->add('ngayBatDau', null, [
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control rounded-3']
            ])
            ->add('ngayKetThuc', null, [
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control rounded-3']
            ])
            ->add('trangThai', ChoiceType::class, [
                'choices' => [
                    'Hoạt động' => 'Hoạt động',
                    'Tạm dừng' => 'Tạm dừng',
                ],
                'attr' => ['class' => 'form-select rounded-3']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MaGiamGia::class,
        ]);
    }
}