<?php

namespace Database\Seeders;

use App\Models\Spot;
use Illuminate\Database\Seeder;

class SpotSeeder extends Seeder
{
    /**
     * ローカル開発・動作確認用のサンプルスポット（写真なし）。
     * 同じ名前のスポットがすでにある場合は、何も変更しない。
     */
    public function run(): void
    {
        $spots = [
            [
                'name' => '松本城',
                'category' => '観光地',
                'area' => '中信',
                'description' => '松本城（まつもとじょう）は、長野県松本市にある、現存する日本最古の五重六階の国宝の天守を持つ城です。',
                'address' => '〒390-0873 長野県松本市丸の内4-1',
                'latitude' => '36.2389385',
                'longitude' => '137.9689369',
                'business_hours' => '8:30〜17:00',
                'closed_days' => 'なし',
                'parking' => '周辺有料駐車場あり',
                'website_url' => 'https://www.matsumoto-castle.jp/',
                'scenes' => ['友達'],
            ],
            [
                'name' => '国営アルプスあづみの公園',
                'category' => '公園',
                'area' => '中信',
                'description' => '広大な敷地で花や自然、アスレチックを楽しめる国営公園。',
                'address' => '399-8295 長野県安曇野市堀金烏川33-4',
                'latitude' => '36.3149515',
                'longitude' => '137.8415677',
                'business_hours' => '9:30〜17:00',
                'closed_days' => '月曜（季節変動あり）',
                'parking' => '無料',
                'website_url' => 'https://www.azumino-koen.jp/',
                'scenes' => ['家族'],
            ],
            [
                'name' => '奈良井宿',
                'category' => '観光地',
                'area' => '中信',
                'description' => '江戸時代の宿場町の景観が今も残る人気観光地。',
                'address' => '〒399-6303 長野県塩尻市奈良井',
                'latitude' => '35.9686064',
                'longitude' => '137.8144319',
                'business_hours' => '散策自由',
                'closed_days' => 'なし',
                'parking' => '周辺有料駐車場あり',
                'website_url' => 'https://www.naraijuku.com/',
                'scenes' => ['カップル'],
            ],
            [
                'name' => '小布施堂本店',
                'category' => 'カフェ',
                'area' => '北信',
                'description' => '栗スイーツで有名な老舗和菓子店。',
                'address' => '〒381-0201 長野県上高井郡小布施町小布施808',
                'latitude' => '36.6960276',
                'longitude' => '138.3163167',
                'business_hours' => '9:00～17:00',
                'closed_days' => 'なし',
                'parking' => '無料',
                'website_url' => 'https://www.obusedo.com/',
                'scenes' => ['友達'],
            ],
            [
                'name' => '森乃珈琲店曇り時々晴れ',
                'category' => 'カフェ',
                'area' => '北信',
                'description' => '善光寺近くの人気カフェ。',
                'address' => '〒380-0841 長野市長野大門町53-1',
                'latitude' => '36.6567143',
                'longitude' => '138.1879234',
                'business_hours' => '10:00～18:00',
                'closed_days' => '火曜日',
                'parking' => '周辺有料駐車場あり',
                'website_url' => 'https://kumoritokidokihare.com/',
                'scenes' => ['カップル'],
            ],
        ];

        foreach ($spots as $data) {
            $scenes = $data['scenes'];
            unset($data['scenes']);

            $spot = Spot::firstOrCreate(
                ['name' => $data['name']],
                $data + ['scene' => $scenes[0]],
            );

            // 新しく作ったスポットだけ、利用シーンを登録する
            if ($spot->wasRecentlyCreated) {
                $spot->syncScenes($scenes);
            }
        }
    }
}
