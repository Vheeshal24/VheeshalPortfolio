<?php

use App\Mail\PortfolioContact;
use Illuminate\Support\Facades\Mail;

test('portfolio pages load', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('about'))->assertOk();
    $this->get(route('projects'))->assertOk();
    $this->get(route('resume'))->assertOk();
    $this->get(route('contact'))->assertOk();
});

test('resume endpoints return pdf responses', function () {
    $this->get(route('resume.preview'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');

    $this->get(route('resume.download'))
        ->assertOk();
});

test('contact form validates required fields', function () {
    $this->post(route('contact.submit'), [
        'name' => '',
        'email' => '',
        'message' => '',
    ])->assertSessionHasErrors(['name', 'email', 'message']);
});

test('contact form sends an email and flashes success', function () {
    Mail::fake();
    config()->set('portfolio.contact_to', 'receiver@example.com');

    $this->post(route('contact.submit'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'Hello from the contact form.',
        'website' => '',
    ])->assertSessionHas('status');

    Mail::assertSent(PortfolioContact::class, function (PortfolioContact $mail) {
        return $mail->name === 'Jane Doe'
            && $mail->email === 'jane@example.com'
            && $mail->body === 'Hello from the contact form.';
    });
});

test('contact honeypot does not send email', function () {
    Mail::fake();
    config()->set('portfolio.contact_to', 'receiver@example.com');

    $this->post(route('contact.submit'), [
        'name' => 'Spam Bot',
        'email' => 'bot@example.com',
        'message' => 'spam',
        'website' => 'https://spam.example',
    ])->assertSessionHas('status');

    Mail::assertNothingSent();
});
