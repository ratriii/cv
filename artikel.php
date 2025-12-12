<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - raiyan</title>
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
        <section id="artikel">
            <div class="container">
                <h1 class="section-title">Artikel Terbaru</h1>
                


                <div class="artikel-grid">
                    <?php
                    $sql = "SELECT id, judul, isi, gambar, tgl_dibuat FROM artikel ORDER BY tgl_dibuat DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Tampilkan setiap artikel
                        while($row = $result->fetch_assoc()) {
                            echo "<div class='kartu' style='text-align: left;'>";
                            
                            // Tampilkan gambar jika ada
                            if (!empty($row['gambar'])) {
                                echo "<a href='artikel_detail.php?id=" . $row['id'] . "' style='display: block; text-decoration: none;'>";
                                echo "<img src='uploads/" . htmlspecialchars($row['gambar']) . "' alt='Gambar Artikel' style='width: 100%; height: 200px; object-fit: cover; border-radius: 15px; margin-bottom: 1.5rem;'>";
                                echo "</a>";
                            }

                            // Buat link ke halaman detail
                            echo "<h3><a href='artikel_detail.php?id=" . $row['id'] . "'>" . htmlspecialchars($row["judul"]) . "</a></h3>";
                            echo "<p class='tahun'>Diterbitkan pada: " . date('d F Y', strtotime($row["tgl_dibuat"])) . "</p>";
                            
                            // Tampilkan cuplikan isi artikel
                            $cuplikan = substr(strip_tags($row["isi"]), 0, 150);
                            echo "<div class='artikel-isi'>" . htmlspecialchars($cuplikan) . "...</div>";

                            // Tambahkan tombol Baca Selengkapnya
                            echo "<div style='text-align: right; margin-top: 1rem;'><a href='artikel_detail.php?id=" . $row['id'] . "' class='btn'>Baca Selengkapnya</a></div>";

                            echo "</div>";
                        }
                    } else {
                        echo "<div class='kartu' style='text-align: center; grid-column: 1 / -1;'><p>Tidak ada artikel.</p></div>";
                    }
                    $conn->close();
                    ?>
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
<style>
.artikel-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}
</style>