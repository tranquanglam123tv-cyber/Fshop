<?php

namespace App\Form;

use App\Entity\DonHang;
use App\Entity\NguoiDung;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DonHangType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ngayDat', null, [
                'widget' => 'single_text',
            ])
            ->add('tongTien')
            ->add('trangThai')
            ->add('diaChiGiaoHang')
            ->add('nguoiDung', EntityType::class, [
                'class' => NguoiDung::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DonHang::class,
        ]);
    }
}
