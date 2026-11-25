<?php
declare(strict_types=1);

class Occupant
{
    public static function all(PDO $db, string $search = ''): array
    {
        $sql  = 'SELECT * FROM occupants WHERE 1=1';
        $args = [];
        if ($search !== '') {
            $sql .= ' AND (name LIKE ? OR qtr_no LIKE ? OR contact_number LIKE ?)';
            $like = "%{$search}%";
            $args = [$like, $like, $like];
        }
        $sql .= ' ORDER BY qtr_no LIMIT 500';
        $st = $db->prepare($sql);
        $st->execute($args);
        return $st->fetchAll();
    }

    public static function upsert(PDO $db, ?int $id, string $name, string $phone, string $qtr): bool
    {
        if ($id) {
            $st = $db->prepare('UPDATE occupants SET name=?, contact_number=?, qtr_no=? WHERE id=?');
            return $st->execute([$name, $phone, $qtr, $id]);
        }
        $st = $db->prepare('INSERT INTO occupants (name, contact_number, qtr_no) VALUES (?,?,?)');
        return $st->execute([$name, $phone, $qtr]);
    }

    // Masked view for any non-admin context (DPDP minimisation)
    public static function maskPhone(string $p): string
    {
        return preg_replace('/\d{4}(?=\d{3})/', 'XXXX', $p);
    }
}
