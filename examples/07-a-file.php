<?php

$photo = $form->get('photo')->getData();
if ($photo) {
    $name = bin2hex(random_bytes(16)) . '.' . $photo->guessExtension();
    $photo->move($this->getParameter('kernel.project_dir') . '/public/uploads', $name);
    $post->setPhoto($name);
}
