<?php

$builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
    if ($event->getData()?->isPublished()) {
        $event->getForm()->remove('slug');
    }
});
