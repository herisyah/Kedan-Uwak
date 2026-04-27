<?php
session_start();

// File penyimpanan data
$dataFile = 'products.json';
$uploadDir = 'uploads/';

// Buat folder uploads jika belum ada
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// --- FUNGSI UPLOAD GAMBAR ---
function handleImageUpload($fileInput, $urlInput, $existingImage = '') {
    global $uploadDir;
    
    // 1. Cek apakah ada file yang diupload
    if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES[$fileInput];
        
        // Validasi Ukuran (Maks 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            return ['status' => 'error', 'msg' => 'Ukuran file terlalu besar! Maksimal 2MB.'];
        }

        // Validasi Tipe Gambar
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes)) {
            return ['status' => 'error', 'msg' => 'Format file salah! Gunakan JPG, PNG, atau WEBP.'];
        }

        // Generate nama file unik agar tidak bentrok
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'img_' . time() . '_' . rand(100, 999) . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        // Pindahkan file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['status' => 'success', 'path' => $targetPath];
        } else {
            return ['status' => 'error', 'msg' => 'Gagal menyimpan file ke server.'];
        }
    }

    // 2. Jika tidak ada file upload, cek input URL
    if (!empty($_POST[$urlInput])) {
        return ['status' => 'success', 'path' => $_POST[$urlInput]];
    }

    // 3. Jika tidak ada file baru & tidak ada URL baru, gunakan gambar lama (untuk edit)
    return ['status' => 'success', 'path' => $existingImage];
}


// --- LOGIC AUTHENTICATION ---
if (isset($_POST['login'])) {
    $password = $_POST['password'];
    // Ganti password ini sesuai keinginan
    if ($password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "Password salah wak!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Ambil data produk terkini
$currentProducts = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// --- LOGIC TAMBAH PRODUK ---
if (isset($_POST['add_product']) && isset($_SESSION['admin_logged_in'])) {
    
    // Proses Upload
    $uploadResult = handleImageUpload('image_file', 'image_url');

    if ($uploadResult['status'] === 'error') {
        $error = $uploadResult['msg'];
    } else {
        $finalImage = $uploadResult['path'];

        // Jika gambar kosong, kasih placeholder default
        if (empty($finalImage)) {
            $finalImage = "https://placehold.co/400x400?text=No+Image"; 
        }

        $newProduct = [
            "id" => time(),
            "name" => $_POST['name'],
            "price" => $_POST['price'],
            "category" => $_POST['category'],
            "image" => $finalImage,
            "desc" => $_POST['desc']
        ];

        $currentProducts[] = $newProduct;
        file_put_contents($dataFile, json_encode($currentProducts, JSON_PRETTY_PRINT));
        $success = "Barang berhasil ditambah!";
        // Refresh variable
        $currentProducts = json_decode(file_get_contents($dataFile), true);
    }
}

// --- LOGIC UPDATE PRODUK ---
if (isset($_POST['update_product']) && isset($_SESSION['admin_logged_in'])) {
    $idToUpdate = $_POST['id'];
    $oldImage = $_POST['current_image'];

    // Proses Upload (Bawa gambar lama sebagai fallback)
    $uploadResult = handleImageUpload('image_file', 'image_url', $oldImage);

    if ($uploadResult['status'] === 'error') {
        $error = $uploadResult['msg'];
    } else {
        foreach ($currentProducts as &$p) {
            if ($p['id'] == $idToUpdate) {
                $p['name'] = $_POST['name'];
                $p['price'] = $_POST['price'];
                $p['category'] = $_POST['category'];
                $p['image'] = $uploadResult['path']; // Gunakan hasil upload/url baru
                $p['desc'] = $_POST['desc'];
                break; 
            }
        }
        
        file_put_contents($dataFile, json_encode($currentProducts, JSON_PRETTY_PRINT));
        header("Location: admin.php?success_update=true");
        exit;
    }
}

// --- LOGIC HAPUS PRODUK ---
if (isset($_GET['delete']) && isset($_SESSION['admin_logged_in'])) {
    $idToDelete = $_GET['delete'];
    
    // (Opsional) Hapus file gambar dari folder uploads jika lokal
    // foreach ($currentProducts as $p) {
    //    if ($p['id'] == $idToDelete && file_exists($p['image'])) { unlink($p['image']); }
    // }

    $currentProducts = array_filter($currentProducts, function($p) use ($idToDelete) {
        return $p['id'] != $idToDelete;
    });

    $currentProducts = array_values($currentProducts);
    file_put_contents($dataFile, json_encode($currentProducts, JSON_PRETTY_PRINT));
    header("Location: admin.php");
    exit;
}

// --- LOGIC PERSIAPAN EDIT ---
$productToEdit = null;
if (isset($_GET['edit']) && isset($_SESSION['admin_logged_in'])) {
    $idToEdit = $_GET['edit'];
    foreach ($currentProducts as $p) {
        if ($p['id'] == $idToEdit) {
            $productToEdit = $p;
            break;
        }
    }
}

// Pesan Sukses Update
if (isset($_GET['success_update'])) {
    $success = "Barang berhasil diupdate!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kedan Uwak</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="favicon.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': '#FFDB02',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- LOGIN SCREEN -->
    <?php if (!isset($_SESSION['admin_logged_in'])): ?>
    <div class="min-h-screen flex items-center justify-center bg-zinc-900">
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border-t-4 border-brand">
            <h1 class="text-2xl font-bold text-center mb-6">Login Admin <span class="text-brand">Kedan Uwak</span></h1>
            <?php if(isset($error)): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center border border-red-200"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-bold">Password</label>
                    <input type="password" name="password" class="w-full p-3 border rounded focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand" placeholder="Masukkan password admin..." required>
                </div>
                <button type="submit" name="login" class="w-full bg-brand text-black p-3 rounded hover:bg-yellow-400 transition font-bold shadow-md">Masuk</button>
            </form>
            <p class="text-center mt-4 text-sm text-gray-500">Hint: admin123</p>
        </div>
    </div>
    <?php else: ?>

    <!-- DASHBOARD -->
    <nav class="bg-black text-white p-4 shadow-lg sticky top-0 z-50 border-b border-zinc-800">
        <div class="container mx-auto flex justify-between items-center">
            <span class="text-xl font-bold">Admin Panel <span class="text-brand">Kedan Uwak</span></span>
            <div class="flex gap-4">
                <a href="index.php" target="_blank" class="flex items-center gap-2 hover:text-brand transition"><i data-lucide="external-link" class="w-4 h-4"></i> Lihat Web</a>
                <a href="?logout=true" class="flex items-center gap-2 text-red-500 hover:text-red-400 font-bold transition"><i data-lucide="log-out" class="w-4 h-4"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4 md:p-8">
        
        <!-- Notifikasi -->
        <?php if(isset($success)): ?>
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center gap-2 border border-green-200 shadow-sm">
                <i data-lucide="check-circle" class="w-5 h-5"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center gap-2 border border-red-200 shadow-sm">
                <i data-lucide="alert-circle" class="w-5 h-5"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- FORM TAMBAH / EDIT -->
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow sticky top-24 border-t-4 border-brand">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2 flex items-center gap-2">
                        <?php if ($productToEdit): ?>
                            <i data-lucide="edit" class="w-5 h-5 text-brand"></i> Edit Produk
                        <?php else: ?>
                            <i data-lucide="plus-square" class="w-5 h-5 text-brand"></i> Tambah Produk
                        <?php endif; ?>
                    </h2>
                    
                    <!-- Form harus pakai enctype multipart untuk upload file -->
                    <form method="POST" enctype="multipart/form-data">
                        <?php if ($productToEdit): ?>
                            <!-- Hidden ID & Existing Image for Update -->
                            <input type="hidden" name="id" value="<?= $productToEdit['id'] ?>">
                            <input type="hidden" name="current_image" value="<?= htmlspecialchars($productToEdit['image']) ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="block text-sm font-bold mb-1">Nama Produk</label>
                            <input type="text" name="name" value="<?= $productToEdit ? htmlspecialchars($productToEdit['name']) : '' ?>" class="w-full p-2 border rounded focus:border-brand focus:ring-1 focus:ring-brand outline-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-bold mb-1">Harga (Rp)</label>
                            <input type="text" name="price" value="<?= $productToEdit ? htmlspecialchars($productToEdit['price']) : '' ?>" class="w-full p-2 border rounded focus:border-brand focus:ring-1 focus:ring-brand outline-none" placeholder="Contoh: Rp 85.000" required>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-bold mb-1">Kategori</label>
                            <select name="category" class="w-full p-2 border rounded focus:border-brand focus:ring-1 focus:ring-brand outline-none">
                                <?php 
                                $cats = ['T-Shirt', 'Premium', 'Oleh-oleh', 'Aksesoris', 'Outerwear'];
                                foreach($cats as $cat): 
                                    $selected = ($productToEdit && $productToEdit['category'] == $cat) ? 'selected' : '';
                                ?>
                                    <option value="<?= $cat ?>" <?= $selected ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- INPUT GAMBAR (FILE & URL) -->
                        <div class="mb-3 bg-gray-50 p-3 rounded border border-gray-200">
                            <label class="block text-sm font-bold mb-2">Gambar Produk</label>
                            
                            <!-- 1. Upload File -->
                            <div class="mb-2">
                                <span class="text-xs font-bold text-gray-500 uppercase">Opsi 1: Upload (Max 2MB)</span>
                                <input type="file" name="image_file" accept="image/png, image/jpeg, image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand file:text-black hover:file:bg-yellow-400 cursor-pointer mt-1">
                            </div>

                            <div class="text-center text-xs text-gray-400 my-1">- ATAU -</div>

                            <!-- 2. Input URL -->
                            <div>
                                <span class="text-xs font-bold text-gray-500 uppercase">Opsi 2: Link URL</span>
                                <input type="text" name="image_url" class="w-full p-2 border rounded text-sm mt-1 focus:border-brand outline-none" placeholder="https://..." value="<?= ($productToEdit && filter_var($productToEdit['image'], FILTER_VALIDATE_URL)) ? htmlspecialchars($productToEdit['image']) : '' ?>">
                            </div>

                            <!-- Preview jika sedang edit -->
                            <?php if ($productToEdit): ?>
                                <div class="mt-2 text-center">
                                    <p class="text-xs text-gray-500 mb-1">Gambar Saat Ini:</p>
                                    <img src="<?= htmlspecialchars($productToEdit['image']) ?>" class="h-20 w-auto mx-auto rounded border">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-1">Deskripsi</label>
                            <textarea name="desc" class="w-full p-2 border rounded focus:border-brand focus:ring-1 focus:ring-brand outline-none" rows="3" required><?= $productToEdit ? htmlspecialchars($productToEdit['desc']) : '' ?></textarea>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" name="<?= $productToEdit ? 'update_product' : 'add_product' ?>" class="flex-1 bg-brand text-black py-2 rounded font-bold hover:bg-yellow-400 transition shadow-md">
                                <?= $productToEdit ? 'Update Produk' : 'Simpan Produk' ?>
                            </button>
                            
                            <?php if ($productToEdit): ?>
                                <a href="admin.php" class="bg-gray-200 text-gray-600 px-4 py-2 rounded font-bold hover:bg-gray-300 transition flex items-center justify-center">
                                    Batal
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- LIST PRODUK -->
            <div class="md:col-span-2">
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-gray-800">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2 flex items-center gap-2">
                        <i data-lucide="box" class="w-5 h-5 text-brand"></i> Daftar Produk (<?= count($currentProducts) ?>)
                    </h2>
                    
                    <?php if (empty($currentProducts)): ?>
                        <p class="text-gray-500 text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">Belum ada produk. Silakan tambah data dulu di form samping.</p>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-black text-white text-sm">
                                        <th class="p-3 rounded-tl-lg">Gambar</th>
                                        <th class="p-3">Info Produk</th>
                                        <th class="p-3 rounded-tr-lg text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentProducts as $p): ?>
                                    <tr class="border-b hover:bg-yellow-50 transition">
                                        <td class="p-3">
                                            <img src="<?= htmlspecialchars($p['image']) ?>" class="w-16 h-16 object-cover rounded bg-gray-200 border border-gray-300">
                                        </td>
                                        <td class="p-3">
                                            <div class="font-bold text-gray-800"><?= htmlspecialchars($p['name']) ?></div>
                                            <div class="text-sm font-bold text-gray-600 bg-brand inline-block px-2 py-0.5 rounded text-xs mt-1 text-black"><?= htmlspecialchars($p['price']) ?></div>
                                            <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($p['category']) ?></div>
                                        </td>
                                        <td class="p-3 text-center">
                                            <div class="flex justify-center gap-2">
                                                <!-- Tombol Edit -->
                                                <a href="?edit=<?= $p['id'] ?>" class="bg-blue-100 text-blue-600 p-2 rounded hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit">
                                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                                </a>
                                                <!-- Tombol Hapus -->
                                                <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Yakin mau hapus barang ini?')" class="bg-red-100 text-red-600 p-2 rounded hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    <?php endif; ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>