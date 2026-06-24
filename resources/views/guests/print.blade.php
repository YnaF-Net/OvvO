<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form - {{ $guest->full_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            font-size: 11px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo {
            height: 60px;
        }
        .title {
            text-align: right;
        }
        .title h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .title h2 {
            margin: 2px 0 0 0;
            font-size: 14px;
            color: #666;
            font-weight: normal;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .meta-table td {
            border: 1px solid #bbb;
            padding: 6px;
            width: 25%;
        }
        .meta-label {
            font-weight: bold;
            background-color: #f5f5f5;
        }
        .section-title {
            background-color: #e5e5e5;
            padding: 4px 8px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .form-grid {
            display: grid;
            grid-template-cols: 1fr 1fr;
            gap: 10px 20px;
            margin-bottom: 15px;
        }
        .form-group {
            display: flex;
            border-bottom: 1px dotted #999;
            padding-bottom: 3px;
        }
        .form-label {
            width: 150px;
            font-weight: bold;
        }
        .form-value {
            flex-grow: 1;
        }
        .full-width {
            grid-column: span 2;
        }
        .terms {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
            background-color: #fafafa;
            font-size: 10px;
            text-align: justify;
        }
        .terms p {
            margin: 0 0 8px 0;
        }
        .terms p:last-child {
            margin: 0;
        }
        .signature-grid {
            display: grid;
            grid-template-cols: 1fr 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
            text-align: center;
        }
        .sig-box {
            height: 60px;
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
        }
        .print-btn {
            background-color: #4F46E5;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 20px;
        }
        @media print {
            .print-btn {
                display: none;
            }
            body {
                padding: 0;
            }
            .container {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div style="text-align: center;">
        <button class="print-btn" onclick="window.print()">Cetak Formulir / Print Form</button>
    </div>

    <div class="container">
        <div class="header">
            <div class="logo-area">
                <img src="/images/PPKDJP.png" alt="PPKD Logo" class="logo">
                <div>
                    <span style="font-size: 14px; font-weight: bold;">hotel_OvvO</span>
                    <div style="font-size: 10px; color: #555;">Hotel Management System</div>
                </div>
            </div>
            <div class="title">
                <h1>FORMULIR PENDAFTARAN</h1>
                <h2>REGISTRATION FORM</h2>
            </div>
        </div>

        <table class="meta-table">
            <tr>
                <td class="meta-label">No. Kamar / Room No.</td>
                <td>{{ $reservation ? $reservation->room->room_number : '______' }}</td>
                <td class="meta-label">Jumlah Tamu / No. of Person</td>
                <td>{{ $reservation ? $reservation->room->roomType->capacity : '______' }} Pax</td>
            </tr>
            <tr>
                <td class="meta-label">Jenis Kamar / Room Type</td>
                <td>{{ $reservation ? $reservation->room->roomType->name : '______' }}</td>
                <td class="meta-label">Jumlah Kamar / No. of Room</td>
                <td>1 Room</td>
            </tr>
            <tr>
                <td class="meta-label" colspan="2">Waktu Lapor Keluar / Check Out Time: 12.00 Noon</td>
                <td class="meta-label" colspan="2">Waktu Lapor Keluar: Jam 12.00 Siang</td>
            </tr>
        </table>

        <div class="section-title">Data Diri Tamu / Guest Profile</div>

        <div class="form-grid">
            <div class="form-group">
                <div class="form-label">Nama / Name:</div>
                <div class="form-value">{{ $guest->full_name }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Pekerjaan / Profession:</div>
                <div class="form-value">{{ $guest->profession ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Perusahaan / Company:</div>
                <div class="form-value">{{ $guest->company ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Tanggal Lahir / Birth Date:</div>
                <div class="form-value">{{ $guest->birth_date ? $guest->birth_date->format('d-m-Y') : '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Kebangsaan / Nationality:</div>
                <div class="form-value">{{ $guest->nationality ?? 'Indonesia' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">No. KTP / Passport No.:</div>
                <div class="form-value">{{ $guest->identity_number }}</div>
            </div>
            <div class="form-group full-width">
                <div class="form-label">Alamat / Address:</div>
                <div class="form-value">{{ $guest->address ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Telephone / Phone:</div>
                <div class="form-value">{{ $guest->phone }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Email:</div>
                <div class="form-value">{{ $guest->email ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Tgl Kedatangan / Arrival:</div>
                <div class="form-value">{{ $reservation ? $reservation->checkin_date->format('d-m-Y') : '___-___-_____' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Tgl Keberangkatan / Departure:</div>
                <div class="form-value">{{ $reservation ? $reservation->checkout_date->format('d-m-Y') : '___-___-_____' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">No. Member / Member No:</div>
                <div class="form-value">{{ $guest->member_card_no ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="form-label">Cara Pembayaran / Payment:</div>
                <div class="form-value">
                    @if($reservation && $reservation->invoices()->first() && $reservation->invoices()->first()->payments()->first())
                        {{ $reservation->invoices()->first()->payments()->first()->payment_method }}
                    @else
                        ___________________
                    @endif
                </div>
            </div>
        </div>

        <div class="terms">
            <p><strong>Kepada hotel_OvvO / To hotel_OvvO:</strong> Saya menyatakan bahwa saya baik sendiri ataupun bersama-sama dengan perusahaan, asosiasi, perorangan atau semuanya bertanggung jawab atas pembayaran semua tagihan yang terjadi sehubungan dengan seluruh pelayanan yang Anda berikan sesuai formulir pendaftaran ini. / <em>I acknowledge that I am jointly and severally liable with the fore-going person, company or association for payment of the amount of any charges payable or incurred in connection with all services provided by you under this registration.</em></p>
            <p><strong>Peraturan Hotel / Hotel Rules:</strong> Harap diketahui bahwa Anda tidak diperkenankan untuk membawa buah <strong>Durian</strong> ke dalam area hotel. Barang berharga (perhiasan, uang, dsb) dapat Anda simpan dalam brankas di kamar Anda atau di kantor depan. / <em>Please be informed that you are not allowed to bring Durian into the hotel area. Valuable belongings could be saved in the safety deposit box in your room or at the front office.</em></p>
            <p><strong>Denda Merokok / Smoking Fine:</strong> Kamar ini didesain sebagai Kamar Bebas Asap Rokok. Denda sebesar <strong>Rp 1.000.000,-</strong> akan dikenakan apabila Anda merokok di kamar ini. / <em>This room is designated as a non-smoking room. A fine of Rp 1.000.000,- will be charged for smoking in this room.</em></p>
        </div>

        <div class="signature-grid">
            <div>
                <div class="sig-box"></div>
                <div>Tanda Tangan Tamu / Guest Signature</div>
            </div>
            <div>
                <div style="text-align: left; font-size: 10px; margin-bottom: 10px;">
                    SDB No. / Safety Deposit Box No.: _____________<br>
                    Dikeluarkan oleh / Issued by: _______________<br>
                    Tanggal / Date: _________________________
                </div>
            </div>
            <div>
                <div class="sig-box">
                    <div style="font-size: 9px; margin-top: 35px; color: #777;">
                        {{ Auth::user()->name }}
                    </div>
                </div>
                <div>Petugas Resepsionis / Front Office Staff</div>
            </div>
        </div>
    </div>
</body>
</html>
