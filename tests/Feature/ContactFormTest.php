<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'name' => 'Pengunjung Uji',
        'email' => 'uji@example.com',
        'subject' => 'Halo',
        'message' => 'Halo, ini pesan uji dari Feature Test.',
    ];

    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $this->post('/contact', $this->valid)->assertRedirect();

        $this->assertDatabaseHas('contacts', ['email' => 'uji@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected(): void
    {
        Queue::fake();

        $this->post('/contact', ['name' => '', 'email' => 'bukan-email'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }

    public function test_message_shorter_than_10_characters_is_rejected(): void
    {
        $this->post('/contact', array_merge($this->valid, ['message' => 'pendek']))
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_fourth_contact_in_one_minute_gets_429(): void
    {
        Queue::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $this->valid)->assertRedirect();
        }

        $this->post('/contact', $this->valid)->assertStatus(429);
        $this->assertDatabaseCount('contacts', 3);
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $contact = Contact::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/contacts/' . $contact->id)->assertOk();

        $this->assertTrue($contact->fresh()->is_read);
    }
}
