<?php
declare(strict_types=1);

namespace App\Models;

use App\Services\Uploader;

class Business
{
    public const STATUSES = ['Pending', 'Live', 'Rejected', 'Suspended'];
    public const GALLERY_MAX = 6;

    private const FIELDS = [
        'business_name', 'owner_name', 'category_id', 'subcategory_id', 'year_started', 'about', 'services',
        'mobile', 'whatsapp', 'email', 'website', 'address', 'city', 'state', 'pincode', 'maps_link', 'hours', 'gst_number',
    ];

    private const SELECT = 'SELECT b.*, c.name AS category_name, sc.name AS subcategory_name, a.name AS approved_by_name
        FROM businesses b
        LEFT JOIN categories c ON c.id = b.category_id
        LEFT JOIN categories sc ON sc.id = b.subcategory_id
        LEFT JOIN admins a ON a.id = b.approved_by';

    public static function find(int $id): ?array
    {
        return q(self::SELECT . ' WHERE b.id = ?', [$id])->fetch() ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        return q(self::SELECT . ' WHERE b.slug = ?', [$slug])->fetch() ?: null;
    }

    public static function findByToken(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{40}$/', $token)) return null;
        return q(self::SELECT . " WHERE b.resubmit_token = ? AND b.status = 'Rejected'", [$token])->fetch() ?: null;
    }

    /** ['logo' => row, 'cover' => row, 'gallery' => [rows], 'proof' => row] */
    public static function photos(int $id): array
    {
        $out = ['logo' => null, 'cover' => null, 'gallery' => [], 'proof' => null];
        foreach (q('SELECT * FROM business_photos WHERE business_id = ? ORDER BY id', [$id])->fetchAll() as $p) {
            if ($p['type'] === 'gallery') $out['gallery'][] = $p;
            else $out[$p['type']] = $p;
        }
        return $out;
    }

    /** Logo paths for a list of businesses: [business_id => path] */
    public static function logos(array $ids): array
    {
        if (!$ids) return [];
        $in = implode(',', array_map('intval', $ids));
        $out = [];
        foreach (q("SELECT business_id, file_path FROM business_photos WHERE type = 'logo' AND business_id IN ({$in})")->fetchAll() as $r) {
            $out[(int)$r['business_id']] = $r['file_path'];
        }
        return $out;
    }

    /**
     * Validate the List Business form.
     * @return array{0:array,1:array,2:array} [data, media, errors]
     */
    public static function validate(array $in, array $files, ?array $existing = null, ?array $existingPhotos = null, bool $requireConsent = true): array
    {
        $err = [];
        $s = fn(string $k): string => trim((string)($in[$k] ?? ''));
        $d = [];

        $d['business_name'] = $s('business_name');
        $len = mb_strlen($d['business_name']);
        if ($len === 0) $err['business_name'] = 'Enter your business name';
        elseif ($len < 2 || $len > 80) $err['business_name'] = 'Business name must be 2–80 characters';

        $d['owner_name'] = preg_replace('/\s+/', ' ', $s('owner_name'));
        if ($d['owner_name'] === '') $err['owner_name'] = 'Enter the owner name';
        elseif (!preg_match("/^[\p{L} .'-]{2,60}$/u", $d['owner_name'])) $err['owner_name'] = 'Use 2–60 letters';

        $d['category_id'] = (int)$s('category_id') ?: null;
        if (!$d['category_id'] || !Category::isActiveParent($d['category_id'])) $err['category_id'] = 'Select a category';
        $d['subcategory_id'] = (int)$s('subcategory_id') ?: null;
        if ($d['subcategory_id'] && (!$d['category_id'] || !Category::isActiveChildOf($d['subcategory_id'], $d['category_id']))) {
            $err['subcategory_id'] = 'Select a sub-category from the chosen category';
        }

        // Year started, Map pin and hours are not on the public form: when not sent, keep the saved value
        $year = array_key_exists('year_started', $in) ? $s('year_started') : (string)($existing['year_started'] ?? '');
        $d['year_started'] = $year === '' ? null : (int)$year;
        if ($year !== '' && (!ctype_digit($year) || $d['year_started'] < 1900 || $d['year_started'] > (int)date('Y'))) {
            $err['year_started'] = 'Enter a year between 1900 and ' . date('Y');
        }

        $d['about'] = $s('about');
        if ($d['about'] === '') $err['about'] = 'Tell us about your business';
        elseif (mb_strlen($d['about']) > 2000) $err['about'] = 'Keep it under 2000 characters';

        $services = parse_list($s('services'));
        if (count($services) > 20) $err['services'] = 'Add up to 20 services or products';
        $d['services'] = json_encode(array_slice($services, 0, 20), JSON_UNESCAPED_UNICODE);

        $d['mobile'] = normalize_mobile($s('mobile'));
        if ($d['mobile'] === '') $err['mobile'] = 'Enter your mobile number';
        elseif (!valid_mobile($d['mobile'])) $err['mobile'] = 'Enter a valid 10-digit mobile number';
        $d['whatsapp'] = normalize_mobile($s('whatsapp'));
        if ($d['whatsapp'] !== '' && !valid_mobile($d['whatsapp'])) $err['whatsapp'] = 'Enter a valid 10-digit WhatsApp number';

        $d['email'] = mb_strtolower($s('email'));
        if ($d['email'] === '') $err['email'] = 'Enter your email address';
        elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Enter a valid email address';

        foreach (['website' => 'website', 'maps_link' => 'Google Maps link'] as $k => $label) {
            $u = normalize_url($k === 'maps_link' && !array_key_exists('maps_link', $in) ? (string)($existing['maps_link'] ?? '') : $s($k));
            if ($u === null) $err[$k] = "Enter a valid {$label}";
            $d[$k] = (string)$u;
        }

        $d['address'] = $s('address');
        if ($d['address'] === '') $err['address'] = 'Enter the complete address';
        elseif (mb_strlen($d['address']) > 255) $err['address'] = 'Address is too long';
        $d['city'] = $s('city');
        if ($d['city'] === '') $err['city'] = 'Enter your city';
        $d['state'] = $s('state');
        if (!in_array($d['state'], indian_states(), true)) $err['state'] = 'Select your state';
        $d['pincode'] = $s('pincode');
        if (!preg_match('/^[1-9]\d{5}$/', $d['pincode'])) $err['pincode'] = 'Enter a valid 6-digit pincode';

        // Working hours: hours[mon][open|close|closed]
        $hours = [];
        $hoursIn = is_array($in['hours'] ?? null) ? $in['hours'] : [];
        foreach (week_days() as $day => $label) {
            $h = $hoursIn[$day] ?? [];
            if (!empty($h['closed'])) { $hours[$day] = null; continue; }
            $open = (string)($h['open'] ?? '');
            $close = (string)($h['close'] ?? '');
            if ($open === '' && $close === '') { $hours[$day] = null; continue; }
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $open) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $close) || $close <= $open) {
                $err['hours'] = "Check the hours for {$label} (closing time must be after opening time)";
            }
            $hours[$day] = ['open' => $open, 'close' => $close];
        }
        $d['hours'] = array_key_exists('hours', $in) ? json_encode($hours) : ($existing['hours'] ?? '{}');

        $d['gst_number'] = strtoupper(str_replace(' ', '', $s('gst_number')));
        if ($d['gst_number'] !== '' && !preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $d['gst_number'])) {
            $err['gst_number'] = 'Enter a valid 15-character GST number';
        }

        if ($requireConsent && empty($in['consent'])) $err['consent'] = 'Please accept the terms';

        // ---------- media ----------
        $media = [];
        foreach (['logo', 'cover'] as $k) {
            [$path, $upErr] = Uploader::image($files[$k] ?? null, 'businesses', $k === 'logo' ? 600 : 1600);
            if ($upErr) $err[$k] = $upErr;
            $keep = $s($k . '_keep');
            if ($path) $media[$k] = $path;
            elseif ($keep !== '' && preg_match(Uploader::IMAGE_PATH_RE, $keep) && is_file(PUBLIC_PATH . '/' . $keep)) $media[$k] = $keep;
            elseif (!empty($in[$k . '_remove'])) $media[$k] = null;
            else $media[$k] = $existingPhotos[$k]['file_path'] ?? null;
        }

        // Gallery = existing (minus removed) + kept from a failed attempt + new uploads, max 6
        $removeIds = array_map('intval', (array)($in['gallery_remove'] ?? []));
        $gallery = [];
        foreach ($existingPhotos['gallery'] ?? [] as $p) {
            if (!in_array((int)$p['id'], $removeIds, true)) $gallery[] = $p['file_path'];
        }
        foreach ((array)($in['gallery_keep'] ?? []) as $keep) {
            if (is_string($keep) && preg_match(Uploader::IMAGE_PATH_RE, $keep) && is_file(PUBLIC_PATH . '/' . $keep) && !in_array($keep, $gallery, true)) {
                $gallery[] = $keep;
            }
        }
        $room = self::GALLERY_MAX - count($gallery);
        [$newPaths, $galErr] = Uploader::images($files['gallery'] ?? null, 'businesses', max(0, $room));
        if ($galErr) $err['gallery'] = $room <= 0 ? 'You can upload up to 6 gallery photos.' : $galErr;
        $media['gallery'] = array_slice(array_merge($gallery, $newPaths), 0, self::GALLERY_MAX);

        [$proof, $proofErr] = Uploader::proof($files['proof'] ?? null);
        if ($proofErr) $err['proof'] = $proofErr;
        $proofKeep = $s('proof_keep');
        if ($proof) {
            $media['proof'] = $proof;
            $media['proof_original'] = mb_substr(basename((string)($files['proof']['name'] ?? 'proof')), 0, 200);
        } elseif ($proofKeep !== '' && preg_match(Uploader::PROOF_PATH_RE, $proofKeep) && is_file(STORAGE . '/proofs/' . $proofKeep)) {
            $media['proof'] = $proofKeep;
            $media['proof_original'] = mb_substr($s('proof_keep_name'), 0, 200) ?: 'proof';
        } else {
            $media['proof'] = $existingPhotos['proof']['file_path'] ?? null;
            $media['proof_original'] = $existingPhotos['proof']['original_name'] ?? null;
        }

        return [$d, $media, $err];
    }

    public static function create(array $d, array $media): int
    {
        $d['slug'] = unique_slug('businesses', slugify($d['business_name'] . ' ' . $d['city'], 100));
        $cols = array_merge(self::FIELDS, ['slug', 'status', 'consent_at', 'ip']);
        $vals = array_merge(array_map(fn($c) => $d[$c] ?? null, self::FIELDS), [$d['slug'], 'Pending', date('Y-m-d H:i:s'), client_ip()]);
        q('INSERT INTO businesses (' . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')', $vals);
        $id = (int)db()->lastInsertId();
        self::syncMedia($id, $media, self::photos($id));
        return $id;
    }

    public static function update(int $id, array $d, array $media, array $oldPhotos, ?string $newStatus = null): void
    {
        $existing = self::find($id);
        $sets = array_map(fn($c) => "{$c} = ?", self::FIELDS);
        $vals = array_map(fn($c) => $d[$c] ?? null, self::FIELDS);
        if ($existing && $existing['business_name'] !== $d['business_name']) {
            $sets[] = 'slug = ?';
            $vals[] = unique_slug('businesses', slugify($d['business_name'] . ' ' . $d['city'], 100), $id);
        }
        if ($newStatus) {
            $sets[] = 'status = ?';
            $vals[] = $newStatus;
            if ($newStatus === 'Pending') {
                $sets[] = 'submitted_at = NOW()';
                $sets[] = 'resubmit_token = NULL';
                $sets[] = 'consent_at = NOW()';
            }
        }
        $vals[] = $id;
        q('UPDATE businesses SET ' . implode(', ', $sets) . ' WHERE id = ?', $vals);
        self::syncMedia($id, $media, $oldPhotos);
    }

    /** Make business_photos match $media, deleting files that are no longer used. */
    private static function syncMedia(int $id, array $media, array $old): void
    {
        foreach (['logo', 'cover'] as $k) {
            $oldPath = $old[$k]['file_path'] ?? null;
            if ($oldPath === ($media[$k] ?? null)) continue;
            if ($oldPath) {
                q('DELETE FROM business_photos WHERE id = ?', [$old[$k]['id']]);
                Uploader::deletePublic($oldPath);
            }
            if (!empty($media[$k])) q('INSERT INTO business_photos (business_id, type, file_path) VALUES (?, ?, ?)', [$id, $k, $media[$k]]);
        }

        $oldGallery = array_column($old['gallery'], 'file_path', 'id');
        foreach ($oldGallery as $pid => $path) {
            if (!in_array($path, $media['gallery'], true)) {
                q('DELETE FROM business_photos WHERE id = ?', [$pid]);
                Uploader::deletePublic($path);
            }
        }
        foreach ($media['gallery'] as $path) {
            if (!in_array($path, $oldGallery, true)) q("INSERT INTO business_photos (business_id, type, file_path) VALUES (?, 'gallery', ?)", [$id, $path]);
        }

        $oldProof = $old['proof']['file_path'] ?? null;
        if ($oldProof !== ($media['proof'] ?? null)) {
            if ($oldProof) {
                q('DELETE FROM business_photos WHERE id = ?', [$old['proof']['id']]);
                Uploader::deleteProof($oldProof);
            }
            if (!empty($media['proof'])) {
                q("INSERT INTO business_photos (business_id, type, file_path, original_name) VALUES (?, 'proof', ?, ?)", [$id, $media['proof'], $media['proof_original'] ?? null]);
            }
        }
    }

    /** The listing requested from a digital card ("I want to list business details"), if any. */
    public static function forCard(int $cardId): ?array
    {
        return q('SELECT id, slug, status FROM businesses WHERE card_id = ? ORDER BY id DESC LIMIT 1', [$cardId])->fetch() ?: null;
    }

    /** Listings for several cards at once: [card_id => row]. */
    public static function forCards(array $cardIds): array
    {
        $cardIds = array_values(array_filter(array_map('intval', $cardIds)));
        if (!$cardIds) return [];
        $rows = q('SELECT id, card_id, slug, status FROM businesses WHERE card_id IN (' . rtrim(str_repeat('?,', count($cardIds)), ',') . ') ORDER BY id', $cardIds)->fetchAll();
        return array_column($rows, null, 'card_id');
    }

    /** Create a Pending listing from a digital card's details; it then goes through the normal review queue. */
    public static function createFromCard(array $c): int
    {
        $d = [
            'business_name' => $c['business_name'],
            'owner_name'    => $c['full_name'],
            'category_id'   => $c['category_id'] ?: null,
            'subcategory_id' => null,
            'year_started'  => null,
            'about'         => (string)($c['about'] ?? ''),
            'services'      => $c['services'] ?: '[]',
            'mobile'        => $c['mobile'],
            'whatsapp'      => $c['whatsapp'] ?: '',
            'email'         => $c['email'],
            'website'       => $c['website'] ?: '',
            'address'       => $c['address'],
            'city'          => $c['city'],
            'state'         => $c['state'],
            'pincode'       => $c['pincode'],
            'maps_link'     => $c['maps_link'] ?: '',
            'hours'         => '{}',
            'gst_number'    => null,
        ];
        // The listing gets its own copy of the logo, so deleting one never removes the other's file
        $media = ['logo' => Uploader::copyPublic($c['logo'] ?? null, 'businesses'), 'cover' => null, 'gallery' => [], 'proof' => null];
        $id = self::create($d, $media);
        q('UPDATE businesses SET card_id = ? WHERE id = ?', [(int)$c['id'], $id]);
        return $id;
    }

    public static function delete(int $id): void
    {
        $photos = self::photos($id);
        q('DELETE FROM businesses WHERE id = ?', [$id]);
        foreach (['logo', 'cover'] as $k) Uploader::deletePublic($photos[$k]['file_path'] ?? null);
        foreach ($photos['gallery'] as $p) Uploader::deletePublic($p['file_path']);
        Uploader::deleteProof($photos['proof']['file_path'] ?? null);
    }

    /**
     * Public directory search over Live listings.
     * @return array{rows:array,total:int,pager:array}
     */
    public static function search(string $keyword, ?int $categoryId, string $city, int $page, int $perPage): array
    {
        $where = ["b.status = 'Live'"];
        $params = [];
        if ($keyword !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $keyword) . '%';
            $where[] = '(b.business_name LIKE ? OR b.about LIKE ? OR b.services LIKE ? OR c.name LIKE ? OR sc.name LIKE ? OR b.address LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }
        if ($categoryId) {
            $where[] = '(b.category_id = ? OR b.subcategory_id = ?)';
            array_push($params, $categoryId, $categoryId);
        }
        if ($city !== '') {
            $where[] = 'b.city = ?';
            $params[] = $city;
        }
        $from = 'FROM businesses b LEFT JOIN categories c ON c.id = b.category_id LEFT JOIN categories sc ON sc.id = b.subcategory_id WHERE ' . implode(' AND ', $where);
        $total = (int)q("SELECT COUNT(*) {$from}", $params)->fetchColumn();
        $pager = paginate($total, $perPage, $page);
        $rows = q(
            "SELECT b.id, b.slug, b.business_name, b.city, b.mobile, c.name AS category_name, sc.name AS subcategory_name {$from}
             ORDER BY b.business_name LIMIT {$pager['per']} OFFSET {$pager['offset']}",
            $params
        )->fetchAll();
        return ['rows' => $rows, 'total' => $total, 'pager' => $pager];
    }

    public static function liveCities(): array
    {
        return q("SELECT DISTINCT city FROM businesses WHERE status = 'Live' ORDER BY city")->fetchAll(\PDO::FETCH_COLUMN);
    }

    /** Group days with the same hours: [["Mon – Fri", "9:00 AM – 6:00 PM"], ["Sun", "Closed"]] */
    public static function hoursSummary(?string $json): array
    {
        $hours = list_json($json);
        if (!$hours) return [];
        $fmt = fn(string $t): string => date('g:i A', strtotime($t));
        $groups = [];
        $days = week_days();
        foreach ($days as $key => $label) {
            $h = $hours[$key] ?? null;
            $text = $h ? $fmt($h['open']) . ' – ' . $fmt($h['close']) : 'Closed';
            $last = count($groups) - 1;
            if ($last >= 0 && $groups[$last]['text'] === $text) {
                $groups[$last]['to'] = $label;
            } else {
                $groups[] = ['from' => $label, 'to' => null, 'text' => $text];
            }
        }
        return array_map(fn($g) => [$g['from'] . ($g['to'] ? ' – ' . $g['to'] : ''), $g['text']], $groups);
    }

    public static function counts(): array
    {
        $out = array_fill_keys(self::STATUSES, 0);
        foreach (q('SELECT status, COUNT(*) n FROM businesses GROUP BY status')->fetchAll() as $r) $out[$r['status']] = (int)$r['n'];
        return $out;
    }
}
