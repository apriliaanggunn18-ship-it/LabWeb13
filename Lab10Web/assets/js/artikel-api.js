async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;
    container.textContent = 'Memuat data...';
    try {
        const response = await fetch('/Lab10Web/api/artikel.php', { headers: { 'Accept': 'application/json' } });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
        container.replaceChildren();
        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'api-article';
            const title = document.createElement('h3');
            const body = document.createElement('p');
            const meta = document.createElement('small');
            title.textContent = artikel.judul;
            body.textContent = artikel.isi;
            meta.textContent = `${artikel.kategori || 'Umum'} • ${artikel.status || 'Draft'} • ID ${artikel.id}`;
            item.append(title, meta, body);
            if (window.API_LOGGED_IN) {
                const del = document.createElement('button');
                del.type = 'button'; del.className = 'btn btn-danger'; del.textContent = 'Hapus';
                del.addEventListener('click', () => deleteArtikel(artikel.id));
                item.appendChild(del);
            }
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function deleteArtikel(id) {
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;
    try {
        const response = await fetch(`/Lab10Web/api/artikel.php?id=${encodeURIComponent(id)}`, { method: 'DELETE', headers: { 'X-CSRF-Token': window.API_CSRF_TOKEN || '' } });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'Gagal menghapus.');
        await loadArtikel();
    } catch (error) {
        alert(error.message);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();
    const form = document.getElementById('form-artikel');
    if (!form) return;
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const pesan = document.getElementById('pesan-api');
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            kategori: document.getElementById('kategori').value,
            status: document.getElementById('status').value,
            tag: document.getElementById('tag').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        pesan.textContent = 'Mengirim data...';
        try {
            const response = await fetch('/Lab10Web/api/artikel.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': window.API_CSRF_TOKEN || '' },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
});
