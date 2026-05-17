# LensRent - Sistem Manajemen Penyewaan Kamera 📷

LensRent adalah aplikasi web berbasis Laravel untuk mengelola penyewaan kamera dan peralatannya. Aplikasi ini menyediakan alur pemesanan, verifikasi pembayaran, hingga pengembalian kamera, serta **AI assistant** untuk memberikan insight kategori kamera.

## ✨ Fitur Utama

- **Role-Based Access Control (RBAC):** Menggunakan Laravel Gates dengan tiga peran:
   - **Admin:** Kelola kategori dan kamera, memantau semua transaksi, memverifikasi pembayaran, dan memproses pengembalian.
   - **Staff:** Memantau transaksi, memverifikasi pembayaran, dan memproses pengembalian.
   - **Customer:** Melihat katalog kamera, booking sewa, melihat histori, dan upload bukti pembayaran.
- **Manajemen Inventori:** CRUD kategori kamera dan data kamera.
- **Detail Kamera + Insight AI:** Halaman detail kamera menampilkan informasi lengkap dan ringkasan kategori dari `CameraAgent` menggunakan `laravel/ai` + Gemini.
- **Alur Penyewaan Lengkap:**
   - Customer memilih tanggal sewa, sistem menghitung total biaya otomatis.
   - Upload bukti pembayaran untuk verifikasi.
   - Verifikasi pembayaran dapat disetujui atau ditolak; penolakan mengembalikan status kamera menjadi tersedia.
- **Denda Keterlambatan:** Saat pengembalian, sistem menghitung denda otomatis berdasarkan tarif harian.
- **Dashboard Terpisah:** Dashboard admin, staff, dan customer sesuai peran.

## 🛠️ Technology Stack

- **Backend:** Laravel 13 (PHP 8.3)
- **Frontend:** Blade Templating, Tailwind CSS
- **Database:** MySQL
- **AI:** Laravel AI SDK (`laravel/ai`) with Gemini provider
- **Authorization:** Laravel Gates (`admin`, `manage-items`, `manage-admin-dashboard`, `staff-dashboard`, `manage-payments`, `customer-actions`)

## 🚀 Getting Started

Follow these instructions to set up the project locally on your machine.

### Prerequisites

- PHP >= 8.3
- Composer
- Node.js and NPM
- MySQL or compatible database server
- A Gemini API key (for the AI insight feature)

### Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd LensRent
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   ```

4. **Environment Setup:**
   Copy the example environment file and configure your database and AI credentials.
   ```bash
   cp .env.example .env
   ```
   Open `.env` and update:
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` — for database connection.
   - `GEMINI_API_KEY` — for the AI-powered category insight feature.

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations and Seeders:**
   This will create the database tables and populate them with initial data (like an admin account, categories, etc.).
   ```bash
   php artisan migrate --seed
   ```

7. **Create a Symbolic Link for Storage:**
   Required for displaying uploaded images (payment proofs, camera images).
   ```bash
   php artisan storage:link
   ```

8. **Run the Application:**
   Start the development server and Vite for asset compilation.
   ```bash
   php artisan serve
   ```
   In a separate terminal window:
   ```bash
   npm run dev
   ```

9. **Access the App:**
   Open your browser and navigate to `http://localhost:8000`.

## 🤖 AI Agent — CameraAgent

The application includes a custom AI agent called **CameraAgent** located at `app/Ai/Agents/CameraAgent.php`.

### How It Works
1. Saat user membuka halaman detail kamera (`/cameras/{id}`), controller memanggil `CameraAgent`.
2. Agent menerima nama kategori kamera dan menjelaskan kelebihan, kekurangan, serta use case terbaik.
3. Respon AI ditampilkan pada halaman detail kamera.

### Configuration
The agent uses the **Gemini** provider via `Lab::Gemini`. Ensure your `.env` has a valid `GEMINI_API_KEY`.

## 👥 Default Accounts

If database seeders were used, you can log in with:
- **Admin:** `admin@mail.com` / `112233`
- **Staff:** `pegawai@mail.com` / `112233`
- **Customer:** `budi@mail.com` / `112233`

## 📄 License

This project is open-source and available under the [MIT license](https://opensource.org/licenses/MIT).
