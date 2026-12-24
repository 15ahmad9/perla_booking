<?php
// Content-based recommendation prototype: rank by historical category affinity and global popularity.
function recommendations(int $customer): array
{
    return q("SELECT s.*,a.name AS salon_name, (3 * (SELECT COUNT(*) FROM bookings h JOIN services hs ON hs.id=h.service_id WHERE h.user_id=? AND h.status IN ('confirmed','completed') AND hs.category=s.category) + (SELECT COUNT(*) FROM bookings p WHERE p.service_id=s.id AND p.status IN ('confirmed','completed'))) AS score FROM services s JOIN salons a ON a.id=s.salon_id ORDER BY score DESC,s.id DESC LIMIT 6", [$customer])->fetchAll();
}
