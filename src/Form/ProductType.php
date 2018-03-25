<?php
namespace App\Form;

use App\Entity\Product;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{TextType, TextareaType, NumberType, IntegerType, CheckboxType, SubmitType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('description', TextareaType::class, ['required' => false, 'attr' => ['class' => 'form-control', 'rows' => 4]])
            ->add('price', NumberType::class, ['attr' => ['class' => 'form-control']])
            ->add('stock', IntegerType::class, ['attr' => ['class' => 'form-control']])
            ->add('image', TextType::class, ['required' => false, 'attr' => ['class' => 'form-control']])
            ->add('category', EntityType::class, ['class' => Category::class, 'choice_label' => 'name', 'attr' => ['class' => 'form-control']])
            ->add('active', CheckboxType::class, ['required' => false])
            ->add('save', SubmitType::class, ['attr' => ['class' => 'btn btn-primary']]);
    }
    public function configureOptions(OptionsResolver $resolver) { $resolver->setDefaults(['data_class' => Product::class]); }
}
