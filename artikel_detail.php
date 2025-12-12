<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Artikel - raiyan</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Fredoka+One&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <nav>
            <div class="logo">
                <a href="index.html">raiyan</a>
            </div>
            <ul>
                <li><a href="index.html">Beranda</a></li>
                <li><a href="profil.html">Profil</a></li>
                <li><a href="pendidikan.html">Pendidikan</a></li>
                <li><a href="pengalaman.html">Pengalaman</a></li>
                <li><a href="kontak.html">Kontak</a></li>
                <li><a href="artikel.php" class="active">Artikel</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="artikel-detail">
            <div class="container">
                <?php
                // Ambil ID artikel dari URL
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

                // Proses form komentar jika di-submit
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_komentar'])) {
                    $id_artikel = $id;
                    $nama = trim($_POST['nama']);
                    $komentar = trim($_POST['komentar']);

                    if (!empty($nama) && !empty($komentar)) {
                        $sql_insert = "INSERT INTO komentar (id_artikel, nama, komentar) VALUES (?, ?, ?)";
                        if ($stmt_insert = $conn->prepare($sql_insert)) {
                            $stmt_insert->bind_param("iss", $id_artikel, $nama, $komentar);
                            $stmt_insert->execute();
                            $stmt_insert->close();
                        }
                    }
                }

                if ($id > 0) {
                    // Ambil detail artikel dari database
                    $sql = "SELECT judul, isi, gambar, tgl_dibuat FROM artikel WHERE id = ?";
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows == 1) {
                            $row = $result->fetch_assoc();
                            
                            // Tampilkan gambar jika ada
                            if (!empty($row['gambar'])) {
                                echo "<img src='uploads/" . htmlspecialchars($row['gambar']) . "' alt='Gambar Artikel' style='width: 100%; max-width: 800px; height: auto; border-radius: 15px; margin: 0 auto 2rem auto; display: block;'>";
                            } else {
                                // Tampilkan gambar placeholder jika tidak ada gambar
                                echo "<img src='https://via.placeholder.com/800x400.png/007bff/ffffff?text=Gambar+Tidak+Tersedia' alt='Gambar Artikel' style='width: 100%; max-width: 800px; height: auto; border-radius: 15px; margin: 0 auto 2rem auto; display: block;'>";
                            }

                            echo "<h1 class='section-title' style='font-size: 2.5rem; text-align: left; margin-bottom: 1rem;'>" . htmlspecialchars($row["judul"]) . "</h1>";
                            echo "<p class='tahun' style='text-align: left; margin-bottom: 2rem;'>Diterbitkan pada: " . date('d F Y', strtotime($row["tgl_dibuat"])) . "</p>";

                            // Tampilkan isi artikel secara penuh
                            echo "<div class='kartu' style='max-width: 800px; margin: 0 auto; text-align: left;'>";
                            echo "<div class='artikel-isi'>" . $row["isi"] . "</div>";
                            echo "</div>";

                        } else {
                            echo "<div class='kartu'><p>Artikel tidak ditemukan.</p></div>";
                        }
                        $stmt->close();
                    } else {
                        echo "<div class='kartu'><p>Error saat menyiapkan query.</p></div>";
                    }
                } else {
                    echo "<div class='kartu'><p>ID artikel tidak valid.</p></div>";
                }
                ?>

                <!-- Form Komentar -->
                <div class="kartu" style="max-width: 800px; margin: 2rem auto; text-align: left;">
                    <h3 style="margin-bottom: 1.5rem;">Tinggalkan Komentar</h3>
                    <form action="artikel_detail.php?id=<?php echo $id; ?>" method="post">
                        <div style="margin-bottom: 1rem;">
                            <label for="nama">Nama</label>
                            <input type="text" name="nama" id="nama" required style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 2px solid #ccc;">
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label for="komentar">Komentar</label>
                            <textarea name="komentar" id="komentar" rows="5" required style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 2px solid #ccc;"></textarea>
                        </div>
                        <div style="text-align: right;">
                            <button type="submit" name="submit_komentar" class="btn">Kirim Komentar</button>
                        </div>
                    </form>
                </div>

                <!-- Daftar Komentar -->
                <div class="kartu" style="max-width: 800px; margin: 2rem auto; text-align: left;">
                    <h3 style="margin-bottom: 1.5rem;">Komentar</h3>
                    <?php
                    // Ambil komentar dari database
                    $sql_komentar = "SELECT nama, komentar, tgl_dibuat FROM komentar WHERE id_artikel = ? ORDER BY tgl_dibuat DESC";
                    if ($stmt_komentar = $conn->prepare($sql_komentar)) {
                        $stmt_komentar->bind_param("i", $id);
                        $stmt_komentar->execute();
                        $result_komentar = $stmt_komentar->get_result();

                        if ($result_komentar->num_rows > 0) {
                            while ($row_komentar = $result_komentar->fetch_assoc()) {
                                echo "<div style='border-bottom: 1px solid #eee; padding-bottom: 1rem; margin-bottom: 1rem;'>";
                                echo "<p><strong>" . htmlspecialchars($row_komentar['nama']) . "</strong> - <span style='font-size: 0.9rem; color: #777;'>" . date('d F Y', strtotime($row_komentar['tgl_dibuat'])) . "</span></p>";
                                echo "<p>" . htmlspecialchars($row_komentar['komentar']) . "</p>";
                                echo "</div>";
                            }
                        } else {
                            echo "<p>Belum ada komentar.</p>";
                        }
                        $stmt_komentar->close();
                    }
                    $conn->close();
                    ?>
                </div>

                <div style="text-align: center; margin-top: 3rem;">
                    <a href="artikel.php" class="btn">Kembali ke Daftar Artikel</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 raiyan Dibuat dengan &hearts;</p>
        </div>
    </footer>

</body>
</html>
