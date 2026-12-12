# Use Case Diagram

```mermaid
flowchart LR
  siswa[Calon Siswa]
  subgraph PPDB[ Sistem Informasi PPDB SMK PGRI 2 Ponorogo ]
    info((Melihat informasi PPDB))
    form((Membuka formulir))
    isi((Mengisi data pendaftaran))
    valid((Memvalidasi data))
    konfirmasi((Melihat konfirmasi data))
    kirim((Mengirim pendaftaran))
    hasil((Melihat hasil pendaftaran))
  end
  siswa --- info
  siswa --- form
  siswa --- isi
  siswa --- valid
  siswa --- konfirmasi
  siswa --- kirim
  siswa --- hasil
```
