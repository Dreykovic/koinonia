<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_and_reset_pages_render(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('btn-itcj-login');
        $this->get(route('password.reset', 'jeton'))->assertOk()->assertSee('btn-itcj-login');
        $this->get(route('login'))->assertOk()->assertSee('btn-itcj-login');
    }

    public function test_unknown_email_shows_a_translated_message(): void
    {
        $this->post(route('password.email'), ['email' => 'inconnu@example.test'])
            ->assertSessionHasErrors(['email' => 'Aucun compte ne correspond à cette adresse email.']);
    }

    public function test_known_email_receives_a_french_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status', 'Nous vous avons envoyé par email le lien de réinitialisation.');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $mail = $notification->toMail($user);
            $this->assertSame('Réinitialisation de votre mot de passe', $mail->subject);

            return true;
        });
    }
}
