# Symfony Forms: Create, Handle and Render 📝

![Symfony Forms: Create, Handle and Render](cover.png)

> Build forms in Symfony: form types, handling a request, errors, Twig rendering, file fields, CSRF protection and dynamic fields.

📖 Read on the blog: [blog.zimin.dev/symfony-forms-create-handle-render](https://blog.zimin.dev/symfony-forms-create-handle-render/)

▶️ Live demo: [zimindev.github.io/blog-symfony-forms](https://zimindev.github.io/blog-symfony-forms/)

Hi, friends! A form is the same work every time: show the fields, read the request, check, show the errors, save. Symfony does all this, and you only describe the fields. In the demo we fill in the form twice.

```php
<?php
namespace App;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{ChoiceType, EmailType, IntegerType, SubmitType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints as Assert;

class Booking
{
    #[Assert\NotBlank, Assert\Email] public ?string $email = null;
    #[Assert\Range(min: 1, max: 8)] public ?int $guests = 2;
    public string $hall = 'garden';
}

class BookingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class)
            ->add('guests', IntegerType::class, ['label' => 'How many of you?'])
            ->add('hall', ChoiceType::class, ['choices' => ['Garden' => 'garden', 'Terrace' => 'terrace']])
            ->add('save', SubmitType::class, ['label' => 'Book']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Booking::class]);
    }
}

class BookingController extends AbstractController
{
    #[Route('/booking', name: 'booking')]
    public function new(Request $request): Response
    {
        $booking = new Booking();
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // here we save to the database
            $this->addFlash('success', "A table in the $booking->hall for $booking->guests");
            return $this->redirectToRoute('thanks');
        }

        return $this->render('booking.html.twig', ['form' => $form]);
    }

    #[Route('/thanks', name: 'thanks')]
    public function thanks(Request $request): Response
    {
        return new Response(implode($request->getSession()->getFlashBag()->get('success')));
    }
}

template('booking.html.twig', '<!doctype html><title>Booking</title><body>{{ form(form) }}</body>');

visit('/booking', quiet: true);
echo page_text('label'), "\n";

submit('Book', ['booking[email]' => 'olena@', 'booking[guests]' => 20], quiet: true);
echo "Errors:\n", page_text('li'), "\n";

submit('Book', ['booking[email]' => 'olena@example.com', 'booking[guests]' => 4, 'booking[hall]' => 'terrace']);
visit('/thanks');
```

Symfony answers 422 to a wrong form and shows it again with the errors and with what the person has entered.

## Create

```bash
composer require symfony/form symfony/validator
php bin/console make:form BookingType
```

If you give the name of an entity, the fields will be taken from it.

## Show it in a template

```twig
{{ form_start(form) }}
  {{ form_errors(form) }}

  {{ form_row(form.email) }}

  <div class="field">
    {{ form_label(form.guests) }}
    {{ form_widget(form.guests, {attr: {class: 'input', min: 1, max: 8}}) }}
    {{ form_errors(form.guests) }}
    {{ form_help(form.guests) }}
  </div>

  <button>Book</button>
{{ form_end(form) }}
```

`form_end` prints everything that you forgot, together with the hidden CSRF field. Always call it.

Ready styles for the whole site:

`config/packages/twig.yaml`:

```yaml
twig:
    form_themes: ['bootstrap_5_layout.html.twig']
```

There is also one for Tailwind: `tailwind_2_layout.html.twig`.

## Popular field types

```php
->add('text', TextareaType::class, ['attr' => ['rows' => 6]])
->add('password', RepeatedType::class, ['type' => PasswordType::class])
->add('date', DateType::class)
->add('price', MoneyType::class, ['currency' => 'UAH', 'divisor' => 100])
->add('status', EnumType::class, ['class' => Status::class])
->add('author', EntityType::class, ['class' => Author::class, 'choice_label' => 'name'])
->add('agree', CheckboxType::class, ['mapped' => false, 'constraints' => [new IsTrue()]])
```

`mapped => false` means that there is no such property in the object: "I agree to the rules" does not need to be stored.

## A file

```php
->add('photo', FileType::class, [
    'mapped' => false,
    'required' => false,
    'constraints' => [new Assert\Image(maxSize: '5M')],
])
```

```php
$photo = $form->get('photo')->getData();
if ($photo) {
    $name = bin2hex(random_bytes(16)) . '.' . $photo->guessExtension();
    $photo->move($this->getParameter('kernel.project_dir') . '/public/uploads', $name);
    $post->setPhoto($name);
}
```

Do not use the name of the file from the visitor.

## Edit an existing record

It is the same form, only not an empty object goes into it: `$this->createForm(PostType::class, $post)`. After `isValid()` call `flush()`.

## A form that depends on data

```php
$builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
    if ($event->getData()?->isPublished()) {
        $event->getForm()->remove('slug');
    }
});
```

## Common mistakes

- **The form is always invalid without errors**: the CSRF field is not in the template. Add `form_end` or `form_rest`.
- **After F5 the record doubles**: after saving there must be a redirect.
- **The page does not react to errors with Turbo**: pass the form itself to `render()`, then the answer will be 422.

Read more: [Forms](https://symfony.com/doc/current/forms.html) in the documentation.

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Symfony application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-symfony-playground](https://github.com/zimindev/blog-symfony-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-create.sh](examples/02-create.sh)
- [03-show-it-in-a-template.html.twig](examples/03-show-it-in-a-template.html.twig)
- [04-show-it-in-a-template.yaml](examples/04-show-it-in-a-template.yaml)
- [05-popular-field-types.php](examples/05-popular-field-types.php)
- [06-a-file.php](examples/06-a-file.php)
- [07-a-file.php](examples/07-a-file.php)
- [08-a-form-that-depends-on-data.php](examples/08-a-form-that-depends-on-data.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
