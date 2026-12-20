# PeduliKampus · Sequence diagram FR-01 sampai FR-23

Penomoran mengikuti bagian *Final UML Sequence Diagram* dalam dokumen P3L Kelompok 3. Setiap blok dapat digunakan sendiri. Salin dari baris `sequenceDiagram` hingga akhir blok ke editor Mermaid.

Diagram merangkum interaksi yang relevan untuk setiap use case. Nama peserta mengikuti komponen aplikasi. Pesan menjelaskan operasi dan hasilnya. Validasi request dan middleware diringkas pada jalur masuk controller. FR-21 dan FR-22 mengasumsikan scheduler Laravel aktif.

## Daftar diagram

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

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant S as Storage
    participant L as LaporanFasilitas
    participant N as Notifikasi
    participant D as Database
    U->>UI: Buka formulir laporan setelah masuk
    UI->>F: create()
    F->>L: tampil() untuk pilihan lokasi dan fasilitas
    L-->>F: Data laporan yang masih terlihat
    F-->>UI: Formulir dengan pilihan dari konfigurasi dan laporan
    U->>UI: Isi judul, gedung, ruangan, jenis, deskripsi dan foto
    UI->>F: POST /laporan
    F->>F: Validasi semua isian dan foto wajib maksimal 2 MB
    alt Data tidak valid
        F-->>UI: Kembali dengan kesalahan validasi
    else Data valid
        F->>F: Buat kode, tetapkan pelapor dan status Menunggu
        F->>S: Simpan foto di laporan_foto
        S-->>F: Lokasi foto
        F->>D: Mulai transaksi
        F->>L: create(data)
        L->>D: Simpan laporan
        F->>D: Ambil ID semua pengelola
        opt Ada pengelola
            F->>N: Buat notifikasi laporan baru
            N->>D: Simpan notifikasi dan kaitkan penerima
        end
        alt Transaksi berhasil
            F->>D: Commit
            F-->>UI: Arahkan ke daftar laporan
            UI-->>U: Laporan berhasil dikirim
        else Transaksi gagal
            F->>D: Rollback
            F->>S: Coba hapus foto yang telah disimpan
            F-->>UI: Teruskan kegagalan ke penanganan galat
        end
    end
```

## FR-02

**Merespons laporan fasilitas**

```mermaid
sequenceDiagram
    autonumber
    actor P as Pengelola
    participant UI as Antarmuka
    participant H as Pengelola / LaporanController
    participant L as LaporanFasilitas
    participant T as TindakLanjut
    participant N as Notifikasi
    participant D as Database
    P->>UI: Buka detail laporan sebagai pengelola
    UI->>H: GET /pengelola/laporan/{laporan}
    H->>L: Muat detail dan riwayat
    L-->>H: Laporan dan respons
    H-->>UI: Formulir penanganan
    P->>UI: Pilih Diproses, Selesai atau Ditolak dan isi catatan
    UI->>H: PUT /pengelola/laporan/{laporan}
    H->>H: Validasi catatan 10–2000 karakter dan foto wajib jika Selesai
    alt Input tidak valid
        H-->>UI: Kembali dengan kesalahan
    else Input valid
        H->>D: Mulai transaksi dan kunci laporan
        H->>L: Periksa status dan permintaan Menunggu terbaru
        opt Ada permintaan peninjauan yang aktif
            H->>T: Hitung seluruh respons peninjauan pengelola per laporan
            T-->>H: Jumlah respons
        end
        alt Laporan sudah Selesai atau Ditolak
            H-->>UI: Kembali tanpa perubahan
        else Ada permintaan aktif dan sudah ada dua respons peninjauan
            H-->>UI: Tolak dengan 403
        else Perubahan diizinkan
            opt Pelapor masih tersedia
                H->>N: Buat notifikasi respons untuk pelapor
                N->>D: Simpan notifikasi dan penerima
            end
            H->>H: Simpan foto bukti bila ada
            H->>T: Buat tindak lanjut dengan ID permintaan bila ada
            T->>D: Simpan status, catatan, bukti dan pengelola
            H->>L: Perbarui status, selesai_pada dan alasan_penolakan
            L->>D: Simpan perubahan laporan
            opt Ada permintaan aktif dan status Selesai atau Ditolak
                H->>D: Samakan status permintaan dengan status laporan
            end
            H->>D: Commit
            H-->>UI: Kembali ke daftar pengelola dengan pesan berhasil
        end
    end
```

## FR-03

**Melihat forum Lost & Found**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant B as LaporanBarangController
    participant M as LaporanBarang
    participant D as Database
    G->>UI: Buka forum Lost & Found
    UI->>B: GET /lost-found
    B->>B: Validasi parameter cari dan pemilik
    B->>M: Siapkan data penulis dan jumlah respons
    opt Ada kata kunci
        M->>M: Cocokkan nama atau lokasi barang
    end
    opt Pengguna masuk dan memilih filter pemilik
        M->>M: Batasi ke postingan saya atau pengguna lain
    end
    M->>D: Urutkan bump_date terbaru dan ambil 10 per halaman
    D-->>M: Hasil pencarian
    M-->>B: Daftar postingan
    B-->>UI: Halaman forum
    alt Ada hasil
        UI-->>G: Tampilkan postingan
    else Tidak ada hasil
        UI-->>G: Tampilkan keadaan kosong
    end
```

## FR-04

**Menerbitkan laporan barang hilang atau temuan**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant B as LaporanBarangController
    participant M as LaporanBarang
    participant S as Storage
    participant D as Database
    U->>UI: Buka formulir setelah masuk
    UI->>B: GET /lost-found/buat
    B-->>UI: Formulir postingan baru
    U->>UI: Isi nama, lokasi, deskripsi, tanggal kejadian dan foto
    UI->>B: POST /lost-found
    B->>B: Validasi melalui SimpanLaporanBarangRequest
    Note over B: Tanggal paling lambat hari ini dan foto JPG atau PNG maksimal 2 MB
    alt Data tidak valid
        B-->>UI: Kembali dengan kesalahan validasi
    else Data valid
        B->>M: Buat objek melalui relasi pengguna
        B->>S: Simpan foto barang
        S-->>B: Lokasi foto
        B->>M: Simpan postingan
        M->>M: Tetapkan tanggal_lapor_barang dan bump_date awal
        M->>D: Simpan data dan ID pemilik
        D-->>M: Postingan tersimpan
        M-->>B: Laporan dengan UUID
        B-->>UI: Arahkan ke detail postingan
        UI-->>U: Tampilkan laporan yang diterbitkan
    end
```

## FR-05

**Memfilter laporan berdasarkan ruangan**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka daftar laporan fasilitas
    UI->>F: GET /laporan
    F->>F: Gabungkan ruangan konfigurasi dan ruangan laporan yang tampil
    F-->>UI: Daftar laporan dan pilihan ruangan
    G->>UI: Pilih ruangan
    UI->>F: GET /laporan?ruangan=nilai
    F->>L: tampil()
    alt Nilai other
        L->>L: Kecualikan ruangan dalam daftar bawaan
    else Nilai spesifik
        L->>L: Cocokkan ruangan dengan pilihan
    end
    L->>D: Ambil hasil terbaru, 10 per halaman
    D-->>L: Data terfilter
    L-->>F: Hasil paginasi
    F-->>UI: Halaman hasil filter
    alt Ada hasil
        UI-->>G: Tampilkan laporan yang sesuai
    else Kosong
        UI-->>G: Tampilkan informasi tidak ada hasil
    end
```

## FR-06

**Memfilter laporan berdasarkan jenis fasilitas**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka daftar laporan fasilitas
    UI->>F: GET /laporan
    F->>F: Siapkan daftar jenis fasilitas bawaan
    F-->>UI: Daftar laporan dan pilihan jenis fasilitas
    G->>UI: Pilih jenis fasilitas
    UI->>F: GET /laporan?fasilitas=nilai
    F->>L: tampil()
    alt Nilai other
        L->>L: Kecualikan jenis_fasilitas dalam daftar bawaan
    else Nilai spesifik
        L->>L: Cocokkan jenis_fasilitas dengan pilihan
    end
    L->>D: Ambil hasil terbaru, 10 per halaman
    D-->>L: Data terfilter
    L-->>F: Hasil paginasi
    F-->>UI: Halaman hasil filter
    alt Ada hasil
        UI-->>G: Tampilkan laporan yang sesuai
    else Kosong
        UI-->>G: Tampilkan informasi tidak ada hasil
    end
```

## FR-07

**Masuk dengan email dan kata sandi**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau pengelola
    participant UI as Antarmuka
    participant A as AuthenticatedSessionController
    participant I as LoginRequest
    participant X as User
    participant D as Database
    G->>UI: Isi email dan kata sandi
    UI->>A: POST /login
    A->>I: Validasi input dan authenticate()
    I->>I: Periksa batas lima kegagalan login
    alt Input salah atau percobaan dibatasi
        I-->>UI: Kembali dengan kesalahan
    else Percobaan diizinkan
        I->>D: Ambil akun untuk Auth.attempt()
        D-->>I: Data akun bila ditemukan
        alt Kredensial tidak cocok
            I->>I: Catat kegagalan
            I-->>UI: Tampilkan kesalahan autentikasi umum
        else Kredensial cocok
            I->>I: Hapus hitungan kegagalan
            I-->>A: Pengguna terautentikasi
            A->>A: Regenerasi sesi
            alt Email belum terverifikasi
                A->>A: Tandai email_login_pending
                A->>X: sendEmailVerificationNotification()
                X-->>A: Kode terkirim
                A-->>UI: Buka verifikasi email FR-12
            else Email terverifikasi dan role pengelola
                A-->>UI: Arahkan ke daftar laporan pengelola
            else Email terverifikasi dan role user
                A-->>UI: Arahkan ke tujuan semula atau beranda
            end
        end
    end
```

## FR-08

**Mendaftarkan akun**

```mermaid
sequenceDiagram
    autonumber
    actor G as Calon pengguna
    participant UI as Antarmuka
    participant C as RegisteredUserController
    participant X as User
    participant D as Database
    participant E as Layanan email
    G->>UI: Buka registrasi
    UI->>C: GET /register
    C-->>UI: Formulir registrasi
    G->>UI: Isi nama, email, kata sandi dan konfirmasi
    UI->>C: POST /register
    C->>C: Validasi nama, email huruf kecil dan konfirmasi kata sandi
    C->>D: Periksa keunikan email
    D-->>C: Hasil pemeriksaan
    alt Data tidak valid atau email sudah terdaftar
        C-->>UI: Kembali dengan kesalahan validasi
    else Data valid
        C->>X: create(nama, email, hash kata sandi)
        X->>D: Simpan akun sebelum verifikasi
        D-->>X: Akun baru
        X-->>C: Pengguna
        C->>C: Login otomatis dan picu event Registered
        C->>X: Kirim verifikasi melalui listener Registered
        X->>X: Buat kode enam digit
        X->>D: Simpan hash kode dan kedaluwarsa 10 menit
        X->>E: Kirim kode ke alamat pengguna
        alt Pengiriman berhasil
            E-->>G: Email berisi kode
            C-->>UI: Arahkan ke halaman verifikasi FR-12
        else Gangguan pengiriman email
            X->>D: Pulihkan data kode sebelumnya
            X-->>UI: Tampilkan kesalahan pengiriman di halaman verifikasi
        end
    end
```

## FR-09

**Melihat peta kampus**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka beranda
    UI->>F: GET / memanggil map()
    F->>L: tampil() dan urutkan dari yang terbaru
    L->>D: Ambil laporan yang masih ditampilkan
    D-->>L: Data laporan
    L-->>F: Daftar laporan
    F->>F: Gabungkan konfigurasi fasilitas dan lokasi dari laporan
    F->>F: Kelompokkan menurut gedung dan ruangan
    loop Setiap ruangan dan setiap jenis fasilitas di dalamnya
        F->>F: statusFasilitas(kumpulan laporan terkait)
        alt Ada laporan Menunggu
            F->>F: Tetapkan Menunggu
        else Ada laporan Diproses
            F->>F: Tetapkan Diproses
        else Tidak ada laporan aktif
            F->>F: Tetapkan Normal
        end
    end
    F-->>UI: Peta berisi status, jumlah laporan aktif dan detail ruangan
    UI-->>G: Tampilkan peta kampus
```

## FR-10

**Menerima dan membaca notifikasi status laporan**

```mermaid
sequenceDiagram
    autonumber
    participant H as Pengelola / LaporanController
    participant N as Notifikasi
    participant D as Database
    actor U as Pelapor
    participant UI as Antarmuka
    participant C as NotifikasiController
    Note over H,D: Bagian dari transaksi respons pengelola pada FR-02
    opt Laporan memiliki ID pelapor
        H->>N: Buat notifikasi berisi kode, status, catatan dan tautan
        N->>D: Simpan notifikasi
        N->>D: Kaitkan pelapor melalui notifikasi_user dengan status false
    end
    H->>D: Simpan tindak lanjut dan perubahan laporan lalu commit
    Note over U,C: Pelapor sudah masuk dan notifikasi tersedia setelah commit
    UI->>C: GET /notifikasi dengan versi bila tersedia
    C->>D: Muat notifikasi pengguna melalui PopupNotifikasi
    D-->>C: Data notifikasi pengguna
    alt Versi sama
        C-->>UI: 204 tanpa perubahan
    else Versi baru
        C-->>UI: Isi popup terbaru
    end
    U->>UI: Buka daftar notifikasi
    UI-->>U: Tampilkan notifikasi
    opt Pelapor memilih satu notifikasi
        U->>UI: Klik notifikasi status
        UI->>C: PATCH /notifikasi/{notifikasi}/baca
        C->>D: Cari dalam notifikasi milik pengguna
        alt Tidak ditemukan
            C-->>UI: 404
        else Ditemukan
            C->>D: Ubah status penerima menjadi true
            C-->>UI: Redirect 303 ke tautan laporan
        end
    end
```

## FR-11

**Memfilter laporan berdasarkan status**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka laporan fasilitas
    UI->>F: GET /laporan
    F->>L: tampil()
    L-->>F: Daftar awal sesuai FR-20
    F-->>UI: Daftar dengan pilihan status
    G->>UI: Pilih Menunggu, Diproses, Selesai atau Ditolak
    UI->>F: GET /laporan?status=nilai
    F->>L: Terapkan tampil() lalu filter status
    L->>D: Ambil laporan yang memenuhi kedua syarat
    D-->>L: Hasil terbaru, 10 per halaman
    L-->>F: Hasil filter
    F-->>UI: Halaman laporan terfilter
    alt Ada hasil
        UI-->>G: Tampilkan laporan dengan status terpilih
    else Kosong
        UI-->>G: Tampilkan informasi tidak ada hasil
    end
```

## FR-12

**Memverifikasi email dan mengirim ulang kode**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant Y as EmailVerificationNotificationController
    participant V as VerifyEmailController
    participant X as User
    participant D as Database
    participant E as Layanan email
    Note over U,X: Akun sudah tersimpan dan sesi aktif dari FR-07 atau FR-08
    opt Pengguna meminta kode baru saat belum terverifikasi
        U->>UI: Klik kirim ulang
        UI->>Y: POST /email/verification-notification
        alt Lebih dari satu permintaan per menit
            Y-->>UI: Middleware meminta pengguna menunggu
        else Diizinkan
            Y->>X: sendEmailVerificationNotification()
            X->>D: Kunci akun dan simpan hash kode baru untuk 10 menit
            X->>E: Kirim kode enam digit
            alt Terkirim
                E-->>U: Kode baru
                Y-->>UI: Konfirmasi pengiriman
            else Pengiriman gagal
                X->>D: Pulihkan hash dan waktu kedaluwarsa sebelumnya
                X-->>UI: Pesan gagal kirim
            end
        end
    end
    U->>UI: Masukkan kode
    UI->>V: POST /verify-email
    alt Melebihi 5 permintaan dalam 10 menit
        V-->>UI: Middleware meminta pengguna menunggu
    else Email sudah terverifikasi
        V-->>UI: Arahkan ke tujuan semula atau beranda
    else Format bukan enam digit
        V-->>UI: Kembali dengan kesalahan format
    else Format valid
        V->>X: verifyEmailCode(kode)
        X->>D: Kunci akun dan baca data verifikasi
        D-->>X: Hash dan batas waktu
        X->>X: Periksa masa berlaku dan kecocokan kode
        alt Kode salah, kosong di database atau kedaluwarsa
            X-->>V: false
            V-->>UI: Gunakan kode terbaru atau kirim ulang
        else Kode cocok dan belum kedaluwarsa
            X->>D: Hapus data kode dan tandai email terverifikasi
            X->>X: Picu event Verified
            X-->>V: true
            V-->>UI: Arahkan ke tujuan semula atau beranda
        end
    end
```

## FR-13

**Mengirim respons pada postingan Lost & Found**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant B as LaporanBarangController
    participant R as ResponBarangController
    participant Z as ResponBarang
    participant D as Database
    U->>UI: Buka detail postingan setelah masuk
    UI->>B: GET /lost-found/{laporanBarang}
    B->>D: Ambil penulis, respons, tag dan peserta yang dapat ditag
    D-->>B: Detail dan 15 respons per halaman
    B-->>UI: Detail beserta formulir respons
    U->>UI: Tulis respons dan pilih peserta bila perlu
    UI->>R: POST /lost-found/{laporanBarang}/respons
    R->>D: Ambil peserta yang diperbolehkan selain pengirim
    D-->>R: ID peserta
    R->>R: Validasi isi wajib maksimal 1000 karakter dan tag unik yang sah
    alt Data tidak valid
        R-->>UI: Tampilkan kesalahan isian
    else Data valid
        R->>Z: Siapkan isi, pengirim, nama barang dan tanggal hari ini
        R->>D: Mulai transaksi
        R->>Z: save()
        Z->>D: Simpan respons pada postingan
        R->>D: Kaitkan pengguna yang ditag
        R->>R: Buat notifikasi sesuai FR-23
        R->>D: Commit
        R-->>UI: Arahkan ke bagian respons pada halaman detail
        UI-->>U: Tampilkan respons dan pesan berhasil
    end
```

## FR-14

**Masuk dengan akun Google**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengunjung
    participant UI as Antarmuka
    participant A as AuthenticatedSessionController
    participant O as Google OAuth
    participant X as User
    participant D as Database
    G->>UI: Pilih Masuk dengan Google
    UI->>A: GET /auth/google
    A-->>UI: Redirect melalui Socialite
    UI->>O: Buka halaman otorisasi Google
    G->>O: Pilih akun dan berikan izin di Google
    O-->>UI: Redirect ke callback aplikasi
    UI->>A: GET /auth/google/callback
    alt Tidak ada parameter code
        A-->>UI: Kembali ke login dengan pesan pembatalan
    else Ada code
        A->>O: Ambil profil melalui Socialite
        O-->>A: Hasil otorisasi
        alt State tidak valid
            A-->>UI: Minta pengguna memulai login ulang
        else ID kosong atau email bukan Gmail atau Workspace terverifikasi
            A-->>UI: Tolak profil dan kembali ke login
        else Profil valid
            A->>X: firstOrNew(email huruf kecil)
            X->>D: Cari akun berdasarkan email
            D-->>X: Akun bila ada
            X-->>A: Akun lama atau objek baru
            alt Akun terhubung dengan ID Google berbeda
                A-->>UI: Tolak penautan akun
            else Akun baru atau cocok
                opt Akun baru
                    A->>X: Isi nama dan kata sandi acak
                end
                A->>X: Isi google_id, verifikasi email dan bersihkan kode
                X->>D: Simpan akun
                A->>A: Login dan hapus tujuan sesi sebelumnya
                A-->>UI: Redirect ke beranda
                UI-->>G: Tampilkan konfirmasi login Google
            end
        end
    end
```

## FR-15

**Menghapus postingan milik sendiri**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant B as LaporanBarangController
    participant I as LaporanBarangPolicy
    participant M as LaporanBarang
    participant D as Database
    participant S as Storage
    U->>UI: Buka daftar Lost & Found
    UI-->>U: Tampilkan tombol hapus pada postingan sendiri
    U->>UI: Klik Hapus Postingan
    UI-->>U: Minta konfirmasi
    alt Batal
        UI-->>U: Tutup dialog tanpa mengirim permintaan
    else Setuju
        UI->>B: DELETE /lost-found/{laporanBarang}
        B->>I: delete(pengguna, postingan)
        I-->>B: Hasil pemeriksaan pemilik
        alt Bukan pemilik
            B-->>UI: 403 akses ditolak
        else Pemilik
            B->>M: hapusDenganFoto()
            M->>D: Kunci dan ambil postingan dalam transaksi
            D-->>M: Data bila masih ada
            opt Postingan ditemukan dan berhasil dihapus
                M->>D: Hapus postingan dan relasi melalui cascade lalu commit
                opt Ada foto
                    M->>S: Coba hapus foto setelah transaksi
                end
            end
            M-->>B: Hasil penghapusan
            B-->>UI: Redirect ke daftar dengan pesan penghapusan
            UI-->>U: Tampilkan daftar terbaru
        end
    end
```

## FR-16

**Keluar dari akun**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant A as AuthenticatedSessionController
    participant W as Auth web
    participant I as Sesi
    U->>UI: Klik tombol keluar
    UI-->>U: Tampilkan dialog konfirmasi
    alt Pengguna membatalkan
        U->>UI: Tutup dialog
        UI-->>U: Tetap di halaman dengan sesi aktif
    else Pengguna menyetujui
        U->>UI: Konfirmasi keluar
        UI->>A: POST /logout
        A->>W: logout()
        A->>I: invalidate()
        A->>I: regenerateToken()
        A-->>UI: Redirect ke beranda dengan logout_success
        UI-->>U: Tampilkan beranda sebagai tamu dan pesan berhasil
    end
```

## FR-17

**Mengajukan peninjauan ulang laporan fasilitas**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pelapor
    participant UI as Antarmuka
    participant K as PermintaanPeninjauanUlangController
    participant T as TindakLanjut
    participant Q as PermintaanPeninjauanUlang
    participant D as Database
    U->>UI: Buka detail laporan milik sendiri yang Selesai
    UI-->>U: Formulir peninjauan ulang
    U->>UI: Isi alasan dan lampirkan foto bila perlu
    UI->>K: POST /laporan/{laporan}/peninjauan-ulang
    alt Pengguna bukan pemilik
        K-->>UI: 403 akses ditolak
    else Status bukan Selesai
        K-->>UI: Tolak pengajuan untuk status ini
    else Pemilik dan laporan Selesai
        K->>T: Hitung respons pengelola terkait peninjauan ulang
        T->>D: Hitung per laporan dengan ID permintaan terisi
        D-->>T: Jumlah respons
        T-->>K: Jumlah respons
        alt Sudah ada dua respons atau lebih
            K-->>UI: Kesempatan peninjauan ulang habis
        else Kurang dari dua respons
            K->>K: Validasi alasan wajib maksimal 1000 karakter dan foto opsional maksimal 2 MB
            alt Input tidak valid
                K-->>UI: Kembali dengan kesalahan validasi
            else Input valid
                K->>D: Mulai transaksi
                opt Ada foto bukti
                    K->>K: Simpan foto di peninjauan-ulang
                end
                K->>Q: Buat permintaan milik pelapor
                Q->>D: Simpan alasan, lokasi foto dan status Menunggu
                K->>D: Ubah laporan menjadi Menunggu
                K->>D: Kosongkan selesai_pada dan alasan_penolakan lalu commit
                K-->>UI: Redirect ke detail laporan
                UI-->>U: Tampilkan konfirmasi pengajuan
            end
        end
    end
```

## FR-18

**Menaikkan postingan Lost & Found dengan bump**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna
    participant UI as Antarmuka
    participant B as LaporanBarangController
    participant I as LaporanBarangPolicy
    participant M as LaporanBarang
    participant D as Database
    U->>UI: Buka daftar Lost & Found
    UI->>M: waktuBumpBerikutnya() saat tampilan dirender
    M-->>UI: bump_date ditambah 12 jam
    Note over U,UI: Tombol hanya untuk pemilik dan nonaktif selama masa tunggu
    U->>UI: Klik BUMP setelah tombol aktif
    UI->>B: POST /lost-found/{laporanBarang}/bump
    B->>I: bump(pengguna, postingan)
    I-->>B: Hasil otorisasi
    alt Bukan pemilik
        B-->>UI: 403 akses ditolak
    else Sejak bump_date sudah 14 hari atau lebih
        B-->>UI: 404 postingan kedaluwarsa
    else Masih berlaku
        B->>M: Perbarui waktu dengan syarat atomik
        M->>D: Set bump_date ke sekarang bila usia minimal 12 jam dan kurang dari 14 hari
        D-->>M: Jumlah baris yang berubah
        M-->>B: Hasil pembaruan
        alt Tidak ada baris berubah
            B-->>UI: Redirect ke daftar dengan pesan tunggu 12 jam
        else Berhasil
            B-->>UI: Redirect ke daftar dengan pesan berhasil
            UI->>B: GET /lost-found
            B->>D: Urutkan berdasarkan bump_date terbaru
            D-->>B: Daftar terbaru
            B-->>UI: Halaman forum
            UI-->>U: Tampilkan urutan baru
        end
    end
```

## FR-19

**Menyembunyikan laporan fasilitas yang telah ditutup**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka daftar, peta atau detail laporan
    UI->>F: Minta data laporan fasilitas
    F->>L: tampil()
    L->>L: Tentukan batas sekarang dikurangi 30 hari
    Note over L,D: Aturan ini diterapkan saat membaca data
    L->>D: Jalankan satu kueri untuk kedua kelompok status
    Note over L,D: Menunggu atau Diproses tanpa batas umur<br/>Selesai atau Ditolak jika selesai_pada pada atau setelah batas
    D-->>L: Hanya laporan yang memenuhi syarat
    L-->>F: Hasil kueri
    alt Detail tidak ditemukan dalam hasil
        F-->>UI: 404
    else Daftar, peta atau detail yang tersedia
        F-->>UI: Halaman dengan data yang masih terlihat
        UI-->>G: Tampilkan hasil
    end
    Note over L,D: Baris lama tetap tersimpan di database
```

## FR-20

**Melihat daftar dan detail laporan fasilitas**

```mermaid
sequenceDiagram
    autonumber
    actor G as Pengguna atau tamu
    participant UI as Antarmuka
    participant F as LaporanFasilitasController
    participant L as LaporanFasilitas
    participant D as Database
    G->>UI: Buka menu Laporan Fasilitas
    UI->>F: GET /laporan
    F->>L: tampil() sesuai FR-19
    opt Ada pencarian atau filter
        F->>L: Terapkan pencarian dan filter FR-05, FR-06 atau FR-11
    end
    L->>D: Ambil laporan terbaru, 10 per halaman
    D-->>L: Data dan paginasi
    L-->>F: Daftar laporan
    F->>L: Ambil pilihan ruangan dan hitung ringkasan laporan
    L-->>F: Pilihan dan statistik
    F-->>UI: Halaman daftar
    alt Hasil kosong
        UI-->>G: Tampilkan informasi tidak ada laporan
    else Ada laporan
        UI-->>G: Tampilkan daftar dan paginasi
        opt Pengunjung memilih satu laporan
            G->>UI: Buka detail
            UI->>F: GET /laporan/{laporan}
            F->>L: tampil() dengan tindakLanjuts dan findOrFail(id)
            L->>D: Ambil laporan yang terlihat dan riwayatnya
            D-->>L: Hasil pencarian
            alt Laporan tersedia
                L-->>F: Laporan dan riwayat tindak lanjut
                F-->>UI: Halaman detail
                UI-->>G: Tampilkan detail
            else Laporan tidak tersedia
                F-->>UI: 404
            end
        end
    end
```

## FR-21

**Mengingatkan pengelola tentang laporan tanpa respons awal**

```mermaid
sequenceDiagram
    autonumber
    participant J as Scheduler
    participant I as KirimNotifikasiLaporanTerlambat
    participant L as LaporanFasilitas
    participant N as Notifikasi
    participant D as Database
    actor P as Pengelola
    J->>I: Jalankan laporan:kirim-notifikasi-terlambat setiap hari
    I->>D: Cari semua pengguna dengan role pengelola
    D-->>I: Daftar ID pengelola
    alt Tidak ada pengelola
        I-->>J: Selesai tanpa membuat notifikasi
    else Ada pengelola
        I->>L: Cari laporan Menunggu yang berumur minimal 7 hari
        L->>D: Kecualikan laporan dengan tindak lanjut bertipe pengelola
        D-->>L: Laporan yang memenuhi syarat
        L-->>I: Daftar laporan
        loop Setiap laporan
            I->>D: Mulai transaksi dan cari jenis Laporan Terlambat dengan tautan yang sama
            D-->>I: Hasil pemeriksaan
            alt Notifikasi sudah ada
                I->>D: Akhiri transaksi tanpa membuat duplikat
            else Belum ada
                I->>N: Buat pengingat berisi kode, judul dan tautan pengelola
                N->>D: Simpan dan kaitkan semua pengelola dengan status belum dibaca
                I->>D: Commit
            end
        end
        I-->>J: Pemeriksaan selesai
        Note over N,P: Pengelola melihat pengingat melalui daftar notifikasi seperti FR-10
    end
```

## FR-22

**Menghapus otomatis postingan Lost & Found yang kedaluwarsa**

```mermaid
sequenceDiagram
    autonumber
    participant J as Scheduler
    participant I as model:prune
    participant M as LaporanBarang
    participant D as Database
    participant S as Storage
    J->>I: Jalankan setiap menit untuk LaporanBarang
    Note over J,I: Scheduler mencegah eksekusi yang tumpang tindih
    I->>M: prunable()
    M->>D: Cari bump_date pada atau sebelum waktu sekarang dikurangi 14 hari
    D-->>M: Kandidat kedaluwarsa
    M-->>I: Hasil seleksi
    loop Setiap kandidat
        I->>M: prune()
        M->>D: Mulai transaksi dan kunci baris yang masih memenuhi syarat
        D-->>M: Baris atau kosong
        alt Sudah hilang atau tidak lagi kedaluwarsa
            M->>D: Akhiri transaksi tanpa menghapus
            M-->>I: false
        else Masih kedaluwarsa
            M->>D: Hapus postingan dan relasi melalui cascade
            D-->>M: Penghapusan dan commit berhasil
            opt Ada foto
                M->>S: Coba hapus foto dari disk foto_laporan_barang
            end
            M-->>I: true
        end
    end
    I-->>J: Proses selesai
```

## FR-23

**Menerima notifikasi respons dan tag di Lost & Found**

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengirim
    participant UI as Antarmuka
    participant R as ResponBarangController
    participant N as Notifikasi
    participant D as Database
    participant C as NotifikasiController
    actor P as Penerima
    U->>UI: Kirim respons dengan tag opsional
    UI->>R: POST /lost-found/{laporanBarang}/respons
    Note over R,D: Lanjutan FR-13 setelah validasi berhasil
    R->>D: Mulai transaksi, simpan respons lalu kaitkan tag
    opt Ada pengguna yang ditag
        R->>N: Buat notifikasi Anda ditag di Lost & Found
        N->>D: Simpan notifikasi dan kaitkan semua pengguna yang ditag
    end
    alt Pengirim bukan pemilik dan pemilik tidak ditag
        R->>N: Buat notifikasi respons baru untuk pemilik
        N->>D: Simpan notifikasi dan kaitkan pemilik
    else Pengirim adalah pemilik atau pemilik sudah ditag
        R->>R: Lewati notifikasi tambahan untuk pemilik
    end
    R->>D: Commit
    R-->>UI: Redirect ke bagian respons
    UI-->>U: Respons berhasil dikirim
    opt Ada penerima yang membuka notifikasi
        P->>C: Minta daftar melalui antarmuka penerima
        C->>D: Ambil notifikasi milik penerima
        D-->>C: Daftar terbaru
        C-->>P: Tampilkan pesan melalui popup
        P->>C: Pilih notifikasi melalui antarmuka
        C->>D: Tandai sudah dibaca untuk penerima ini
        C-->>P: Redirect ke bagian respons pada detail postingan
    end
```
