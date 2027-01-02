<?php

namespace App\Form;

use App\Entity\Users;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Form\Type\VichImageType;

class UsersFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Informations personnelles
        $textes = [
            'nomUsers'        => ['Nom', true, 100],
            'prenomUsers'     => ['Prénom', false, 100],
            'lieuNaiss'       => ['Lieu de naissance', true, 100],
            'domicileUsers'   => ['Domicile', true, 255],
            'arrondissement'  => ['Arrondissement', false, 100],
            'professionUsers' => ['Profession', false, 100],
            'pereUsers'       => ['Père', false, 150],
            'mereUsers'       => ['Mère', false, 150],
            'lieuCin'         => ['Lieu de délivrance du CIN', false, 100],
            'duplicataCin'    => ['Duplicata du CIN', false, 50],
            'lieuDuplicata'   => ['Lieu du duplicata', false, 100],
        ];

        foreach ($textes as $champ => [$label, $obligatoire, $max]) {
            $constraints = [
                new Assert\Length(
                    max: $max,
                    maxMessage: 'Ce champ ne doit pas dépasser {{ limit }} caractères.'
                ),
            ];

            if ($obligatoire) {
                $constraints[] = new Assert\NotBlank(
                    message: 'Ce champ est obligatoire.'
                );
            }

            $builder->add($champ, TextType::class, [
                'label' => $label,
                'required' => $obligatoire,
                'empty_data' => $obligatoire ? '' : null,
                'trim' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => $constraints,
            ]);
        }

        // Dates
        $dates = [
            'dateNaiss'     => 'Date de naissance',
            'dateCin'       => 'Date du CIN',
            'dateDuplicata' => 'Date du duplicata',
        ];

        foreach ($dates as $champ => $label) {
            $builder->add($champ, DateType::class, [
                'label' => $label,
                'widget' => 'single_text',
                'required' => false,
                'input' => 'datetime',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new Assert\LessThanOrEqual(
                        value: 'today',
                        message: 'La date ne peut pas être future.'
                    ),
                ],
            ]);
        }

        $builder
            // Sexe
            ->add('sexeUsers', ChoiceType::class, [
                'label' => 'Sexe',
                'choices' => [
                    'Masculin' => 'Masculin',
                    'Féminin' => 'Féminin',
                ],
                'placeholder' => 'Sélectionner le sexe',
                'required' => true,
                'attr' => [
                    'class' => 'form-select',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez choisir le sexe.'
                    ),
                ],
            ])

            // CIN
            ->add('cinUsers', TextType::class, [
                'label' => 'Numéro CIN',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'maxlength' => 12,
                    'placeholder' => 'Ex : 123456789012',
                ],
                'constraints' => [
                    new Assert\Regex(
                        pattern: '/^\d{12}$/',
                        message: 'Le CIN doit contenir exactement 12 chiffres.'
                    ),
                ],
            ])

            // Email
            ->add('emailUsers', EmailType::class, [
                'label' => 'Adresse e-mail',
                'required' => true,
                'trim' => true,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@email.com',
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'L’adresse e-mail est obligatoire.'
                    ),
                    new Assert\Email(
                        message: 'Veuillez saisir une adresse e-mail valide.'
                    ),
                    new Assert\Length(max: 180),
                ],
            ])

            // Téléphone
            ->add('telephonUsers', TelType::class, [
                'label' => 'Numéro de téléphone',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '034 00 000 00',
                ],
                'constraints' => [
                    new Assert\Regex(
                        pattern: '/^(\+261|0)\s?3\d(\s?\d){7}$/',
                        message: 'Numéro invalide (ex. 034 00 000 00).'
                    ),
                ],
            ])

            // Photo de profil
            ->add('imageFile', VichImageType::class, [
                'label' => 'Photo de profil',
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
                'image_uri' => false,
                'attr' => [
                    'class' => 'form-control',
                    'accept' => '.jpg,.jpeg,.png,.webp',
                ],
                'constraints' => [
                    new Assert\Image(
                        maxSize: '2M',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        mimeTypesMessage: 'Veuillez choisir une image JPG, PNG ou WEBP.'
                    ),
                ],
            ])

            // Mot de passe : facultatif lors de la modification
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'first_options' => [
                    'label' => 'Nouveau mot de passe',
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Laisser vide pour conserver l’ancien',
                        'autocomplete' => 'new-password',
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Confirmer le nouveau mot de passe',
                        'autocomplete' => 'new-password',
                    ],
                ],
                'invalid_message' => 'Les mots de passe ne correspondent pas.',
                'constraints' => [
                    new Assert\Length(
                        min: 8,
                        max: 4096,
                        minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.'
                    ),
                ],
            ]);

        // Champs accessibles uniquement à l'administrateur
        if ($options['is_admin']) {
            $builder
                ->add('roles', ChoiceType::class, [
                    'label' => 'Rôles du compte',
                    'choices' => [
                        'Utilisateur' => 'ROLE_USER',
                        'Administrateur' => 'ROLE_ADMIN',
                    ],
                    'multiple' => true,
                    'expanded' => true,
                    'required' => true,
                ])

                ->add('isEnabled', CheckboxType::class, [
                    'label' => 'Activer ce compte utilisateur',
                    'required' => false,
                ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Users::class,
            'is_admin' => false,
        ]);

        $resolver->setAllowedTypes('is_admin', 'bool');
    }
}
