<?php

namespace Database\Seeders;

use App\Enums\Genre;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->recipes() as $recipe) {
            Recipe::updateOrCreate(['title' => $recipe['title']], $recipe);
        }
    }

    private function recipes(): array
    {
        $i = fn (string $name, ?string $amount = null) => ['name' => $name, 'amount' => $amount];

        return [
            [
                'title' => 'カレーライス',
                'genre' => Genre::from('洋食'),
                'description' => '定番の家庭カレー。一晩置くとさらにおいしい。',
                'servings' => 4,
                'cook_minutes' => 40,
                'ingredients' => [$i('豚肉', '300g'), $i('玉ねぎ', '2個'), $i('にんじん', '1本'), $i('じゃがいも', '2個'), $i('カレールウ', '1/2箱')],
                'steps' => ['野菜と肉を一口大に切る', '鍋で肉と玉ねぎを炒める', '残りの野菜と水800mlを加えて20分煮る', '火を止めてルウを溶かし、10分煮込む'],
                'is_published' => true,
            ],
            [
                'title' => '親子丼',
                'genre' => Genre::from('和食'),
                'description' => '10分でできる丼ぶりもの。',
                'servings' => 2,
                'cook_minutes' => 15,
                'ingredients' => [$i('鶏もも肉', '1枚'), $i('玉ねぎ', '1/2個'), $i('卵', '3個'), $i('めんつゆ(3倍)', '大さじ4'), $i('水', '150ml'), $i('ごはん', '2杯')],
                'steps' => ['鶏肉と玉ねぎを切る', 'めんつゆと水で鶏肉と玉ねぎを煮る', '溶き卵を回し入れて半熟で火を止める', 'ごはんにのせる'],
                'is_published' => true,
            ],
            [
                'title' => '豆腐とわかめの味噌汁',
                'genre' => Genre::from('和食'),
                'description' => null,
                'servings' => 2,
                'cook_minutes' => 10,
                'ingredients' => [$i('だし汁', '400ml'), $i('豆腐', '1/2丁'), $i('乾燥わかめ', '大さじ1'), $i('味噌', '大さじ2')],
                'steps' => ['だし汁を沸かす', '豆腐とわかめを入れて温める', '火を弱めて味噌を溶く'],
                'is_published' => true,
            ],
            [
                'title' => '肉じゃが',
                'genre' => Genre::from('和食'),
                'description' => 'ほっとする甘辛い煮物。',
                'servings' => 4,
                'cook_minutes' => 35,
                'ingredients' => [$i('牛薄切り肉', '200g'), $i('じゃがいも', '3個'), $i('玉ねぎ', '1個'), $i('にんじん', '1/2本'), $i('醤油', '大さじ3'), $i('砂糖', '大さじ2'), $i('みりん', '大さじ2')],
                'steps' => ['材料を食べやすく切る', '油で肉と野菜を炒める', '水300mlと調味料を加え、落とし蓋をして20分煮る'],
                'is_published' => true,
            ],
            [
                'title' => 'トマトとバジルのパスタ',
                'genre' => Genre::from('洋食'),
                'description' => '夏にぴったりの冷製風パスタ。',
                'servings' => 2,
                'cook_minutes' => 20,
                'ingredients' => [$i('スパゲッティ', '200g'), $i('トマト', '2個'), $i('バジル', '5枚'), $i('オリーブオイル', '大さじ2'), $i('塩', '少々')],
                'steps' => ['トマトをざく切りにし、オイル・塩と和える', 'パスタを表示時間どおり茹でる', '茹でたパスタとバジルを和える'],
                'is_published' => true,
            ],
            [
                'title' => '試作: 豚の生姜焼き(下書き)',
                'genre' => Genre::from('和食'),
                'description' => '分量を調整中。',
                'servings' => null,
                'cook_minutes' => null,
                'ingredients' => [$i('豚ロース', '300g'), $i('生姜', '1片')],
                'steps' => ['タレに漬ける', '焼く'],
                'is_published' => false,
            ],
            [
                'title' => '試作: 麻婆豆腐(下書き)',
                'genre' => Genre::from('中華'),
                'description' => '辛さを検討中。',
                'servings' => 3,
                'cook_minutes' => 25,
                'ingredients' => [$i('豆腐', '1丁'), $i('豚ひき肉', '150g'), $i('豆板醤', '小さじ1')],
                'steps' => ['ひき肉を炒める', '豆腐とタレを加えて煮る'],
                'is_published' => false,
            ],
        ];
    }
}
