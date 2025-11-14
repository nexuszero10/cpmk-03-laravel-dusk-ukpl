<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Music;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class CrudFeatureTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->type('@email', $user->email)
                ->type('@password', 'password')
                ->press('@login-button')
                ->assertPathIs('/musics')
                ->assertSee('Daftar Musik');
        });
    }

    public function test_user_can_create_music()
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/musics')
                ->click('@create-music')
                ->type('@title', 'Lagu Uji Coba')
                ->type('@artist', 'Artis Uji')
                ->type('@album', 'Album Dusk')
                ->type('@duration', '240')
                ->type('@description', 'Lagu untuk pengujian otomatis Dusk')
                ->press('@save')
                ->waitFor('@flash-success')
                ->assertSee('Data berhasil ditambahkan');
        });
    }

    public function test_user_can_see_music_in_list()
    {
        $user = User::factory()->create();
        $music = Music::factory()->create(['title' => 'Lagu Uji Coba', 'artist' => 'Artis Uji']);

        $this->browse(function (Browser $browser) use ($user, $music) {
            $browser->loginAs($user)
                ->visit('/musics')
                ->assertSee($music->title)
                ->assertSee($music->artist);
        });
    }

    public function test_user_can_update_music()
    {
        $user = User::factory()->create();
        $music = Music::factory()->create(['title' => 'Lagu Lama', 'artist' => 'Artis Uji']);

        $this->browse(function (Browser $browser) use ($user, $music) {
            $browser->loginAs($user)
                ->visit('/musics')
                ->click("@edit-{$music->id}")
                ->clear('@title')
                ->type('@title', 'Lagu Uji Edit')
                ->press('@update')
                ->waitFor('@flash-success')
                ->assertSee('Data berhasil diperbarui');
        });
    }

    public function test_user_can_delete_music()
    {
        $user = User::factory()->create();
        $music = Music::factory()->create(['title' => 'Lagu Uji Edit', 'artist' => 'Artis Uji']);

        $this->browse(function (Browser $browser) use ($user, $music) {
            $browser->loginAs($user)
                ->visit('/musics')
                ->press("@delete-{$music->id}")
                ->pause(500)
                ->waitFor('@flash-success')
                ->assertSee('Data berhasil dihapus')
                ->assertDontSee('Lagu Uji Edit');
        });
    }
}
