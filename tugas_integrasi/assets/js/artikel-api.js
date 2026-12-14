const API_URL = '/lab10_php_oop/tugas_integrasi/api/artikel.php';

const daftar = document.getElementById('daftar-artikel');
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan');
const judulForm = document.getElementById('judul-form');
const tombolBatal = document.getElementById('batal');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Satu fungsi untuk semua request: memeriksa response.ok dan success.
async function request(url, method = 'GET', body = null) {
    const options = { method, headers: { Accept: 'application/json' } };
    if (method !== 'GET') options.headers['X-CSRF-Token'] = csrfToken;
    if (body !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }
    const response = await fetch(url, options);
    const result = await response.json().catch(() => null);
    if (!response.ok || !result || !result.success) {
        throw new Error(result?.message || `HTTP ${response.status}`);
    }
    return result;
}

function tampilkanPesan(teks, gagal = false) {
    pesan.textContent = teks;
    pesan.className = gagal ? 'notice error' : 'notice';
}

function buatTombol(label, kelas, aksi) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = kelas;
    tombol.textContent = label;
    tombol.addEventListener('click', aksi);
    return tombol;
}

function resetForm() {
    form.reset();
    form.elements.id.value = '';
    judulForm.textContent = 'Tambah Artikel';
    tombolBatal.hidden = true;
}

function isiForm(artikel) {
    for (const nama of ['id', 'judul', 'kategori_id', 'status', 'tag', 'isi']) {
        form.elements[nama].value = artikel[nama] ?? '';
    }
    judulForm.textContent = 'Ubah Artikel';
    tombolBatal.hidden = false;
    form.scrollIntoView({ behavior: 'smooth' });
}

async function jalankan(aksi) {
    try {
        const result = await aksi();
        tampilkanPesan(result.message);
        await loadArtikel();
        return true;
    } catch (error) {
        tampilkanPesan(error.message, true);
        console.error(error);
        return false;
    }
}

async function loadArtikel() {
    daftar.textContent = 'Memuat data...';
    try {
        const result = await request(API_URL);
        daftar.replaceChildren();
        if (result.data.length === 0) {
            daftar.textContent = 'Belum ada artikel.';
            return;
        }
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'api-item';

            // textContent: karakter HTML tampil sebagai teks, tidak dieksekusi.
            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;
            const info = document.createElement('small');
            info.textContent = `${artikel.kategori ?? 'Tanpa kategori'} • ${artikel.status}`;
            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            const aksi = document.createElement('div');
            aksi.className = 'actions';
            const statusBaru = artikel.status === 'draft' ? 'publikasi' : 'draft';
            aksi.append(
                buatTombol('Ubah', 'button secondary', () => isiForm(artikel)),
                buatTombol(`Jadikan ${statusBaru}`, 'button', () =>
                    jalankan(() => request(`${API_URL}?id=${artikel.id}`, 'PATCH', { status: statusBaru }))),
                buatTombol('Hapus', 'danger', () => {
                    if (confirm('Hapus artikel ini?')) {
                        jalankan(() => request(`${API_URL}?id=${artikel.id}`, 'DELETE'));
                    }
                })
            );

            item.append(judul, info, isi, aksi);
            daftar.appendChild(item);
        });
    } catch (error) {
        daftar.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault(); // kirim tanpa reload halaman
    const data = Object.fromEntries(new FormData(form));
    const id = data.id;
    delete data.id;
    const berhasil = await jalankan(() =>
        id ? request(`${API_URL}?id=${id}`, 'PUT', data) : request(API_URL, 'POST', data));
    if (berhasil) resetForm();
});

tombolBatal.addEventListener('click', resetForm);
loadArtikel();
