<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncDvhcvnCommand extends Command
{
    protected $signature = 'dvhcvn:sync';
    protected $description = 'Sync Vietnam administrative divisions (34 provinces & 3,321 wards) from dvhcvn dataset and remap existing posts.';

    public function handle(): int
    {
        $path = database_path('data/dvhcvn_new.json');
        if (!file_exists($path)) {
            $this->error("Dataset not found at {$path}");
            return self::FAILURE;
        }

        $rows = json_decode(file_get_contents($path), true);
        if (!is_array($rows) || empty($rows)) {
            $this->error('Invalid or empty dataset.');
            return self::FAILURE;
        }

        $provincesData = [];
        foreach ($rows as $row) {
            $pCode = (string) ($row['province_code'] ?? '');
            if ($pCode === '') {
                continue;
            }
            if (!isset($provincesData[$pCode])) {
                $provincesData[$pCode] = [
                    'province_code' => $pCode,
                    'name' => trim((string) $row['province_name']),
                    'short_name' => trim((string) $row['province_short_name']),
                    'code' => trim((string) ($row['province_code_short'] ?? $pCode)),
                    'merged_with' => $row['province_merged_with'] ?? [],
                    'wards' => [],
                ];
            }
            $provincesData[$pCode]['wards'][] = $row;
        }

        $oldProvinces = DB::table('provinces')->get();
        $oldWardsById = DB::table('wards')->get()->keyBy('id');

        $oldByNorm = [];
        foreach ($oldProvinces as $op) {
            $oldByNorm[$this->normalizeProvinceName($op->name)] = $op;
        }

        $provinceIdMap = []; // old_province_id => new_primary_province_id
        $mergedToDelete = [];
        $wardLookup = []; // [new_province_id][norm_name] => new_ward_id

        DB::transaction(function () use (
            $provincesData,
            $oldByNorm,
            $oldWardsById,
            &$provinceIdMap,
            &$mergedToDelete,
            &$wardLookup
        ) {
            $now = now();

            foreach ($provincesData as $pData) {
                $candidates = array_merge([$pData['short_name'], $pData['name']], $pData['merged_with']);
                $matched = [];

                foreach ($candidates as $cand) {
                    $k = $this->normalizeProvinceName($cand);
                    if (isset($oldByNorm[$k])) {
                        $op = $oldByNorm[$k];
                        $matched[$op->id] = $op;
                    }
                    if ($k === 'hue' && isset($oldByNorm['thua thien hue'])) {
                        $op = $oldByNorm['thua thien hue'];
                        $matched[$op->id] = $op;
                    }
                }

                $primaryKey = $this->normalizeProvinceName($pData['short_name']);
                $primary = null;
                if (isset($oldByNorm[$primaryKey])) {
                    $primary = $oldByNorm[$primaryKey];
                } elseif ($primaryKey === 'hue' && isset($oldByNorm['thua thien hue'])) {
                    $primary = $oldByNorm['thua thien hue'];
                } elseif (!empty($matched)) {
                    $primary = reset($matched);
                }

                $slug = Str::slug($pData['short_name'], '-');

                if ($primary) {
                    $primaryId = $primary->id;
                    $homeVal = $primary->home;
                    $imgVal = $primary->img;

                    foreach ($matched as $mId => $mRow) {
                        $provinceIdMap[$mId] = $primaryId;
                        if ($mId !== $primaryId) {
                            $mergedToDelete[] = $mId;
                            if ($mRow->home === 'true') {
                                $homeVal = 'true';
                            }
                            if (empty($imgVal) && !empty($mRow->img)) {
                                $imgVal = $mRow->img;
                            }
                        }
                    }

                    DB::table('provinces')->where('id', $primaryId)->update([
                        'name' => $pData['short_name'],
                        'slug' => $slug,
                        'code' => $pData['province_code'],
                        'home' => $homeVal,
                        'img' => $imgVal,
                        'updated_at' => $now,
                    ]);

                    DB::table('province_translations')
                        ->where('province_id', $primaryId)
                        ->where('locale', 'vi')
                        ->update([
                            'name' => $pData['short_name'],
                            'slug' => $slug,
                        ]);
                } else {
                    $primaryId = DB::table('provinces')->insertGetId([
                        'name' => $pData['short_name'],
                        'slug' => $slug,
                        'code' => $pData['province_code'],
                        'status' => 'true',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    foreach (array_keys(supported_locales()) as $loc) {
                        DB::table('province_translations')->insert([
                            'province_id' => $primaryId,
                            'locale' => $loc,
                            'name' => $pData['short_name'],
                            'slug' => $slug,
                        ]);
                    }
                }

                $provincesData[$pData['province_code']]['db_id'] = $primaryId;
            }

            // Re-point posts and streets from merged provinces to primary provinces
            foreach ($provinceIdMap as $oldId => $newId) {
                if ($oldId !== $newId) {
                    DB::table('posts')->where('province_id', $oldId)->update(['province_id' => $newId]);
                    DB::table('streets')->where('province_id', $oldId)->update(['province_id' => $newId]);
                }
            }

            // Remove merged old provinces & their translations
            if (!empty($mergedToDelete)) {
                $mergedToDelete = array_values(array_unique($mergedToDelete));
                DB::table('province_translations')->whereIn('province_id', $mergedToDelete)->delete();
                DB::table('provinces')->whereIn('id', $mergedToDelete)->delete();
            }

            // Rebuild wards table with 3,321 new wards
            DB::table('wards')->delete();

            foreach ($provincesData as $pData) {
                $dbProvinceId = $pData['db_id'];
                foreach ($pData['wards'] as $wRow) {
                    [$prefix, $cleanName] = $this->splitWardName((string) $wRow['ward_name']);
                    $newWardId = DB::table('wards')->insertGetId([
                        'ward_code' => (string) $wRow['ward_code'],
                        'name' => $cleanName,
                        'prefix' => $prefix,
                        'province_id' => $dbProvinceId,
                        'district_id' => null,
                    ]);

                    $wardLookup[$dbProvinceId][$this->normalizeText($cleanName)] = $newWardId;
                    foreach ($wRow['old_units'] ?? [] as $oldUnit) {
                        [, $oldClean] = $this->splitWardName((string) $oldUnit);
                        $key = $this->normalizeText($oldClean);
                        if (!isset($wardLookup[$dbProvinceId][$key])) {
                            $wardLookup[$dbProvinceId][$key] = $newWardId;
                        }
                    }
                }
            }

            // Remap posts.ward_id to new wards where possible
            $postsWithWard = DB::table('posts')->whereNotNull('ward_id')->get(['id', 'province_id', 'ward_id']);
            foreach ($postsWithWard as $post) {
                $oldWard = $oldWardsById->get($post->ward_id);
                $mappedWardId = null;
                if ($oldWard && isset($wardLookup[$post->province_id])) {
                    $k = $this->normalizeText($oldWard->name);
                    $mappedWardId = $wardLookup[$post->province_id][$k] ?? null;
                }
                DB::table('posts')->where('id', $post->id)->update(['ward_id' => $mappedWardId]);
            }
        });

        $this->info('Synced ' . DB::table('provinces')->count() . ' provinces and ' . DB::table('wards')->count() . ' wards.');
        $this->info('Merged ' . count(array_unique($mergedToDelete)) . ' old provinces and remapped posts.');

        return self::SUCCESS;
    }

    private function normalizeProvinceName(string $name): string
    {
        $s = Str::ascii(mb_strtolower(trim($name)));
        $s = str_replace('-', ' ', $s);
        $s = preg_replace('/\s+/', ' ', $s);
        $s = preg_replace('/^(tinh|thanh pho|tp\.?)\s+/', '', $s);
        return trim($s);
    }

    private function normalizeText(string $name): string
    {
        $s = Str::ascii(mb_strtolower(trim($name)));
        return trim(preg_replace('/\s+/', ' ', $s));
    }

    private function splitWardName(string $full): array
    {
        $full = trim($full);
        foreach (['Đặc khu ', 'Phường ', 'Thị trấn ', 'Xã '] as $prefix) {
            if (str_starts_with($full, $prefix)) {
                return [trim($prefix), trim(substr($full, strlen($prefix)))];
            }
        }
        return ['', $full];
    }
}
