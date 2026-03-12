<?php
// includes/jurusan_data.php

$jurusanMap = [
    'RPL' => [
        'name' => 'Rekayasa Perangkat Lunak',
        'icon' => 'fa-laptop-code',
        'desc' => 'Fokus pada pengembangan aplikasi web, mobile, dan desktop serta penerapan metodologi software engineering modern.',
        'img' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Program Keahlian Rekayasa Perangkat Lunak (RPL) mendidik siswa menjadi programmer yang handal dan profesional. Siswa mempelajari cara membuat aplikasi berbasis web, mobile, dan desktop yang diimplementasikan untuk memecahkan masalah di berbagai bidang. Kurikulum mencakup Algoritma, Basis Data, Pemrograman Berorientasi Objek, Web Development, hingga Cloud Computing.',
        'prospek' => ['Web Developer', 'Mobile App Developer', 'Software Engineer', 'Database Administrator', 'IT Consultant', 'UI/UX Designer']
    ],
    'TKR' => [
        'name' => 'Teknik Kendaraan Ringan',
        'icon' => 'fa-car',
        'desc' => 'Mempelajari ilmu perawatan dan perbaikan komponen mesin otomotif roda empat atau lebih.',
        'img' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=2083&auto=format&fit=crop',
        'details' => 'Teknik Kendaraan Ringan membekali siswa dengan ilmu permesinan dan chasis otomotif. Fokus pembelajaran meliputi servis ringan kendaraan, perbaikan sistem transmisi, kelistrikan kendaraan, diagnosis engine management system, serta overhaul mesin mobil sesuai dengan standar industri bengkel modern.',
        'prospek' => ['Mekanik Otomotif Profesional', 'Teknisi Perakitan Mobil', 'Konsultan Servis (Service Advisor)', 'Wirausaha Bengkel Otomotif', 'Welder Otomotif']
    ],
    'TPM' => [
        'name' => 'Teknik Pemesinan',
        'icon' => 'fa-cogs',
        'desc' => 'Membekali peserta didik dengan keterampilan pengoperasian mesin produksi baik manual maupun CNC.',
        'img' => 'https://images.unsplash.com/photo-1565439390123-5e3e2c39d73d?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Teknik Pemesinan mengajarkan cara membaca gambar teknik mekanik dengan presisi tinggi, mengoperasikan mesin perkakas dasar seperti bubut, frais, dan gerinda, serta pemrograman dan pengoperasian mesin CNC (Computer Numerical Control) untuk memproduksi komponen skala industri manufaktur.',
        'prospek' => ['Operator Mesin CNC', 'Teknisi Pemeliharaan Mesin Industri', 'Drafter Mesin / CAD Operator', 'Quality Control Produksi', 'Wirausaha Machining']
    ],
    'KI' => [
        'name' => 'Kimia Industri',
        'icon' => 'fa-flask',
        'desc' => 'Konsentrasi pada proses pengolahan bahan baku menjadi barang setengah jadi atau barang jadi melalui reaksi kimiawi.',
        'img' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Kimia Industri menyiapkan siswa menjadi tenaga teknis yang kompeten di bidang teknik laboratorium kimia, pengoperasian alat industri, pengendalian kualitas bahan baku, proses industri berbasis reaksi mikrobiologi, serta prinsip dasar pengelolaan limbah hasil produksi pabrik.',
        'prospek' => ['Analis Laboratorium Industri', 'Operator Proses Produksi Kimia', 'Quality Control (QC) Analyst', 'Asisten Research & Development', 'Teknisi Pengolahan Limbah']
    ],
    'TPTU' => [
        'name' => 'Teknik Pendingin dan Tata Udara',
        'icon' => 'fa-snowflake',
        'desc' => 'Keterampilan dalam bidang sistem pendingin (refrigerasi) dan tata udara (AC) untuk industri dan rumah tangga.',
        'img' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Teknik Pendingin dan Tata Udara (TPTU) membekali siswa dengan skill merancang, merakit, memasang, merawat, serta memperbaiki berbagai macam peralatan refrigerasi dan tata udara mulai dari AC Split, Chiller, Cold Storage, hingga sistem sentral yang digunakan pada bangunan skala besar.',
        'prospek' => ['Teknisi AC & Refrigerasi', 'Kontraktor Sistem Tata Udara HVAC', 'Instalatur Pendingin Komersial', 'Supervisor Maintenance Gedung', 'Wirausaha Servis Pendingin']
    ],
    'APL' => [
        'name' => 'Analisis Pengujian Laboratorium',
        'icon' => 'fa-microscope',
        'desc' => 'Keahlian dalam analisis mikrobiologi, kimia dasar, farmasi, serta pengujian mutu berbagai produk.',
        'img' => 'https://images.unsplash.com/photo-1574492742911-37d45f7bd0f2?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Analisis Pengujian Laboratorium mendidik siswa agar ahli dalam melakukan teknik pengujian secara mikrobiologi, fisika, organoleptik, dan menggunakan berbagai instrumen modern. Siswa dipersiapkan untuk menjadi analis andal yang mendukung standarisasi kualitas bahan di sektor pangan maupun non-pangan.',
        'prospek' => ['Asisten Peneliti Laboratorium', 'Teknisi Laboratorium Medik/Klinik', 'Quality Assurance (QA)', 'Penguji Mutu Industri Pangan', 'Inspektur Sanitasi dan Kesehatan']
    ],
    'BOGA' => [
        'name' => 'Tata Boga',
        'icon' => 'fa-utensils',
        'desc' => 'Keterampilan merencanakan, mengolah, dan menyajikan berbagai jenis makanan tradisional maupun internasional.',
        'img' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Tata Boga adalah program keahlian yang menitikberatkan pada seni kuliner komprehensif, mencakup pemilihan bahan baku bernutrisi, penerapan teknik dapur dasar, masakan Nusantara, Continental, Oriental, Pastry & Bakery, hingga tata cara pelayanan makanan bergaya restoran mewah (Food & Beverage Service).',
        'prospek' => ['Chef / Juru Masak Hotel & Restoran', 'Baker & Pastry Chef', 'Food & Beverage Manager', 'Konsultan Kuliner / Food Stylist', 'Wirausaha Katering & Kafe']
    ],
    'DKV' => [
        'name' => 'Desain Komunikasi Visual',
        'icon' => 'fa-camera-retro',
        'desc' => 'Mengembangkan kreativitas di bidang komunikasi visual, desain grafis, ilustrasi, animasi digital, hingga videografi.',
        'img' => 'https://images.unsplash.com/photo-1534670007418-fbb7f6cf32c3?q=80&w=2071&auto=format&fit=crop',
        'details' => 'Desain Komunikasi Visual mendidik rupa kreativitas siswa di ranah seni terapan. Meliputi pembuatan karya desain identitas visual (branding), desain publikasi, tipografi, pengolahan fotografi komersial, produksi animasi 2D/3D, dan sinematografi profesional yang siap bersaing dalam industri kreatif digital masa kini.',
        'prospek' => ['Graphic Designer', 'UI/UX Designer', 'Illustrator & Animator', 'Video Editor / Videografer', 'Art Director', 'Fotografer Profesional']
    ],
    // Default fallback mapping for unknown acronyms
    'DEFAULT' => [
        'name' => 'Program Keahlian Utama',
        'icon' => 'fa-graduation-cap',
        'desc' => 'Mempersiapkan lulusan yang kompeten, profesional, dan siap kerja pada spesialisasi keterampilan di kancah nasional.',
        'img' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070&auto=format&fit=crop',
        'details' => 'Program Keahlian di sekolah kami dirancang secara spesifik dengan memadukan kurikulum akademik kejuruan terkini dan praktik langsung sesuai dengan standar mutakhir dunia industri. Tujuannya adalah memastikan setiap lulusan memiliki kompetensi unggul, berdisiplin tinggi, dan siap diserap secara maksimal oleh dunia kerja ataupun siap jika akan melanjutkan ke pendidikan tinggi.',
        'prospek' => ['Tenaga Ahli Madya', 'Wirausaha Muda Berkualitas', 'Karyawan Perusahaan Multinasional', 'Teknisi Spesialis Bersertifikat']
    ]
];
?>