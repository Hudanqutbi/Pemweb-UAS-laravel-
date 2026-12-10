
const subtotal = cartSubtotal();

$('#cDate').textContent = formatDate(res.date);
$('#cTime').textContent = res.time;
$('#cPeople').textContent = res.people + ' Orang';
$('#cType').textContent = table ? table.type : '-';
$('#cTable').textContent = table ? table.name : '-';

const list = Object.values(cart);

if (list.length === 0) {
  $('#cOrder').innerHTML = '<p class="empty">Tidak ada pesanan makanan.</p>';
} else {
  $('#cOrder').innerHTML = list.map(function (item) {
    return '<div class="sumline">' +
      '<span>' + item.name + ' × ' + item.qty + '</span>' +
      '<span>' + rp(item.price * item.qty) + '</span>' +
      '</div>';
  }).join('');
}

// Harga sementara dari keranjang.
// Harga dan diskon final akan dihitung ulang oleh Laravel.
$('#cSub').textContent = rp(subtotal);
$('#cDisc').textContent = 'Dihitung saat checkout';
$('#cTotal').textContent = 'Dihitung saat checkout';

$('#confirmBtn').addEventListener('click', async function () {
  if (!table) {
    toast('Pilih meja terlebih dahulu');
    location.href = 'meja.html';
    return;
  }

  if (list.length === 0) {
    toast('Keranjang pesanan masih kosong');
    location.href = 'pesan.html';
    return;
  }

  const user = JSON.parse(localStorage.getItem('rr_user') || 'null');

  if (!user || !user.id_pelanggan) {
    toast('Silakan login kembali');
    location.href = 'login.html';
    return;
  }

  const tombol = $('#confirmBtn');
  tombol.disabled = true;
  tombol.textContent = 'Memproses...';

  try {
    // Ubah keranjang menjadi format yang dimengerti Laravel.
    const items = Object.entries(cart).map(([kode, item]) => ({
      tipe: kode.startsWith('b') ? 'bundle' : 'menu',
      kode: kode,
      jumlah: Number(item.qty)
    }));

    // LANGKAH 1: Simpan reservasi.
    const reservasiResponse = await fetch('/api/reservasi', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        id_pelanggan: Number(user.id_pelanggan),
        id_meja: Number(table.id),
        tanggal: res.date,
        jam_mulai: res.time,
        jumlah_orang: Number(res.people)
      })
    });

    const reservasiHasil = await reservasiResponse.json();

    if (!reservasiResponse.ok || reservasiHasil.berhasil !== true) {
      throw new Error(
        reservasiHasil.pesan || 'Gagal menyimpan reservasi'
      );
    }

    const dataReservasi =
      reservasiHasil.reservasi || reservasiHasil.data;

    if (!dataReservasi || !dataReservasi.id_reservasi) {
      throw new Error('ID reservasi tidak ditemukan dari server');
    }

    // LANGKAH 2: Simpan pesanan berdasarkan ID reservasi.
    const checkoutResponse = await fetch('/api/checkout', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        id_reservasi: Number(dataReservasi.id_reservasi),
        items: items
      })
    });

    const checkoutHasil = await checkoutResponse.json();

    if (!checkoutResponse.ok || checkoutHasil.berhasil !== true) {
      throw new Error(
        checkoutHasil.pesan || 'Gagal menyimpan pesanan'
      );
    }

    const dataPesanan =
      checkoutHasil.pesanan || checkoutHasil.data;

    // Simpan informasi untuk halaman konfirmasi.
    booking = {
      code: dataReservasi.kode_reservasi,
      date: dataReservasi.tanggal || res.date,
      time: dataReservasi.jam_mulai || res.time,
      people: dataReservasi.jumlah_orang || res.people,
      table: table.name + ' (' + table.type + ')',
      total: Number(dataPesanan.total_harga || 0),
      databaseSaved: true
    };

    saveData('rr_booking', booking);
    saveData('rr_cart', {});
    saveData('rr_table', null);

    cart = {};
    table = null;

    location.href = 'konfirmasi.html';

  } catch (error) {
    console.error('Checkout gagal:', error);
    toast(error.message);
  } finally {
    tombol.disabled = false;
    tombol.textContent = 'Konfirmasi Reservasi';
  }
});
