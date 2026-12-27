<?php

namespace App\Form;

use App\Entity\Users;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Form\Type\VichImageType;

class RegistrationFormType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {

        $builder

            // NOM
            ->add('nomUsers', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre nom',
                    'autocomplete' => 'family-name',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez entrer votre nom.'
                    ),
                    new Assert\Length(min: 2, max: 100),
                ],
            ])

            // PRÉNOM
            ->add('prenomUsers', TextType::class, [
                'label' => 'Prénom(s)',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre prénom',
                    'autocomplete' => 'given-name',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez entrer votre prénom.'
                    ),
                    new Assert\Length(max: 100),
                ],
            ])

            // SEXE
            ->add('sexeUsers', ChoiceType::class, [
                'label' => 'Sexe',
                'required' => true,
                'placeholder' => '-- Sélectionnez votre sexe --',
                'choices' => [
                    'Homme' => 'Homme',
                    'Femme' => 'Femme',
                ],
                'expanded' => false,
                'multiple' => false,
                'attr' => [
                    'class' => 'form-select',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez sélectionner votre sexe.'
                    ),
                    new Assert\Choice(
                        choices: ['Homme', 'Femme']
                    ),
                ],
            ])

            // DATE DE NAISSANCE
            ->add('dateNaiss', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => false,
                'input' => 'datetime',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])

            // LIEU DE NAISSANCE
            ->add('lieuNaiss', TextType::class, [
                'label' => 'Lieu de naissance',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex : Antsirabe, Madagascar',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir votre lieu de naissance.'
                    ),
                    new Assert\Length(max: 100),
                ],
            ])

            // EMAIL
            ->add('emailUsers', EmailType::class, [
                'label' => 'Adresse email',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@email.com',
                    'autocomplete' => 'email',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez entrer votre email.'
                    ),
                    new Assert\Email(
                        message: 'Adresse email invalide.'
                    ),
                    new Assert\Length(max: 255),
                ],
            ])

            // CONDITIONS
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'J’accepte les conditions d’utilisation',
                'mapped' => false,
                'required' => true,
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'constraints' => [
                    new Assert\IsTrue(
                        message: 'Vous devez accepter les conditions.'
                    ),
                ],
            ])

            // MOT DE PASSE
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
                'mapped' => false,
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Créez votre mot de passe',
                    'autocomplete' => 'new-password',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir un mot de passe.'
                    ),
                    new Assert\Length(
                        min: 8,
                        max: 4096,
                        minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.'
                    ),
                ],
            ])

            // PHOTO DE PROFIL
            ->add('imageFile', VichImageType::class, [
                'label' => 'Photo de profil',
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
                'image_uri' => false,
                'asset_helper' => false,
                'constraints' => [
                    new Assert\File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        maxSizeMessage: 'La photo ne doit pas dépasser 5 Mo.',
                        mimeTypesMessage: 'Veuillez choisir une image JPG, PNG ou WEBP.'
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Users::class,
        ]);
    }
}
