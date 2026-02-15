<?php
require_once __DIR__ . '/config/database.php';

// Disable foreign key checks to make truncation easier
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "TRUNCATE TABLE skills");
mysqli_query($conn, "TRUNCATE TABLE skill_questions");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

$skills = [
    [1, 'Artificial Intelligence (AI)', 'AI'],
    [2, 'Big Data Analytics', 'Data'],
    [3, 'Cybersecurity', 'Cyber'],
    [4, 'Robotics', 'AI'],
    [5, 'Internet of Things (IoT)', 'DevOps'],
    [6, 'Cloud Computing', 'DevOps'],
    [7, 'Teknologi Digital Lainnya', 'Web']
];

foreach ($skills as $s) {
    $id = $s[0];
    $nama = mysqli_real_escape_string($conn, $s[1]);
    $domain = mysqli_real_escape_string($conn, $s[2]);
    mysqli_query($conn, "INSERT INTO skills (id, nama_skill, domain) VALUES ($id, '$nama', '$domain')");
}

$questions = [
    // AI (ID: 1)
    [1, 'Apa yang menjadi fokus utama dari Artificial Intelligence?', 'Membuat mesin yang bisa berpikir seperti manusia', 'Membuat mesin yang lebih cepat dari manusia', 'Membuat mesin yang lebih kuat dari manusia', 'Membuat mesin yang bisa terbang', 'a', 'basic'],
    [1, 'Manakah yang merupakan cabang dari AI yang fokus pada pembelajaran data?', 'Machine Learning', 'Web Development', 'Graphic Design', 'Network Engineering', 'a', 'basic'],
    [1, 'Apa itu Neural Network dalam konteks AI?', 'Sistem komputer yang terinspirasi oleh otak manusia', 'Jaringan kabel telepon', 'Sistem keamanan data', 'Pusat data server', 'a', 'intermediate'],
    [1, 'Algoritma mana yang sering digunakan untuk klasifikasi gambar?', 'Convolutional Neural Network (CNN)', 'Linear Regression', 'Bubble Sort', 'Dijkstra Algorithm', 'a', 'expert'],
    [1, 'Apa peran "Inference" dalam AI?', 'Proses model memberikan prediksi berdasarkan data baru', 'Proses pengumpulan data', 'Proses penghapusan data', 'Proses pembuatan hardware', 'a', 'intermediate'],

    // Big Data (ID: 2)
    [2, 'Apa yang dimaksud dengan "3V" dalam Big Data?', 'Volume, Velocity, Variety', 'Value, Vision, Virtual', 'Vector, Valve, Voice', 'Version, View, Valid', 'a', 'basic'],
    [2, 'Teknologi mana yang populer untuk pemrosesan data terdistribusi?', 'Apache Hadoop', 'Microsoft Word', 'Adobe Photoshop', 'Winamp', 'a', 'basic'],
    [2, 'Apa kegunaan NoSQL dalam Big Data?', 'Menyimpan data tidak terstruktur', 'Membuat file PDF', 'Mengedit video', 'Menghitung rumus matematika', 'a', 'intermediate'],
    [2, 'Apa peran Apache Spark dalam ekosistem Big Data?', 'Pemrosesan data real-time dan in-memory', 'Penyimpanan data jangka panjang', 'Visualisasi data grafik', 'Sistem operasi server', 'a', 'expert'],
    [2, 'Apa kepanjangan dari ETL?', 'Extract, Transform, Load', 'Enter, Type, Log', 'Edit, Trace, List', 'Export, Transfer, Lab', 'a', 'intermediate'],

    // Cybersecurity (ID: 3)
    [3, 'Apa tujuan utama dari Cybersecurity?', 'Melindungi sistem dan data dari serangan digital', 'Meningkatkan kecepatan internet', 'Memperbaiki hardware komputer', 'Membuat website yang indah', 'a', 'basic'],
    [3, 'Apa itu Malware?', 'Perangkat lunak berbahaya yang merusak sistem', 'Perangkat lunak gratis', 'Perangkat lunak pengolah kata', 'Perangkat lunak desain grafis', 'a', 'basic'],
    [3, 'Apa kepanjangan dari VPN?', 'Virtual Private Network', 'Very Private Number', 'Virtual Personal Node', 'Visual Protocol Network', 'a', 'intermediate'],
    [3, 'Apa itu SQL Injection?', 'Serangan dengan memasukkan kode SQL berbahaya ke input form', 'Cara mempercepat database', 'Metode backup data', 'Teknik desain database', 'a', 'expert'],
    [3, 'Apa peran enkripsi dalam Cybersecurity?', 'Mengubah data menjadi kode rahasia agar tidak bisa dibaca pihak lain', 'Menghapus data sampah', 'Meningkatkan resolusi layar', 'Mempercepat booting komputer', 'a', 'intermediate'],

    // Robotics (ID: 4)
    [4, 'Apa komponen utama yang bertindak sebagai "otak" pada robot?', 'Microcontroller / Controller', 'Roda', 'Baterai', 'Layar', 'a', 'basic'],
    [4, 'Apa fungsi sensor pada robot?', 'Menerima informasi dari lingkungan sekitar', 'Menghasilkan suara', 'Menggerakkan motor', 'Menyimpan energi', 'a', 'basic'],
    [4, 'Apa itu Actuator dalam robotika?', 'Komponen yang menghasilkan gerakan (seperti motor)', 'Komponen pengolah data', 'Komponen penyimpan data', 'Komponen pendeteksi cahaya', 'a', 'intermediate'],
    [4, 'Apa yang dimaksud dengan Kinematika dalam robotika?', 'Studi tentang gerakan robot tanpa memperhatikan gaya', 'Studi tentang berat robot', 'Studi tentang warna robot', 'Studi tentang harga robot', 'a', 'expert'],
    [4, 'Manakah yang merupakan bahasa pemrograman populer untuk robotika?', 'C++ / Python (ROS)', 'HTML', 'CSS', 'PHP', 'a', 'intermediate'],

    // IoT (ID: 5)
    [5, 'Apa kepanjangan dari IoT?', 'Internet of Things', 'Internet of Technology', 'Internal of Traffic', 'Input of Things', 'a', 'basic'],
    [5, 'Komponen apa yang memungkinkan IoT terhubung ke internet?', 'Wi-Fi / Ethernet Module', 'Speaker', 'Keyboard', 'Mouse', 'a', 'basic'],
    [5, 'Apa contoh penerapan IoT di rumah tangga?', 'Smart Lamp yang bisa dikontrol via HP', 'Televisi tabung', 'Kulkas tanpa listrik', 'Sapu lidi', 'a', 'intermediate'],
    [5, 'Protokol komunikasi apa yang ringan dan sering digunakan di IoT?', 'MQTT', 'HTTP', 'FTP', 'SMTP', 'a', 'expert'],
    [5, 'Apa peran Cloud dalam ekosistem IoT?', 'Menyimpan dan menganalisis data dari sensor secara terpusat', 'Menjadi baterai cadangan', 'Menghilangkan kebutuhan sensor', 'Membuat hardware jadi dingin', 'a', 'intermediate'],

    // Cloud Computing (ID: 6)
    [6, 'Apa keuntungan utama menggunakan Cloud Computing?', 'Akses data dari mana saja melalui internet', 'Tidak butuh akses internet', 'Harga komputer jadi lebih mahal', 'Mengurangi kapasitas penyimpanan', 'a', 'basic'],
    [6, 'Manakah contoh layanan Cloud Storage?', 'Google Drive', 'NotePad', 'Calculator', 'Paint', 'a', 'basic'],
    [6, 'Apa perbedaan IaaS dan SaaS?', 'IaaS adalah infrastruktur, SaaS adalah aplikasi siap pakai', 'Sama saja', 'IaaS hanya untuk game, SaaS untuk kantor', 'IaaS gratis, SaaS berbayar', 'a', 'intermediate'],
    [6, 'Apa itu Serverless Computing?', 'Menjalankan kode tanpa harus mengelola server fisik sendiri', 'Menjalankan komputer tanpa CPU', 'Menyimpan data di kertas', 'Menggunakan server milik sendiri terus menerus', 'a', 'expert'],
    [6, 'Layanan Cloud milik Microsoft disebut dengan...', 'Azure', 'AWS', 'GCP', 'DigitalOcean', 'a', 'intermediate'],

    // Teknologi Digital Lainnya (ID: 7)
    [7, 'Apa itu Blockchain?', 'Buku besar digital terdesentralisasi yang mencatat transaksi', 'Rantai besi asli', 'Jenis mata uang baru', 'Software pengolah kata', 'a', 'basic'],
    [7, 'Apa tujuan dari Augmented Reality (AR)?', 'Menambahkan elemen digital ke dunia nyata', 'Membuat dunia nyata jadi gelap', 'Mengganti dunia nyata sepenuhnya', 'Merekam video saja', 'a', 'basic'],
    [7, 'Apa kepanjangan dari UI/UX?', 'User Interface / User Experience', 'User Internal / User Extra', 'Unity Interface / Unity Xtra', 'Unique Idea / Unique Xperience', 'a', 'intermediate'],
    [7, 'Apa itu Low-Code Development?', 'Membuat aplikasi dengan sedikit penulisan kode manual', 'Membuat kode yang sangat pendek', 'Menghapus kode program', 'Membuat hardware komputer', 'a', 'expert'],
    [7, 'Apa peran Virtual Reality (VR)?', 'Menciptakan simulasi lingkungan yang sepenuhnya baru secara digital', 'Memperbaiki layar monitor', 'Menghapus virus komputer', 'Meningkatkan kecepatan RAM', 'a', 'intermediate']
];

foreach ($questions as $q) {
    $skill_id = $q[0];
    $text = mysqli_real_escape_string($conn, $q[1]);
    $oa = mysqli_real_escape_string($conn, $q[2]);
    $ob = mysqli_real_escape_string($conn, $q[3]);
    $oc = mysqli_real_escape_string($conn, $q[4]);
    $od = mysqli_real_escape_string($conn, $q[5]);
    $correct = $q[6];
    $diff = $q[7];
    
    mysqli_query($conn, "INSERT INTO skill_questions (skill_id, question_text, option_a, option_b, option_c, option_d, correct_option, difficulty) 
                         VALUES ($skill_id, '$text', '$oa', '$ob', '$oc', '$od', '$correct', '$diff')");
}

echo "Database updated with new skills and questions!";
?>
