<?php

use App\Models\LaporanBarang;
use App\Models\ResponBarang;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('the public forum lists summaries and the detail shows only responses to that report', function () {
    $owner = User::factory()->create(['name' => 'Dewi Pratama']);
    $report = LaporanBarang::factory()->for($owner)->create([
        'nama_barang' => 'Tumbler hijau',
        'lokasi_barang' => 'Perpustakaan Kampus',
        'deskripsi_barang' => str_repeat('Barang tertinggal dekat meja baca. ', 8).'Hubungi petugas lobi.',
    ]);
    $response = ResponBarang::factory()->for($report)->create(['respons_barang' => 'Ada di pos satpam.']);
    ResponBarang::factory()->create(['respons_barang' => 'Respons milik laporan lain.']);

    $this->get(route('lostFound'))
        ->assertOk()
        ->assertSee(['Dewi Pratama', 'Tumbler hijau', 'Perpustakaan Kampus', '1 respons'])
        ->assertDontSee('Hubungi petugas lobi.');

    $this->get(route('detailLostFound', $report))
        ->assertOk()
        ->assertSee(['Hubungi petugas lobi.', $response->user->name, 'Ada di pos satpam.'])
        ->assertDontSee('Respons milik laporan lain.');
});

test('lost and found posts are paginated ten per page while retaining the search', function () {
    $owner = User::factory()->create();
    LaporanBarang::factory()->for($owner)->count(11)->create(['nama_barang' => 'Payung kampus']);
    LaporanBarang::factory()->for($owner)->create(['nama_barang' => 'Dompet kampus']);

    $firstPage = $this->get(route('lostFound', ['cari' => 'Payung']));

    $firstPage->assertOk()
        ->assertSee(route('lostFound', ['cari' => 'Payung', 'page' => 2]))
        ->assertDontSeeText('Dompet kampus');
    expect($firstPage->viewData('laporan'))->toHaveCount(10);

    $secondPage = $this->get(route('lostFound', ['cari' => 'Payung', 'page' => 2]));

    $secondPage->assertOk()->assertSeeText('Payung kampus')->assertDontSeeText('Dompet kampus');
    expect($secondPage->viewData('laporan'))->toHaveCount(1);
});

test('owners can create, replace and delete report photos while managing reports', function () {
    $disk = Storage::fake('foto_laporan_barang');
    $owner = User::factory()->create();
    $photoContents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jW9kAAAAASUVORK5CYII=');
    $payload = [
        'nama_barang' => 'Dompet biru',
        'lokasi_barang' => 'Kantin',
        'deskripsi_barang' => 'Dompet tertinggal di meja dekat kasir.',
        'tanggal_kejadian' => '2026-01-03',
        'user_id' => User::factory()->create()->id,
        'foto' => UploadedFile::fake()->createWithContent('dompet.png', $photoContents),
    ];

    $this->actingAs($owner)->get(route('buatPostingan'))->assertOk();
    $create = $this->post(route('lostFound.store'), $payload);

    $report = LaporanBarang::sole();
    $create->assertRedirect(route('detailLostFound', $report));
    expect($report->user_id)->toBe($owner->id);
    $firstPhoto = $report->url_foto_barang;
    $disk->assertExists($firstPhoto);
    $this->get(route('lostFound.foto', $report))->assertOk()->assertHeader('Content-Type', 'image/png');
    $this->get(route('lostFound'))->assertSee(route('lostFound.foto', $report));

    $this->get(route('lostFound.edit', $report))->assertOk()->assertSee('Dompet biru');
    $this->patch(route('lostFound.update', $report), array_replace($payload, [
        'nama_barang' => 'Dompet kulit biru',
        'foto' => UploadedFile::fake()->createWithContent('dompet-baru.png', $photoContents),
    ]))->assertRedirect(route('detailLostFound', $report));

    $report->refresh();
    expect($report->nama_barang)->toBe('Dompet kulit biru');
    $disk->assertMissing($firstPhoto);
    $disk->assertExists($report->url_foto_barang);

    $this->patch(route('lostFound.update', $report), array_diff_key($payload, ['foto' => true]))
        ->assertRedirect(route('detailLostFound', $report));
    expect($report->fresh()->url_foto_barang)->toBe($report->url_foto_barang);

    $response = ResponBarang::factory()->for($report)->create();
    $this->delete(route('lostFound.destroy', $report))->assertRedirect(route('lostFound'));

    $this->assertModelMissing($report);
    $this->assertModelMissing($response);
    $disk->assertMissing($report->url_foto_barang);
});

test('a new report requires a photo', function () {
    $owner = User::factory()->create();

    $this->actingAs($owner)->from(route('buatPostingan'))->post(route('lostFound.store'), [
        'nama_barang' => 'Payung',
        'lokasi_barang' => 'Perpustakaan',
        'deskripsi_barang' => 'Payung dengan gagang kayu.',
        'tanggal_kejadian' => '2026-01-03',
    ])->assertRedirect(route('buatPostingan'))
        ->assertSessionHasErrors(['foto' => 'Foto barang wajib diunggah.']);

    $this->assertDatabaseCount('laporan_barang', 0);
});

test('an existing report without a photo requires one when edited', function () {
    $owner = User::factory()->create();
    $report = LaporanBarang::factory()->for($owner)->create(['url_foto_barang' => null]);

    $this->actingAs($owner)->from(route('lostFound.edit', $report))->patch(route('lostFound.update', $report), [
        'nama_barang' => 'Payung',
        'lokasi_barang' => 'Perpustakaan',
        'deskripsi_barang' => 'Payung dengan gagang kayu.',
        'tanggal_kejadian' => '2026-01-03',
    ])->assertRedirect(route('lostFound.edit', $report))
        ->assertSessionHasErrors(['foto' => 'Foto barang wajib diunggah.']);
});

test('invalid reports and files are rejected', function () {
    $disk = Storage::fake('foto_laporan_barang');
    $owner = User::factory()->create();
    $file = UploadedFile::fake()->createWithContent('bukan-foto.png', 'Ini bukan foto.');

    $this->actingAs($owner)->from(route('buatPostingan'))->post(route('lostFound.store'), [
        'foto' => new UploadedFile($file->getPathname(), 'bukan-foto.png', test: true),
    ])->assertRedirect(route('buatPostingan'))
        ->assertSessionHasErrors(['nama_barang', 'lokasi_barang', 'deskripsi_barang', 'tanggal_kejadian', 'foto']);

    $this->assertDatabaseCount('laporan_barang', 0);
    $disk->assertDirectoryEmpty('/');
});

test('the new post form preserves entered values when the uploaded photo is invalid', function () {
    $owner = User::factory()->create();
    $tanggalKejadian = today()->toDateString();
    $payload = [
        'nama_barang' => 'Tas custom',
        'lokasi_barang' => 'Ruang baca dekat tangga',
        'tanggal_kejadian' => $tanggalKejadian,
        'deskripsi_barang' => 'Tas dengan gantungan <bintang>.',
    ];

    $this->actingAs($owner)->from(route('buatPostingan'))->post(route('lostFound.store'), $payload + [
        'foto' => UploadedFile::fake()->createWithContent('bukan-gambar.txt', 'Bukan gambar'),
    ])->assertRedirect(route('buatPostingan'))
        ->assertSessionHasErrors('foto');

    $this->withCookie(config('session.cookie'), session()->getId())->get(route('buatPostingan'))->assertOk()
        ->assertSee('value="Tas custom"', false)
        ->assertSee('value="Ruang baca dekat tangga"', false)
        ->assertSee('value="'.$tanggalKejadian.'"', false)
        ->assertSee('Tas dengan gantungan <bintang>.')
        ->assertSeeText('File harus berupa gambar.')
        ->assertSeeText('Pilih ulang foto jika sebelumnya sudah dipilih.');

    $this->assertDatabaseCount('laporan_barang', 0);
});

test('the edit form retains entered changes after validation fails without modifying the saved post', function () {
    $owner = User::factory()->create();
    $report = LaporanBarang::factory()->for($owner)->create(['nama_barang' => 'Tas lama']);
    $tanggalKejadian = today()->addDay()->toDateString();

    $this->actingAs($owner)->from(route('lostFound.edit', $report))->patch(route('lostFound.update', $report), [
        'nama_barang' => 'Tas baru',
        'lokasi_barang' => 'Lobi utama',
        'tanggal_kejadian' => $tanggalKejadian,
        'deskripsi_barang' => 'Deskripsi yang diperbarui.',
    ])->assertRedirect(route('lostFound.edit', $report))
        ->assertSessionHasErrors('tanggal_kejadian');

    $this->withCookie(config('session.cookie'), session()->getId())->get(route('lostFound.edit', $report))->assertOk()
        ->assertSee('value="Tas baru"', false)
        ->assertSee('value="Lobi utama"', false)
        ->assertSee('value="'.$tanggalKejadian.'"', false)
        ->assertSeeText('Deskripsi yang diperbarui.')
        ->assertSeeText('Tanggal kejadian tidak boleh melebihi hari ini.');

    expect($report->fresh()->nama_barang)->toBe('Tas lama');
});

test('authors can post, edit, and delete their own response on a report from another user', function () {
    $author = User::factory()->create();
    $report = LaporanBarang::factory()->create(['nama_barang' => 'Kotak pensil']);
    $detail = route('detailLostFound', $report).'#respons';

    $this->actingAs($author)->post(route('lostFound.respons.store', $report), [
        'respons_barang' => '',
    ])->assertSessionHasErrors('respons_barang');

    $this->post(route('lostFound.respons.store', $report), [
        'respons_barang' => 'Saya lihat di kantin.',
        'user_id' => $report->user_id,
        'nama_barang' => 'Nama palsu',
    ])->assertRedirect($detail);

    $response = $report->respons()->sole();
    expect($response->user_id)->toBe($author->id);
    expect($response->nama_barang)->toBe('Kotak pensil');

    $this->get(route('lostFound.respons.edit', [$report, $response]))
        ->assertOk()
        ->assertSee('Saya lihat di kantin.');

    $this->patch(route('lostFound.respons.update', [$report, $response]), [
        'respons_barang' => 'Barang dititipkan kepada petugas kantin.',
    ])->assertRedirect($detail);

    expect($response->fresh()->respons_barang)->toBe('Barang dititipkan kepada petugas kantin.');

    $this->delete(route('lostFound.respons.destroy', [$report, $response]))->assertRedirect($detail);
    $this->assertModelMissing($response);
    $this->assertModelExists($report);
});

test('guests are redirected to login when trying to create reports or responses', function () {
    $report = LaporanBarang::factory()->create();

    $this->get(route('buatPostingan'))->assertRedirect(route('login'));
    $this->post(route('lostFound.store'))->assertRedirect(route('login'));
    $this->post(route('lostFound.respons.store', $report))->assertRedirect(route('login'));
});

test('only authors may change reports and responses, and responses are scoped to their report', function () {
    $report = LaporanBarang::factory()->create();
    $response = ResponBarang::factory()->for($report)->create();
    $anotherReport = LaporanBarang::factory()->create();

    $this->actingAs($response->user)
        ->get(route('lostFound.edit', $report))->assertForbidden();
    $this->patch(route('lostFound.update', $report))->assertForbidden();
    $this->delete(route('lostFound.destroy', $report))->assertForbidden();

    $this->actingAs($report->user)
        ->get(route('lostFound.respons.edit', [$report, $response]))->assertForbidden();
    $this->patch(route('lostFound.respons.update', [$report, $response]))->assertForbidden();
    $this->delete(route('lostFound.respons.destroy', [$report, $response]))->assertForbidden();

    $this->actingAs($response->user)
        ->patch(route('lostFound.respons.update', [$anotherReport, $response]))->assertNotFound();

    $this->assertModelExists($report);
    $this->assertModelExists($response);
});

test('forum filters search by location and ownership', function () {
    $owner = User::factory()->create();
    LaporanBarang::factory()->for($owner)->create([
        'nama_barang' => 'Payung biru',
        'lokasi_barang' => 'Kantin Utama',
    ]);
    LaporanBarang::factory()->create([
        'nama_barang' => 'Kunci motor',
        'lokasi_barang' => 'Kantin Utama',
    ]);
    LaporanBarang::factory()->for($owner)->create([
        'nama_barang' => 'Tas merah',
        'lokasi_barang' => 'Perpustakaan',
    ]);

    $this->actingAs($owner)->get(route('lostFound', ['cari' => 'Kantin', 'pemilik' => 'saya']))
        ->assertOk()
        ->assertSee('Payung biru')
        ->assertDontSee('Kunci motor')
        ->assertDontSee('Tas merah');
});

test('an owner can bump a report to the top every twelve hours without changing its creation time', function () {
    $this->travelTo(now()->setDate(2026, 5, 17)->setTime(12, 0));
    $owner = User::factory()->create();
    $older = LaporanBarang::factory()->for($owner)->create([
        'nama_barang' => 'Dompet lama',
        'tanggal_lapor_barang' => '2026-05-17 00:00:00',
    ]);
    LaporanBarang::factory()->create([
        'nama_barang' => 'Payung baru',
        'tanggal_lapor_barang' => '2026-05-17 10:00:00',
    ]);

    expect($older->bump_date->toDateTimeString())->toBe('2026-05-17 00:00:00');
    $this->get(route('lostFound'))->assertSeeInOrder(['Payung baru', 'Dompet lama']);

    $this->actingAs($owner)->post(route('lostFound.bump', $older))
        ->assertRedirect(route('lostFound'))->assertSessionHasNoErrors();

    $older->refresh();
    expect($older->bump_date->toDateTimeString())->toBe('2026-05-17 12:00:00');
    expect($older->tanggal_lapor_barang->toDateTimeString())->toBe('2026-05-17 00:00:00');
    $this->get(route('lostFound'))->assertSeeInOrder(['Dompet lama', 'Payung baru']);

    $this->travel(11)->hours();
    $this->post(route('lostFound.bump', $older))->assertSessionHasErrors('bump');
    expect($older->fresh()->bump_date->toDateTimeString())->toBe('2026-05-17 12:00:00');

    $this->travel(1)->hours();
    $this->post(route('lostFound.bump', $older))->assertSessionHasNoErrors();
    expect($older->fresh()->bump_date->toDateTimeString())->toBe('2026-05-18 00:00:00');
});

test('only the owner sees the post label and actions in the forum and can bump the report', function () {
    $owner = User::factory()->create(['name' => 'Dewi Pratama']);
    $report = LaporanBarang::factory()->for($owner)->create();
    $otherUser = User::factory()->create();

    $this->get(route('lostFound'))->assertDontSee('Postingan Anda')->assertDontSee('Hapus Postingan');
    $this->post(route('lostFound.bump', $report))->assertRedirect(route('login'));

    $this->actingAs($otherUser)->get(route('lostFound'))
        ->assertDontSee('Postingan Anda')->assertDontSee('Hapus Postingan')->assertDontSee(route('lostFound.bump', $report));
    $this->post(route('lostFound.bump', $report))->assertForbidden();

    $this->actingAs($owner)->get(route('lostFound'))->assertOk()
        ->assertSee(['Postingan Anda • Dewi Pratama', 'Hapus Postingan', route('lostFound.bump', $report)]);
    $this->get(route('detailLostFound', $report))->assertSee('Edit Postingan')->assertDontSee('Hapus Postingan');

    $this->post(route('lostFound.bump', $report))->assertSessionHasErrors('bump');
});

test('the forum displays time until automatic deletion based on the last bump', function () {
    $this->travelTo(now()->setDate(2026, 5, 17)->setTime(12, 0));
    LaporanBarang::factory()->create([
        'nama_barang' => 'Dompet lama',
        'tanggal_lapor_barang' => '2026-05-01 12:00:00',
        'bump_date' => '2026-05-15 12:00:00',
    ]);
    LaporanBarang::factory()->create([
        'nama_barang' => 'Payung lipat',
        'tanggal_lapor_barang' => '2026-05-04 00:00:00',
    ]);
    LaporanBarang::factory()->create([
        'nama_barang' => 'Kunci motor',
        'tanggal_lapor_barang' => '2026-05-03 12:00:00',
    ]);

    $this->get(route('lostFound'))->assertOk()->assertSeeInOrder([
        'Dompet lama',
        'Terhapus otomatis: 12 hari lagi',
        'Payung lipat',
        'Terhapus otomatis: kurang dari 1 hari lagi',
        'Kunci motor',
        'Menunggu penghapusan otomatis',
    ]);
});

test('scheduled pruning removes reports and their photos and responses fourteen days after the last bump', function () {
    $this->travelTo(now()->setDate(2026, 5, 17)->setTime(12, 0));
    $disk = Storage::fake('foto_laporan_barang');
    $disk->put('laporan-barang/expired.png', 'foto laporan');
    $disk->put('laporan-barang/active.png', 'foto laporan');

    $expired = LaporanBarang::factory()->create([
        'tanggal_lapor_barang' => '2026-05-01 12:00:00',
        'bump_date' => '2026-05-03 12:00:00',
        'url_foto_barang' => 'laporan-barang/expired.png',
    ]);
    $response = ResponBarang::factory()->for($expired)->create();
    $active = LaporanBarang::factory()->create([
        'tanggal_lapor_barang' => '2026-05-01 12:00:00',
        'bump_date' => '2026-05-03 12:01:00',
        'url_foto_barang' => 'laporan-barang/active.png',
    ]);

    $this->artisan('model:prune', ['--model' => [LaporanBarang::class]])->assertSuccessful();

    $this->assertModelMissing($expired);
    $this->assertModelMissing($response);
    $this->assertModelExists($active);
    $disk->assertMissing('laporan-barang/expired.png');
    $disk->assertExists('laporan-barang/active.png');
});

test('a bump renews the expiry of an older report and protects it from a stale pruning candidate', function () {
    $this->travelTo(now()->setDate(2026, 5, 17)->setTime(11, 59));
    $owner = User::factory()->create();
    $candidate = LaporanBarang::factory()->for($owner)->create([
        'tanggal_lapor_barang' => '2026-05-01 12:00:00',
        'bump_date' => '2026-05-03 12:00:00',
    ]);

    $this->actingAs($owner)->post(route('lostFound.bump', $candidate))
        ->assertRedirect(route('lostFound'))->assertSessionHasNoErrors();

    $this->travel(1)->minutes();
    expect($candidate->prune())->toBeFalse();
    expect($candidate->fresh()->bump_date->toDateTimeString())->toBe('2026-05-17 11:59:00');

    $this->travelTo(now()->setDate(2026, 5, 31)->setTime(11, 59));
    $this->post(route('lostFound.bump', $candidate))->assertNotFound();
});
