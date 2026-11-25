<?php
declare(strict_types=1);

class Complaint
{
    // Creates occupant (or reuses) + complaint; returns public tracking token.
    // No sequential IDs are ever exposed to the public — fixes IDOR leak.
    public static function create(PDO $db, string $name, string $phone, string $qtr,
                                  string $subject, string $description, string $category): string
    {
        $st = $db->prepare('SELECT id FROM occupants WHERE contact_number=? AND qtr_no=?');
        $st->execute([$phone, $qtr]);
        $occ = $st->fetch();

        if (!$occ) {
            $ins = $db->prepare('INSERT INTO occupants (name, contact_number, qtr_no) VALUES (?,?,?)');
            $ins->execute([$name, $phone, $qtr]);
            $occId = (int)$db->lastInsertId();
        } else {
            $occId = (int)$occ['id'];
        }

        $token = 'MES-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $c = $db->prepare('INSERT INTO complaints (token, occupant_id, subject, description, category)
                           VALUES (?,?,?,?,?)');
        $c->execute([$token, $occId, $subject, $description, $category]);
        log_action($db, null, "complaint_created:{$token}");
        return $token;
    }

    // Public status lookup by TOKEN only (not by numeric id)
    public static function byToken(PDO $db, string $token): ?array
    {
        $st = $db->prepare(
            'SELECT c.token, c.subject, c.category, c.status, c.remark, c.created_on, c.closed_on,
                    o.name, o.qtr_no
             FROM complaints c JOIN occupants o ON o.id = c.occupant_id
             WHERE c.token = ?');
        $st->execute([trim($token)]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function all(PDO $db, string $search = '', string $status = ''): array
    {
        $sql = 'SELECT c.*, o.name, o.contact_number, o.qtr_no
                FROM complaints c JOIN occupants o ON o.id = c.occupant_id WHERE 1=1';
        $args = [];
        if ($search !== '') {
            $sql .= ' AND (o.name LIKE ? OR o.qtr_no LIKE ? OR c.subject LIKE ? OR c.token LIKE ?)';
            $like = "%{$search}%";
            array_push($args, $like, $like, $like, $like);
        }
        if (in_array($status, ['open', 'in_progress', 'closed'], true)) {
            $sql .= ' AND c.status = ?';
            $args[] = $status;
        }
        $sql .= ' ORDER BY c.id DESC LIMIT 500';
        $st = $db->prepare($sql);
        $st->execute($args);
        return $st->fetchAll();
    }

    // Admin update — server-side auth checked by caller; CSRF enforced by caller
    public static function updateStatus(PDO $db, int $id, string $status, ?string $remark): bool
    {
        if (!in_array($status, ['open', 'in_progress', 'closed'], true)) return false;
        $closed = $status === 'closed' ? date('Y-m-d') : null;
        $st = $db->prepare('UPDATE complaints SET status=?, remark=?, closed_on=? WHERE id=?');
        $ok = $st->execute([$status, $remark, $closed, $id]);
        log_action($db, $_SESSION['user']['id'] ?? null, "complaint_status:{$id}:{$status}");
        return $ok;
    }
}
