// Data peminjaman (simulasi - nanti bisa diganti dengan API)
let peminjamanData = [];
let booksData = [];

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadBooksData();
    loadPeminjamanData();
    initializeEventListeners();
    setDefaultDates();
});

// Initialize event listeners
function initializeEventListeners() {
    // Modal Pinjam Buku
    document.getElementById('btnPinjamBaru').addEventListener('click', openModalPinjam);
    document.getElementById('closePinjam').addEventListener('click', closeModalPinjam);
    document.getElementById('cancelPinjam').addEventListener('click', closeModalPinjam);
    document.getElementById('formPinjam').addEventListener('submit', handlePinjamBuku);

    // Modal Pengembalian
    document.getElementById('closeKembali').addEventListener('click', closeModalKembali);
    document.getElementById('cancelKembali').addEventListener('click', closeModalKembali);
    document.getElementById('formKembali').addEventListener('submit', handlePengembalian);

    // Search & Filter
    document.getElementById('searchInput').addEventListener('input', filterPeminjaman);
    document.getElementById('filterStatus').addEventListener('change', filterPeminjaman);

    // Laporan
    document.getElementById('btnLaporanPeminjaman').addEventListener('click', generateLaporan);
}

// Set default dates
function setDefaultDates() {
    const today = new Date().toISOString().split('T')[0];
    const nextWeek = new Date();
    nextWeek.setDate(nextWeek.getDate() + 7);
    const nextWeekStr = nextWeek.toISOString().split('T')[0];

    document.getElementById('tanggalPinjam').value = today;
    document.getElementById('tanggalKembali').value = nextWeekStr;
    document.getElementById('tanggalDikembalikan').value = today;
}

// Load books data from API or localStorage
async function loadBooksData() {
    try {
        const response = await fetch('http://localhost:8080/api/books');
        booksData = await response.json();
        populateBooksDropdown();
    } catch (error) {
        console.error('Error loading books:', error);
        // Fallback to sample data
        booksData = [
            { id: 1, nama_buku: 'Pemrograman Web', status: 'tersedia' },
            { id: 2, nama_buku: 'Database MySQL', status: 'tersedia' },
            { id: 3, nama_buku: 'JavaScript Modern', status: 'tersedia' }
        ];
        populateBooksDropdown();
    }
}

// Populate books dropdown
function populateBooksDropdown() {
    const select = document.getElementById('bukuDipinjam');
    select.innerHTML = '<option value="">-- Pilih Buku --</option>';
    
    booksData.filter(book => book.status === 'tersedia').forEach(book => {
        const option = document.createElement('option');
        option.value = book.id;
        option.textContent = book.nama_buku;
        select.appendChild(option);
    });
}

// Load peminjaman data from localStorage
function loadPeminjamanData() {
    const stored = localStorage.getItem('peminjamanData');
    if (stored) {
        peminjamanData = JSON.parse(stored);
    } else {
        // Sample data
        peminjamanData = [
            {
                id: 1,
                namaPeminjam: 'John Doe',
                nomorIdentitas: '1234567890',
                bukuId: 1,
                namaBuku: 'Pemrograman Web',
                tanggalPinjam: '2024-11-20',
                tanggalKembali: '2024-11-27',
                tanggalDikembalikan: null,
                status: 'dipinjam',
                kondisiBuku: null,
                catatan: null
            },
            {
                id: 2,
                namaPeminjam: 'Jane Smith',
                nomorIdentitas: '0987654321',
                bukuId: 2,
                namaBuku: 'Database MySQL',
                tanggalPinjam: '2024-11-15',
                tanggalKembali: '2024-11-22',
                tanggalDikembalikan: '2024-11-21',
                status: 'dikembalikan',
                kondisiBuku: 'baik',
                catatan: 'Dikembalikan tepat waktu'
            }
        ];
        savePeminjamanData();
    }
    
    renderTable();
    updateStatistics();
}

// Save peminjaman data to localStorage
function savePeminjamanData() {
    localStorage.setItem('peminjamanData', JSON.stringify(peminjamanData));
}

// Render table
function renderTable(filteredData = null) {
    const data = filteredData || peminjamanData;
    const tableContent = document.getElementById('tableContent');
    
    if (data.length === 0) {
        tableContent.innerHTML = '<div class="empty-state">Belum ada data peminjaman</div>';
        return;
    }

    const tableHTML = `
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>No. Identitas</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                ${data.map((item, index) => `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.namaPeminjam}</td>
                        <td>${item.nomorIdentitas}</td>
                        <td>${item.namaBuku}</td>
                        <td>${formatDate(item.tanggalPinjam)}</td>
                        <td>${formatDate(item.tanggalKembali)}</td>
                        <td><span class="badge ${item.status}">${getStatusText(item.status)}</span></td>
                        <td>
                            ${item.status === 'dipinjam' ? 
                                `<button class="action-btn btn-return" onclick="openModalKembali(${item.id})">Kembalikan</button>` : 
                                `<button class="action-btn btn-detail" onclick="showDetail(${item.id})">Detail</button>`
                            }
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
    
    tableContent.innerHTML = tableHTML;
}

// Update statistics
function updateStatistics() {
    const total = peminjamanData.length;
    const active = peminjamanData.filter(p => p.status === 'dipinjam').length;
    const returned = peminjamanData.filter(p => p.status === 'dikembalikan').length;
    const overdue = peminjamanData.filter(p => {
        if (p.status === 'dipinjam') {
            const today = new Date();
            const dueDate = new Date(p.tanggalKembali);
            return today > dueDate;
        }
        return false;
    }).length;

    document.getElementById('totalPeminjaman').textContent = total;
    document.getElementById('activePeminjaman').textContent = active;
    document.getElementById('returnedPeminjaman').textContent = returned;
    document.getElementById('overduePeminjaman').textContent = overdue;
}

// Format date
function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

// Get status text
function getStatusText(status) {
    const statusMap = {
        'dipinjam': 'Dipinjam',
        'dikembalikan': 'Dikembalikan',
        'terlambat': 'Terlambat'
    };
    return statusMap[status] || status;
}

// Modal Pinjam Buku
function openModalPinjam() {
    document.getElementById('modalPinjam').classList.add('active');
    document.getElementById('formPinjam').reset();
    setDefaultDates();
    loadBooksData();
}

function closeModalPinjam() {
    document.getElementById('modalPinjam').classList.remove('active');
}

// Handle Pinjam Buku
function handlePinjamBuku(e) {
    e.preventDefault();
    
    const bukuId = parseInt(document.getElementById('bukuDipinjam').value);
    const book = booksData.find(b => b.id === bukuId);
    
    if (!book) {
        alert('Buku tidak ditemukan');
        return;
    }

    const newPeminjaman = {
        id: Date.now(),
        namaPeminjam: document.getElementById('namaPeminjam').value,
        nomorIdentitas: document.getElementById('nomorIdentitas').value,
        bukuId: bukuId,
        namaBuku: book.nama_buku,
        tanggalPinjam: document.getElementById('tanggalPinjam').value,
        tanggalKembali: document.getElementById('tanggalKembali').value,
        tanggalDikembalikan: null,
        status: 'dipinjam',
        kondisiBuku: null,
        catatan: null
    };

    peminjamanData.unshift(newPeminjaman);
    savePeminjamanData();
    renderTable();
    updateStatistics();
    closeModalPinjam();
    
    alert('Peminjaman berhasil dicatat!');
}

// Modal Pengembalian
function openModalKembali(id) {
    const peminjaman = peminjamanData.find(p => p.id === id);
    if (!peminjaman) return;

    document.getElementById('idPeminjamanKembali').value = id;
    
    const detailHTML = `
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            <p><strong>Peminjam:</strong> ${peminjaman.namaPeminjam}</p>
            <p><strong>Buku:</strong> ${peminjaman.namaBuku}</p>
            <p><strong>Tanggal Pinjam:</strong> ${formatDate(peminjaman.tanggalPinjam)}</p>
            <p><strong>Harus Kembali:</strong> ${formatDate(peminjaman.tanggalKembali)}</p>
        </div>
    `;
    
    document.getElementById('detailPeminjaman').innerHTML = detailHTML;
    document.getElementById('modalKembali').classList.add('active');
}

function closeModalKembali() {
    document.getElementById('modalKembali').classList.remove('active');
}

// Handle Pengembalian
function handlePengembalian(e) {
    e.preventDefault();
    
    const id = parseInt(document.getElementById('idPeminjamanKembali').value);
    const peminjaman = peminjamanData.find(p => p.id === id);
    
    if (!peminjaman) return;

    peminjaman.tanggalDikembalikan = document.getElementById('tanggalDikembalikan').value;
    peminjaman.kondisiBuku = document.getElementById('kondisiBuku').value;
    peminjaman.catatan = document.getElementById('catatan').value;
    peminjaman.status = 'dikembalikan';

    savePeminjamanData();
    renderTable();
    updateStatistics();
    closeModalKembali();
    
    alert('Pengembalian berhasil diproses!');
}

// Show Detail
function showDetail(id) {
    const peminjaman = peminjamanData.find(p => p.id === id);
    if (!peminjaman) return;

    const detail = `
Peminjam: ${peminjaman.namaPeminjam}
No. Identitas: ${peminjaman.nomorIdentitas}
Buku: ${peminjaman.namaBuku}
Tanggal Pinjam: ${formatDate(peminjaman.tanggalPinjam)}
Tanggal Kembali: ${formatDate(peminjaman.tanggalKembali)}
Tanggal Dikembalikan: ${formatDate(peminjaman.tanggalDikembalikan)}
Status: ${getStatusText(peminjaman.status)}
Kondisi Buku: ${peminjaman.kondisiBuku || '-'}
Catatan: ${peminjaman.catatan || '-'}
    `;
    
    alert(detail);
}

// Filter Peminjaman
function filterPeminjaman() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;

    let filtered = peminjamanData;

    // Filter by search term
    if (searchTerm) {
        filtered = filtered.filter(p => 
            p.namaPeminjam.toLowerCase().includes(searchTerm) ||
            p.namaBuku.toLowerCase().includes(searchTerm) ||
            p.nomorIdentitas.includes(searchTerm)
        );
    }

    // Filter by status
    if (statusFilter) {
        filtered = filtered.filter(p => p.status === statusFilter);
    }

    renderTable(filtered);
}

// Generate Laporan
function generateLaporan() {
    const total = peminjamanData.length;
    const active = peminjamanData.filter(p => p.status === 'dipinjam').length;
    const returned = peminjamanData.filter(p => p.status === 'dikembalikan').length;
    
    const laporan = `
📊 LAPORAN PEMINJAMAN BUKU

Total Peminjaman: ${total}
Sedang Dipinjam: ${active}
Sudah Dikembalikan: ${returned}

Buku Paling Sering Dipinjam:
${getMostBorrowedBooks()}

Peminjam Paling Aktif:
${getMostActiveBorrowers()}
    `;
    
    alert(laporan);
}

// Get most borrowed books
function getMostBorrowedBooks() {
    const bookCount = {};
    peminjamanData.forEach(p => {
        bookCount[p.namaBuku] = (bookCount[p.namaBuku] || 0) + 1;
    });
    
    const sorted = Object.entries(bookCount)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 3);
    
    return sorted.map((item, i) => `${i + 1}. ${item[0]} (${item[1]}x)`).join('\n') || 'Belum ada data';
}

// Get most active borrowers
function getMostActiveBorrowers() {
    const borrowerCount = {};
    peminjamanData.forEach(p => {
        borrowerCount[p.namaPeminjam] = (borrowerCount[p.namaPeminjam] || 0) + 1;
    });
    
    const sorted = Object.entries(borrowerCount)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 3);
    
    return sorted.map((item, i) => `${i + 1}. ${item[0]} (${item[1]}x)`).join('\n') || 'Belum ada data';
}
