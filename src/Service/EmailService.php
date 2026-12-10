<?php


namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use App\Entity\User;

class EmailService
{
    public function __construct(
        private readonly MailerInterface $mailer
    ) {}

    public function sendEmail(User $user): void
    {
        $email = new TemplatedEmail()
            ->from('webapp@adrar.local')
            ->to($user->getEmail())
            ->subject('Activation du compte')
            ->htmlTemplate('emails/activation.html.twig')
            ->context([
                'expediteur' => 'webapp@adrar.local',
                'destinataire' => $user,
            ]);
        try {

            $this->mailer->send($email);
        } catch (TransportExceptionInterface $t) {
            //traitement de l'exception
            echo $t->getMessage();
        }
    }

    public function sendResetPasswordEmail(User $user, string $resetUrl): void
    {
        $email = new TemplatedEmail()
            ->from('webapp@adrar.local')
            //TODO : destinataire = adresse du User
            ->to($user->getEmail()) 
            ->subject('Réinitialisation de votre mot de passe')
            // TODO : sélectionner emails/reset_password.html.twig
            ->htmlTemplate('emails/reset_password.html.twig')
            ->context([
                'expediteur' => 'webapp@adrar.local',
                'destinataire' => $user->getEmail(),
                'resetUrl' => $resetUrl,
            ]);

        try {

            $this->mailer->send($email);
        } catch (TransportExceptionInterface $t) {
            //traitement de l'exception
            echo $t->getMessage();
        }
    }
}
