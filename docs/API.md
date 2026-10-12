# Dokumentasi REST API Hasya Gym (Mobile Member App)

Dokumentasi ini mencakup spesifikasi REST API Hasya Gym v1 yang digunakan oleh aplikasi mobile member (React Native + Expo).

---

## 1. Informasi Umum & Catatan Keamanan

### Base URL
- **Lokal/Development**: `http://127.0.0.1:8000/api` (atau IP LAN untuk pengujian di device fisik, contoh: `http://192.168.1.x:8000/api`)
- **Produksi**: `https://gym.domainanda.com/api`

### Header Standar
Semua permintaan ke API wajib menyertakan header:
```http
Accept: application/json
Content-Type: application/json
```
Untuk endpoint terproteksi, sertakan token autentikasi:
```http
Authorization: Bearer <PERSONAL_ACCESS_TOKEN>
```

### Catatan Keamanan Kritis
1. **APP_DEBUG di Lingkungan Produksi**:
   - Pastikan `APP_DEBUG=false` di file `.env` produksi. Jika terjadi galat (500), API akan mengembalikan respons generik JSON aman tanpa mengekspos rincian database, struktur tabel, atau kredensial sistem.
2. **Masa Berlaku Token (Sanctum Expiration)**:
   - Token berlaku selama **30 hari** (`43.200` menit). Setelah 30 hari, request akan menghasilkan status `401 Unauthenticated` dan aplikasi mobile harus mengarahkan member untuk login ulang.
3. **Mekanisme Proteksi Autentikasi**:
   - **Rate Limiting**: Rute publik autentikasi (`/api/v1/auth/*`) dibatasi maksimal 5 permintaan per menit per IP.
   - **Lockout Ganda (Per Kode + IP)**: 5 kali kegagalan login atau aktivasi berturut-turut pada kombinasi kode member dan IP yang sama akan mengunci akun selama 15 menit (HTTP 429).
   - **Lockout Global (Per Kode)**: 20 kali kegagalan dari berbagai IP terhadap satu kode member akan mengunci kode tersebut selama 15 menit (HTTP 429) untuk mencegah serangan terdistribusi.
   - **Timing Attack Defense**: Upaya login dengan kode member yang tidak terdaftar tetap menjalankan verifikasi hash palsu (`Hash::check`) agar waktu respons server seragam dan tidak dapat dijadikan celah enumerasi akun.
   - **Pemberian Hak Token (Token Abilities)**: Token hanya diberikan dengan ability `['member']`. Token milik pengguna staf/admin web tidak diizinkan mengakses endpoint member.
   - **Kebijakan PIN**: PIN harus berupa 6 digit numerik (`digits:6`). PIN sepele (seperti `123456`, `654321`, `000000`, angka berurutan atau berulang) akan ditolak oleh sistem validasi.

---

## 2. Ringkasan Endpoint

| No | Metode | Endpoint | Autentikasi | Deskripsi |
|---|---|---|---|---|
| 1 | `GET` | `/api/health` | Tidak | Pengecekan status ketersediaan API |
| 2 | `POST` | `/api/v1/auth/activate` | Tidak | Aktivasi akun baru atau aktivasi ulang (set PIN) |
| 3 | `POST` | `/api/v1/auth/login` | Tidak | Login member menggunakan kode member & PIN 6 digit |
| 4 | `POST` | `/api/v1/auth/logout` | Ya (Bearer) | Logout dan mencabut personal access token aktif |
| 5 | `GET` | `/api/v1/me` | Ya (Bearer) | Profil lengkap member yang sedang login |
| 6 | `GET` | `/api/v1/membership` | Ya (Bearer) | Status keanggotaan aktif, masa berlaku, dan sisa hari |
| 7 | `GET` | `/api/v1/membership/history` | Ya (Bearer) | Riwayat transaksi paket membership (paginasi, maks 50) |
| 8 | `GET` | `/api/v1/attendances` | Ya (Bearer) | Riwayat absensi/kunjungan (paginasi, maks 50, filter bulan) |

---

## 3. Detail Endpoint

### 3.1. Health Check
Mengecek apakah server API aktif dan dapat diakses.

- **Metode**: `GET`
- **URL**: `/api/health`
- **Autentikasi**: Tidak

#### Contoh Respons (200 OK)
```json
{
  "success": true,
  "message": "Hasya Gym API berjalan"
}
```

#### Contoh cURL
```bash
curl -X GET "http://127.0.0.1:8000/api/health" \
  -H "Accept: application/json"
```

---

### 3.2. Aktivasi Akun Member
Mengaktifkan akun member baru atau menyetel ulang PIN menggunakan kode aktivasi 8 karakter yang diterbitkan oleh kasir/admin di web. Jika member pernah memiliki sesi/token sebelumnya, aktivasi ulang akan mencabut seluruh token lama demi keamanan.

- **Metode**: `POST`
- **URL**: `/api/v1/auth/activate`
- **Autentikasi**: Tidak
- **Rate Limit**: 5 req/menit per IP. Lockout 5 kali gagal per kode+IP, 20 kali gagal global per kode.

#### Payload Request
| Parameter | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `member_code` | `string` | Ya | Kode unik member (contoh: `MEM-0001`) |
| `activation_code` | `string` | Ya | Kode aktivasi 8 karakter dari admin/kasir |
| `pin` | `string` | Ya | PIN baru 6 digit (bukan angka berulang/berurutan) |
| `pin_confirmation` | `string` | Ya | Konfirmasi PIN baru (harus sama persis dengan `pin`) |

#### Contoh Request Body
```json
{
  "member_code": "MEM-0001",
  "activation_code": "AKTIF888",
  "pin": "849201",
  "pin_confirmation": "849201"
}
```

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Aktivasi akun berhasil. Silakan login menggunakan kode member dan PIN Anda.",
  "data": null
}
```

#### Contoh Respons Gagal (422 Unprocessable Entity - Kode Salah / Kedaluwarsa)
```json
{
  "message": "Kode member atau kode aktivasi tidak valid.",
  "data": null
}
```

#### Contoh Respons Gagal (422 Unprocessable Entity - PIN Lemah)
```json
{
  "message": "PIN terlalu mudah ditebak (tidak boleh angka berulang atau berurutan).",
  "errors": {
    "pin": [
      "PIN terlalu mudah ditebak (tidak boleh angka berulang atau berurutan)."
    ]
  }
}
```

#### Contoh cURL
```bash
curl -X POST "http://127.0.0.1:8000/api/v1/auth/activate" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "member_code": "MEM-0001",
    "activation_code": "AKTIF888",
    "pin": "849201",
    "pin_confirmation": "849201"
  }'
```

---

### 3.3. Login Member
Melakukan autentikasi member menggunakan kode member dan PIN 6 digit. Menghasilkan Bearer Token Sanctum.

- **Metode**: `POST`
- **URL**: `/api/v1/auth/login`
- **Autentikasi**: Tidak
- **Rate Limit**: 5 req/menit per IP. Lockout 5 kali gagal per kode+IP, 20 kali gagal global per kode.

#### Payload Request
| Parameter | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `member_code` | `string` | Ya | Kode unik member |
| `pin` | `string` | Ya | PIN 6 digit |
| `device_name` | `string` | Tidak | Nama identitas perangkat (default: `mobile-app`) |

#### Contoh Request Body
```json
{
  "member_code": "MEM-0001",
  "pin": "849201",
  "device_name": "iPhone 15 Pro"
}
```

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Login berhasil.",
  "data": {
    "token": "1|qXy...secretTokenString...",
    "token_type": "Bearer",
    "expires_at": "2026-11-11T08:30:00+00:00",
    "member": {
      "id": 1,
      "member_code": "MEM-0001",
      "name": "BUDI SANTOSO",
      "instagram": "budigym",
      "age": 28,
      "status": "aktif",
      "renewal_count": 2,
      "daily_visit_count": 0,
      "registered_at": "2026-01-10T10:00:00+00:00"
    }
  }
}
```

#### Contoh Respons Gagal (401 Unauthorized - Pesan Generik)
```json
{
  "message": "Kode member atau PIN salah.",
  "data": null
}
```

#### Contoh Respons Terkunci (429 Too Many Requests - Lockout)
```json
{
  "message": "Terlalu banyak percobaan yang salah. Akun dikunci sementara. Silakan coba lagi dalam 15 menit.",
  "data": null
}
```

#### Contoh cURL
```bash
curl -X POST "http://127.0.0.1:8000/api/v1/auth/login" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "member_code": "MEM-0001",
    "pin": "849201",
    "device_name": "iPhone 15 Pro"
  }'
```

---

### 3.4. Logout Member
Mencabut dan menghapus personal access token yang sedang aktif digunakan.

- **Metode**: `POST`
- **URL**: `/api/v1/auth/logout`
- **Autentikasi**: Ya (`Bearer <token>`)

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Logout berhasil. Sesi telah diakhiri.",
  "data": null
}
```

#### Contoh cURL
```bash
curl -X POST "http://127.0.0.1:8000/api/v1/auth/logout" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|qXy...secretTokenString..."
```

---

### 3.5. Profil Member (`/me`)
Mengambil data profil lengkap milik member yang sedang login. Kolom `status` dihitung secara dinamis konsisten dengan status paket aktif terakhir (memperhitungkan grace period hingga 3 hari setelah tanggal berakhir).

- **Metode**: `GET`
- **URL**: `/api/v1/me`
- **Autentikasi**: Ya (`Bearer <token>`)

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Data profil member berhasil diambil.",
  "data": {
    "id": 1,
    "member_code": "MEM-0001",
    "name": "BUDI SANTOSO",
    "instagram": "budigym",
    "age": 28,
    "status": "aktif",
    "renewal_count": 2,
    "daily_visit_count": 0,
    "registered_at": "2026-01-10T10:00:00+00:00"
  }
}
```

#### Contoh cURL
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/me" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|qXy...secretTokenString..."
```

---

### 3.6. Informasi Status Membership
Mengambil status detail paket membership terkini, tanggal awal dan akhir masa berlaku, sisa hari, dan status operasional (`aktif`, `grace_period`, atau `tidak aktif`).

- **Metode**: `GET`
- **URL**: `/api/v1/membership`
- **Autentikasi**: Ya (`Bearer <token>`)

#### Logika Penentuan Status
- `aktif`: Tanggal hari ini <= `active_until`.
- `grace_period`: Tanggal hari ini lewat dari `active_until` tetapi belum melebihi 3 hari (toleransi perpanjangan).
- `tidak aktif`: Masa aktif telah lewat lebih dari 3 hari atau belum pernah membeli paket.

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Data membership berhasil diambil.",
  "data": {
    "status": "aktif",
    "status_label": "Aktif",
    "is_active": true,
    "is_grace_period": false,
    "remaining_days": 18,
    "active_from": "2026-10-01",
    "active_until": "2026-10-31",
    "package": {
      "id": 2,
      "name": "Paket 1 Bulan",
      "category": "umum",
      "duration_days": 30
    }
  }
}
```

#### Contoh cURL
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/membership" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|qXy...secretTokenString..."
```

---

### 3.7. Riwayat Transaksi Membership
Mengambil riwayat transaksi paket keanggotaan milik member yang sedang login secara terisolasi. Mendukung paginasi dengan batas maksimum `per_page` sebesar 50 item.

- **Metode**: `GET`
- **URL**: `/api/v1/membership/history`
- **Autentikasi**: Ya (`Bearer <token>`)

#### Query Parameter
| Parameter | Tipe | Default | Keterangan |
|---|---|---|---|
| `page` | `integer` | `1` | Nomor halaman data |
| `per_page` | `integer` | `15` | Jumlah data per halaman (maksimum: `50`) |

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Riwayat transaksi membership berhasil diambil.",
  "data": {
    "items": [
      {
        "id": 12,
        "transaction_id": 45,
        "amount_paid": 150000.0,
        "active_from": "2026-10-01",
        "active_until": "2026-10-31",
        "bulan_iuran": "Oktober 2026",
        "is_loyalty_claim": false,
        "queue_number": 14,
        "created_at": "2026-10-01T09:15:00+00:00",
        "package": {
          "id": 2,
          "name": "Paket 1 Bulan",
          "duration_days": 30,
          "category": "umum",
          "price": 150000.0
        },
        "transaction": {
          "payment_method": "cash",
          "total_amount": 150000.0,
          "discount": 0
        }
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 15,
      "total": 1
    }
  }
}
```

#### Contoh cURL
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/membership/history?page=1&per_page=15" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|qXy...secretTokenString..."
```

---

### 3.8. Riwayat Absensi / Kunjungan Member
Mengambil riwayat kehadiran/check-in member di gym secara paginasi. Dilengkapi opsi filter bulan kalender.

- **Metode**: `GET`
- **URL**: `/api/v1/attendances`
- **Autentikasi**: Ya (`Bearer <token>`)

#### Query Parameter
| Parameter | Tipe | Default | Keterangan |
|---|---|---|---|
| `page` | `integer` | `1` | Nomor halaman data |
| `per_page` | `integer` | `15` | Jumlah data per halaman (maksimum: `50`) |
| `month` | `string` | `null` | Filter tahun-bulan kalender format `YYYY-MM` (contoh: `2026-10`) |

#### Contoh Respons Sukses (200 OK)
```json
{
  "message": "Riwayat absensi berhasil diambil.",
  "data": {
    "items": [
      {
        "id": 104,
        "check_in_time": "2026-10-12T07:45:00+00:00",
        "date_formatted": "12 Oktober 2026",
        "time_formatted": "07:45",
        "created_at": "2026-10-12T07:45:00+00:00"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 15,
      "total": 1
    }
  }
}
```

#### Contoh Respons Gagal (422 Unprocessable Entity - Format Bulan Tidak Valid)
```json
{
  "message": "Format parameter month tidak valid. Gunakan format YYYY-MM (contoh: 2026-10).",
  "data": null
}
```

#### Contoh cURL
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/attendances?month=2026-10&per_page=20" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|qXy...secretTokenString..."
```

---

## 4. Standar Kode Status HTTP

| Kode Status | Keterangan |
|---|---|
| `200 OK` | Permintaan berhasil diproses. |
| `401 Unauthorized` | Autentikasi gagal atau token tidak disediakan / kedaluwarsa. |
| `403 Forbidden` | Akses ditolak (token tidak memiliki izin atau bukan token member). |
| `404 Not Found` | Rute atau data tidak ditemukan. |
| `422 Unprocessable Entity` | Validasi input gagal, kode aktivasi salah, atau format parameter tidak valid. |
| `429 Too Many Requests` | Terlalu banyak permintaan (rate limit IP atau lockout akun tercapai). |
| `500 Internal Server Error` | Kesalahan internal pada server. (Respons generik aman ketika `APP_DEBUG=false`). |
