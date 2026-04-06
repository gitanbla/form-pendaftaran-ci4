<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Siswa (CodeIgniter 4)</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body, input, select, textarea, button { font-family: 'Times New Roman', Times, serif; }
        fieldset { border: 1px solid #a9a9a9; padding: 10px 20px; width: max-content; margin-bottom: 20px; background-color: #f9f9f9; }
        legend { font-size: 1.2em; font-weight: bold; padding: 0 5px; }
        table.form-table td { padding: 5px; }
        textarea { resize: vertical; }
        table.data-table { border-collapse: collapse; width: 100%; font-size: 0.9em; }
        table.data-table th, table.data-table td { border: 1px solid black; padding: 8px 10px; vertical-align: top; }
        table.data-table th { background-color: #FFEB3B; font-weight: bold; text-align: center; }
        .action-links a { text-decoration: none; color: blue; font-weight: bold; }
        .action-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<?php
// Fungsi format aslinya tetap kita simpan di sini agar familiar
function tanggal_indo($tanggal) {
    if (empty($tanggal)) return "";
    $bulan = array (1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $pecahkan = explode('-', $tanggal);
    if(count($pecahkan) == 3) {
        return (int)$pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
    return $tanggal;
}

function format_jk($jk_id) {
    if ($jk_id == '1') return "Pria";
    if ($jk_id == '2') return "Wanita";
    return "";
}
?>

<fieldset>
    <legend><?= $edit_mode ? "Mode Edit Data Siswa" : "Formulir Pendaftaran Siswa"; ?></legend>
    
    <form method="post" action="<?= base_url('siswa/save') ?>" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $edit_mode ? $data_edit['id'] : ''; ?>">
        
        <table class="form-table">
            <tr>
                <td>Nama Calon Siswa</td>
                <td>:</td>
                <td><input type="text" name="nama" size="30" value="<?= $edit_mode ? htmlspecialchars($data_edit['nama']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td>Tempat/Tanggal Lahir</td>
                <td>:</td>
                <td>
                    <input type="text" name="tempatlahir" size="20" placeholder="Tempat" value="<?= $edit_mode ? htmlspecialchars($data_edit['tempatlahir']) : ''; ?>">
                    <input type="date" name="tanggallahir" value="<?= $edit_mode ? $data_edit['tanggallahir'] : ''; ?>">
                </td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>:</td>
                <td>
                    <select name="agama">
                        <?php
                        $opsi_agama = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Konghucu'];
                        foreach($opsi_agama as $agm) {
                            $selected = ($edit_mode && $data_edit['agama'] == $agm) ? "selected" : "";
                            echo "<option value='$agm' $selected>$agm</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: top;">Alamat Lengkap</td>
                <td style="vertical-align: top;">:</td>
                <td>
                    <textarea name="alamat" rows="3" cols="40"><?= $edit_mode ? htmlspecialchars($data_edit['alamat']) : ''; ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Provinsi</td>
                <td>:</td>
                <td>
                    <select name="provinsi" id="provinsi" required>
                        <option value="">Pilih Provinsi</option>
                        <?php foreach($provinsi as $row_prov): ?>
                            <?php $selected_prov = ($edit_mode && $data_edit['provinsi'] == $row_prov['id']) ? "selected" : ""; ?>
                            <option value="<?= $row_prov['id'] ?>" <?= $selected_prov ?>><?= $row_prov['nama_provinsi'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Kabupaten/Kota</td>
                <td>:</td>
                <td>
                    <select name="kabkota" id="kabkota" required>
                        <option value="">Pilih Kab/Kota</option>
                        <?php
                        // Saat mode edit, ambil list kabkota menggunakan Model Kabkota
                        if ($edit_mode && !empty($data_edit['provinsi'])) {
                            $kabkotaModel = new \App\Models\KabkotaModel();
                            $list_kab = $kabkotaModel->where('id_provinsi', $data_edit['provinsi'])->orderBy('nama_kabkota', 'ASC')->findAll();
                            foreach($list_kab as $row_kab) {
                                $selected_kab = ($data_edit['kabkota'] == $row_kab['id']) ? "selected" : "";
                                echo "<option value='{$row_kab['id']}' $selected_kab>{$row_kab['nama_kabkota']}</option>";
                            }
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>No Telp/Hp</td>
                <td>:</td>
                <td><input type="text" name="telepon" value="<?= $edit_mode ? htmlspecialchars($data_edit['telepon']) : ''; ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="jk" value="1" <?= ($edit_mode && $data_edit['jk'] == "1") ? 'checked' : ''; ?>> Pria
                    <input type="radio" name="jk" value="2" <?= ($edit_mode && $data_edit['jk'] == "2") ? 'checked' : ''; ?>> Wanita
                </td>
            </tr>
            <tr>
                <td>Hobi</td>
                <td>:</td>
                <td>
                    <input type="checkbox" name="hobi[]" value="Membaca" <?= in_array('Membaca', $hobi_edit) ? 'checked' : ''; ?>> Membaca
                    <input type="checkbox" name="hobi[]" value="Menulis" <?= in_array('Menulis', $hobi_edit) ? 'checked' : ''; ?>> Menulis
                    <input type="checkbox" name="hobi[]" value="Olahraga" <?= in_array('Olahraga', $hobi_edit) ? 'checked' : ''; ?>> Olahraga
                </td>
            </tr>
            <tr>
                <td>Pas Foto</td>
                <td>:</td>
                <td>
                    <input type="file" name="foto">
                    <?php if($edit_mode) echo "<br><small><i>*Abaikan jika tidak ingin mengubah foto</i></small>"; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td>
                    <br>
                    <input type="submit" value="<?= $edit_mode ? 'Update Data' : 'SUBMIT +'; ?>" style="padding: 5px 10px; cursor: pointer;">
                    <?php if($edit_mode): ?>
                        <a href="<?= base_url('/') ?>" style="margin-left: 10px; text-decoration: none;">
                            <button type="button" style="padding: 5px 10px; cursor: pointer;">Batal X </button>
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</fieldset>

<hr>
<h2>Data Lengkap Pendaftaran Siswa</h2>
<table class="data-table">
    <thead>
        <tr>
            <th rowspan="2">Nama Lengkap</th>
            <th colspan="2">Kelahiran</th>
            <th rowspan="2">Alamat</th>
            <th rowspan="2">Provinsi</th>
            <th rowspan="2">Kab/Kota</th>
            <th rowspan="2">No Telp</th>
            <th rowspan="2">JK</th>
            <th rowspan="2">Agama</th>
            <th rowspan="2">Hobi</th>
            <th rowspan="2">Aksi</th>
        </tr>
        <tr>
            <th>Tempat</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($tampil_siswa)): ?>
            <?php foreach($tampil_siswa as $row): ?>
                <tr>
                    <td style="text-align: center;"><?= htmlspecialchars($row["nama"]) ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["tempatlahir"]) ?></td>
                    <td style="text-align: center; white-space: nowrap;"><?= tanggal_indo($row["tanggallahir"]) ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["alamat"] ?? '') ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["nama_provinsi"] ?? '') ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["nama_kabkota"] ?? '') ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["telepon"] ?? '') ?></td>
                    <td style="text-align: center;"><?= format_jk($row["jk"]) ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["agama"] ?? '') ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row["hobi"] ?? '') ?></td>
                    <td class="action-links" style="text-align: center; white-space: nowrap;">
                        <a href="<?= base_url('/?edit=' . $row['id']) ?>">Edit</a> | 
                        <a href="<?= base_url('siswa/delete/' . $row['id']) ?>" onclick="return confirm('Yakin hapus data <?= htmlspecialchars($row['nama']) ?>?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan='11' style='text-align:center; padding: 20px;'>Belum ada data pendaftaran siswa.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
    $(document).ready(function() {
        $('#provinsi').change(function() {
            var id_provinsi = $(this).val();
            if (id_provinsi != "") {
                $.ajax({
                    type: "POST",
                    url: "<?= base_url('siswa/getKabkota') ?>", // Arahkan URL AJAX ke Controller
                    data: { id_provinsi: id_provinsi },
                    success: function(response) {
                        $('#kabkota').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + status +" "+ error);
                        alert("Gagal mengambil data Kabupaten/Kota.");
                    }
                });
            } else {
                $('#kabkota').html('<option value="">Pilih Kab/Kota</option>');
            }
        });
    });
</script>
</body>
</html>