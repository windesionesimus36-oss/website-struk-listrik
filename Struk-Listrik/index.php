<?php
session_start();
// Cek apakah pengguna sudah login atau belum
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Menyambungkan ke database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db- struk";

$conn = mysqli_connect($host, $user, $pass, $db);

$pesan = "";
// Jika tombol simpan ditekan
if (isset($_POST['simpan_data'])) {
    $no_meter       = mysqli_real_escape_string($conn, $_POST['no_meter']);
    $nopel          = mysqli_real_escape_string($conn, $_POST['nopel']);
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $tarif_daya     = mysqli_real_escape_string($conn, $_POST['tarif_daya']);
    $no_ref         = mysqli_real_escape_string($conn, $_POST['no_ref'] . " / " . $_POST['no_ref2']);
    $rp_bayar       = mysqli_real_escape_string($conn, $_POST['rp_bayar']);
    $pbjt_tl        = mysqli_real_escape_string($conn, $_POST['pbjt_tl']);
    $rp_stroom      = mysqli_real_escape_string($conn, $_POST['rp_stroom']);
    $jml_kwh        = mysqli_real_escape_string($conn, $_POST['jml_kwh']);
    $token          = mysqli_real_escape_string($conn, $_POST['token']);
    $admin_bank     = mysqli_real_escape_string($conn, $_POST['admin_bank']);
    $nama_agen      = mysqli_real_escape_string($conn, $_POST['nama_agen']);
    $alamat_agen    = mysqli_real_escape_string($conn, $_POST['alamat_agen']);
    $tanggal        = mysqli_real_escape_string($conn, $_POST['tanggal']);

    $query = "INSERT INTO transaksi (no_meter, nopel, nama_pelanggan, tarif_daya, no_ref, rp_bayar, pbjt_tl, rp_stroom, jml_kwh, token, admin_bank, nama_agen, alamat_agen, tanggal) 
              VALUES ('$no_meter', '$nopel', '$nama_pelanggan', '$tarif_daya', '$no_ref', '$rp_bayar', '$pbjt_tl', '$rp_stroom', '$jml_kwh', '$token', '$admin_bank', '$nama_agen', '$alamat_agen', '$tanggal')";

    if (mysqli_query($conn, $query)) {
        $pesan = "Data struk berhasil disimpan ke Database!";
    } else {
        $pesan = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian Listrik Prabayar - BNI agen46</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        .font-receipt {
            font-family: 'Courier Prime', monospace;
        }
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .receipt-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen p-4 md:p-8 font-sans">
    
    <div class="max-w-6xl mx-auto">
        <!-- Barisan Atas: Informasi User & Tombol Logout -->
        <div class="flex justify-between items-center mb-6 bg-white p-4 rounded-xl shadow-sm border border-slate-200 no-print">
            <div class="text-slate-700 font-medium">
                Halo, <span class="font-bold text-emerald-600"><?php echo htmlspecialchars($_SESSION['user']); ?></span>!
            </div>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow transition">
                Logout / Keluar
            </a>
        </div>

        <?php if($pesan != ""): ?>
            <div class="mb-6 p-4 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded-xl font-medium no-print">
                <?php echo $pesan; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Sidebar Form Editor & Tombol Simpan -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-md border border-slate-200 no-print">
                <h2 class="text-xl font-bold text-slate-800 mb-4 pb-2 border-b">Edit & Simpan Struk</h2>
                
                <div class="space-y-4 text-sm max-h-[70vh] overflow-y-auto pr-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Agen / Kios</label>
                        <input type="text" name="nama_agen" id="in-agen" value="KIOS FATMA (BNI 2682080883)" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Alamat Agen</label>
                        <textarea name="alamat_agen" id="in-alamat" rows="2" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">JL.KELAPA DUA ENTROP, 004/002, Entrop, Jayapura Selatan, Kota Jayapura, 99224</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tanggal & Waktu</label>
                            <input type="text" name="tanggal" id="in-tgl" value="25/10/2026, 08:55 WIB" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">No. Meter</label>
                            <input type="text" name="no_meter" id="in-nometer" value="32170000932" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">No. Pelanggan (NOPEL)</label>
                            <input type="text" name="nopel" id="in-nopel" value="421800138277" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tarif/Daya</label>
                            <input type="text" name="tarif_daya" id="in-tarif" value="R1/1300VA" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="in-nama" value="GEORGE YOHANES RUMERE" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">No Ref 1</label>
                            <input type="text" name="no_ref" id="in-ref1" value="2009252026102508" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">No Ref 2</label>
                            <input type="text" name="no_ref2" id="in-ref2" value="5527000942960470" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Rp Bayar</label>
                            <input type="text" name="rp_bayar" id="in-bayar" value="23.500" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">PBJT-TL</label>
                            <input type="text" name="pbjt_tl" id="in-pbjt" value="1.819,00" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Rp Stroom/Token</label>
                            <input type="text" name="rp_stroom" id="in-stroom" value="18.181,00" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Jml KWH</label>
                            <input type="text" name="jml_kwh" id="in-kwh" value="12,6" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Admin Bank</label>
                        <input type="text" name="admin_bank" id="in-admin" value="3.500" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nomor Token / Stroom</label>
                        <input type="text" name="token" id="in-token" value="3817 0352 5883 7940 9688" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <!-- Tombol-tombol Aksi -->
                <div class="mt-6 space-y-3">
                    <button type="submit" name="simpan_data" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-center cursor-pointer">
                        Simpan ke Database
                    </button>
                    <div class="flex gap-3">
                        <button type="button" onclick="window.print()" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-center cursor-pointer">
                            Cetak
                        </button>
                        <button type="button" onclick="salinToken()" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-center cursor-pointer">
                            Salin Token
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tampilan Struk Fisik Preview -->
            <div class="lg:col-span-7 flex justify-center w-full">
                <div class="receipt-container bg-amber-50/40 border border-slate-300 p-6 shadow-xl rounded-sm w-full max-w-[380px] font-receipt text-slate-900 text-[13px] leading-tight select-none">
                    
                    <!-- Header Struk -->
                    <div class="text-center mb-2">
                        <div class="text-xl font-bold tracking-wider mb-1">BNI agen46</div>
                        <div class="text-[11px] mb-2">Melayani Paling Dekat</div>
                        <div id="out-agen" class="uppercase">KIOS FATMA (BNI 2682080883)</div>
                        <div id="out-alamat" class="uppercase text-[11px] px-2">JL.KELAPA DUA ENTROP, 004/002, Entrop, Jayapura Selatan, Kota Jayapura, 99224</div>
                        <div id="out-tgl" class="mt-1">25/10/2026, 08:55 WIB</div>
                    </div>

                    <div class="text-center my-2">====================================</div>
                    <div class="text-center font-bold tracking-wide my-1">STRUK PEMBELIAN LISTRIK PRABAYAR</div>
                    <div class="text-center my-2">====================================</div>

                    <!-- Detail Pelanggan & Transaksi -->
                    <div class="space-y-0.5">
                        <div class="flex"><span class="w-28">No Meter</span><span class="mr-2">:</span><span id="out-nometer" class="font-bold">32170000932</span></div>
                        <div class="flex"><span class="w-28">NOPEL</span><span class="mr-2">:</span><span id="out-nopel">421800138277</span></div>
                        <div class="flex items-start"><span class="w-28 shrink-0">Nama</span><span class="mr-2">:</span><span id="out-nama" class="font-bold uppercase break-words">GEORGE YOHANES RUMERE</span></div>
                        <div class="flex"><span class="w-28">Tarif/Daya</span><span class="mr-2">:</span><span id="out-tarif">R1/1300VA</span></div>
                        <div class="flex items-start"><span class="w-28 shrink-0">No Ref</span><span class="mr-2">:</span>
                            <div>
                                <div id="out-ref1">2009252026102508</div>
                                <div id="out-ref2">5527000942960470</div>
                            </div>
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="mt-2 space-y-0.5">
                        <div class="flex justify-between"><span>Rp Bayar</span><span>Rp <span id="out-bayar">23.500</span></span></div>
                        <div class="flex justify-between"><span>Meterai</span><span>Rp 0,00</span></div>
                        <div class="flex justify-between"><span>PPn</span><span>Rp 0,00</span></div>
                        <div class="flex justify-between"><span>PBJT-TL</span><span>Rp <span id="out-pbjt">1.819,00</span></span></div>
                        <div class="flex justify-between"><span>Angsuran</span><span>Rp 0,00</span></div>
                        <div class="flex justify-between"><span>Rp Stroom/Token</span><span>Rp <span id="out-stroom">18.181,00</span></span></div>
                        <div class="flex justify-between"><span>Jml KWH</span><span><span id="out-kwh">12,6</span></span></div>
                    </div>

                    <!-- Kode Token / Stroom -->
                    <div class="my-3 py-2 border-y border-dashed border-slate-400 text-center">
                        <div class="text-[11px] mb-1">Stroom/Token:</div>
                        <div id="out-token" class="text-base font-bold tracking-widest px-1">3817 0352 5883 7940 9688</div>
                    </div>

                    <!-- Biaya Admin -->
                    <div class="flex justify-between">
                        <span>Admin Bank</span>
                        <span>Rp <span id="out-admin">3.500</span></span>
                    </div>

                    <!-- Footer Struk -->
                    <div class="text-center mt-6 pt-2 border-t border-slate-300 text-[11px] space-y-1">
                        <div class="font-bold">BANK BNI</div>
                        <div>Informasi Hubungi Call Center</div>
                        <div>123 Atau hubungi PLN Terdekat</div>
                        <div class="font-semibold italic">Download PLN Mobile</div>
                    </div>

                </div>
            </div>

        </form>
    </div>

    <!-- Script Live Preview -->
    <script>
        const fields = [
            'agen', 'alamat', 'tgl', 'nometer', 'nopel', 'nama', 
            'tarif', 'ref1', 'ref2', 'bayar', 'pbjt', 'stroom', 
            'kwh', 'admin', 'token'
        ];

        fields.forEach(field => {
            const input = document.getElementById(`in-${field}`);
            const output = document.getElementById(`out-${field}`);

            if (input && output) {
                input.addEventListener('input', () => {
                    output.innerText = input.value;
                });
            }
        });

        function salinToken() {
            const tokenText = document.getElementById('out-token').innerText;
            navigator.clipboard.writeText(tokenText).then(() => {
                alert('Nomor Token berhasil disalin: ' + tokenText);
            }).catch(err => {
                console.error('Gagal menyalin token: ', err);
            });
        }
    </script>
</body>
</html>