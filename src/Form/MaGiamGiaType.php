<?php

namespace App\Form;

use App\Entity\MaGiamGia;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaGiamGiaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code')
            ->add('loaiGiam')
            ->add('giaTri')
            ->add('ngayBatDau', null, [
                'widget' => 'single_text',
            ])
            ->add('ngayKetThuc', null, [
                'widget' => 'single_text',
            ])
            ->add('trangThai')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MaGiamGia::class,
        ]);
    }
}
