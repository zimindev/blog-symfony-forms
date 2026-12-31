<?php

->add('text', TextareaType::class, ['attr' => ['rows' => 6]])
->add('password', RepeatedType::class, ['type' => PasswordType::class])
->add('date', DateType::class)
->add('price', MoneyType::class, ['currency' => 'UAH', 'divisor' => 100])
->add('status', EnumType::class, ['class' => Status::class])
->add('author', EntityType::class, ['class' => Author::class, 'choice_label' => 'name'])
->add('agree', CheckboxType::class, ['mapped' => false, 'constraints' => [new IsTrue()]])
