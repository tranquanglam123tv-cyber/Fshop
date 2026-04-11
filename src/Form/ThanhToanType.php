<?php

namespace App\Form;

use App\Entity\ThanhToan;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ThanhToanType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('phuongThuc', ChoiceType::class, [
                'label' => 'Phương thức thanh toán',
                'choices' => [
                    'Thanh toán khi nhận hàng (COD)' => 'cod',
                    'Quét mã QR (VietQR)' => 'vietqr', // Đổi từ sepay -> vietqr
                ],
                'expanded' => true, // Nếu muốn hiển thị dạng Radio thay vì Select
                'multiple' => false,
                'attr' => ['class' => 'form-check']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ThanhToan::class,
        ]);
    }
}