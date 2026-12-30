<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Livewire\ChatComponent;
use App\Models\ChatMessage;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

class SohbetTest extends TestCase
{
    public function test_mesaj_gonderilir(): void
    {
        Event::fake([MessageSent::class]);
        $this->actingAs($this->kullanici('Personel'));

        $this->get('/dashboard/chat')->assertOk()->assertSeeLivewire(ChatComponent::class);
        Livewire::test(ChatComponent::class)->set('message', '  Merhaba  ')->call('sendMessage')->assertSet('message', '')->assertSee('Merhaba');

        $this->assertSame('Merhaba', ChatMessage::sole()->message);
        Event::assertDispatched(MessageSent::class);
    }

    public function test_bos_mesaj_gonderilmez(): void
    {
        $this->actingAs($this->kullanici('Personel'));

        Livewire::test(ChatComponent::class)->set('message', '   ')->call('sendMessage')->assertHasErrors('message');

        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_cumle_icinde_etiketlenen_kullanici_bildirim_alir(): void
    {
        $ali = $this->kullanici('Çizimci', ['name' => 'Ali Kaya']);
        $alican = $this->kullanici('Personel', ['name' => 'Ali Kayacan']);
        $gonderen = $this->kullanici('Admin', ['name' => 'Zeynep Demir']);

        Livewire::actingAs($gonderen)->test(ChatComponent::class)
            ->set('message', '@Ali Kaya çizimi bugün yükler misin?')
            ->call('sendMessage')
            ->assertSeeHtml('<span class="mentioned-user">@Ali Kaya</span> çizimi');

        $this->assertSame('Zeynep Demir sizi bir mesajda etiketledi', $ali->notifications()->sole()->data['title']);
        $this->assertSame(0, $alican->notifications()->count());

        $this->actingAs($ali)->get('/dashboard')->assertSee('çizimi bugün yükler misin?');
        $this->get('/notifications/'.$ali->notifications()->sole()->id)->assertRedirect('/dashboard/chat');
        $this->assertSame(0, $ali->unreadNotifications()->count());
    }

    public function test_mesajdaki_html_calistirilmaz(): void
    {
        $this->actingAs($this->kullanici('Personel'));

        Livewire::test(ChatComponent::class)
            ->set('message', '<script>alert(1)</script>')
            ->call('sendMessage')
            ->assertDontSeeHtml('<script>alert(1)</script>');
    }

    public function test_kullanici_listesi_kendisini_icermez(): void
    {
        $this->kullanici('Çizimci', ['name' => 'Mehmet Ak']);
        $user = $this->kullanici('Personel', ['name' => 'Mehmet Can']);

        $this->actingAs($user);

        $this->assertSame(['Mehmet Ak'], (new ChatComponent)->getUsersList('mehmet'));
    }
}
