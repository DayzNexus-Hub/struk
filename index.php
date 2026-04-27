<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Struk SPBU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --f: 'Fira Sans Condensed', Arial, sans-serif;
            --struk-width: 302px; /* 80mm @ 96dpi */
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #aaa;
            padding: 30px 20px;
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            align-items: flex-start;
        }

        /* ===== FORM ===== */
        .form-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            width: 285px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            height: fit-content;
        }

        .form-box h2 {
            text-align: center;
            color: #2f3542;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .input-group { margin-bottom: 10px; }

        .input-group label {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #57606f;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 8px 10px;
            border: 1.5px solid #ced4da;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
            transition: border 0.2s;
        }

        .input-group input:focus,
        .input-group select:focus { border-color: #1e90ff; }

        .total-preview {
            background: #f0f7ff;
            border: 2px solid #1e90ff;
            border-radius: 8px;
            padding: 9px;
            font-size: 17px;
            font-weight: 800;
            color: #1e90ff;
            text-align: center;
            margin-bottom: 12px;
        }

        .total-preview small {
            font-size: 10px;
            font-weight: 400;
            color: #999;
            display: block;
            margin-bottom: 2px;
        }

        .btn-print {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, #1e90ff, #3742fa);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-print:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        /* ===== AREA PREVIEW ===== */
        .preview-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .preview-label {
            color: #444;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ===== STRUK WRAPPER ===== */
        .struk-wrapper {
            position: relative;
            filter: drop-shadow(0 10px 25px rgba(0,0,0,0.45));
            width: var(--struk-width);
        }

        .struk-top, .struk-bottom {
            width: 100%;
            height: 14px;
            background: radial-gradient(circle at 50% 110%, #aaa 10px, white 10px) 0 0 / 22px 14px repeat-x;
        }
        .struk-bottom {
            background: radial-gradient(circle at 50% -10%, #aaa 10px, white 10px) 0 0 / 22px 14px repeat-x;
        }

        /* =============================================
           STRUK - IDENTIK FOTO
        ============================================== */
        #receipt-output {
            width: var(--struk-width);
            background: #fff;
            padding: 10px 18px; /* Disesuaikan agar margin kiri pas */
            font-family: var(--f);
            color: #000;
        }

        /* Efek thermal printer: font memanjang ke atas (Double Height) */
        .thermal-tall {
            display: inline-block;
            transform: scaleY(1.35);
            transform-origin: left bottom;
        }

        /* SPBU Title */
        .r-title {
            font-size: 21px; /* Ukuran dasar sebelum di-scale */
            font-weight: 400;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        /* Alamat */
        .r-address {
            font-size: 17px;
            line-height: 1.25;
            margin-bottom: 18px; /* Jarak kosong sebelum tanggal */
            letter-spacing: 0.2px;
        }

        /* Tanggal */
        .r-date {
            font-size: 17px;
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }

        /* Garis putus-putus berupa karakter asli printer */
        .r-divider {
            font-family: monospace;
            font-size: 16px;
            overflow: hidden;
            white-space: nowrap;
            letter-spacing: 1px;
            margin: 4px 0;
            color: #000;
        }

        /* Tabel data */
        .r-table {
            width: 100%;
            border-collapse: collapse;
            font-family: var(--f);
            font-size: 17px;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .r-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        /* Kolom label */
        .r-table td:nth-child(1) {
            width: 110px; /* Pas untuk tulisan "Harga/Liter" */
        }

        /* Kolom titik dua */
        .r-table td:nth-child(2) {
            width: 15px;
        }

        /* Baris Total */
        .r-total td {
            padding-top: 5px;
            font-size: 21px; /* Ukuran dasar sebelum di-scale */
        }

        /* Footer */
        .r-footer {
            text-align: center;
            font-size: 17px;
            margin-top: 15px;
            margin-bottom: 5px;
            letter-spacing: 0.2px;
        }

        /* =============================================
           PRINT STYLES
        ============================================== */
        @media print {
            html, body {
                background: none !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 80mm !important;
            }

            .form-box, .preview-label, .struk-top, .struk-bottom { 
                display: none !important; 
            }

            .preview-area, .struk-wrapper {
                display: block !important;
                width: 80mm !important;
                filter: none !important;
                margin: 0 auto !important;
            }

            #receipt-output {
                width: 80mm !important;
                padding: 4mm !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>🖨️ Input Struk SPBU</h2>
    <div class="input-group">
        <label>Nomor Nota</label>
        <input type="text" id="inp-nota" value="0067">
    </div>
    <div class="input-group">
        <label>Jenis BBM</label>
        <select id="inp-bbm">
            <option value="Pertalite">Pertalite</option>
            <option value="Pertamax" selected>Pertamax</option>
            <option value="Pertamax Turbo">Pertamax Turbo</option>
            <option value="Solar">Solar</option>
            <option value="Dex">Dex</option>
        </select>
    </div>
    <div class="input-group">
        <label>Nomor Pompa</label>
        <input type="number" id="inp-pompa" value="2" min="1">
    </div>
    <div class="input-group">
        <label>Nomor Selang</label>
        <input type="number" id="inp-selang" value="2" min="1">
    </div>
    <div class="input-group">
        <label>Jumlah Liter (L)</label>
        <input type="number" id="inp-liter" value="8.27" step="0.01" min="0">
    </div>
    <div class="input-group">
        <label>Harga / Liter (Rp)</label>
        <input type="number" id="inp-harga" value="13300" step="100" min="0">
    </div>
    <div class="input-group">
        <label>Operator</label>
        <input type="text" id="inp-operator" placeholder="(opsional)">
    </div>
    <div class="total-preview">
        <small>Total Otomatis</small>
        Rp <span id="preview-total">0</span>
    </div>
    <button class="btn-print" onclick="doPrint()">🖨️ CETAK STRUK</button>
</div>

<div class="preview-area">
    <div class="preview-label">📄 Preview Struk</div>
    <div class="struk-wrapper">
        <div class="struk-top"></div>
        <div id="receipt-output">
            
            <div class="r-title thermal-tall">SPBU . 34-16926</div>
            <div class="r-address">
                JL. Dadi kusmayadi<br>
                Cibinong bogor
            </div>

            <div class="r-date" id="p-waktu">-</div>

            <div class="r-divider">--------------------------------------------------</div>

            <table class="r-table">
                <tr>
                    <td>Nomor Nota</td>
                    <td>:</td>
                    <td id="p-nota">0067</td>
                </tr>
                <tr>
                    <td>Nomor Pompa</td>
                    <td>:</td>
                    <td id="p-pompa">2</td>
                </tr>
                <tr>
                    <td>Nomor Selang</td>
                    <td>:</td>
                    <td id="p-selang">2</td>
                </tr>
                <tr>
                    <td>Jenis BBM</td>
                    <td>:</td>
                    <td id="p-bbm">Pertamax</td>
                </tr>
                <tr>
                    <td>Liter</td>
                    <td>:</td>
                    <td>(L) <span id="p-liter">8.27</span></td>
                </tr>
                <tr>
                    <td>Harga/Liter</td>
                    <td>:</td>
                    <td id="p-harga">13.300</td>
                </tr>
                <tr>
                    <td>Operator</td>
                    <td>:</td>
                    <td id="p-operator"></td>
                </tr>
                <tr class="r-total">
                    <td><span class="thermal-tall">Total</span></td>
                    <td><span class="thermal-tall">:</span></td>
                    <td><span class="thermal-tall" id="p-total">110.000</span></td>
                </tr>
            </table>

            <div class="r-divider">--------------------------------------------------</div>

            <div class="r-footer">
                Selamat Jalan dan Terimakasih
            </div>

        </div>
        <div class="struk-bottom"></div>
    </div>
</div>

<script>
    function getTanggal() {
        const hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const bulan = ['Januari','Februari','Maret','April','Mei','Juni',
                       'Juli','Agustus','September','Oktober','November','Desember'];
        // Defaulting ke waktu statis agar sesuai foto untuk test awal, 
        // tapi di dunia nyata akan ambil Date() saat ini.
        const now = new Date();
        return `${hari[now.getDay()]}, ${String(now.getDate()).padStart(2,'0')} `
             + `${bulan[now.getMonth()]} ${now.getFullYear()} `
             + `${String(now.getHours()).padStart(2,'0')}:`
             + `${String(now.getMinutes()).padStart(2,'0')}`;
    }

    function fmtAngka(n) {
        return n.toLocaleString('id-ID').replace(/,/g, '.'); // Format ribuan standar struk
    }

    function updateStruk() {
        const nota     = document.getElementById('inp-nota').value    || '-';
        const bbm      = document.getElementById('inp-bbm').value;
        const pompa    = document.getElementById('inp-pompa').value   || '-';
        const selang   = document.getElementById('inp-selang').value  || '-';
        const liter    = parseFloat(document.getElementById('inp-liter').value) || 0;
        const harga    = parseFloat(document.getElementById('inp-harga').value) || 0;
        const operator = document.getElementById('inp-operator').value || '';
        const total    = Math.round(liter * harga);

        document.getElementById('p-nota').innerText     = nota;
        document.getElementById('p-bbm').innerText      = bbm;
        document.getElementById('p-pompa').innerText    = pompa;
        document.getElementById('p-selang').innerText   = selang;
        document.getElementById('p-liter').innerText    = liter.toFixed(2);
        document.getElementById('p-harga').innerText    = fmtAngka(harga);
        document.getElementById('p-operator').innerText = operator;
        document.getElementById('p-total').innerText    = fmtAngka(total);
        
        // Mempertahankan format tanggal sesuai input sistem
        document.getElementById('p-waktu').innerText    = getTanggal(); 
        
        document.getElementById('preview-total').innerText = fmtAngka(total);
    }

    function doPrint() {
        updateStruk();
        window.print();
    }

    document.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('input',  updateStruk);
        el.addEventListener('change', updateStruk);
    });

    updateStruk();
    
    // Hardcode tanggal sesuai foto agar preview awal persis sama dengan referensi
    document.getElementById('p-waktu').innerText = 'Jumat, 06 Maret 2026 08:10';
</script>

</body>
</html>