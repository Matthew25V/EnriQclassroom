<?php
/**
 * Contact Form Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Validator;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\ContactInquiry;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Middleware\RateLimiter;
use Exception;

class ContactController
{
    public static function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // 1. Rate Limiting Check (5 per 10 mins)
        RateLimiter::enforce('contact');

        // 2. Validate CSRF Token
        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired. Please try submitting your inquiry again.');
            Response::redirect('contact.php');
        }

        // 3. Validate Inputs
        $validator = Validator::make($_POST)
            ->required('name', 'Full Name')
            ->min('name', 2)
            ->required('email', 'Email Address')
            ->email('email')
            ->required('subject', 'Subject')
            ->min('subject', 4)
            ->required('message', 'Message')
            ->min('message', 10);

        if ($validator->fails()) {
            $firstError = reset($validator->errors())[0];
            Session::setFlash('error', $firstError);
            Response::redirect('contact.php');
        }

        try {
            $inquiryId = ContactInquiry::create([
                'name'    => $_POST['name'],
                'email'   => $_POST['email'],
                'subject' => $_POST['subject'],
                'message' => $_POST['message']
            ]);

            AuditLog::record(null, 'CONTACT_INQUIRY', 'INQUIRY', $inquiryId, "Contact inquiry from: {$_POST['email']}");

            Session::setFlash('success', 'Thank you! Your inquiry has been transmitted to the EnriKlassroom team. We will respond promptly.');
            Response::redirect('contact.php');

        } catch (Exception $e) {
            Session::setFlash('error', 'Could not record message. Please try again.');
            Response::redirect('contact.php');
        }
    }
}

