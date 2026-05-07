# LAPORAN PROYEK AKHIR

## Rancang Bangun Sistem Informasi Monitoring Gizi Siswa untuk Evaluasi Program Makan Bergizi Gratis (MBG) Berbasis Web

---

**Disusun oleh:**
[Nama Penyusun]

**NIM:**
[Nomor Induk Mahasiswa]

**Program Studi:**
[Nama Program Studi]

**Fakultas:**
[Nama Fakultas]

**Universitas:**
[Nama Universitas]

**Tahun:**
2026

---

## ABSTRAK

Program Makan Bergizi Gratis (MBG) mewajibkan setiap sekolah untuk memantau dampak asupan gizi terhadap tumbuh kembang siswa. Namun pada praktiknya, sebagian besar sekolah belum memiliki sistem yang memadai untuk mencatat dan menganalisis data antropometri siswa secara berkala. Penelitian ini bertujuan untuk merancang dan membangun Sistem Informasi Monitoring Gizi Siswa (SI-GIZI) berbasis web guna mendukung evaluasi program MBG di satuan pendidikan. Sistem dikembangkan menggunakan framework Laravel dengan database MySQL dan antarmuka responsif berbasis Bootstrap. Fitur utama sistem meliputi: pencatatan data pengukuran fisik (tinggi dan berat badan), kalkulasi status gizi otomatis berdasarkan standar WHO, sistem peringatan dini (*early warning system*) untuk mendeteksi penurunan berat badan berturut-turut, serta dashboard visualisasi data dengan grafik interaktif menggunakan Chart.js. Sistem juga menerapkan Role-Based Access Control (RBAC) untuk tiga jenis pengguna yaitu Admin Sekolah, Guru, dan Orang Tua. Pengujian dilakukan menggunakan metode Black Box Testing pada setiap modul fungsional. Hasil pengujian menunjukkan bahwa seluruh fitur sistem berjalan sesuai dengan kebutuhan fungsional yang telah ditetapkan. Dengan adanya SI-GIZI, diharapkan sekolah dapat melakukan monitoring dampak program MBG secara *data-driven* dan mendeteksi dini siswa yang membutuhkan intervensi gizi.

**Kata Kunci:** Sistem Informasi, Monitoring Gizi, Makan Bergizi Gratis, MBG, Status Gizi, Antropometri, WHO, Laravel, Early Warning System

---

## ABSTRACT

The Free Nutritious Meal Program (MBG) requires every school to monitor the impact of nutritional intake on student growth and development. However, in practice, most schools do not have adequate systems to record and analyze student anthropometric data regularly. This research aims to design and build a web-based Student Nutrition Monitoring Information System (SI-GIZI) to support the evaluation of the MBG program in educational institutions. The system was developed using the Laravel framework with MySQL database and responsive Bootstrap-based interface. Main features of the system include: recording physical measurement data (height and weight), automatic nutritional status calculation based on WHO standards, an early warning system to detect consecutive weight loss, and data visualization dashboard with interactive charts using Chart.js. The system also implements Role-Based Access Control (RBAC) for three types of users: School Admin, Teacher, and Parent. Testing was conducted using the Black Box Testing method on each functional module. Test results show that all system features function according to the established functional requirements. With SI-GIZI, schools are expected to be able to monitor the impact of the MBG program in a data-driven manner and detect early students who need nutritional intervention.

**Keywords:** Information System, Nutrition Monitoring, Free Nutritious Meal, MBG, Nutritional Status, Anthropometry, WHO, Laravel, Early Warning System

---

# BAB I

# PENDAHULUAN

## 1.1 Latar Belakang

Program Makan Bergizi Gratis (MBG) mewajibkan setiap sekolah untuk memantau dampak asupan gizi terhadap tumbuh kembang siswa. Namun, penerapan kewajiban ini menghadapi kendala mendasar di lapangan. Fakta menunjukkan bahwa saat ini sekolah pada umumnya jarang memperhatikan atau menyimpan data pengukuran fisik siswa. Kegiatan pengukuran berat dan tinggi badan belum menjadi rutinitas sekolah, dan jika pun pernah dilakukan, datanya sering kali tidak disimpan sebagai arsip jangka panjang yang bisa dilacak perkembangannya.

Akibat minimnya perhatian pada aspek pendataan fisik ini, evaluasi program MBG berpotensi terhambat karena tidak adanya data riwayat pertumbuhan siswa. Sekolah akan kesulitan menentukan apakah program makan gratis berhasil meningkatkan status gizi siswa atau tidak. Selain itu, tanpa data pengukuran yang rutin, risiko kesehatan seperti penurunan berat badan drastis atau gangguan pertumbuhan tidak dapat terdeteksi sejak dini.

Oleh karena itu, diperlukan sebuah sistem yang dapat mendorong dan memfasilitasi sekolah untuk mulai melakukan pendataan fisik secara rutin. Penulis mengusulkan pengembangan **Sistem Informasi Monitoring Gizi Siswa (SI-GIZI)** berbasis web sebagai solusi. Pemilihan platform web didasarkan pada kemudahan akses melalui browser tanpa perlu instalasi aplikasi, serta kemampuan untuk diakses dari berbagai perangkat baik komputer maupun smartphone. Sistem ini akan dikembangkan menggunakan framework **Laravel** dengan database **MySQL**, serta dilengkapi fitur kalkulasi status gizi otomatis berdasarkan standar **WHO**, sistem peringatan dini (*early warning system*) untuk mendeteksi penurunan berat badan, dan pengaturan hak akses berbeda untuk Admin, Guru, serta Orang Tua. Dengan adanya SI-GIZI, sekolah dapat menginput, menyimpan, dan mengolah data fisik siswa yang sebelumnya terabaikan, sehingga monitoring program MBG dapat berjalan berbasis data yang akurat.

## 1.2 Identifikasi Masalah

Berdasarkan latar belakang yang telah diuraikan, dapat diidentifikasi beberapa permasalahan sebagai berikut:

1. Pencatatan data antropometri (tinggi badan dan berat badan) siswa masih dilakukan secara manual dan tersebar di berbagai dokumen yang tidak terintegrasi.

2. Tidak tersedia sistem yang dapat menghitung status gizi siswa secara otomatis berdasarkan standar yang berlaku.

3. Tidak ada mekanisme peringatan dini (*early warning system*) untuk mendeteksi siswa yang mengalami penurunan berat badan selama periode tertentu.

4. Orang tua tidak memiliki akses untuk memantau perkembangan gizi dan informasi konsumsi makan anak di sekolah.

5. Data alergi makanan siswa tidak terintegrasi dengan jadwal menu sehingga berpotensi menimbulkan risiko kesehatan.

6. Proses penyusunan laporan status gizi untuk evaluasi program MBG memerlukan waktu lama dan rentan terhadap kesalahan.

## 1.3 Rumusan Masalah

Berdasarkan identifikasi masalah di atas, maka rumusan masalah dalam proyek ini adalah:

1. Bagaimana merancang dan membangun sistem informasi berbasis web yang dapat mengintegrasikan data siswa, data pengukuran fisik, dan data presensi makan dalam satu platform?

2. Bagaimana mengimplementasikan fitur kalkulasi status gizi otomatis berdasarkan standar antropometri WHO?

3. Bagaimana membangun sistem peringatan dini yang dapat mendeteksi siswa dengan indikasi penurunan berat badan selama dua bulan berturut-turut?

4. Bagaimana menyediakan antarmuka yang dapat diakses oleh berbagai jenis pengguna (Admin, Guru, Orang Tua) dengan hak akses yang berbeda?

## 1.4 Batasan Masalah

Agar pembahasan dalam proyek ini lebih terarah dan fokus, maka ditetapkan batasan masalah sebagai berikut:

1. Sistem dikembangkan berbasis web menggunakan framework Laravel 11 dengan database MySQL.

2. Standar perhitungan status gizi mengacu pada tabel antropometri **WHO** untuk anak usia 5-19 tahun.

3. Sistem diimplementasikan untuk lingkup satu sekolah (*single-school deployment*).

4. Fitur notifikasi kepada orang tua berupa tampilan informasi pada dashboard (belum terintegrasi dengan WhatsApp/SMS).

5. Pengujian sistem dilakukan pada lingkungan lokal menggunakan XAMPP.

## 1.5 Tujuan Proyek

### 1.5.1 Tujuan Umum

Merancang dan membangun Sistem Informasi Monitoring Gizi Siswa (SI-GIZI) berbasis web untuk mendukung evaluasi dampak program Makan Bergizi Gratis (MBG) di satuan pendidikan.

### 1.5.2 Tujuan Khusus

1. Membangun modul pendataan siswa yang terintegrasi dengan data kelas dan riwayat kesehatan.

2. Membangun modul pengukuran fisik bulanan dengan fitur kalkulasi status gizi otomatis.

3. Membangun modul jadwal makan dan presensi makan harian dengan fitur peringatan alergi.

4. Membangun dashboard visual dengan grafik statistik status gizi yang interaktif.

5. Mengimplementasikan sistem peringatan dini (*early warning system*) untuk deteksi masalah pertumbuhan.

6. Mengimplementasikan sistem autentikasi dengan hak akses berbeda untuk Admin, Guru, dan Orang Tua.

## 1.6 Manfaat Proyek

### 1.6.1 Manfaat Bagi Sekolah

- Mempermudah pencatatan dan pengelolaan data antropometri siswa secara digital dan terpusat.
- Menyediakan data statistik untuk bahan evaluasi efektivitas program MBG.
- Membantu deteksi dini siswa yang memerlukan intervensi gizi.
- Mempercepat proses penyusunan laporan status gizi.

### 1.6.2 Manfaat Bagi Guru/Wali Kelas

- Mempermudah input presensi makan harian siswa.
- Mendapatkan informasi alergi siswa yang terintegrasi dengan menu.
- Memantau perkembangan status gizi siswa di kelasnya.

### 1.6.3 Manfaat Bagi Orang Tua

- Dapat memantau pertumbuhan dan status gizi anak secara real-time.
- Mendapatkan informasi menu makan dan kehadiran makan anak di sekolah.
- Menerima peringatan jika anak terdeteksi mengalami masalah pertumbuhan.

### 1.6.4 Manfaat Bagi Penulis

- Mengimplementasikan ilmu yang diperoleh selama perkuliahan dalam proyek nyata.
- Menambah pengalaman dalam pengembangan aplikasi web menggunakan framework Laravel.
- Sebagai salah satu syarat kelulusan dalam menyelesaikan studi.

## 1.7 Metodologi Pengembangan

Pengembangan Sistem Informasi SI-GIZI menggunakan metodologi **Waterfall** dengan tahapan sebagai berikut:

### 1.7.1 Analisis Kebutuhan

Tahap ini meliputi pengumpulan data dan informasi mengenai kebutuhan sistem melalui studi literatur terkait program MBG, standar antropometri WHO, dan observasi terhadap proses monitoring gizi yang dilakukan secara manual.

### 1.7.2 Perancangan Sistem

Tahap perancangan meliputi pembuatan:
- **Use Case Diagram** untuk menggambarkan interaksi aktor dengan sistem.
- **Class Diagram / ERD** untuk merancang struktur database.
- **Activity Diagram** untuk menggambarkan alur proses bisnis.
- **Sequence Diagram** untuk menggambarkan urutan interaksi antar objek.
- **Desain UI/Wireframe** untuk merancang tampilan antarmuka pengguna.

### 1.7.3 Implementasi (Coding)

Tahap implementasi meliputi penulisan kode program menggunakan:
- **Laravel 11** sebagai backend framework.
- **Blade Template** + **Bootstrap 5** untuk tampilan frontend.
- **MySQL** sebagai database management system.
- **Chart.js** untuk visualisasi grafik.

### 1.7.4 Pengujian (Testing)

Tahap pengujian dilakukan dengan metode **Black Box Testing** untuk menguji fungsionalitas setiap modul sistem secara keseluruhan.

### 1.7.5 Implementasi dan Pemeliharaan

Tahap akhir meliputi deployment sistem ke server dan penyusunan dokumentasi pengguna sebagai panduan penggunaan sistem.

## 1.8 Sistematika Penulisan

Sistematika penulisan laporan proyek akhir ini disusun sebagai berikut:

**BAB I PENDAHULUAN**

Bab ini berisi latar belakang masalah, identifikasi masalah, rumusan masalah, batasan masalah, tujuan proyek, manfaat proyek, metodologi pengembangan, dan sistematika penulisan.

**BAB II LANDASAN TEORI**

Bab ini berisi teori-teori yang mendukung penelitian, meliputi tinjauan pustaka mengenai program MBG, sistem informasi, standar antropometri WHO, framework Laravel, dan teknologi pendukung lainnya.

**BAB III ANALISIS DAN PERANCANGAN SISTEM**

Bab ini berisi analisis sistem yang sedang berjalan, analisis kebutuhan fungsional dan non-fungsional, serta perancangan sistem menggunakan UML (Use Case Diagram, Class Diagram, Activity Diagram, Sequence Diagram) dan desain antarmuka.

**BAB IV IMPLEMENTASI DAN PENGUJIAN**

Bab ini berisi implementasi sistem berupa tampilan antarmuka dan potongan kode program, serta hasil pengujian sistem menggunakan metode Black Box Testing.

**BAB V PENUTUP**

Bab ini berisi kesimpulan dari hasil proyek yang telah dilakukan serta saran untuk pengembangan sistem di masa mendatang.

---

*[Lanjutan BAB II - BAB V akan dilengkapi kemudian]*

---

# BAB II
# LANDASAN TEORI

## 2.1 Program Makan Bergizi Gratis (MBG)

### 2.1.1 Pengertian Program MBG

Program Makan Bergizi Gratis (MBG) merupakan program pemerintah Indonesia yang bertujuan untuk menyediakan makanan bergizi bagi peserta didik di satuan pendidikan secara gratis. Program ini merupakan bagian dari upaya pemerintah dalam meningkatkan kualitas sumber daya manusia Indonesia melalui pemenuhan gizi yang optimal bagi generasi muda.

### 2.1.2 Tujuan Program MBG

Berdasarkan pedoman pelaksanaan program, tujuan MBG antara lain:

1. Meningkatkan status gizi peserta didik untuk mendukung pertumbuhan dan perkembangan optimal.
2. Meningkatkan konsentrasi dan kemampuan belajar siswa di sekolah.
3. Mengurangi angka putus sekolah akibat keterbatasan ekonomi.
4. Mendukung upaya penurunan prevalensi stunting di Indonesia.
5. Membiasakan pola makan sehat sejak dini.

### 2.1.3 Kewajiban Monitoring dalam Program MBG

Setiap satuan pendidikan yang menjadi pelaksana program MBG diwajibkan untuk:

1. Melakukan pencatatan distribusi dan konsumsi makan harian.
2. Melakukan pengukuran antropometri (tinggi dan berat badan) siswa secara berkala.
3. Memantau perkembangan status gizi siswa.
4. Menyusun laporan evaluasi dampak program kepada dinas terkait.

## 2.2 Sistem Informasi

### 2.2.1 Pengertian Sistem Informasi

Menurut Laudon dan Laudon (2020), sistem informasi adalah sekumpulan komponen yang saling berhubungan untuk mengumpulkan, memproses, menyimpan, dan mendistribusikan informasi guna mendukung pengambilan keputusan, koordinasi, dan pengendalian dalam suatu organisasi.

### 2.2.2 Komponen Sistem Informasi

Sistem informasi terdiri dari beberapa komponen utama:

1. **Hardware** - Perangkat keras seperti komputer, server, dan perangkat jaringan.
2. **Software** - Perangkat lunak aplikasi dan sistem operasi.
3. **Data** - Fakta-fakta mentah yang akan diolah menjadi informasi.
4. **Prosedur** - Aturan dan langkah-langkah dalam mengoperasikan sistem.
5. **Brainware** - Sumber daya manusia yang mengoperasikan sistem.

### 2.2.3 Sistem Informasi Berbasis Web

Sistem informasi berbasis web adalah sistem informasi yang dapat diakses melalui jaringan internet menggunakan web browser. Keunggulan sistem berbasis web antara lain:

- Dapat diakses dari mana saja dan kapan saja.
- Tidak memerlukan instalasi aplikasi khusus pada perangkat pengguna.
- Mudah dalam pemeliharaan dan pembaruan sistem.
- Dapat diakses dari berbagai jenis perangkat (komputer, tablet, smartphone).

## 2.3 Status Gizi dan Antropometri

### 2.3.1 Pengertian Status Gizi

Status gizi adalah keadaan tubuh sebagai akibat dari konsumsi makanan dan penggunaan zat-zat gizi. Status gizi dapat diukur melalui berbagai metode, salah satunya adalah pengukuran antropometri.

### 2.3.2 Antropometri

Antropometri adalah pengukuran dimensi tubuh manusia pada berbagai tingkat usia. Dalam penilaian status gizi anak dan remaja, parameter antropometri yang umum digunakan adalah:

1. **Berat Badan (BB)** - Diukur menggunakan timbangan dengan satuan kilogram (kg).
2. **Tinggi Badan (TB)** - Diukur menggunakan stadiometer dengan satuan sentimeter (cm).
3. **Usia** - Dihitung dalam bulan atau tahun.

### 2.3.3 Indeks Antropometri

Berdasarkan Peraturan Menteri Kesehatan Republik Indonesia, indeks antropometri yang digunakan untuk anak usia 5-18 tahun adalah:

| Indeks | Kategori Status Gizi |
|--------|---------------------|
| **IMT/U** (Indeks Massa Tubuh menurut Umur) | Gizi Buruk, Gizi Kurang, Normal, Gizi Lebih, Obesitas |
| **TB/U** (Tinggi Badan menurut Umur) | Sangat Pendek, Pendek, Normal, Tinggi |

### 2.3.4 Standar Antropometri WHO

World Health Organization (WHO) menyediakan tabel standar pertumbuhan anak yang menjadi acuan internasional. Standar ini menggunakan **Z-Score** untuk menentukan kategori status gizi:

| Z-Score | Kategori IMT/U |
|---------|----------------|
| < -3 SD | Gizi Buruk (Severely Thinness) |
| -3 SD s.d < -2 SD | Gizi Kurang (Thinness) |
| -2 SD s.d +1 SD | Normal |
| > +1 SD s.d +2 SD | Gizi Lebih (Overweight) |
| > +2 SD | Obesitas (Obese) |

### 2.3.5 Perhitungan Indeks Massa Tubuh (IMT)

Indeks Massa Tubuh (IMT) dihitung dengan rumus:

```
IMT = Berat Badan (kg) / [Tinggi Badan (m)]²
```

Contoh: Siswa dengan BB = 25 kg dan TB = 115 cm (1.15 m)
```
IMT = 25 / (1.15)² = 25 / 1.3225 = 18.9 kg/m²
```

## 2.4 Framework Laravel

### 2.4.1 Pengertian Laravel

Laravel adalah framework PHP open-source yang mengikuti pola arsitektur Model-View-Controller (MVC). Laravel dikembangkan oleh Taylor Otwell dan pertama kali dirilis pada tahun 2011. Saat ini, Laravel menjadi salah satu framework PHP paling populer di dunia.

### 2.4.2 Arsitektur MVC

Pola arsitektur MVC memisahkan aplikasi menjadi tiga komponen utama:

1. **Model** - Bertanggung jawab untuk mengelola data dan logika bisnis.
2. **View** - Bertanggung jawab untuk menampilkan data kepada pengguna.
3. **Controller** - Bertanggung jawab untuk menangani request dan menghubungkan Model dengan View.

### 2.4.3 Fitur Utama Laravel

Laravel menyediakan berbagai fitur yang memudahkan pengembangan aplikasi web:

1. **Eloquent ORM** - Object-Relational Mapping untuk interaksi dengan database.
2. **Blade Template Engine** - Template engine untuk membuat tampilan dinamis.
3. **Artisan CLI** - Command Line Interface untuk automasi tugas pengembangan.
4. **Migration** - Sistem version control untuk skema database.
5. **Authentication** - Fitur bawaan untuk autentikasi pengguna.
6. **Middleware** - Mekanisme filter untuk request HTTP.

## 2.5 Bootstrap

### 2.5.1 Pengertian Bootstrap

Bootstrap adalah framework CSS open-source yang dikembangkan oleh Twitter. Bootstrap menyediakan komponen-komponen siap pakai untuk membangun antarmuka web yang responsif dan modern.

### 2.5.2 Keunggulan Bootstrap

1. **Responsive Design** - Layout otomatis menyesuaikan dengan ukuran layar.
2. **Grid System** - Sistem grid 12 kolom untuk mengatur tata letak.
3. **Pre-built Components** - Komponen siap pakai seperti button, form, navbar, modal, dll.
4. **Cross-browser Compatibility** - Kompatibel dengan berbagai jenis browser.

## 2.6 MySQL

### 2.6.1 Pengertian MySQL

MySQL adalah sistem manajemen basis data relasional (RDBMS) open-source yang menggunakan bahasa SQL (Structured Query Language). MySQL dikembangkan oleh Oracle Corporation dan merupakan salah satu DBMS paling populer di dunia.

### 2.6.2 Keunggulan MySQL

1. **Open Source** - Dapat digunakan secara gratis.
2. **Performance** - Performa tinggi untuk operasi baca dan tulis.
3. **Scalability** - Mampu menangani database dalam skala besar.
4. **Security** - Fitur keamanan seperti enkripsi dan kontrol akses.
5. **Compatibility** - Kompatibel dengan berbagai bahasa pemrograman.

## 2.7 Chart.js

### 2.7.1 Pengertian Chart.js

Chart.js adalah library JavaScript open-source untuk membuat grafik dan visualisasi data pada halaman web. Chart.js mendukung berbagai jenis grafik seperti bar chart, line chart, pie chart, dan lain-lain.

### 2.7.2 Jenis Grafik yang Didukung

1. **Line Chart** - Grafik garis untuk menampilkan tren data.
2. **Bar Chart** - Grafik batang untuk perbandingan data.
3. **Pie Chart** - Grafik lingkaran untuk proporsi data.
4. **Doughnut Chart** - Variasi pie chart dengan lubang di tengah.
5. **Radar Chart** - Grafik radar untuk perbandingan multivariabel.

## 2.8 Unified Modeling Language (UML)

### 2.8.1 Pengertian UML

Unified Modeling Language (UML) adalah bahasa pemodelan standar yang digunakan untuk menspesifikasikan, memvisualisasikan, dan mendokumentasikan desain sistem perangkat lunak.

### 2.8.2 Jenis Diagram UML

Diagram UML yang digunakan dalam pengembangan sistem ini meliputi:

1. **Use Case Diagram** - Menggambarkan interaksi antara aktor dengan sistem.
2. **Class Diagram** - Menggambarkan struktur kelas dan relasinya.
3. **Activity Diagram** - Menggambarkan alur aktivitas dalam proses bisnis.
4. **Sequence Diagram** - Menggambarkan urutan interaksi antar objek.

## 2.9 Metode Pengujian Black Box

### 2.9.1 Pengertian Black Box Testing

Black Box Testing adalah metode pengujian perangkat lunak yang berfokus pada fungsionalitas sistem tanpa memperhatikan struktur internal kode program. Pengujian dilakukan dengan memberikan input dan memverifikasi output yang dihasilkan.

### 2.9.2 Kelebihan Black Box Testing

1. Tidak memerlukan pengetahuan tentang kode program.
2. Pengujian dari sudut pandang pengguna.
3. Dapat menemukan kesalahan fungsional.
4. Efektif untuk menguji sistem secara keseluruhan.

---

# BAB III
# PERANCANGAN

## 3.1 Kebutuhan Sistem

### 3.1.1 Perangkat Lunak

Berikut adalah perangkat lunak yang digunakan dalam pengembangan Sistem Informasi Monitoring Gizi Siswa (SI-GIZI):

| No | Perangkat Lunak | Versi | Kegunaan |
|----|----------------|-------|----------|
| 1 | **Windows 11** | 23H2 | Sistem operasi untuk pengembangan aplikasi |
| 2 | **XAMPP** | 8.2+ | Paket web server yang mencakup Apache, MySQL, dan PHP untuk menjalankan aplikasi web secara lokal |
| 3 | **PHP** | 8.2+ | Bahasa pemrograman server-side untuk membangun logika backend aplikasi |
| 4 | **MySQL** | 8.0+ | Sistem manajemen basis data relasional untuk menyimpan dan mengelola data aplikasi |
| 5 | **Composer** | 2.x | Dependency manager untuk PHP, digunakan untuk menginstal framework Laravel dan package pendukung |
| 6 | **Laravel** | 11.x | Framework PHP dengan arsitektur MVC untuk membangun struktur aplikasi web yang terorganisir |
| 7 | **Bootstrap** | 5.x | Framework CSS untuk membangun antarmuka web yang responsif dan modern |
| 8 | **Chart.js** | 4.x | Library JavaScript untuk membuat visualisasi grafik interaktif (line chart, bar chart, pie chart) |
| 9 | **Visual Studio Code** | Latest | Text editor/IDE untuk menulis dan mengedit kode program |
| 10 | **Git** | Latest | Version control system untuk melacak perubahan kode |
| 11 | **Draw.io** | Latest | Aplikasi untuk membuat diagram UML dan desain antarmuka (wireframe) |
| 12 | **Google Chrome** | Latest | Web browser untuk testing dan debugging aplikasi |

### 3.1.2 Perangkat Keras

Berikut adalah perangkat keras yang digunakan dalam pengembangan sistem:

| No | Perangkat Keras | Spesifikasi | Kegunaan |
|----|----------------|-------------|----------|
| 1 | **Laptop/PC** | Processor: Intel Core i5 atau AMD Ryzen 5 (minimum) | Perangkat utama untuk pengembangan dan pengujian aplikasi |
| 2 | **RAM** | 8 GB (minimum), 16 GB (recommended) | Memori untuk menjalankan web server, IDE, dan browser secara bersamaan |
| 3 | **Penyimpanan** | SSD 256 GB (minimum) | Media penyimpanan untuk sistem operasi, aplikasi, dan file project |
| 4 | **Monitor** | Resolusi 1920x1080 (Full HD) | Menampilkan antarmuka pengembangan dan hasil aplikasi |
| 5 | **Keyboard & Mouse** | Standard | Perangkat input untuk menulis kode dan navigasi |
| 6 | **Koneksi Internet** | Broadband | Untuk mengunduh package, library, dan referensi dokumentasi |

## 3.2 Analisis Sistem

### 3.2.1 Analisis Sistem yang Berjalan

Saat ini, proses pemantauan status gizi siswa di sekolah pelaksana program MBG umumnya masih dilakukan secara manual atau bahkan belum dilaksanakan sama sekali. Berikut gambaran kondisi yang ada:

1. **Pengukuran Fisik Siswa**
   - Kegiatan pengukuran berat badan dan tinggi badan tidak dilakukan secara rutin.
   - Jika dilakukan, data hanya dicatat di buku catatan guru atau kertas yang mudah hilang.
   - Tidak ada arsip jangka panjang untuk melacak perkembangan pertumbuhan siswa.

2. **Presensi Makan Harian**
   - Pencatatan kehadiran makan dilakukan di buku absensi manual.
   - Tidak ada informasi mengenai porsi makan yang dikonsumsi siswa (habis/sisa).
   - Data tidak terintegrasi dengan informasi alergi siswa.

3. **Pelaporan Status Gizi**
   - Sekolah tidak memiliki data yang cukup untuk menyusun laporan evaluasi program MBG.
   - Tidak ada visualisasi atau grafik untuk menganalisis tren pertumbuhan siswa.

### 3.2.2 Identifikasi Kelemahan Sistem yang Berjalan

| No | Kelemahan | Dampak |
|----|-----------|--------|
| 1 | Data pengukuran fisik tidak tersimpan | Tidak dapat melacak perkembangan pertumbuhan siswa |
| 2 | Tidak ada kalkulasi status gizi otomatis | Tidak diketahui kategori gizi siswa (normal/kurang/lebih) |
| 3 | Tidak ada sistem peringatan dini | Siswa dengan penurunan BB tidak terdeteksi |
| 4 | Orang tua tidak memiliki akses informasi | Kurangnya keterlibatan orang tua dalam pemantauan gizi |
| 5 | Data alergi tidak terintegrasi | Risiko penyajian menu yang tidak sesuai |

## 3.3 Analisis Kebutuhan Sistem

### 3.3.1 Kebutuhan Fungsional

Kebutuhan fungsional adalah kebutuhan yang berkaitan dengan fungsi-fungsi yang harus dapat dilakukan oleh sistem.

| Kode | Kebutuhan Fungsional | Aktor |
|------|---------------------|-------|
| F-01 | Sistem dapat mengelola data login pengguna (autentikasi) | Semua |
| F-02 | Sistem dapat mengelola data siswa (CRUD) | Admin |
| F-03 | Sistem dapat mengelola data kelas (CRUD) | Admin |
| F-04 | Sistem dapat mengelola data riwayat kesehatan/alergi siswa | Admin |
| F-05 | Sistem dapat mengelola katalog menu makanan | Admin |
| F-06 | Sistem dapat mengelola jadwal makan harian | Admin |
| F-07 | Sistem dapat mencatat pengukuran fisik bulanan (TB/BB) | Admin |
| F-08 | Sistem dapat menghitung status gizi otomatis berdasarkan standar WHO | Sistem |
| F-09 | Sistem dapat mencatat presensi makan harian | Guru |
| F-10 | Sistem dapat menampilkan alert alergi saat input presensi | Sistem |
| F-11 | Sistem dapat mendeteksi siswa dengan penurunan BB 2 bulan berturut-turut | Sistem |
| F-12 | Sistem dapat menampilkan dashboard statistik status gizi | Admin, Guru |
| F-13 | Sistem dapat menampilkan grafik pertumbuhan siswa | Admin, Guru, Orang Tua |
| F-14 | Sistem dapat menampilkan informasi gizi anak kepada orang tua | Orang Tua |
| F-15 | Sistem dapat menampilkan menu makan hari ini | Orang Tua |
| F-16 | Sistem dapat mencetak/export laporan status gizi | Admin |

### 3.3.2 Kebutuhan Non-Fungsional

Kebutuhan non-fungsional adalah kebutuhan yang berkaitan dengan kualitas sistem.

| Kode | Kebutuhan Non-Fungsional | Keterangan |
|------|-------------------------|------------|
| NF-01 | **Usability** | Antarmuka mudah digunakan oleh pengguna awam |
| NF-02 | **Responsiveness** | Tampilan menyesuaikan dengan berbagai ukuran layar |
| NF-03 | **Security** | Password terenkripsi, akses berdasarkan role |
| NF-04 | **Performance** | Waktu loading halaman maksimal 3 detik |
| NF-05 | **Availability** | Sistem dapat diakses 24 jam |
| NF-06 | **Compatibility** | Dapat diakses dari browser Chrome, Firefox, Edge |

## 3.4 Perancangan Sistem

### 3.4.1 Use Case Diagram

Use Case Diagram menggambarkan interaksi antara aktor dengan sistem. Sistem SI-GIZI memiliki 4 aktor utama:

**Aktor:**
1. **Admin Sekolah** - Mengelola seluruh data master dan monitoring
2. **Guru/Wali Kelas** - Menginput presensi makan dan melihat data siswa di kelasnya
3. **Orang Tua** - Melihat informasi gizi dan menu makan anaknya
4. **Sistem** - Melakukan kalkulasi otomatis dan deteksi peringatan dini

**Use Case Admin:**
- Login/Logout
- Kelola Data Siswa
- Kelola Data Kelas
- Kelola Riwayat Kesehatan
- Kelola Katalog Menu
- Kelola Jadwal Makan
- Input Pengukuran Fisik
- Lihat Dashboard
- Lihat Laporan
- Kelola User

**Use Case Guru:**
- Login/Logout
- Input Presensi Makan
- Lihat Daftar Siswa Kelas
- Lihat Dashboard Kelas

**Use Case Orang Tua:**
- Login/Logout
- Lihat Profil Anak
- Lihat Grafik Pertumbuhan
- Lihat Menu Hari Ini
- Lihat Riwayat Makan

**Use Case Sistem:**
- Hitung Status Gizi (<<include>> dari Input Pengukuran)
- Deteksi Penurunan BB (<<include>> dari Input Pengukuran)
- Tampilkan Alert Alergi (<<extend>> dari Input Presensi)

*Diagram Use Case dapat dilihat pada file: `uml/01_use_case_diagram.drawio`*

### 3.3.2 Class Diagram / Entity Relationship Diagram

Class Diagram menggambarkan struktur kelas dan relasinya dalam sistem. Berikut adalah entitas utama dalam sistem SI-GIZI:

**Tabel Database:**

| No | Nama Tabel | Keterangan |
|----|------------|------------|
| 1 | users | Data pengguna sistem (admin, guru, orang tua) |
| 2 | kelas | Data kelas (1A, 1B, 2A, dst) |
| 3 | siswa | Data siswa |
| 4 | riwayat_kesehatan | Data alergi dan riwayat kesehatan siswa |
| 5 | katalog_menu | Daftar menu makanan |
| 6 | standar_gizi | Tabel standar antropometri WHO |
| 7 | jadwal_makan | Jadwal menu harian |
| 8 | presensi_makan | Data presensi makan siswa |
| 9 | pengukuran_fisik | Data pengukuran TB/BB bulanan |

**Relasi Antar Tabel:**

```
users (1) ──────── (*) [referensi ke siswa/guru]
kelas (1) ──────── (*) siswa
siswa (1) ──────── (0..1) riwayat_kesehatan
siswa (1) ──────── (*) pengukuran_fisik
siswa (1) ──────── (*) presensi_makan
katalog_menu (1) ── (*) jadwal_makan
jadwal_makan (1) ── (*) presensi_makan
```

*Diagram Class dapat dilihat pada file: `uml/07_class_diagram_new.drawio`*

### 3.3.3 Struktur Tabel Database

#### Tabel users
| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key, Auto Increment |
| name | VARCHAR(255) | Nama pengguna |
| email | VARCHAR(255) | Email (unique) |
| password | VARCHAR(255) | Password (hash) |
| role | ENUM | admin, guru, ortu |
| referensi_id | BIGINT | ID referensi (siswa/null) |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

#### Tabel kelas
| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| nama_kelas | VARCHAR(20) | Nama kelas (misal: 1A) |
| wali_kelas | VARCHAR(100) | Nama wali kelas |
| tahun_ajaran | VARCHAR(20) | Tahun ajaran |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

#### Tabel siswa
| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| kelas_id | BIGINT | Foreign Key ke kelas |
| nisn | VARCHAR(20) | NISN (unique) |
| nama_lengkap | VARCHAR(100) | Nama lengkap siswa |
| tanggal_lahir | DATE | Tanggal lahir |
| jenis_kelamin | ENUM | L (Laki-laki), P (Perempuan) |
| nama_ortu | VARCHAR(100) | Nama orang tua |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

#### Tabel pengukuran_fisik
| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| siswa_id | BIGINT | Foreign Key ke siswa |
| tgl_ukur | DATE | Tanggal pengukuran |
| tinggi_badan | DECIMAL(5,2) | Tinggi badan (cm) |
| berat_badan | DECIMAL(5,2) | Berat badan (kg) |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

#### Tabel presensi_makan
| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| jadwal_id | BIGINT | Foreign Key ke jadwal_makan |
| siswa_id | BIGINT | Foreign Key ke siswa |
| waktu_ambil | DATETIME | Waktu mengambil makan |
| status_makan | ENUM | Habis, Sisa Sedikit, Sisa Banyak, Tidak Makan |
| keterangan | TEXT | Keterangan tambahan |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

### 3.3.4 Activity Diagram

Activity Diagram menggambarkan alur aktivitas dalam proses bisnis sistem.

**1. Activity Diagram - Proses Input Pengukuran Fisik:**
- Admin memilih kelas dan siswa
- Admin menginput tanggal, tinggi badan, dan berat badan
- Sistem menghitung IMT dan status gizi berdasarkan standar WHO
- Sistem menyimpan data ke database
- Sistem memeriksa apakah ada penurunan BB 2 bulan berturut-turut
- Jika terdeteksi penurunan, sistem menampilkan alert early warning
- Data ditampilkan di dashboard

*Diagram Activity dapat dilihat pada file: `uml/03_activity_pengukuran_gizi.drawio`*

**2. Activity Diagram - Proses Input Presensi Makan:**
- Guru memilih kelas
- Sistem menampilkan daftar siswa dan menu hari ini
- Sistem menampilkan alert untuk siswa yang memiliki alergi
- Guru menginput status makan setiap siswa
- Sistem menyimpan data ke database
- Data presensi dapat dilihat oleh orang tua

*Diagram Activity dapat dilihat pada file: `uml/04_activity_presensi_makan.drawio`*

### 3.3.5 Sequence Diagram

Sequence Diagram menggambarkan urutan interaksi antar objek dalam sistem.

**1. Sequence Diagram - Proses Login:**
- User memasukkan email dan password
- AuthController memvalidasi kredensial
- Jika valid, sistem membuat session dan redirect ke dashboard sesuai role
- Jika tidak valid, sistem menampilkan pesan error

*Diagram Sequence dapat dilihat pada file: `uml/05_sequence_login.drawio`*

**2. Sequence Diagram - Early Warning System:**
- Saat input pengukuran fisik, sistem mengambil data BB 2 bulan terakhir
- GiziCalculator membandingkan BB bulan ini dengan bulan sebelumnya
- Jika terjadi penurunan 2 bulan berturut-turut, sistem menandai siswa sebagai "Butuh Perhatian"
- Notifikasi ditampilkan di dashboard admin dan orang tua

*Diagram Sequence dapat dilihat pada file: `uml/06_sequence_early_warning.drawio`*

## 3.4 Perancangan Antarmuka

### 3.4.1 Desain Halaman Login

Halaman login menampilkan form dengan field:
- Input Email
- Input Password
- Tombol "Masuk"
- Informasi role (Admin/Guru/Orang Tua)

*Desain UI dapat dilihat pada file: `uml/ui_01_login.drawio`*

### 3.4.2 Desain Dashboard Admin

Dashboard Admin menampilkan:
- Statistik ringkasan (Total Siswa, Gizi Normal, Gizi Kurang, Butuh Perhatian)
- Grafik tren status gizi
- Pie chart distribusi status gizi
- Tabel early warning (siswa yang membutuhkan perhatian khusus)
- Menu navigasi untuk mengakses modul lainnya

*Desain UI dapat dilihat pada file: `uml/ui_02_dashboard_admin.drawio`*

### 3.4.3 Desain Form Pengukuran Fisik

Form pengukuran fisik terdiri dari:
- Dropdown pilih kelas
- Dropdown pilih siswa
- Input tanggal pengukuran
- Input tinggi badan (cm)
- Input berat badan (kg)
- Hasil kalkulasi otomatis (IMT, Status Gizi)
- Tombol Simpan

*Desain UI dapat dilihat pada file: `uml/ui_03_form_pengukuran.drawio`*

### 3.4.4 Desain Dashboard Orang Tua

Dashboard orang tua menampilkan:
- Profil anak (nama, kelas, NISN)
- Status gizi terkini
- Statistik TB, BB, IMT dengan tren
- Grafik pertumbuhan 6 bulan terakhir
- Informasi menu makan hari ini
- Status kehadiran makan

*Desain UI dapat dilihat pada file: `uml/ui_04_dashboard_ortu.drawio`*

### 3.4.5 Desain Form Presensi Makan

Form presensi makan untuk guru terdiri dari:
- Informasi tanggal dan menu hari ini
- Alert siswa dengan alergi
- Tabel daftar siswa dengan pilihan status makan:
  - Habis
  - Sisa Sedikit
  - Sisa Banyak
  - Tidak Makan
- Tombol Simpan Presensi

*Desain UI dapat dilihat pada file: `uml/ui_05_form_presensi.drawio`*

---

