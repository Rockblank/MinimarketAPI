<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimarket Archie - Client</title>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.14.0/dist/axios.min.js"></script>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        form { display: grid; gap: 10px; margin-bottom: 30px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        input, button { padding: 10px; border-radius: 4px; border: 1px solid #ccc; }
        button { cursor: pointer; background-color: #28a745; color: white; border: none; }
        button:hover { background-color: #218838; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="container">
    <h1>🛒 Sistem Minimarket Archie</h1>

    <form id="productForm">
        <h3 id="formTitle">Tambah Barang Baru</h3>
        <input type="hidden" id="productId"> <input type="text" id="name" placeholder="Nama Barang (ex: Indomie)" required>
        <input type="text" id="category" placeholder="Kategori (ex: Makanan)" required>
        <input type="number" id="price" placeholder="Harga (Rp)" required>
        <input type="number" id="stock" placeholder="Stok" required>
        <button type="submit" id="submitBtn">Simpan Barang</button>
        <button type="button" id="cancelBtn" style="display:none; background-color: #6c757d;">Batal Edit</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="productTableBody">
            </tbody>
    </table>
</div>

<script>
    const API_URL = 'http://localhost:8000/api/products';

    // 1. FUNGSI GET (Menampilkan Barang)
    function fetchProducts() {
        axios.get(API_URL)
            .then(response => {
                const products = response.data.data;
                const tbody = document.getElementById('productTableBody');
                tbody.innerHTML = '';

                products.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${p.name}</td>
                            <td>${p.category}</td>
                            <td>Rp ${p.price.toLocaleString()}</td>
                            <td>${p.stock}</td>
                            <td>
                                <button class="btn-edit" onclick="editProduct(${p.id}, '${p.name}', '${p.category}', ${p.price}, ${p.stock})">Edit</button>
                                <button class="btn-delete" onclick="deleteProduct(${p.id})">Hapus</button>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(err => console.error("Gagal ambil data", err));
    }

    // 2. FUNGSI POST & UPDATE (Simpan Data)
    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const id = document.getElementById('productId').value;
        const data = {
            name: document.getElementById('name').value,
            category: document.getElementById('category').value,
            price: document.getElementById('price').value,
            stock: document.getElementById('stock').value
        };

        if (id) {
            // Jika ada ID, berarti mode UPDATE (PUT)
            axios.put(`${API_URL}/${id}`, data)
                .then(() => {
                    alert("Barang berhasil diupdate!");
                    resetForm();
                    fetchProducts();
                });
        } else {
            // Jika ID kosong, berarti mode CREATE (POST)
            axios.post(API_URL, data)
                .then(() => {
                    alert("Barang berhasil ditambah!");
                    resetForm();
                    fetchProducts();
                })
                .catch(err => alert("Validasi Gagal: " + err.response.data.message));
        }
    });

    // 3. FUNGSI DELETE
    function deleteProduct(id) {
        if (confirm("Yakin mau hapus barang ini dari rak?")) {
            axios.delete(`${API_URL}/${id}`)
                .then(() => {
                    alert("Barang terhapus!");
                    fetchProducts();
                });
        }
    }

    // FUNGSI PEMBANTU (Set form ke mode Edit)
    window.editProduct = (id, name, category, price, stock) => {
        document.getElementById('formTitle').innerText = "Edit Barang: " + name;
        document.getElementById('productId').value = id;
        document.getElementById('name').value = name;
        document.getElementById('category').value = category;
        document.getElementById('price').value = price;
        document.getElementById('stock').value = stock;
        document.getElementById('submitBtn').innerText = "Update Data";
        document.getElementById('cancelBtn').style.display = "inline-block";
    };

    function resetForm() {
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('formTitle').innerText = "Tambah Barang Baru";
        document.getElementById('submitBtn').innerText = "Simpan Barang";
        document.getElementById('cancelBtn').style.display = "none";
    }

    document.getElementById('cancelBtn').addEventListener('click', resetForm);

    // Jalankan saat pertama kali buka halaman
    fetchProducts();
</script>
</body>
</html>
