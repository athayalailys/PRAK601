<?php

namespace App\Models;

use CodeIgniter\Model;

class PraktikanModel extends Model
{
    public function getDataPraktikan()
    {
        return [
            'nama'       => 'Athaya Laily Syafitri',
            'nim'        => '2310817220008',
            'prodi'      => 'Program Studi Teknologi Informasi',
            'tentang'    => 'Seorang mahasiswa Teknologi Informasi yang tertarik pada bidang pemasaran digital dan copywriting. Memiliki pengalaman sebagai perencana konten dan magang sebagai staf sales dan marketing. Mampu bekerja dengan sangat baik dalam tim, serta selalu bersemangat untuk belajar dan berkembang dalam bidang pekerjaan yang dipilih.',
            
            'pengalaman_kerja' => [
                [
                    'posisi'      => 'Sales dan Marketing Apprentice',
                    'perusahaan'  => 'Indosat Ooredoo Hutchison - Kalimantan',
                    'periode'     => 'Jan 2025 - Jul 2025',
                    'tugas'       => [
                        'Melakukan kunjungan ke outlet untuk mengecek ketersediaan produk AVA dan melakukan survei terhadap pemilik outlet mengenai transaksi dan persaingan pasar.',
                        'Membantu pelaporan performa, memantau KPI, serta menganalisis produktivitas DSE, situs, dan outlet guna meningkatkan efektivitas strategi pemasaran.',
                        'Melakukan branding dan marketing dengan merancang flyer harga, papan harga outlet, serta konten soft selling untuk akun media sosial Seputar IM3 Banjarmasin.'
                    ]
                ],
                [
                    'posisi'      => 'Staff Idea of Content',
                    'perusahaan'  => 'IRIS Future Forge - Surabaya',
                    'periode'     => 'Feb 2024 - Mei 2024',
                    'tugas'       => [
                        'Merencanakan 10 konten per bulan, terdiri dari foto dan video.',
                        'Menulis konten dan caption untuk postingan yang ditujukan untuk pemasaran layanan bimbingan belajar dan tryout ujian masuk perguruan tinggi.',
                        'Memonitor hasil dan perkembangan konten dengan pencapaian peningkatan pengikut Instagram dari 500 menjadi 2.000+.'
                    ]
                ],
                [
                    'posisi'      => 'Content Planner',
                    'perusahaan'  => 'Melejit Project - Klaten',
                    'periode'     => 'Nov 2023 - Feb 2024',
                    'tugas'       => [
                        'Bertanggung jawab dalam perencanaan konten untuk Instagram dan TikTok Melejit Project serta klien multimedia.',
                        'Menulis naskah voice-over untuk konten komersial TikTok dan berhasil meningkatkan engagement rate hingga 11,05%.'
                    ]
                ]
            ],

            'organisasi' => [
                [
                    'peran' => 'Sekretaris Divisi Hubungan Masyarakat',
                    'wadah' => 'Himpunan Mahasiswa Teknologi Informasi (Jan 2024 - Des 2024)',
                    'desc'  => 'Mengelola laporan pertanggungjawaban proyek divisi dan menjadi sekretaris eksekutif dalam acara Workshop Branding Diri.'
                ],
                [
                    'peran' => 'Content Manager',
                    'wadah' => 'Literasi Anak Banua (Mar 2022 - Juni 2023)',
                    'desc'  => 'Memproduksi lebih dari 60 konten feed Instagram dan meningkatkan jumlah pengikut sebesar 21,47%.'
                ]
            ],

            'skills' => ['Content Planning', 'Copywriting', 'Graphic Designing', 'Data Analysis', 'Microsoft Office', 'Google Trends', 'Notion', 'Canva', 'Adobe Lightroom', 'Teamwork', 'Critical Thinking', 'Problem Solving']
        ];
    }
}