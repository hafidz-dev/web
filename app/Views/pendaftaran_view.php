<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        fieldset { width: 600px; border: 1px solid #ccc; padding: 20px; }
        legend { font-weight: bold; font-size: 1.5em; }
        .form-group { margin-bottom: 10px; display: flex; align-items: flex-start; }
        .label { width: 150px; }
        table { border-collapse: collapse; margin-top: 30px; width: 80%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: yellow; text-align: center; }
        .header-center { text-align: center; }
    </style>
</head>

<body>

    <form method="POST" action="<?= base_url('peserta/simpan') ?>">
        <input type="hidden" name="id" value="<?= $data_edit ? $data_edit['id'] : ''; ?>">
    <fieldset>
        <legend>Formulir Pendaftaran Siswa</legend>
        
        <input type="hidden" name="id" value="<?php echo $data_edit['id'] ?? ''; ?>"> 
            
            <div class="form-group">
                <span class="label">Nama Calon Siswa</span> : 
                <input type="text" name="nama" value="<?php echo $data_edit['nama'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <span class="label">Tempat/Tanggal Lahir</span> : 
                <input type="text" name="tempat" placeholder="Tempat" style="width: 150px;" value="<?php echo $data_edit['tempat'] ?? ''; ?>">
                <input type="date" name="tanggal" value="<?php echo $data_edit['tanggal'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <span class="label">Agama</span> : 
                <select name="agama">
                    <?php 
                    $agamas = ["Islam", "Kristen", "Katolik", "Hindu", "Budha"];
                    foreach($agamas as $ag) {
                        $selected = ($data_edit['agama'] ?? '') == $ag ? 'selected' : '';
                        echo "<option value='$ag' $selected>$ag</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <span class="label">Alamat</span> : 
                <textarea name="alamat" rows="4" cols="40"><?php echo $data_edit['alamat'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
    <span class="label">Provinsi</span> : 
    <select name="provinsi" id="provinsi">
    <option value="">-- Pilih Provinsi --</option>
    <?php foreach ($provinsi as $p) : ?>
        <option value="<?= $p['nama']; ?>" data-id="<?= $p['id']; ?>">
            <?= $p['nama']; ?>
        </option>
    <?php endforeach; ?>
</select>
</div>

<div class="form-group">
    <span class="label">Kabupaten</span> : 
    <div id="tampil_kabupaten" style="display: inline-block;">
        <select name="kabkota" id="kabupaten">
            <option value="">-- Pilih Kabupaten --</option>
            <?php if ($data_edit): ?>
                <option value="<?= $data_edit['kabupaten'] ?>" selected><?= $data_edit['kabupaten'] ?></option>
             <?php endif; ?>
        </select>
    </div>
</div>
            <div class="form-group">
                <span class="label">No Telp/Hp</span> : 
                <input type="number" name="telp" value="<?php echo $data_edit['telp'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <span class="label">Jenis Kelamin</span> : 
                <input type="radio" name="jk" value="Pria" <?php echo ($data_edit['jk'] ?? '') == 'Pria' ? 'checked' : ''; ?>> Pria 
                <input type="radio" name="jk" value="Wanita" <?php echo ($data_edit['jk'] ?? '') == 'Wanita' ? 'checked' : ''; ?>> Wanita
            </div>

            <div class="form-group">
                <span class="label">Hobi</span> : 
                <?php 
                $hobi_saved = explode(", ", $data_edit['hobi'] ?? ''); 
                ?>
                <input type="checkbox" name="hobi[]" value="Membaca" <?php echo in_array("Membaca", $hobi_saved) ? 'checked' : ''; ?>> Membaca
                <input type="checkbox" name="hobi[]" value="Menulis" <?php echo in_array("Menulis", $hobi_saved) ? 'checked' : ''; ?>> Menulis
                <input type="checkbox" name="hobi[]" value="Olahraga" <?php echo in_array("Olahraga", $hobi_saved) ? 'checked' : ''; ?>> Olahraga
            </div>

            <button type="submit" name="submit"><?php echo isset($data_edit) ? "UPDATE DATA" : "SUBMIT"; ?></button>
            
            <?php if(isset($data_edit)): ?>
                <a href="index.php">Batal Edit</a>
            <?php endif; ?>
        </fieldset>
    </form>

    <br>

    <h2>Data Pendaftaran Siswa</h2>
    <table>
        <thead>
            <tr>
                <th rowspan="2">Nama</th>
                <th colspan="2">Lahir</th>
                <th rowspan="2">Alamat</th>
                <th rowspan="2">No Telp</th>
                <th rowspan="2">Agama</th>
                <th rowspan="2">provinsi</th>
                <th rowspan="2">kota</th>
                <th rowspan="2">Jenis kelamin</th>
                <th rowspan="2">Hobi</th>
                <th rowspan="2">Aksi</th>
            </tr>
            <tr>
                <th>Tempat</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#provinsi').change(function() {
        // Ambil data-id dari provinsi yang dipilih
        var id_prov = $(this).find(':selected').data('id'); 
        
        if (id_prov) {
            $.ajax({
                url: "<?= base_url('peserta/getKabupaten'); ?>/" + id_prov,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('#kabupaten').empty(); // Kosongkan dulu
                    $('#kabupaten').append('<option value="">-- Pilih Kabupaten --</option>');
                    
                    $.each(data, function(key, value) {
                        // value.nama harus sesuai dengan nama kolom di tabel kabupatenmu
                        $('#kabupaten').append('<option value="' + value.nama + '">' + value.nama + '</option>');
                    });
                }
            });
        } else {
            $('#kabupaten').empty();
            $('#kabupaten').append('<option value="">-- Pilih Kabupaten --</option>');
        }
    });
});
</script>
        <tbody>

    <?php foreach ($peserta as $row): ?> 
        
        <tr>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['tempat']; ?></td>
            <td><?php echo $row['tanggal']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['telp']; ?></td>
            <td><?php echo $row['agama']; ?></td>
            <td><?php echo $row['provinsi']; ?></td>
            <td><?php echo $row['kabupaten']; ?></td>
            <td><?php echo $row['jk']; ?></td>
            <td><?php echo $row['hobi']; ?></td>
            <td>
                <a href="<?= base_url('peserta/hapus/'.$row['id']); ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                <a href="index.php?edit=<?php echo $row['id']; ?>">Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('#provinsi').change(function(){
    // Mengambil data-id
    var id_prov = $(this).find(':selected').data('id'); 
    
    $.ajax({
        type: 'POST',
        url: '<?= base_url('peserta/getKabupaten') ?>',
        data: 'id_prov=' + id_prov,
        success: function(response){
            $('#tampil_kabupaten').html(response);
        }
    });
});
</script>