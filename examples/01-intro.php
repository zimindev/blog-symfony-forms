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
