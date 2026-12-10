if (user) {
    $('#loginBox').hidden = true;
    $('#profileBox').hidden = false;
    $('#pName').textContent = user.name.split(' ')[0] + '.';
    $('#pEmail').textContent = user.email;
}

$('#loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const email = $('#lEmail').value.trim();
    const password = $('#lPass').value;

    const errorBox = $('#err');
    errorBox.textContent = '';

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });

        const data = await response.json();

        if (!response.ok || data.berhasil !== true) {
            throw new Error(
                data.pesan || 'Email atau password salah.'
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

        alert('Login berhasil!');

        location.href = '/';

    } catch (error) {
        console.error(error);
        errorBox.textContent = error.message;
    }
});

$('#logoutBtn').addEventListener('click', function () {
    localStorage.removeItem('rr_user');
    location.href = '/';
});