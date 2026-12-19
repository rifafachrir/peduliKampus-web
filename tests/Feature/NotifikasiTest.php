<?php

use App\Models\LaporanBarang;
use App\Models\LaporanFasilitas;
use App\Models\Notifikasi;
use App\Models\ResponBarang;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('notification polling requires authentication and returns only changed personal notifications', function () {
    $this->getJson(route('notifikasi.index'))->assertUnauthorized();

    [$user, $lain] = User::factory()->count(2)->create();
    Notifikasi::factory()->hasAttached($lain)->create(['judul_notifikasi' => 'Pesan pribadi lain']);
    $pesan = Notifikasi::factory()->hasAttached($user)->create(['judul_notifikasi' => 'Pesan saya']);

    $response = $this->actingAs($user)->get(route('notifikasi.index'))->assertOk()
        ->assertSeeText(['Pesan saya', '1 baru'])->assertDontSeeText('Pesan pribadi lain');
    $headers = ['X-Versi-Notifikasi' => $response->viewData('versi')];
    $this->get(route('notifikasi.index'), $headers)->assertNoContent();

    $this->patch(route('notifikasi.baca', $pesan))->assertRedirect();
    $this->get(route('notifikasi.index'), $headers)->assertOk()->assertSee('Notifikasi, 0 belum dibaca');
});

test('a response notifies only the report owner and opens the response section', function () {
    $laporan = LaporanBarang::factory()->create(['nama_barang' => 'Tumbler hijau']);
    $pengirim = User::factory()->create(['name' => 'Dimas Wijaya']);

    $this->actingAs($pengirim)->post(route('lostFound.respons.store', $laporan), [
        'respons_barang' => 'Barang ada di pos satpam.',
    ])->assertRedirect(route('detailLostFound', $laporan).'#respons');

    $pesan = $laporan->user->notifikasi()->sole();
    expect($pengirim->notifikasi()->exists())->toBeFalse();

    $this->get(route('home'))->assertDontSee('Dimas Wijaya merespons');

    $this->actingAs($laporan->user)->get(route('home'))->assertOk()
        ->assertSee(['Notifikasi, 1 belum dibaca', '1 baru', 'Dimas Wijaya merespons postingan Tumbler hijau Anda.']);

    $this->patch(route('notifikasi.baca', $pesan))->assertRedirect(route('detailLostFound', $laporan).'#respons');
    $this->get(route('lostFound'))->assertSee('Notifikasi, 0 belum dibaca')
        ->assertDontSee('1 baru')->assertSee('Dimas Wijaya merespons');

    $this->delete(route('lostFound.destroy', $laporan))->assertRedirect(route('lostFound'));
    $this->assertModelMissing($pesan);
});

test('responding to your own report creates no notification', function () {
    $laporan = LaporanBarang::factory()->create();

    $this->actingAs($laporan->user)->post(route('lostFound.respons.store', $laporan), [
        'respons_barang' => 'Barang sudah ditemukan.',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseCount('notifikasi', 0);
});

test('tagging participants sends one notification to each tagged user including the report owner', function () {
    $pemilik = User::factory()->create(['name' => 'Pemilik Postingan']);
    $peserta = User::factory()->create(['name' => 'Peserta Ditag']);
    $pesertaLain = User::factory()->create(['name' => 'Peserta Lain']);
    $pengirim = User::factory()->create(['name' => 'Pengirim Respons']);
    $laporan = LaporanBarang::factory()->for($pemilik)->create();
    ResponBarang::factory()->for($laporan)->for($peserta)->create();
    ResponBarang::factory()->for($laporan)->for($pesertaLain)->create();

    $this->actingAs($pengirim)->get(route('detailLostFound', $laporan))->assertOk()
        ->assertSee('Tag Pemilik Postingan')->assertSee('Tag Peserta Ditag');

    $this->post(route('lostFound.respons.store', $laporan), [
        'respons_barang' => 'Barang sudah ada di pos satpam.',
        'tag_user_ids' => [$pemilik->id, $peserta->id],
    ])->assertRedirect(route('detailLostFound', $laporan).'#respons');

    $respons = $laporan->respons()->where('user_id', $pengirim->id)->sole();
    expect($respons->penggunaDitag()->pluck('users.id')->sort()->values()->all())->toBe([$pemilik->id, $peserta->id]);
    expect($pemilik->notifikasi()->count())->toBe(1);
    $pesan = $peserta->notifikasi()->wherePivot('status', false)->sole();
    expect($pesan->judul_notifikasi)->toBe('Anda ditag di Lost & Found');
    expect($pesertaLain->notifikasi()->exists())->toBeFalse();
    expect($pengirim->notifikasi()->exists())->toBeFalse();

    $this->get(route('detailLostFound', $laporan))->assertOk()
        ->assertSeeText('@Pemilik Postingan')->assertSeeText('@Peserta Ditag');

    $this->actingAs($peserta)->patch(route('notifikasi.baca', $pesan))
        ->assertRedirect(route('detailLostFound', $laporan).'#respons');
});

test('the owner may tag a commenter and only newly added tags notify on edit', function () {
    $laporan = LaporanBarang::factory()->create();
    [$peserta, $pesertaBaru] = User::factory()->count(2)->create();
    ResponBarang::factory()->for($laporan)->for($peserta)->create();
    ResponBarang::factory()->for($laporan)->for($pesertaBaru)->create();

    $this->actingAs($laporan->user)->post(route('lostFound.respons.store', $laporan), [
        'respons_barang' => 'Terima kasih atas informasinya.',
        'tag_user_ids' => [$peserta->id],
    ])->assertSessionHasNoErrors();
    $respons = $laporan->respons()->where('user_id', $laporan->user_id)->sole();

    $this->patch(route('lostFound.respons.update', [$laporan, $respons]), [
        'respons_barang' => 'Terima kasih, barang sudah aman.',
        'tag_dikirim' => '1',
        'tag_user_ids' => [$peserta->id, $pesertaBaru->id],
    ])->assertSessionHasNoErrors();

    expect($peserta->notifikasi()->count())->toBe(1);
    expect($pesertaBaru->notifikasi()->count())->toBe(1);
    expect($laporan->user->notifikasi()->exists())->toBeFalse();

    $this->patch(route('lostFound.respons.update', [$laporan, $respons]), [
        'respons_barang' => 'Terima kasih semuanya.',
        'tag_dikirim' => '1',
    ])->assertSessionHasNoErrors();

    expect($respons->penggunaDitag()->count())->toBe(0);
    expect(Notifikasi::count())->toBe(2);
});

test('tagging yourself or someone outside the conversation is rejected without creating a response', function () {
    $laporan = LaporanBarang::factory()->create();
    $pengirim = User::factory()->create();
    $penggunaLain = User::factory()->create();

    $this->actingAs($pengirim)->post(route('lostFound.respons.store', $laporan), [
        'respons_barang' => 'Barang ada di pos satpam.',
        'tag_user_ids' => [$pengirim->id, $penggunaLain->id],
    ])->assertSessionHasErrors(['tag_user_ids.0', 'tag_user_ids.1']);

    $this->assertDatabaseCount('respon_barang', 0);
    $this->assertDatabaseCount('notifikasi', 0);
});

test('marking all as read updates only the signed-in recipient including for shared notifications', function () {
    [$pertama, $kedua, $penggunaLain] = User::factory()->count(3)->create();
    $bersama = Notifikasi::factory()->hasAttached(collect([$pertama, $kedua]))->create();
    Notifikasi::factory()->hasAttached($pertama)->create();

    $this->patch(route('notifikasi.baca', $bersama))->assertRedirect(route('login'));
    $this->patch(route('notifikasi.baca-semua'))->assertRedirect(route('login'));
    $this->actingAs($penggunaLain)->patch(route('notifikasi.baca', $bersama))->assertNotFound();

    $this->actingAs($pertama)->followingRedirects()->from(route('home'))
        ->patch(route('notifikasi.baca-semua'))
        ->assertOk()->assertSee('Notifikasi, 0 belum dibaca')->assertSee('data-buka-otomatis="true"', false);

    expect($pertama->notifikasi()->wherePivot('status', true)->count())->toBe(2);
    expect($kedua->notifikasi()->wherePivot('status', false)->count())->toBe(1);
});

test('the same notification popup renders on the facility and account navigation', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    Notifikasi::factory()->hasAttached($user)->create(['judul_notifikasi' => 'Notifikasi yang sama']);

    $this->actingAs($user);

    $this->post(route('laporan.store'), [
        'judul' => 'Papan tulis rusak',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang 101',
        'jenis_fasilitas' => 'Papan tulis',
        'deskripsi' => 'Permukaannya terkelupas.',
        'foto' => UploadedFile::fake()->createWithContent('bukti.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jW9kAAAAASUVORK5CYII='
        )),
    ])->assertRedirectToRoute('laporan.index');

    $laporan = LaporanFasilitas::query()->sole();

    foreach ([
        route('laporan.index'),
        route('buatLaporan'),
        route('laporan.show', $laporan),
        route('dashboard'),
        route('profile.edit'),
    ] as $url) {
        $this->get($url)->assertOk()->assertSee(['Notifikasi, 1 belum dibaca', 'Notifikasi yang sama']);
    }
});

test('the report owner is offered a delete confirmation for their report', function () {
    $laporan = LaporanBarang::factory()->create();

    $this->get(route('lostFound'))->assertDontSee('popup-hapus-postingan');
    $this->actingAs($laporan->user)->get(route('lostFound'))
        ->assertSee(['popup-hapus-postingan', 'Hapus postingan ini?', 'Batal', 'Ya, hapus', route('lostFound.destroy', $laporan)]);
});
