<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPMAG</title>

    <!-- CSS Laravel -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav>

        <h2>SIPMAG</h2>

        <ul>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#aktor">Aktor</a></li>
            <li><a href="#userstory">User Story</a></li>
            <li><a href="#permission">Hak Akses</a></li>
            <li><a href="#database">Database</a></li>
            <li><a href="#crud">CRUD</a></li>
        </ul>

    </nav>

    <!-- Header -->
    <header>

        <h1>Sistem Informasi Pengelolaan Magang</h1>

        <p>
            Sistem untuk membantu proses pengelolaan magang
            mahasiswa Fakultas Sains dan Teknologi.
        </p>

    </header>

    <!-- Main -->
    <main>

        <!-- Tentang -->
        <section id="tentang">

            <h2>Tentang SIPMAG</h2>

            <p>
                SIPMAG digunakan untuk membantu mahasiswa,
                dosen pembimbing, admin program studi,
                dan perusahaan mitra dalam proses magang.
            </p>

        </section>

        <!-- Aktor -->
        <section id="aktor">

            <h2>Daftar Aktor</h2>

            <div class="card">
                <h3>Mahasiswa</h3>
                <p>Mencari lowongan dan mengajukan magang.</p>
            </div>

            <div class="card">
                <h3>Dosen Pembimbing</h3>
                <p>Menyetujui dan menilai laporan magang.</p>
            </div>

            <div class="card">
                <h3>Admin Prodi</h3>
                <p>Mengelola data perusahaan dan lowongan.</p>
            </div>

            <div class="card">
                <h3>Perusahaan Mitra</h3>
                <p>Memposting lowongan dan menerima mahasiswa.</p>
            </div>

        </section>

        <!-- User Story -->
        <section id="userstory">

            <h2>User Story</h2>

            <ul>

                <li>
                    Sebagai mahasiswa, saya ingin melihat lowongan magang,
                    sehingga saya dapat memilih tempat magang yang sesuai.
                </li>

                <li>
                    Sebagai dosen pembimbing, saya ingin menyetujui pendaftaran,
                    sehingga proses magang dapat dipantau.
                </li>

                <li>
                    Sebagai admin, saya ingin mengelola data perusahaan,
                    sehingga data tetap teratur.
                </li>

                <li>
                    Sebagai perusahaan mitra, saya ingin menerima mahasiswa,
                    sehingga dapat membantu proses rekrutmen magang.
                </li>

            </ul>

        </section>

        <!-- Permission -->
        <section id="permission">

            <h2>Hak Akses Pengguna</h2>

            <table>

                <tr>
                    <th>Aktor</th>
                    <th>Hak Akses</th>
                </tr>

                <tr>
                    <td>Mahasiswa</td>
                    <td>Melihat lowongan, mendaftar magang, upload laporan</td>
                </tr>

                <tr>
                    <td>Dosen Pembimbing</td>
                    <td>Menyetujui pendaftaran, menilai laporan</td>
                </tr>

                <tr>
                    <td>Admin Prodi</td>
                    <td>Mengelola perusahaan, approve lowongan</td>
                </tr>

                <tr>
                    <td>Perusahaan Mitra</td>
                    <td>Membuat lowongan, menerima mahasiswa</td>
                </tr>

            </table>

        </section>

        <!-- Database -->
        <section id="database">

            <h2>Database SIPMAG</h2>

            <div class="card">
                <h3>1. users</h3>

                <ul>
                    <li>id</li>
                    <li>nama</li>
                    <li>email</li>
                    <li>password</li>
                    <li>role</li>
                </ul>
            </div>

            <div class="card">
                <h3>2. companies</h3>

                <ul>
                    <li>id</li>
                    <li>nama_perusahaan</li>
                    <li>alamat</li>
                    <li>kontak</li>
                </ul>
            </div>

            <div class="card">
                <h3>3. internships</h3>

                <ul>
                    <li>id</li>
                    <li>company_id</li>
                    <li>judul_lowongan</li>
                    <li>deskripsi</li>
                </ul>
            </div>

            <div class="card">
                <h3>4. applications</h3>

                <ul>
                    <li>id</li>
                    <li>user_id</li>
                    <li>internship_id</li>
                    <li>status</li>
                </ul>
            </div>

            <div class="card">
                <h3>5. reports</h3>

                <ul>
                    <li>id</li>
                    <li>application_id</li>
                    <li>file_laporan</li>
                    <li>nilai</li>
                </ul>
            </div>

        </section>

        <!-- CRUD -->
        <section id="crud">

            <h2>Data Lowongan Magang</h2>

            <!-- Form -->
            <div class="form-container">

                <input type="text"
                    id="perusahaan"
                    placeholder="Nama Perusahaan">

                <input type="text"
                    id="posisi"
                    placeholder="Posisi Magang">

                <button onclick="tambahData()">
                    Tambah Data
                </button>

            </div>

            <!-- Table -->
            <table id="tabelLowongan">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Perusahaan</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody id="bodyTabel">

                    <tr>
                        <td>1</td>
                        <td>PT Teknologi Nusantara</td>
                        <td>Web Developer</td>
                        <td>Tersedia</td>

                        <td>
                            <button onclick="editData(this)">
                                Edit
                            </button>

                            <button onclick="hapusData(this)">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>CV Digital Kreatif</td>
                        <td>UI/UX Designer</td>
                        <td>Tersedia</td>

                        <td>
                            <button onclick="editData(this)">
                                Edit
                            </button>

                            <button onclick="hapusData(this)">
                                Hapus
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </section>

    </main>

    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>
