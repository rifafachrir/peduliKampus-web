# PeduliKampus · Revisi pesan sequence diagram FR-01–FR-23

Nomor FR mengikuti tabel *Final UML Sequence Diagram* dalam P3L Kelompok 3. Setiap bagian memasangkan pesan asli dengan operasi project, lalu menunjukkan urutan pesan dalam Mermaid.

- Panah dari aktor ke UI memakai nama tindakan dari dokumen, misalnya `bukaFormLapor()`. Nama ini menjelaskan aksi pengguna.
- Panah internal memakai nama method project. Titik menyingkat akses objek PHP, parameter diringkas, dan operasi database ditulis sebagai SELECT, INSERT atau UPDATE. Validasi Form Request digabung dengan jalur controller.
- Teks di dalam tanda kutip ganda berasal dari project. Kunci `success`, `status` dan `error` pada redirect menunjukkan data sesi. `trans(...)` menggunakan terjemahan Laravel. Cabang validasi menampilkan contoh yang relevan.
- Untuk Mermaid, salin isi satu blok mulai dari `sequenceDiagram`.

- [FR-01](#fr-01) · Melaporkan fasilitas
- [FR-02](#fr-02) · Merespons laporan fasilitas
- [FR-03](#fr-03) · Melihat forum Lost & Found
- [FR-04](#fr-04) · Menerbitkan laporan barang hilang atau temuan
- [FR-05](#fr-05) · Memfilter laporan berdasarkan ruangan
- [FR-06](#fr-06) · Memfilter laporan berdasarkan jenis fasilitas
- [FR-07](#fr-07) · Masuk dengan email dan kata sandi
- [FR-08](#fr-08) · Mendaftarkan akun
- [FR-09](#fr-09) · Melihat peta kampus
- [FR-10](#fr-10) · Menerima dan membaca notifikasi status laporan
- [FR-11](#fr-11) · Memfilter laporan berdasarkan status
- [FR-12](#fr-12) · Memverifikasi email dan mengirim ulang kode
- [FR-13](#fr-13) · Mengirim respons pada postingan Lost & Found
- [FR-14](#fr-14) · Masuk dengan akun Google
- [FR-15](#fr-15) · Menghapus postingan milik sendiri
- [FR-16](#fr-16) · Keluar dari akun
- [FR-17](#fr-17) · Mengajukan peninjauan ulang laporan fasilitas
- [FR-18](#fr-18) · Menaikkan postingan Lost & Found dengan bump
- [FR-19](#fr-19) · Menyembunyikan laporan fasilitas yang telah ditutup
- [FR-20](#fr-20) · Melihat daftar dan detail laporan fasilitas
- [FR-21](#fr-21) · Mengingatkan pengelola tentang laporan tanpa respons awal
- [FR-22](#fr-22) · Menghapus otomatis postingan Lost & Found yang kedaluwarsa
- [FR-23](#fr-23) · Menerima notifikasi respons dan tag di Lost & Found

## FR-01

**Melaporkan fasilitas**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| buatLaporan(dataLaporan) → simpan(dataLaporan) | `store(Request) → LaporanFasilitas::create($validated)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    participant N as Notifikasi
    U->>UI: bukaFormLapor()
    UI->>F: create()
    F-->>UI: view('pages.buat-laporan')
    UI-->>U: tampilForm()
    U->>UI: isiFormLaporan(judul, gedung, ruangan,<br/>jenis_fasilitas, deskripsi, foto)
    U->>UI: kirimLaporan()
    UI->>F: POST /laporan → store(request)
    F->>F: request.validate(rules)
    alt Data tidak valid
        F-->>UI: errors
        UI-->>U: tampilSalah(errors)
    else Data valid
        F->>F: file('foto').store('laporan_foto', 'public')
        Note over F,D: DB::transaction dengan kode_laporan, user_id dan status Menunggu
        F->>L: create(validated)
        L->>D: INSERT laporan_fasilitas
        D-->>L: id
        L-->>F: laporan
        F->>D: User::where('role', 'pengelola').pluck('id')
        opt Ada pengelola
            F->>N: create(dataNotifikasi)
            N->>D: INSERT notifikasi • "Laporan fasilitas baru"
            F->>N: users().attach(pengelolaIds)
        end
        alt Transaksi berhasil
            F-->>UI: laporan.index • success = "Laporan berhasil dikirim."
            UI-->>U: tampilDaftarLaporan()
        else Transaksi gagal
            F->>F: Storage::disk('public').delete(foto)
            F-->>UI: Exception setelah rollback
        end
    end
```

## FR-02

**Merespons laporan fasilitas**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| mintaDetailLaporan() → kirimPerubahanLaporan | `show(LaporanFasilitas) → update(UpdateTindakLanjutRequest, LaporanFasilitas)` |

Acuan utama di `app/Http/Controllers/Pengelola/LaporanController.php`.

```mermaid
sequenceDiagram
    actor P as Pengelola
    participant UI as UI
    participant H as Pengelola / LaporanController
    participant L as LaporanFasilitas
    participant D as Database
    participant N as Notifikasi
    Note over P,UI: Login pengelola mengikuti FR-07
    P->>UI: bukaMenuLaporan()
    UI->>H: index(request)
    H-->>UI: view('pengelola.laporan.index')
    P->>UI: pilihLaporan(id)
    UI->>H: show(laporan)
    H->>L: load(tindakLanjuts, permintaanPeninjauanUlang)
    L-->>H: laporan dan riwayat
    H-->>UI: view('pengelola.laporan.show')
    P->>UI: pilihStatusBaru(status) dan isiCatatan(catatan)
    opt Status Selesai
        P->>UI: uploadFotoPerbaikan(foto_bukti)
    end
    UI->>H: PUT /pengelola/laporan/{laporan}
    alt Foto wajib belum diunggah
        H-->>UI: "Unggah foto bukti perbaikan untuk menyelesaikan laporan."
    else Validasi lolos
        H->>H: update(request, laporan)
        H->>L: lockForUpdate().findOrFail(id)
        alt sudah_ditutup
            H-->>UI: "Laporan ini sudah ditutup dan tidak bisa diubah."
        else Permintaan aktif dan batas dua respons tercapai
            H-->>UI: 403 • "Kesempatan respons peninjauan ulang sudah habis."
        else Diizinkan
            opt Ada pelapor
                H->>N: create(dataNotifikasi)
                H->>N: users().attach(laporan.user_id)
            end
            H->>L: tindakLanjuts().create(data)
            L->>D: INSERT tindak_lanjuts
            H->>L: update(status, selesai_pada, alasan_penolakan)
            L->>D: UPDATE laporan_fasilitas
            opt Permintaan aktif dan status Selesai atau Ditolak
                H->>D: permintaan.update(status)
            end
            H-->>UI: pengelola.laporan.index • success
            UI-->>P: Respons untuk #35;{kode_laporan} berhasil disimpan.
        end
    end
```

## FR-03

**Melihat forum Lost & Found**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| mintaData() → ambilData() | `index(Request) → latest('bump_date')->paginate(10)` |

Acuan utama di `app/Http/Controllers/LaporanBarangController.php`.

```mermaid
sequenceDiagram
    actor G as User/Guest
    participant UI as UI
    participant B as LaporanBarangController
    participant D as Database
    G->>UI: bukaMenuBarang()
    UI->>B: GET /lost-found → index(request)
    B->>B: request.validate(cari, pemilik)
    B->>B: LaporanBarang::with('user:id,name').withCount('respons')
    B->>D: latest('bump_date').orderByDesc('id_laporan_barang').paginate(10)
    D-->>B: laporan
    B-->>UI: view('pages.lostFound', laporan, filter)
    alt Data tersedia
        UI-->>G: tampilDaftar(laporan)
    else Data kosong
        UI-->>G: "Tidak ada postingan yang sesuai."
    end
```

## FR-04

**Menerbitkan laporan barang hilang atau temuan**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| Mengirim data kehilangan / menemukan barang | `store(SimpanLaporanBarangRequest) → simpan($request, $laporanBarang) → save()` |

Acuan utama di `app/Http/Controllers/LaporanBarangController.php`.

```mermaid
sequenceDiagram
    actor U as Mahasiswa
    participant UI as UI
    participant B as LaporanBarangController
    participant M as LaporanBarang
    participant D as Database
    U->>UI: bukaMenuBarang()
    U->>UI: bukaFormPostingan()
    UI->>B: GET /lost-found/buat → create()
    B-->>UI: view('pages.buat-postingan')
    U->>UI: isiData(nama_barang, lokasi_barang,<br/>deskripsi_barang, tanggal_kejadian, foto)
    UI->>B: POST /lost-found
    alt Foto kosong
        B-->>UI: "Foto barang wajib diunggah."
    else Tanggal melebihi hari ini
        B-->>UI: "Tanggal kejadian tidak boleh melebihi hari ini."
    else Validasi berhasil
        B->>B: store(request)
        B->>M: user().laporanBarang().make()
        B->>B: simpan(request, laporanBarang)
        B->>M: fill(data) dan save()
        M->>M: creating • inisialisasi tanggal_lapor_barang dan bump_date
        M->>D: INSERT laporan_barang
        D-->>M: id_laporan_barang
        M-->>B: laporanBarang
        B-->>UI: to_route('detailLostFound', laporanBarang)
        UI-->>U: "Laporan berhasil diterbitkan."
    end
```

## FR-05

**Memfilter laporan berdasarkan ruangan**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| pilihRuangan() → filterData() | `index(Request) → where('ruangan', $request->ruangan)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant F as LaporanFasilitasController
    participant D as Database
    U->>UI: memintaDataRuangan()
    UI->>F: GET /laporan → index(request)
    F->>F: LaporanFasilitas::tampil()
    F->>D: distinct().pluck('ruangan')
    D-->>F: ruangan
    F->>F: merge(ruanganBawaan).uniqueStrict()
    F-->>UI: view('pages.laporan', daftarRuangan, ...)
    UI-->>U: tampilPilihan(daftarRuangan)
    U->>UI: pilihRuangan(ruangan)
    UI->>F: GET /laporan?ruangan=nilai → index(request)
    alt ruangan = other
        F->>F: whereNotIn('ruangan', ruanganBawaan)
    else Pilihan spesifik
        F->>F: where('ruangan', request.ruangan)
    end
    F->>D: latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F-->>UI: view('pages.laporan', ...)
    alt Data tersedia
        UI-->>U: tampilHasilFilter(laporan)
    else Data kosong
        UI-->>U: "Belum ada laporan."
    end
```

## FR-06

**Memfilter laporan berdasarkan jenis fasilitas**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| pilihRuangan() → filterData() | `index(Request) → where('jenis_fasilitas', $request->fasilitas)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant F as LaporanFasilitasController
    participant D as Database
    U->>UI: memintaDataJenisFasilitas()
    UI->>F: GET /laporan → index(request)
    F->>F: LaporanFasilitas::tampil()
    Note over F: jenisFasilitas berasal dari daftar bawaan index()
    F-->>UI: view('pages.laporan', jenisFasilitas, ...)
    UI-->>U: tampilPilihan(jenisFasilitas)
    U->>UI: pilihJenisFasilitas(fasilitas)
    UI->>F: GET /laporan?fasilitas=nilai → index(request)
    alt fasilitas = other
        F->>F: whereNotIn('jenis_fasilitas', jenisFasilitas)
    else Pilihan spesifik
        F->>F: where('jenis_fasilitas', request.fasilitas)
    end
    F->>D: latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F-->>UI: view('pages.laporan', ...)
    alt Data tersedia
        UI-->>U: tampilHasilFilter(laporan)
    else Data kosong
        UI-->>U: "Belum ada laporan."
    end
```

## FR-07

**Masuk dengan email dan kata sandi**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| verification() | `store(LoginRequest) → authenticate() → Auth::attempt()` |

Acuan utama di `app/Http/Controllers/Auth/AuthenticatedSessionController.php`.

```mermaid
sequenceDiagram
    actor G as User/Pengelola
    participant UI as UI
    participant A as AuthenticatedSessionController
    participant I as LoginRequest
    participant X as User
    G->>UI: bukaMenuAutentikasi()
    UI->>A: create()
    A-->>UI: view('auth.login')
    G->>UI: inputEmailPassword(email, password)
    UI->>A: POST /login → store(request)
    A->>I: authenticate()
    I->>I: ensureIsNotRateLimited()
    alt Batas percobaan tercapai
        I-->>UI: trans('auth.throttle')
    else Percobaan diizinkan
        I->>I: Auth::attempt(credentials, remember)
        alt Kredensial tidak cocok
            I-->>UI: trans('auth.failed')
            UI-->>G: tampilSalah(errors.email)
        else Autentikasi berhasil
            I-->>A: authenticated
            A->>A: session().regenerate()
            A->>X: hasVerifiedEmail()
            alt Belum terverifikasi
                A->>X: sendEmailVerificationNotification()
                A-->>UI: verification.notice • verification-code-sent
                UI-->>G: "Kode verifikasi baru sudah dikirim."
            else Terverifikasi
                alt role = pengelola
                    A-->>UI: redirect().route('pengelola.laporan.index')
                else role = user
                    A-->>UI: redirect().intended(home)
                end
                UI-->>G: "Login berhasil."
            end
        end
    end
```

## FR-08

**Mendaftarkan akun**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| KirimDataRegistrasi() → simpanAkun() | `store(Request) → User::create() → Auth::login() → event(new Registered($user))` |

Acuan utama di `app/Http/Controllers/Auth/RegisteredUserController.php`.

```mermaid
sequenceDiagram
    actor G as Guest
    participant UI as UI
    participant C as RegisteredUserController
    participant X as User
    participant D as Database
    G->>UI: bukaRegistrasiAkun()
    UI->>C: create()
    C-->>UI: view('auth.register')
    G->>UI: dataRegistrasi(name, email, password, password_confirmation)
    UI->>C: POST /register → store(request)
    C->>C: request.validate(rules)
    C->>D: unique email pada users
    D-->>C: hasilValidasi
    alt Data tidak valid
        C-->>UI: errors
        UI-->>G: tampilSalah(errors)
    else Data valid
        C->>C: Hash::make(request.password)
        C->>X: create(name, email, password)
        X->>D: INSERT users
        D-->>X: id
        X-->>C: user
        C->>C: Auth::login(user)
        C->>C: event(new Registered(user))
        C->>X: sendEmailVerificationNotification() melalui listener
        X->>D: Simpan hash dan waktu kedaluwarsa
        C-->>UI: verification.notice • verification-code-sent
        UI-->>G: "Kode verifikasi baru sudah dikirim."
    end
```

## FR-09

**Melihat peta kampus**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| muatPeta() | `map() → daftarFasilitas($laporan) → statusFasilitas($laporan)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor G as User/Guest
    participant UI as UI
    participant F as LaporanFasilitasController
    participant D as Database
    G->>UI: bukaMenuPeta()
    UI->>F: GET / → map()
    F->>D: LaporanFasilitas::tampil().latest().orderByDesc('id').get(...)
    D-->>F: laporan
    F->>F: daftarFasilitas(laporan)
    F->>F: laporan.groupBy(['gedung', 'ruangan'])
    loop Setiap ruangan
        loop Setiap jenis fasilitas
            F->>F: statusFasilitas(laporanFasilitas)
        end
        F->>F: statusFasilitas(laporanRuangan)
        Note over F: Prioritas Menunggu, lalu Diproses, lalu Normal
    end
    F-->>UI: view('pages.map', compact('ruangan'))
    UI-->>G: tampilPeta(ruangan)
    opt Daftar laporan ruangan kosong
        UI-->>G: "Belum ada laporan fasilitas yang ditampilkan."
    end
```

## FR-10

**Menerima dan membaca notifikasi status laporan**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| simpanStatus() → kirimNotifikasi() | `update() → Notifikasi::create() → users()->attach() • index() → baca()` |

Acuan utama di `app/Http/Controllers/NotifikasiController.php`.

```mermaid
sequenceDiagram
    actor P as Pengelola
    participant UI as UI
    participant H as Pengelola / LaporanController
    participant N as Notifikasi
    participant D as Database
    participant C as NotifikasiController
    actor U as Pelapor
    P->>UI: ubahStatus(status, catatan, foto_bukti)
    UI->>H: update(request, laporan)
    Note over H,D: Transaksi yang sama dengan FR-02
    opt laporan.user_id terisi
        H->>N: create(dataNotifikasi)
        N->>D: INSERT notifikasi
        H->>N: users().attach(laporan.user_id)
        N->>D: INSERT notifikasi_user, status = false
    end
    H->>D: tindakLanjuts().create(...) dan laporan.update(...)
    H-->>UI: pengelola.laporan.index setelah commit
    Note over UI,U: Sesi pelapor
    UI->>C: GET /notifikasi → index(request)
    C->>C: PopupNotifikasi.render()
    C->>D: user.notifikasi()
    D-->>C: daftar notifikasi
    alt X-Versi-Notifikasi sama
        C-->>UI: response().noContent()
    else Versi berubah
        C-->>UI: response(popup)
        UI-->>U: "Respons baru laporan fasilitas"
    end
    opt Pelapor membuka notifikasi miliknya
        U->>UI: pilihNotifikasi(id)
        UI->>C: baca(request, notifikasi)
        C->>D: findOrFail(notifikasi)
        C->>D: updateExistingPivot(id, status = true)
        C-->>UI: redirect().to(pesan.link, 303)
    end
```

## FR-11

**Memfilter laporan berdasarkan status**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| Meminta menampilkan data sesuai filter status | `index(Request) → where('status', $request->status)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant F as LaporanFasilitasController
    participant D as Database
    U->>UI: bukaMenuLaporan()
    UI->>F: index(request)
    F->>D: LaporanFasilitas::tampil().latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F-->>UI: view('pages.laporan', ...)
    UI-->>U: tampilDaftarLaporan(laporan)
    U->>UI: pilihStatus(status)
    UI->>F: GET /laporan?status=nilai → index(request)
    F->>F: LaporanFasilitas::tampil().where('status', request.status)
    F->>D: latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F-->>UI: view('pages.laporan', ...)
    alt Hasil kosong
        UI-->>U: "Belum ada laporan."
    else Hasil tersedia
        UI-->>U: tampilHasilFilter(laporan)
    end
```

## FR-12

**Memverifikasi email dan mengirim ulang kode**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| makeVerificationCode() → verificationCode() | `User::sendEmailVerificationNotification() → VerifyEmailController::__invoke() → User::verifyEmailCode()` |

Acuan utama di `app/Http/Controllers/Auth/VerifyEmailController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant Y as EmailVerificationNotificationController
    participant V as VerifyEmailController
    participant X as User
    participant D as Database
    participant E as Layanan email
    Note over U,X: Akun tersimpan sebelum FR-12 melalui FR-08 atau login FR-07
    X->>X: sendEmailVerificationNotification()
    X->>X: emailVerificationCodeHash(code)
    X->>D: forceFill(...).save() • hash dan batas waktu 10 menit
    X->>E: notify(new EmailVerificationCode(code))
    E-->>U: Kode enam digit
    UI-->>U: "Kode verifikasi baru sudah dikirim."
    U->>UI: masukkanKode(code)
    UI->>V: POST /verify-email → __invoke(request)
    V->>V: Validator::make(...) untuk akun belum terverifikasi
    alt Format salah
        V-->>UI: "Kode verifikasi harus terdiri dari 6 digit."
    else Format valid
        V->>X: verifyEmailCode(code)
        X->>D: lockForUpdate().findOrFail(id)
        D-->>X: user
        X->>X: emailVerificationCodeHash(code)
        alt Salah atau kedaluwarsa
            X-->>V: false
            V-->>UI: "Kode verifikasi salah atau sudah kedaluwarsa.<br/>Gunakan kode terbaru atau klik Kirim Ulang Kode."
        else Kode cocok dan masih berlaku
            X->>X: clearEmailVerificationCode()
            X->>X: markEmailAsVerified()
            X->>D: UPDATE users
            X-->>V: true
            V-->>UI: redirect().intended(home + '?verified=1')
        end
    end
    opt Kirim ulang saat belum terverifikasi
        U->>UI: "Kirim Ulang Kode"
        UI->>Y: store(request)
        Y->>X: sendEmailVerificationNotification()
        X->>E: notify(new EmailVerificationCode(code))
    end
```

## FR-13

**Mengirim respons pada postingan Lost & Found**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| buatRespons(dataRespons) → simpanRespons(dataRespons) | `ResponBarangController::store() → validasi() → $respons->save()` |

Acuan utama di `app/Http/Controllers/ResponBarangController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant B as LaporanBarangController
    participant R as ResponBarangController
    participant Z as ResponBarang
    participant D as Database
    U->>UI: pilihPostingan(idPost)
    UI->>B: show(request, laporanBarang)
    B->>D: respons().with(...).latest('tanggal_respons').orderByDesc(...).paginate(15)
    D-->>B: respons
    B-->>UI: view('pages.detailLostFound', ...)
    UI-->>U: tampilDetail(laporanBarang, respons)
    U->>UI: isiRespons(respons_barang, tag_user_ids)
    U->>UI: kirimRespons()
    UI->>R: store(request, laporanBarang)
    R->>R: validasi(request, laporanBarang)
    alt Tag tidak sah
        R-->>UI: "Pengguna yang ditag harus terlibat dalam postingan ini."
    else Isi kosong atau lebih dari 1000 karakter
        R-->>UI: errors.respons_barang
    else Valid
        R->>Z: laporanBarang.respons().make(data)
        R->>Z: user().associate(pengirim)
        R->>Z: save()
        Z->>D: INSERT respon_barang
        R->>Z: penggunaDitag().attach(tagIds)
        R->>R: notifikasiTag(laporanBarang, pengirim.name, tagIds)
        Note over R,D: Aturan penerima mengikuti FR-23
        R-->>UI: to_route('detailLostFound', laporanBarang).withFragment('respons')
        UI-->>U: "Respons berhasil dikirim."
    end
```

## FR-14

**Masuk dengan akun Google**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| Mengirim email + password ke OAuth Google | `redirectGoogle() → callback(Request) → Socialite::driver('google')->user()` |

Acuan utama di `app/Http/Controllers/Auth/AuthenticatedSessionController.php`.

```mermaid
sequenceDiagram
    actor G as Guest
    participant UI as UI
    participant A as AuthenticatedSessionController
    participant O as Google OAuth
    participant D as Database
    G->>UI: klikLoginGoogle()
    UI->>A: GET /auth/google → redirectGoogle()
    A-->>UI: Socialite::driver('google').redirect()
    UI->>O: Buka halaman Google
    G->>O: Pilih akun dan beri izin
    O-->>UI: Redirect ke callback
    UI->>A: GET /auth/google/callback → callback(request)
    alt Tidak ada code
        A-->>UI: "Login dengan Google dibatalkan. Silakan coba lagi."
    else Ada code
        A->>O: Socialite::driver('google').user()
        O-->>A: googleUser atau InvalidStateException
        alt State tidak valid
            A-->>UI: "Sesi login Google tidak valid. Klik Masuk dengan akun Google untuk memulai ulang."
        else Profil tidak memenuhi syarat
            A-->>UI: "Gunakan akun Gmail atau Google Workspace dengan email terverifikasi."
        else Profil valid
            A->>D: User::firstOrNew(email)
            D-->>A: user
            alt google_id berbeda
                A-->>UI: "Alamat email ini sudah terhubung ke akun Google lain."
            else Akun cocok atau baru
                A->>A: user.clearEmailVerificationCode()
                A->>D: user.save() dengan google_id dan email terverifikasi
                A->>A: Auth::login(user)
                A-->>UI: redirect().route('home')
                UI-->>G: "Login berhasil dengan Google."
            end
        end
    end
```

## FR-15

**Menghapus postingan milik sendiri**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| Meminta penghapusan postingan saya | `destroy(LaporanBarang) → hapusDenganFoto() → hapusLaporan()` |

Acuan utama di `app/Http/Controllers/LaporanBarangController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant B as LaporanBarangController
    participant M as LaporanBarang
    participant D as Database
    U->>UI: pilihPostinganSaya()
    UI->>B: GET /lost-found?pemilik=saya → index(request)
    B->>D: where('user_id', '=', user.id).latest(...).paginate(10)
    D-->>B: laporan
    B-->>UI: view('pages.lostFound', ...)
    U->>UI: "Hapus Postingan"
    UI-->>U: "Hapus postingan ini?"
    alt Batal
        U->>UI: "Batal"
        UI->>UI: popupHapus.close()
    else Setuju
        U->>UI: "Ya, hapus"
        UI->>B: DELETE /lost-found/{laporanBarang} → destroy(laporanBarang)
        B->>B: Gate::authorize('delete', laporanBarang)
        alt Bukan pemilik
            B-->>UI: 403
        else Pemilik
            B->>M: hapusDenganFoto()
            M->>M: hapusLaporan(newQuery())
            M->>D: lockForUpdate().find(id)
            opt Masih ada dan delete() berhasil
                M->>D: DELETE laporan_barang dengan cascade
                M->>M: hapusFoto(url_foto_barang)
            end
            M-->>B: bool
            B-->>UI: to_route('lostFound')
            UI-->>U: "Laporan beserta responsnya berhasil dihapus."
        end
    end
```

## FR-16

**Keluar dari akun**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| Meminta logout dan session dimatikan | `destroy(Request) → Auth::guard('web')->logout() → invalidate() → regenerateToken()` |

Acuan utama di `app/Http/Controllers/Auth/AuthenticatedSessionController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant A as AuthenticatedSessionController
    participant I as Sesi
    U->>UI: klikLogout()
    UI-->>U: "Yakin ingin keluar?"
    alt Batal
        U->>UI: batalkanLogout()
        UI-->>U: Sesi tetap aktif
    else Konfirmasi
        U->>UI: konfirmasiLogout()
        UI->>A: POST /logout → destroy(request)
        A->>A: Auth::guard('web').logout()
        A->>I: invalidate()
        A->>I: regenerateToken()
        A-->>UI: redirect().route('home').with('logout_success', true)
        UI-->>U: "Berhasil logout."
    end
```

## FR-17

**Mengajukan peninjauan ulang laporan fasilitas**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| tambahTindakLanjutPelapor(idLaporan, catatan) | `PermintaanPeninjauanUlangController::store() → permintaanPeninjauanUlang()->create()` |

Acuan utama di `app/Http/Controllers/PermintaanPeninjauanUlangController.php`.

```mermaid
sequenceDiagram
    actor U as Pelapor
    participant UI as UI
    participant F as LaporanFasilitasController
    participant K as PermintaanPeninjauanUlangController
    participant L as LaporanFasilitas
    participant D as Database
    U->>UI: bukaDetailLaporan(id)
    UI->>F: show(id)
    F->>L: tampil().with('tindakLanjuts').findOrFail(id)
    L-->>F: laporan
    F-->>UI: view('pages.detail-laporan', ...)
    alt Bukan pelapor atau status bukan Selesai
        UI-->>U: tampilDetailTanpaForm()
    else Pelapor dan status Selesai
        UI->>L: permintaanPeninjauanUlang().where('status', 'Menunggu').exists()
        UI->>L: tindakLanjuts().where('tipe', 'pengelola').whereNotNull('permintaan_peninjauan_ulang_id').count()
        alt Ada permintaan menunggu
            UI-->>U: "Permintaan peninjauan ulang kamu sedang menunggu respons Pengelola."
        else Sudah dua respons peninjauan
            UI-->>U: "Kesempatan peninjauan ulang sudah habis."
        else Masih tersedia
            UI-->>U: "Ajukan Peninjauan Ulang"
            U->>UI: isiForm(alasan, foto_bukti)
            UI->>K: store(request, laporan)
            K->>K: Periksa ulang user_id dan status
            alt Akses ditolak
                K-->>UI: 403 • "Kamu tidak memiliki akses ke laporan ini."
            else Status berubah
                K-->>UI: "Peninjauan ulang hanya dapat diajukan pada laporan yang sudah selesai."
            else Pemilik dan status Selesai
                K->>L: tindakLanjuts().where(...).whereNotNull(...).count()
                alt Batas tercapai
                    K-->>UI: "Kesempatan peninjauan ulang sudah habis."
                else Lolos pemeriksaan dan validasi
                    K->>L: permintaanPeninjauanUlang().create(data)
                    L->>D: INSERT permintaan_peninjauan_ulang • Menunggu
                    K->>L: update(status = Menunggu, selesai_pada = null, alasan_penolakan = null)
                    L->>D: UPDATE laporan_fasilitas
                    K-->>UI: laporan.show • success = "Permintaan peninjauan ulang berhasil dikirim."
                end
            end
        end
    end
```

## FR-18

**Menaikkan postingan Lost & Found dengan bump**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| getMyLostAndFound() → bump() → validasiBump() | `index(Request) dengan pemilik=saya → bump(LaporanBarang) → Gate::authorize('bump', ...)` |

Acuan utama di `app/Http/Controllers/LaporanBarangController.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant B as LaporanBarangController
    participant M as LaporanBarang
    participant D as Database
    U->>UI: pilihPostinganSaya()
    UI->>B: GET /lost-found?pemilik=saya → index(request)
    B-->>UI: view('pages.lostFound', ...)
    UI->>M: waktuBumpBerikutnya()
    M-->>UI: bump_date.addHours(12)
    Note over U,UI: BUMP nonaktif bila waktu berikutnya masih di masa depan
    U->>UI: "BUMP"
    UI->>B: POST /lost-found/{laporanBarang}/bump → bump(laporanBarang)
    B->>B: Gate::authorize('bump', laporanBarang)
    alt Bukan pemilik
        B-->>UI: 403
    else Usia bump_date minimal 14 hari
        B-->>UI: 404
    else Masih berlaku
        B->>M: newQuery().whereKey(id)
        Note over M,D: Syarat update adalah usia bump_date minimal 12 jam dan kurang dari 14 hari
        M->>D: update(bump_date = sekarang)
        D-->>M: jumlahDiperbarui
        M-->>B: jumlahDiperbarui
        alt jumlahDiperbarui = 0
            B-->>UI: "Tunggu 12 jam sejak postingan dibuat atau sejak BUMP terakhir."
        else Berhasil
            B-->>UI: to_route('lostFound')
            UI-->>U: "Postingan berhasil dinaikkan ke atas."
        end
    end
```

## FR-19

**Menyembunyikan laporan fasilitas yang telah ditutup**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| getLaporanFasilitas() dan penyaringan 14 hari | `index(Request) → LaporanFasilitas::tampil() → scopeTampil($query)` |

Acuan utama di `app/Models/LaporanFasilitas.php`.

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as UI
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    U->>UI: bukaMenuLaporan()
    UI->>F: GET /laporan → index(request)
    F->>L: tampil()
    L->>L: scopeTampil(query)
    L->>L: whereIn('status', ['Menunggu', 'Diproses'])
    L->>L: orWhere(status Selesai atau Ditolak<br/>dan selesai_pada minimal now().subDays(30))
    L-->>F: query
    F->>D: latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F-->>UI: view('pages.laporan', ...)
    UI-->>U: tampilDaftarLaporan(laporan)
```

## FR-20

**Melihat daftar dan detail laporan fasilitas**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| getLaporFasilitas() | `index(Request) → LaporanFasilitas::tampil() → paginate(10)` |

Acuan utama di `app/Http/Controllers/LaporanFasilitasController.php`.

```mermaid
sequenceDiagram
    actor G as User/Guest
    participant UI as UI
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: bukaMenuLaporan()
    UI->>F: GET /laporan → index(request)
    F->>L: tampil()
    L-->>F: query sesuai FR-19
    F->>D: distinct().pluck('ruangan')
    D-->>F: ruangan
    F->>D: latest().orderByDesc('id').paginate(10)
    D-->>F: laporan
    F->>D: count() untuk setiap ringkasan
    D-->>F: totalAktif, totalDiproses, totalSelesai
    F-->>UI: view('pages.laporan', ...)
    alt Data laporan kosong
        UI-->>G: "Belum ada laporan."
    else Data laporan ada
        UI-->>G: tampilDaftarLaporan(laporan)
    end
```

## FR-21

**Mengingatkan pengelola tentang laporan tanpa respons awal**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| cek umur laporan → buatNotifikasi() | `handle() → whereDoesntHave('tindakLanjuts', ...) → Notifikasi::create()` |

Acuan utama di `app/Console/Commands/KirimNotifikasiLaporanTerlambat.php`.

```mermaid
sequenceDiagram
    actor P as Pengelola
    participant UI as UI
    participant C as NotifikasiController
    participant J as Scheduler
    participant I as KirimNotifikasiLaporanTerlambat
    participant N as Notifikasi
    participant D as Database
    J->>I: laporan:kirim-notifikasi-terlambat → handle()
    I->>D: User::where('role', 'pengelola').pluck('id')
    D-->>I: pengelolaIds
    alt Tidak ada pengelola
        I-->>J: "Tidak ada akun Pengelola."
    else Ada pengelola
        I->>D: LaporanFasilitas::query().where('status', 'Menunggu')<br/>.where('created_at', '<=', now().subDays(7))<br/>.whereDoesntHave('tindakLanjuts', ...).get()
        Note over I,D: Kecualikan tindak lanjut bertipe pengelola
        D-->>I: laporans
        loop Setiap laporan
            I->>N: where('jenis_notifikasi', 'Laporan Terlambat').where('link', link).exists()
            N-->>I: sudahAda
            opt Belum ada pengingat yang sama
                I->>N: create(dataNotifikasi)
                N->>D: INSERT notifikasi
                I->>N: users().attach(pengelolaIds)
                N->>D: INSERT notifikasi_user • status = false
            end
        end
        I-->>J: Pemeriksaan selesai. {jumlah} laporan memenuhi kriteria.
        opt Pengelola memuat notifikasi terbaru
            UI->>C: index(request)
            C->>D: user.notifikasi().latest(...).orderByDesc(...).get()
            D-->>C: notifikasi
            C-->>UI: response(popup)
            UI-->>P: "Laporan fasilitas terlambat"
        end
    end
```

## FR-22

**Menghapus otomatis postingan Lost & Found yang kedaluwarsa**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| getDataLostFound() → hapus postingan → buatNotifikasi() | `prunable() → prune() → hapusLaporan() → hapusFoto() tanpa notifikasi baru` |

Acuan utama di `app/Models/LaporanBarang.php`.

```mermaid
sequenceDiagram
    participant J as Scheduler
    participant I as model:prune
    participant M as LaporanBarang
    participant D as Database
    participant S as Storage
    J->>I: model:prune untuk LaporanBarang setiap menit
    I->>M: prunable()
    M-->>I: newQuery().where('bump_date', '<=', now().subDays(14))
    I->>D: SELECT laporan_barang sesuai query
    D-->>I: postingan kedaluwarsa
    loop Setiap postingan
        I->>M: prune()
        M->>M: hapusLaporan(prunable())
        M->>D: lockForUpdate().find(getKey())
        D-->>M: laporan atau null
        alt Hilang atau sudah diperbarui
            M-->>I: false
        else Masih memenuhi syarat dan berhasil dihapus
            M->>D: laporan.delete()
            D-->>M: commit
            M->>M: hapusFoto(laporanBarang.url_foto_barang)
            opt Foto tersedia
                M->>S: disk('foto_laporan_barang').delete(foto)
            end
            M-->>I: true
        end
    end
```

## FR-23

**Menerima notifikasi respons dan tag di Lost & Found**

| Pesan pada diagram asli | Padanan di project |
|---|---|
| tambahKomentar() → buatNotifikasi() | `store() → notifikasiTag() → Notifikasi::create() dan users()->attach() sesuai penerima` |

Acuan utama di `app/Http/Controllers/ResponBarangController.php`.

```mermaid
sequenceDiagram
    actor U as User
    participant UI as UI
    participant B as LaporanBarangController
    participant R as ResponBarangController
    participant N as Notifikasi
    participant D as Database
    actor P as User 2
    U->>UI: bukaDetailPostingan(id)
    UI->>B: show(request, laporanBarang)
    B->>D: load('user:id,name') dan respons().with(...).paginate(15)
    D-->>B: laporanBarang, respons
    B-->>UI: view('pages.detailLostFound', ...)
    UI-->>U: tampilKomentar(respons)
    U->>UI: kirimRespons(respons_barang, tag_user_ids)
    UI->>R: store(request, laporanBarang)
    R->>R: validasi(request, laporanBarang)
    Note over R,D: Setelah validasi berhasil, satu transaksi seperti FR-13
    R->>D: respons.save()
    R->>D: respons.penggunaDitag().attach(tagIds)
    R->>R: notifikasiTag(laporanBarang, pengirim.name, tagIds)
    opt Ada pengguna ditag
        R->>N: create(dataTag)
        N->>D: INSERT notifikasi • "Anda ditag di Lost & Found"
        R->>N: users().attach(tagIds)
    end
    opt Pengirim bukan pemilik dan pemilik tidak ditag
        R->>N: create(dataRespons)
        N->>D: INSERT notifikasi • "Respons baru di Lost & Found"
        R->>N: users().attach(laporanBarang.user_id)
    end
    R-->>UI: detailLostFound • withFragment('respons')
    UI-->>U: "Respons berhasil dikirim."
    opt User 2 termasuk penerima
        P->>UI: bukaNotifikasi()
        UI-->>P: tampilNotifikasi() melalui alur baca FR-10
    end
```
