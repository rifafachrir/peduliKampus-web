<?php

use App\Models\LaporanFasilitas;
use App\Models\User;

test('guests can read the facility report list and must log in to submit a report', function () {
    $this->get(route('laporan.index'))->assertOk()->assertViewIs('pages.laporan');
    $this->get(route('laporan.create'))->assertRedirect(route('login'));
    $this->post(route('laporan.store'))->assertRedirect(route('login'));
});

test('a signed-in user can submit a facility report that guests can read', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('laporan.create'))->assertOk()->assertViewIs('pages.buat-laporan');
    $this->post(route('laporan.store'), [
        'judul' => 'Lampu ruang kelas mati',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang 101',
        'jenis_fasilitas' => 'Lampu',
        'deskripsi' => 'Lampu mati sejak pagi.',
    ])->assertRedirectToRoute('laporan.index')
        ->assertSessionHas('success', 'Laporan berhasil dikirim.');

    $laporan = LaporanFasilitas::query()->sole();
    $this->assertDatabaseHas('laporan_fasilitas', [
        'id' => $laporan->id,
        'judul' => 'Lampu ruang kelas mati',
        'status' => 'Menunggu',
    ]);

    auth()->logout();

    $this->get(route('laporan.index'))->assertOk()->assertSeeText($laporan->judul);
    $this->get(route('laporan.show', $laporan))->assertOk()
        ->assertViewIs('pages.detail-laporan')
        ->assertSeeText($laporan->deskripsi);
    $this->get(route('laporan.show', $laporan->id + 1))->assertNotFound();
});
