<?php

use App\Models\LaporanFasilitas;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guests can read the facility report list and must log in to submit a report', function () {
    $this->get(route('laporan.index'))->assertOk()->assertViewIs('pages.laporan')->assertDontSeeText('Kelola Laporan');
    $this->get(route('laporan.create'))->assertRedirect(route('login'));
    $this->post(route('laporan.store'))->assertRedirect(route('login'));
});

test('room filters include reported rooms across all buildings and ignore legacy building filters', function () {
    $laporan = buatLaporanFasilitasUntukTes(User::factory()->create());
    $laporan->update(['gedung' => 'Gedung Biru', 'ruangan' => 'Ruang Dosen', 'judul' => 'Lokasi bawaan']);
    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-002',
        'judul' => 'Lokasi tambahan',
        'gedung' => 'Gedung Timur',
        'ruangan' => 'Studio Musik',
    ])->save();
    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-003',
        'judul' => 'Ruangan tambahan',
        'ruangan' => 'Studio Seni',
    ])->save();

    $this->get(route('laporan.index', ['gedung' => 'other']))->assertOk()
        ->assertDontSee('name="gedung"', false)
        ->assertSeeText(['Studio Musik', 'Studio Seni', 'Lokasi tambahan', 'Ruangan tambahan', 'Lokasi bawaan']);
    $this->get(route('laporan.index', ['ruangan' => 'Studio Musik']))->assertOk()
        ->assertSee('<option value="Studio Musik" selected>', false)
        ->assertSeeText('Lokasi tambahan')->assertDontSeeText('Ruangan tambahan')->assertDontSeeText('Lokasi bawaan');
    $this->get(route('laporan.index', ['ruangan' => 'other']))->assertOk()
        ->assertSee('<option value="other" selected>Other</option>', false)
        ->assertSeeText('Lokasi tambahan')->assertSeeText('Ruangan tambahan')->assertDontSeeText('Lokasi bawaan');
    $this->get(route('laporan.index', ['gedung' => 'Gedung Biru', 'ruangan' => 'other']))->assertOk()
        ->assertSeeText('Lokasi tambahan')->assertSeeText('Ruangan tambahan')->assertDontSeeText('Lokasi bawaan');
});

test('the other facility filter shows reports whose facilities are outside the fixed choices', function () {
    $this->freezeTime();
    $pelapor = User::factory()->create();
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-002',
        'judul' => 'Dispenser rusak',
        'jenis_fasilitas' => 'Dispenser',
    ])->save();
    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-003',
        'judul' => 'Pintu rusak',
        'jenis_fasilitas' => 'Pintu',
    ])->save();
    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-004',
        'judul' => 'Kipas angin lama',
        'jenis_fasilitas' => 'Kipas angin',
        'status' => 'Selesai',
        'selesai_pada' => now()->subDays(31),
    ])->save();

    $response = $this->get(route('laporan.index', ['fasilitas' => 'other']));

    $response->assertOk()
        ->assertSee('<option value="other" selected>Other</option>', false)
        ->assertSee('<option value="AC" >AC</option>', false)
        ->assertDontSee('<option value="Dispenser"', false)
        ->assertDontSee('<option value="Pintu"', false)
        ->assertSeeText('Dispenser rusak')
        ->assertSeeText('Pintu rusak')
        ->assertDontSeeText('Kipas angin lama')
        ->assertDontSeeText('Proyektor rusak');
});

test('facility reports are paginated ten per page while retaining the selected filter', function () {
    $this->freezeTime();
    $pelapor = User::factory()->create();
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $laporan->update(['judul' => 'Proyektor pertama']);

    foreach (range(2, 11) as $nomor) {
        $laporan->replicate()->fill([
            'kode_laporan' => 'LAP-TEST-'.$nomor,
            'judul' => 'Proyektor laporan '.$nomor,
        ])->save();
    }

    $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-OTHER',
        'judul' => 'Dispenser rusak',
        'jenis_fasilitas' => 'Dispenser',
    ])->save();

    $pertama = $this->get(route('laporan.index', ['fasilitas' => 'Proyektor']));

    $pertama->assertOk()
        ->assertSee(route('laporan.index', ['fasilitas' => 'Proyektor', 'page' => 2]))
        ->assertDontSeeText('Dispenser rusak')
        ->assertDontSeeText('Proyektor pertama');
    expect($pertama->viewData('laporan'))->toHaveCount(10);

    $kedua = $this->get(route('laporan.index', ['fasilitas' => 'Proyektor', 'page' => 2]));

    $kedua->assertOk()->assertSeeText('Proyektor pertama');
    expect($kedua->viewData('laporan'))->toHaveCount(1);
});

test('the campus map displays report statuses by building, room and facility', function () {
    $this->freezeTime();
    $pelapor = User::factory()->create();
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $laporan->update(['ruangan' => 'Ruang Kuliah B.302']);
    $diproses = $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-002',
        'judul' => 'AC tidak dingin',
        'jenis_fasilitas' => 'AC',
        'status' => 'Diproses',
    ]);
    $diproses->save();
    $selesai = $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-003',
        'judul' => 'Pintu selesai diperbaiki',
        'ruangan' => 'Toilet Sayap Barat',
        'jenis_fasilitas' => 'Pintu',
        'status' => 'Selesai',
        'selesai_pada' => now(),
    ]);
    $selesai->save();
    $arsip = $selesai->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-004',
        'judul' => 'Laporan lama',
        'selesai_pada' => now()->subDays(31),
    ]);
    $arsip->save();
    $gedungLain = $laporan->replicate()->fill([
        'kode_laporan' => 'LAP-TEST-005',
        'judul' => 'Keluhan gedung lain',
        'gedung' => 'Gedung Baru',
    ]);
    $gedungLain->save();

    $response = $this->get(route('home', ['gedung' => 'Gedung Biru']));

    $response->assertOk()
        ->assertDontSee('name="gedung"', false)
        ->assertSeeText('Gedung Biru')
        ->assertSeeText('Proyektor rusak')
        ->assertSeeText('AC tidak dingin')
        ->assertSeeText('Pintu selesai diperbaiki')
        ->assertSee(route('laporan.show', $laporan))
        ->assertSee(route('laporan.create', ['gedung' => 'Gedung Biru', 'ruangan' => 'Ruang Kuliah B.302']))
        ->assertDontSeeText('Laporan lama')
        ->assertSeeText('Keluhan gedung lain');

    $ruangan = collect($response->viewData('ruangan'))->where('gedung', 'Gedung Biru')->keyBy('nama');
    expect($ruangan['Ruang Kuliah B.302']['menunggu'])->toBe(1);
    expect($ruangan['Ruang Kuliah B.302']['status'])->toBe('Menunggu');
    expect($ruangan['Ruang Kuliah B.302']['fasilitas']['AC'])->toBe('Diproses');
    expect($ruangan['Ruang Kuliah B.302']['fasilitas']['Proyektor'])->toBe('Menunggu');
    expect($ruangan['Toilet Sayap Barat']['status'])->toBe('Normal');
});

test('the campus map and report form include previously reported locations', function () {
    $pelapor = User::factory()->create();
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $laporan->update(['gedung' => 'Gedung Lama', 'ruangan' => 'Ruang 101']);

    $this->get(route('home', ['gedung' => 'Gedung Lama']))->assertOk()
        ->assertSeeText('Gedung Lama')
        ->assertSeeText('Ruang 101')
        ->assertSeeText('Proyektor rusak');

    $response = $this->actingAs($pelapor)->get(route('laporan.create', ['gedung' => 'Gedung Lama', 'ruangan' => 'Ruang 101']));

    $response->assertOk()->assertSee('<option value="Gedung Lama" selected>', false)
        ->assertDontSee('<option value="Ruang Dosen"', false);
    expect($response->viewData('daftarFasilitas')['Gedung Lama']['Ruang 101'])->toBe(['Proyektor']);
});

test('a campus manager can open reports from the shared navigation and report list', function () {
    Storage::fake('public');
    [$pengelola, $pengelolaLain] = User::factory()->count(2)->create(['role' => 'pengelola']);
    $pelapor = User::factory()->create(['role' => 'user']);
    $penggunaLain = User::factory()->create(['role' => 'user']);

    $this->actingAs($pelapor)->post(route('laporan.store'), [
        'judul' => 'Proyektor rusak',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang 101',
        'jenis_fasilitas' => 'Proyektor',
        'deskripsi' => 'Proyektor tidak menyala.',
        'foto' => fotoLaporanFasilitas(),
    ])->assertRedirectToRoute('laporan.index');
    $laporan = LaporanFasilitas::query()->sole();
    $notifikasi = Notifikasi::query()->sole();

    expect($notifikasi->jenis_notifikasi)->toBe(Notifikasi::JENIS_LAPORAN_FASILITAS);
    expect($notifikasi->users()->wherePivot('status', false)->pluck('users.id')->sort()->values()->all())
        ->toBe([$pengelola->id, $pengelolaLain->id]);
    expect($pelapor->notifikasi()->exists())->toBeFalse();
    expect($penggunaLain->notifikasi()->exists())->toBeFalse();

    $this->get(route('laporan.index'))->assertOk()->assertDontSeeText('Kelola Laporan');

    $this->actingAs($pengelola)->get(route('pengelola.laporan.index'))->assertOk()
        ->assertViewIs('pengelola.laporan.index')
        ->assertSeeText('Kelola Laporan')
        ->assertSeeText('Proyektor rusak')
        ->assertSeeText('Proyektor tidak menyala.')
        ->assertSeeText('Batas 7 Hari')
        ->assertSeeText('Laporan fasilitas baru')
        ->assertSee('Notifikasi, 1 belum dibaca')
        ->assertSee(route('pengelola.laporan.show', $laporan));

    $this->patch(route('notifikasi.baca', $notifikasi))
        ->assertRedirect(route('pengelola.laporan.show', $laporan));
    expect($pengelolaLain->notifikasi()->wherePivot('status', false)->count())->toBe(1);
});

test('a signed-in user can submit a facility report that guests can read', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    $this->get(route('laporan.create'))->assertOk()->assertViewIs('pages.buat-laporan');
    $this->post(route('laporan.store'), [
        'judul' => 'Lampu ruang kelas mati',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang 101',
        'jenis_fasilitas' => 'Lampu',
        'deskripsi' => 'Lampu mati sejak pagi.',
        'foto' => fotoLaporanFasilitas(),
    ])->assertRedirectToRoute('laporan.index')
        ->assertSessionHas('success', 'Laporan berhasil dikirim.');

    $laporan = LaporanFasilitas::query()->sole();
    $this->assertDatabaseHas('laporan_fasilitas', [
        'id' => $laporan->id,
        'judul' => 'Lampu ruang kelas mati',
        'status' => 'Menunggu',
    ]);
    $this->assertDatabaseCount('notifikasi', 0);

    auth()->logout();

    $this->get(route('laporan.index'))->assertOk()->assertSeeText($laporan->judul);
    $this->get(route('laporan.show', $laporan))->assertOk()
        ->assertViewIs('pages.detail-laporan')
        ->assertSeeText($laporan->deskripsi);
    $this->get(route('laporan.show', $laporan->id + 1))->assertNotFound();
});

test('a user can submit a report for a facility outside the available choices', function () {
    Storage::fake('public');
    $pelapor = User::factory()->create();

    $this->actingAs($pelapor)->post(route('laporan.store'), [
        'judul' => 'Dispenser rusak',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang Kuliah B.302',
        'jenis_fasilitas' => 'Dispenser',
        'deskripsi' => 'Dispenser tidak berfungsi.',
        'foto' => fotoLaporanFasilitas(),
    ])->assertRedirectToRoute('laporan.index');

    $laporan = LaporanFasilitas::query()->sole();
    expect($laporan->jenis_fasilitas)->toBe('Dispenser');
    Storage::disk('public')->assertExists($laporan->foto);
});

test('a custom facility name must fit within the database column length', function () {
    $pelapor = User::factory()->create();

    $this->actingAs($pelapor)->post(route('laporan.store'), [
        'judul' => 'Fasilitas rusak',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang Kuliah B.302',
        'jenis_fasilitas' => str_repeat('a', 256),
        'deskripsi' => 'Fasilitas tidak berfungsi.',
        'foto' => fotoLaporanFasilitas(),
    ])->assertSessionHasErrors('jenis_fasilitas');

    $this->assertDatabaseCount('laporan_fasilitas', 0);
});

test('a manager response notifies only the facility report owner', function (string $status) {
    Storage::fake('public');
    $pelapor = User::factory()->create(['role' => 'user']);
    $pengelola = User::factory()->create(['role' => 'pengelola']);
    $penggunaLain = User::factory()->create(['role' => 'user']);
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $catatan = 'Tim fasilitas telah memeriksa kondisi proyektor.';

    $this->actingAs($pengelola)->put(route('pengelola.laporan.update', $laporan), [
        'status' => $status,
        'catatan' => $catatan,
        'foto_bukti' => fotoLaporanFasilitas(),
    ])->assertRedirectToRoute('pengelola.laporan.index');

    expect($laporan->fresh()->status)->toBe($status);
    expect($laporan->tindakLanjuts()->sole()->catatan)->toBe($catatan);
    $notifikasi = $pelapor->notifikasi()->wherePivot('status', false)->sole();
    expect($notifikasi->deskripsi_notifikasi)->toContain($catatan, $status, $laporan->judul);
    expect($pengelola->notifikasi()->exists())->toBeFalse();
    expect($penggunaLain->notifikasi()->exists())->toBeFalse();

    $this->actingAs($pelapor)->get(route('laporan.show', $laporan))
        ->assertOk()->assertSee('Notifikasi, 1 belum dibaca')->assertSeeText('Respons baru laporan fasilitas');
    $this->patch(route('notifikasi.baca', $notifikasi))->assertRedirect(route('laporan.show', $laporan));
    expect($pelapor->notifikasi()->wherePivot('status', true)->count())->toBe(1);
})->with(['Diproses', 'Selesai', 'Ditolak']);

test('regular users see the access denied page for manager reports', function () {
    $pelapor = User::factory()->create(['role' => 'user']);
    $laporan = buatLaporanFasilitasUntukTes($pelapor);

    $this->actingAs($pelapor)->get(route('pengelola.laporan.index'))
        ->assertForbidden()
        ->assertSeeText('Akses ditolak')
        ->assertSeeText('Kembali ke Peta Kampus');

    $this->get(route('pengelola.laporan.show', $laporan))->assertForbidden();
});

test('unauthorized or invalid responses and invalid reports do not create notifications', function () {
    $pelapor = User::factory()->create(['role' => 'user']);
    $pengelola = User::factory()->create(['role' => 'pengelola']);
    $laporan = buatLaporanFasilitasUntukTes($pelapor);

    $this->actingAs($pelapor)->put(route('pengelola.laporan.update', $laporan), [
        'status' => 'Diproses',
        'catatan' => 'Laporan akan kami proses.',
    ])->assertForbidden();

    $this->post(route('laporan.store'), [])->assertSessionHasErrors('judul');
    $this->actingAs($pengelola)->put(route('pengelola.laporan.update', $laporan), [])
        ->assertSessionHasErrors(['status', 'catatan']);

    expect($laporan->fresh()->status)->toBe('Menunggu');
    $this->assertDatabaseCount('tindak_lanjuts', 0);
    $this->assertDatabaseCount('notifikasi', 0);
});

test('a legacy report without an owner can still receive a manager response', function () {
    $pengelola = User::factory()->create(['role' => 'pengelola']);
    $laporan = buatLaporanFasilitasUntukTes(null);

    $this->actingAs($pengelola)->put(route('pengelola.laporan.update', $laporan), [
        'status' => 'Diproses',
        'catatan' => 'Laporan sedang ditangani.',
    ])->assertRedirectToRoute('pengelola.laporan.index');

    expect($laporan->tindakLanjuts()->count())->toBe(1);
    $this->assertDatabaseCount('notifikasi', 0);
});

test('a closed facility report cannot send an additional response notification', function () {
    $pelapor = User::factory()->create(['role' => 'user']);
    $pengelola = User::factory()->create(['role' => 'pengelola']);
    $laporan = buatLaporanFasilitasUntukTes($pelapor);
    $laporan->update(['status' => 'Selesai', 'selesai_pada' => now()]);

    $this->actingAs($pengelola)->put(route('pengelola.laporan.update', $laporan), [
        'status' => 'Diproses',
        'catatan' => 'Laporan sedang ditangani.',
    ])->assertSessionHas('error', 'Laporan ini sudah ditutup dan tidak bisa diubah.');

    $this->assertDatabaseCount('tindak_lanjuts', 0);
    $this->assertDatabaseCount('notifikasi', 0);
});

function fotoLaporanFasilitas(): UploadedFile
{
    return UploadedFile::fake()->createWithContent('bukti.png', base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jW9kAAAAASUVORK5CYII='
    ));
}

function buatLaporanFasilitasUntukTes(?User $pelapor): LaporanFasilitas
{
    return LaporanFasilitas::create([
        'user_id' => $pelapor?->id,
        'kode_laporan' => 'LAP-TEST-001',
        'judul' => 'Proyektor rusak',
        'gedung' => 'Gedung Biru',
        'ruangan' => 'Ruang 101',
        'jenis_fasilitas' => 'Proyektor',
        'deskripsi' => 'Proyektor tidak menyala.',
        'status' => 'Menunggu',
    ]);
}
