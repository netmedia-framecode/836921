<?php
require_once __DIR__.'/foto-persyaratan.php';

function dataSerahTerima(mysqli $db, string $jenis, int $id, int $user, bool $kunci = false): array
{
    if (!in_array($jenis, ['simpanan','pinjaman'], true) || $id < 1) throw new DomainException();
    $status = $jenis === 'simpanan' ? 'status_simpanan' : 'status_pinjam';
    $jumlah = $jenis === 'simpanan' ? 'jumlah' : 'jumlah_pinjaman';
    $sql = "SELECT a.nama_lengkap, a.id_user, p.$jumlah nominal, j.id jadwal, j.waktu,
            LOWER(r.role) peran, u.name petugas, p.waktu_review
        FROM $jenis p JOIN anggota a ON a.id_anggota=p.id_anggota
        JOIN users u ON u.id_user=? JOIN user_role r ON r.id_role=u.id_role
        JOIN user_status s ON s.id_status=u.id_active AND LOWER(s.status)='active'
        LEFT JOIN jadwal_kantor j ON j.id_$jenis=p.id_$jenis
        WHERE p.id_$jenis=? AND p.$status='Disetujui'";
    $stmt = $db->prepare($sql . ($kunci ? ' FOR UPDATE' : ''));
    $stmt->bind_param('ii', $user, $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row || !$row['id_user']) throw new DomainException();
    if ($row['peran'] !== 'bendahara' &&
        ($kunci || !in_array($row['peran'], ['anggota','member'], true) || (int)$row['id_user'] !== $user)) {
        throw new DomainException();
    }
    $stmt = $db->prepare('SELECT tahap,waktu,dicatat,nama_bendahara,nama_anggota,nominal,catatan FROM bukti_serah_terima WHERE id_jadwal=? ORDER BY waktu,tahap');
    $stmt->bind_param('i', $row['jadwal']);
    $stmt->execute();
    $row['bukti'] = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), null, 'tahap');
    return $row;
}

function catatSerahTerima(mysqli $db, string $jenis, int $id, int $user, array $form, array $foto): void
{
    $zona = new DateTimeZone('Asia/Makassar');
    $sekarang = new DateTimeImmutable('now', $zona);
    $input = $form['waktu'] ?? '';
    $tanggal = is_string($input) ? DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $input, $zona) : false;
    if (!$tanggal || $tanggal->format('Y-m-d\TH:i') !== $input) throw new InvalidArgumentException('Isi tanggal dan jam yang valid.');
    $waktu = $tanggal->format('Y-m-d H:i:s');
    $tahap = $form['tahap'] ?? '';
    $db->begin_transaction();
    try {
        $row = dataSerahTerima($db, $jenis, $id, $user, true);
        $jadwal = $row['jadwal'];
        $bukti = $row['bukti'];
        if ($tahap === 'jadwal') {
            if ($bukti) throw new InvalidArgumentException('Serah terima sudah dicatat. Jadwal tidak dapat diubah.');
            if ($tanggal <= $sekarang) throw new InvalidArgumentException('Pilih jadwal kunjungan yang akan datang.');
            $stmt = $db->prepare("INSERT INTO jadwal_kantor (id_$jenis,waktu,id_bendahara) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE waktu=VALUES(waktu),id_bendahara=VALUES(id_bendahara)");
            $stmt->bind_param('isi', $id, $waktu, $user);
        } else {
            $pilihan = $jenis === 'simpanan' ? ['setoran'] : ['jaminan','pencairan'];
            if (!$jadwal || !in_array($tahap, $pilihan, true) || isset($bukti[$tahap]) || isset($bukti['pencairan'])) {
                throw new InvalidArgumentException('Tahap ini belum tersedia atau sudah dicatat.');
            }
            if ($tanggal > $sekarang || ($row['waktu_review'] && substr($waktu,0,16) < substr($row['waktu_review'],0,16))) {
                throw new InvalidArgumentException('Waktu realisasi harus sejak persetujuan hingga saat ini.');
            }
            if (isset($bukti['jaminan']) && $waktu < $bukti['jaminan']['waktu']) {
                throw new InvalidArgumentException('Pencairan tidak boleh mendahului penyerahan jaminan.');
            }
            $catatan = trim((string)($form['catatan'] ?? ''));
            if (mb_strlen($catatan)>500 || ($tahap==='jaminan' && $catatan==='')) {
                throw new InvalidArgumentException('Cantumkan jenis jaminan. Catatan maksimal 500 karakter.');
            }
            if (!$foto) throw new InvalidArgumentException('Foto dokumentasi wajib disertakan.');
            $bytes = bacaFotoSyarat($foto, 'Foto dokumentasi');
            $nominal = $tahap==='jaminan' ? null : $row['nominal'];
            $dicatat = $sekarang->format('Y-m-d H:i:s');
            $stmt = $db->prepare('INSERT INTO bukti_serah_terima
                (id_jadwal,tahap,waktu,dicatat,id_bendahara,nama_bendahara,nama_anggota,nominal,catatan,foto)
                VALUES (?,?,?,?,?,?,?,?,?,?)');
            $stmt->bind_param('isssisssss',$jadwal,$tahap,$waktu,$dicatat,$user,$row['petugas'],$row['nama_lengkap'],$nominal,$catatan,$bytes);
        }
        if (!$stmt->execute()) throw new RuntimeException();
        $db->commit();
    } catch (Throwable $e) {
        $db->rollback();
        throw $e;
    }
}
