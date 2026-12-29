<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class AuthTest extends RailwayTestCase
{
    public function test_guest_continues_selected_schedule_after_registration_and_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk ke akunmu');
        $this->get('/jadwal')->assertOk()->assertSee('Taksaka')->assertSee('Masuk untuk memesan tiket');
        $this->get('/register?jadwal='.$this->schedule->id)->assertOk();
        $login = ['email' => 'customer@example.test', 'password' => 'aman-untuk-tes'];
        $this->post('/register', $login + ['name' => 'Pelanggan', 'identity_number' => '1234567890123456', 'role' => 'petugas', 'terms' => '1'])
            ->assertRedirect('/');
        $user = User::whereEmail($login['email'])->firstOrFail();
        $this->assertSame('pemesan', $user->role);
        $this->assertTrue(Hash::check($login['password'], $user->password));
        $this->post('/login', $login + ['role' => 'petugas'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', $login + ['role' => 'pemesan'])->assertRedirect(route('bookings.create', $this->schedule));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_separate_access_for_staff_customer_and_guest(): void
    {
        $this->get('/transaksi')->assertRedirect('/');
        $this->get('/petugas/validasi')->assertRedirect('/');
        $this->actingAs($this->customer)->get('/petugas/transaksi')->assertForbidden();
        $this->get('/petugas/validasi')->assertForbidden();
        $this->actingAs($this->staff)->get('/transaksi')->assertForbidden();
        $this->get('/petugas/transaksi')->assertOk();
        $this->get('/petugas/validasi')->assertOk();
    }

    public function test_home_carousel_and_navigation_match_the_visitors_role(): void
    {
        $this->get('/jadwal')->assertOk()
            ->assertSee('Pengunjung')->assertSee('promo-carousel')
            ->assertSee('href="#journey-search"', false)->assertDontSee(route('tickets.index'));

        $this->actingAs($this->customer)->get('/jadwal')->assertOk()
            ->assertSee($this->customer->name)->assertSee(route('tickets.index'))
            ->assertSee('promo-carousel')->assertSee('href="#journey-search"', false)
            ->assertDontSee(route('staff.validate'));

        $this->actingAs($this->staff)->get('/petugas/transaksi')->assertOk()
            ->assertSee($this->staff->name)->assertSee('promo-carousel')
            ->assertSee('href="#daftar-transaksi"', false)
            ->assertSee(route('staff.validate'))->assertSee(route('staff.jadwal.index'))
            ->assertDontSee('#journey-search');
    }

    public function test_reset_link_can_change_password_only_once(): void
    {
        Notification::fake();
        $user = $this->customer;
        $this->post('/lupa-password', ['email' => $user->email])->assertRedirect('/');
        $notice = Notification::sent($user, ResetPassword::class)->sole();
        $this->get(route('password.reset', ['token' => $notice->token, 'email' => $user->email]))->assertOk();
        $data = ['token' => $notice->token, 'email' => $user->email, 'password' => 'ganti-password', 'password_confirmation' => 'ganti-password'];
        $this->post('/reset-password', $data)->assertRedirect('/')->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('ganti-password', $user->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }
}
