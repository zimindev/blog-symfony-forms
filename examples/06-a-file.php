<?php

->add('photo', FileType::class, [
    'mapped' => false,
    'required' => false,
    'constraints' => [new Assert\Image(maxSize: '5M')],
])
