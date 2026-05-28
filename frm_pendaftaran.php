<form method="POST" action="sv_pendaftaran.php">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" placeholder="Masukkan nama lengkap">

    <label>Email</label>
    <input type="email" name="email" placeholder="contoh@email.com">

    <label>Nomor WhatsApp</label>
    <input type="text" name="wa" placeholder="08123456789">

    <label>Pilih Kelas</label>
    <select name="kelas">
        <option value="">-- Pilih Kelas --</option>
        <?php
           $sql = "SELECT * FROM courses";
           $query = mysqli_query($conn, $sql);
           while($row = mysqli_fetch_assoc($query)){
        ?>
            <option value="<?= $row['name']; ?>">
                <?= $row['name']; ?> - Rp<?= number_format($row['price'],0,',','.'); ?>
            </option>
        <?php } ?>
    </select>

    <label>Jumlah Peserta</label>
    <input type="number" name="jumlah" min="1" value="1">
    
    <button type="submit" name="daftar">Daftar Sekarang</button>
</form>