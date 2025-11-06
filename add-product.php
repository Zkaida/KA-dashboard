<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['seller_name'])) {
    header('Location: login.php');
    exit();
}

$error = '';
 $success = '';
 $name = '';
 $description = '';
 $price = '';
 $stock = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // mengambil data product
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    
    // validasi data
    if (empty($name)) {
        $error = 'Nama produk harus diisi';
    } elseif (empty($price) || !is_numeric($price) || $price <= 0) {
        $error = 'Harga harus diisi dengan angka yang valid';
    } elseif (empty($stock) || !is_numeric($stock) || $stock < 0) {
        $error = 'Stok harus diisi dengan angka yang valid';
    } else {
        try {
            // ID penjual
            $seller_id = $_SESSION['seller_id'] ?? 0;
            
            // pernyataan dari sql
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, seller_id, createD_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssdii", $name, $description, $price, $stock, $seller_id);
            
            // jalannya pernyataan sql
            if ($stmt->execute()) {
                $success = 'Produk berhasil ditambahkan';
                // hapus data
                $name = '';
                $description = '';
                $price = '';
                $stock = '';
                header('Location: dashboard.php');
            } else {
                $error = 'Gagal menambahkan produk: ' . $conn->error;
            }
            
            $stmt->close();
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Seller Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Seller Panel</h1>
            <a href="dashboard.php" class="hover:text-gray-200">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Produk Baru</h2>

            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    <?php echo htmlspecialchars($success); ?>
                    <a href="dashboard.php" class="text-green-600 hover:underline ml-2">Kembali ke dashboard</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="<?php echo htmlspecialchars($price ?? ''); ?>" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stock" value="<?php echo htmlspecialchars($stock ?? ''); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">Simpan Produk</button>
                    <a href="dashboard.php" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-400 transition text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>

     <?php
    // 关闭数据库连接
    $conn->close();
    ?>
</body>
</html>
