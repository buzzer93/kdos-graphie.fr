<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Mailer\MailerInterface;

final class ContactMailer
{
    public function __construct(
        private readonly MailerInterface $mailer,
        #[Autowire('%env(string:MAIL_CONTACT)%')]
        private readonly string $contactAddress,
    ) {
    }

    /** @param array{name: string, email: string, subject: string, message: string} $data */
    public function sendContactMessage(array $data, ?UploadedFile $attachment = null): void
    {
        $email = (new TemplatedEmail())
            ->from($this->contactAddress)
            ->to($this->contactAddress)
            ->replyTo($data['email'])
            ->subject('[Contact] ' . $data['subject'])
            ->htmlTemplate('emails/contact_message.html.twig')
            ->context(['data' => $data, 'hasAttachment' => $attachment !== null]);

        if ($attachment !== null) {
            $email->attachFromPath(
                $attachment->getRealPath(),
                $attachment->getClientOriginalName(),
                $attachment->getMimeType() ?? 'application/octet-stream',
            );
        }

        $this->mailer->send($email);
    }
}
