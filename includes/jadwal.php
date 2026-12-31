<?php
/** Jam yang kuotanya sudah habis pada satu tanggal. Reservasi yang dibatalkan tidak dihitung. */
function jamPenuh(PDO $db, $tanggal) {
    $stmt = $db->prepare("SELECT TIME_FORMAT(schedule_time, '%H:%i') FROM reservations
        WHERE schedule_date = ? AND status <> 'cancelled'
        GROUP BY schedule_time HAVING COUNT(*) >= " . KUOTA_PER_JAM);
    $stmt->execute([$tanggal]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
