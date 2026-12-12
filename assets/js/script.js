// Validasi sisi browser membantu pengalaman pengguna; pemeriksaan server tetap menentukan.
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registrationForm');
  if (!form) return;
  const name = document.getElementById('nama_lengkap');
  const nisn = document.getElementById('nisn');
  const phone = document.getElementById('no_hp');
  const major = document.getElementById('jurusan');
  const modalElement = document.getElementById('confirmModal');
  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
  const escapeHtml = value => { const el = document.createElement('span'); el.textContent = value; return el.innerHTML; };
  const fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','alamat','asal_sekolah','no_hp','jurusan'];
  const validate = () => {
    let valid = true;
    fields.forEach(id => {
      const el = document.getElementById(id);
      let ok = el.value.trim() !== '';
      if (id === 'nisn') ok = /^\d{10}$/.test(el.value);
      if (id === 'no_hp') ok = /^\d{1,15}$/.test(el.value);
      el.classList.toggle('is-invalid', !ok); el.classList.toggle('is-valid', ok);
      if (!ok) valid = false;
    });
    const genderOk = !!form.querySelector('input[name="jenis_kelamin"]:checked');
    document.getElementById('genderError').textContent = genderOk ? '' : 'Pilih jenis kelamin terlebih dahulu.';
    if (!genderOk) valid = false;
    form.classList.add('was-validated');
    document.getElementById('formSummary').textContent = valid ? 'Semua data wajib sudah terisi dan format input utama valid.' : 'Periksa kembali kolom yang ditandai sebelum melanjutkan.';
    return valid;
  };
  // oninput: tanggapan langsung saat nama diketik.
  name.addEventListener('input', () => { document.getElementById('nameResponse').textContent = name.value.trim() ? `Nama yang diisi: ${name.value.trim()}` : 'Masukkan nama lengkap.'; name.classList.remove('is-invalid'); });
  // onkeyup: cek format NISN dan nomor HP setiap tombol dilepas.
  nisn.addEventListener('keyup', () => { document.getElementById('nisnResponse').textContent = /^\d{10}$/.test(nisn.value) ? 'Format NISN valid.' : 'NISN harus tepat 10 digit angka.'; });
  phone.addEventListener('keyup', () => { document.getElementById('phoneResponse').textContent = /^\d{1,15}$/.test(phone.value) ? 'Format nomor HP valid.' : 'Gunakan angka saja, maksimal 15 digit.'; });
  // onchange: jelaskan jurusan yang sedang dipilih.
  major.addEventListener('change', () => { document.getElementById('majorResponse').textContent = major.value === 'RPL' ? 'RPL: Rekayasa Perangkat Lunak.' : major.value === 'TKJ' ? 'TKJ: Teknik Komputer dan Jaringan.' : ''; });
  // onclick: validasi lalu isi ringkasan modal konfirmasi.
  document.getElementById('confirmButton').addEventListener('click', () => {
    if (!validate()) { form.querySelector('.is-invalid')?.focus(); return; }
    const values = [name.value.trim(), nisn.value.trim(), document.getElementById('tempat_lahir').value.trim(), document.getElementById('tanggal_lahir').value, form.querySelector('input[name="jenis_kelamin"]:checked').value, document.getElementById('alamat').value.trim(), document.getElementById('asal_sekolah').value.trim(), phone.value.trim(), major.options[major.selectedIndex].text];
    const labels = ['Nama lengkap','NISN','Tempat lahir','Tanggal lahir','Jenis kelamin','Alamat','Asal sekolah','Nomor HP','Pilihan jurusan'];
    document.getElementById('confirmationSummary').innerHTML = labels.map((label,i) => `<dt class="col-sm-4 text-secondary fw-normal">${label}</dt><dd class="col-sm-8 fw-semibold">${escapeHtml(values[i])}</dd>`).join('');
    modal.show();
  });
  // onsubmit: validasi terakhir sebelum data dikirim ke PHP.
  form.addEventListener('submit', event => { if (!validate()) { event.preventDefault(); } });
  document.getElementById('sendRegistration').addEventListener('click', () => { if (validate()) form.requestSubmit(); });
});
