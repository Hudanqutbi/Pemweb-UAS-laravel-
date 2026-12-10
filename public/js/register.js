$('#regForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const nama = $('#gName').value.trim();
    const email = $('#gEmail').value.trim();
    const password = $('#gPass').value;
    const konfirmasi = $('#gPass2').value;

    const errorBox = $('#err');
    errorBox.textContent = '';

    if (password !== konfirmasi) {
        errorBox.textContent = 'Konfirmasi password tidak sama.';
        return;
    }

    try {
        const response = await fetch('/api/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nama: nama,
                email: email,
                password: password,
                password_confirmation: konfirmasi
            })
        });

        const data = await response.json();

        if (!response.ok || data.berhasil !== true) {
            throw new Error(
                data.message ||
                data.pesan ||
                'Registrasi gagal.'
            );
        }

        const pelanggan = data.data;

        if (!pelanggan || !pelanggan.id_pelanggan) {
            throw new Error('Data pelanggan tidak ditemukan.');
        }

        saveData('rr_user', {
            id_pelanggan: pelanggan.id_pelanggan,
            name: pelanggan.nama,
            email: pelanggan.email
        });

        alert('Registrasi berhasil!');

        location.href = '/';

    } catch (error) {
        console.error(error);
        errorBox.textContent = error.message;
    }
});