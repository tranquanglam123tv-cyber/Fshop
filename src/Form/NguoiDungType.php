<?php

namespace App\Form;

use App\Entity\NguoiDung;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class NguoiDungType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => 'Tên đăng nhập',
                'attr' => ['class' => 'form-control']
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['class' => 'form-control']
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mật khẩu (Để trống nếu không muốn đổi)',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control', 'autocomplete' => 'new-password']
            ])
            ->add('fullName', TextType::class, [
                'label' => 'Họ và tên',
                'required' => false,
                'empty_data' => '',
                'attr' => ['class' => 'form-control']
            ])
            ->add('phoneNumber', TextType::class, [
                'label' => 'Số điện thoại',
                'required' => false,
                'empty_data' => '',
                'attr' => ['class' => 'form-control']
            ])
            ->add('diaChi', TextareaType::class, [
                'label' => 'Địa chỉ',
                'required' => false,
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'rows' => 3]
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Giới tính',
                'choices' => [
                    'Nam' => 'Nam',
                    'Nữ' => 'Nữ',
                    'Khác' => 'Khác'
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'Quyền hạn',
                'choices' => [
                    'Quản trị viên' => 'ROLE_ADMIN',
                    'Người dùng' => 'ROLE_USER'
                ],
                'multiple' => true,
                'expanded' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NguoiDung::class,
        ]);
    }
}