<?php

namespace Database\Seeders;

use App\Enums\Genre;
use App\Models\Recipe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * React のモックデータ(recipe-frontend の recipes.json)と同じ6レシピを登録する(1件は写真なし)。
 * 同じタイトルは更新し、写真は未設定のときだけ保存する(再実行しても重複・上書きしない)。
 */
class MockRecipeSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->recipes() as $data) {
            $image = $data['image'] ?? null;
            unset($data['image']);

            $recipe = Recipe::firstOrNew(['title' => $data['title']]);
            $recipe->fill($data);
            if ($image !== null) {
                $recipe->image_path ??= $this->storeImage($image);
            }
            $recipe->save();
        }
    }

    /** 写真を storage/app/public/recipes/ に UUID 名で保存し、DB に入れるパスを返す。 */
    private function storeImage(string $file): string
    {
        $path = 'recipes/'.Str::uuid().'.'.pathinfo($file, PATHINFO_EXTENSION);
        Storage::disk('public')->put($path, file_get_contents(database_path("seeders/images/{$file}")));

        return $path;
    }

    private function recipes(): array
    {
        $i = fn (string $name, ?string $amount = null) => ['name' => $name, 'amount' => $amount];

        return [
            [
                'title' => 'ふんわり親子丼',
                'description' => 'とろとろ卵の定番丼。',
                'genre' => Genre::from('和食'),
                'servings' => 1,
                'cook_minutes' => 15,
                'ingredients' => [$i('卵', '2個'), $i('鶏もも肉', '100g'), $i('玉ねぎ', '1/4個'), $i('ごはん', '1膳'), $i('だし汁', '100ml'), $i('醤油', '大さじ1'), $i('みりん', '大さじ1'), $i('砂糖', '小さじ1'), $i('青ねぎ', '適量')],
                'steps' => [
                    '鶏肉は一口大に切る',
                    '玉ねぎは薄切りにする',
                    '卵はボウルに割り、軽く溶きほぐす',
                    '青ねぎは小口切りにする',
                    '小鍋にだし汁・醤油・みりん・砂糖を入れて煮立てる',
                    '鶏肉と玉ねぎを入れ、火が通るまで煮る',
                    '溶き卵を回し入れ、半熟になったら火を止める',
                    '丼にごはんを盛り、具をのせて青ねぎを散らす',
                ],
                'is_published' => true,
                'image' => 'oyakodon.jpg',
            ],
            [
                'title' => 'トマトと卵の炒め物',
                'description' => '',
                'genre' => Genre::from('中華'),
                'servings' => 2,
                'cook_minutes' => 10,
                'ingredients' => [$i('卵', '3個'), $i('トマト', '2個'), $i('塩', '小さじ1/3'), $i('砂糖', '小さじ1'), $i('鶏ガラスープの素', '小さじ1/2'), $i('サラダ油', '大さじ1'), $i('青ねぎ', '適量')],
                'steps' => [
                    'トマトはくし形に切る',
                    '青ねぎは小口切りにする',
                    '卵をボウルに割り、塩少々を加えて溶きほぐす',
                    'フライパンにサラダ油を熱し、溶き卵を入れて半熟に炒める',
                    '卵をいったん取り出す',
                    '同じフライパンでトマトを炒める',
                    '砂糖・鶏ガラスープの素・残りの塩を加えて味付けする',
                    '卵を戻してさっと混ぜ、器に盛って青ねぎを散らす',
                ],
                'is_published' => true,
                'image' => 'tomato-egg.jpg',
            ],
            [
                'title' => 'ほうれん草とチキンのカレー',
                'description' => '',
                'genre' => Genre::from('洋食'),
                'servings' => 4,
                'cook_minutes' => 40,
                'ingredients' => [$i('鶏もも肉', '250g'), $i('ほうれん草', '1束'), $i('玉ねぎ', '1個'), $i('カレールウ', '4皿分'), $i('水', '400ml'), $i('牛乳', '100ml'), $i('サラダ油', '大さじ1'), $i('塩', '少々'), $i('ごはん', '適量')],
                'steps' => [
                    '鶏肉は一口大に切り、塩少々をふる',
                    'ほうれん草はゆでて水気を絞り、ざく切りにする',
                    'ほうれん草をミキサーか包丁でペースト状にする',
                    '玉ねぎは薄切りにする',
                    '鍋にサラダ油を熱し、鶏肉を両面焼きつけて取り出す。同じ鍋で玉ねぎをしんなりするまで炒める',
                    '鶏肉を戻して水を加え、10分ほど煮る。火を止めてカレールウを溶かす',
                    'ほうれん草のペーストと牛乳を加え、弱火で5分ほど煮て塩で味をととのえる。ごはんと一緒に盛る',
                ],
                'is_published' => true,
                'image' => 'horenso-curry.webp',
            ],
            [
                'title' => 'おろしポン酢の冷やっこ',
                'description' => 'さっぱり食べられる、火を使わない一品。',
                'genre' => Genre::from('和食'),
                'servings' => 1,
                'cook_minutes' => 5,
                'ingredients' => [$i('豆腐', '1丁'), $i('大根おろし', '大さじ4'), $i('ポン酢', '大さじ1'), $i('青ねぎ', '適量'), $i('大葉', '適量')],
                'steps' => [
                    '豆腐の水気を切る',
                    '豆腐を器に盛る',
                    '大根おろしの水気を軽く切る',
                    '青ねぎは小口切りにする',
                    '豆腐に大根おろしをのせる',
                    'ポン酢をかける',
                    '青ねぎと、お好みで刻んだ大葉を散らす',
                ],
                'is_published' => true,
                'image' => 'ponzu-hiyayakko.jpg',
            ],
            [
                'title' => 'ツナとキャベツのペペロンチーノ',
                'description' => '',
                'genre' => Genre::from('洋食'),
                'servings' => 1,
                'cook_minutes' => 15,
                'ingredients' => [$i('スパゲッティ', '100g'), $i('ツナ缶', '1缶'), $i('キャベツ', '2枚'), $i('にんにく', '1片'), $i('唐辛子', '1本'), $i('オリーブオイル', '大さじ1'), $i('塩', '適量'), $i('パセリ', '適量')],
                'steps' => [
                    'キャベツはざく切りにする',
                    'にんにくは薄切りにする',
                    '唐辛子は種を取り、小口切りにする',
                    'ツナ缶は缶汁を軽く切る',
                    '大きめの鍋に湯を沸かし、塩を加える',
                    'スパゲッティを袋の表示どおりにゆでる',
                    'フライパンにオリーブオイル・にんにく・唐辛子を入れ、弱火で香りが出るまで炒める',
                    'キャベツとツナを加えて炒める',
                    'ゆで上がった麺とゆで汁少々を加え、全体をからめる',
                    '器に盛り、刻んだパセリを散らす',
                ],
                'is_published' => true,
                'image' => 'tuna-pasta.jpg',
            ],
            [
                'title' => '具だくさん豚汁',
                'description' => '',
                'genre' => Genre::from('和食'),
                'servings' => 2,
                'cook_minutes' => 25,
                'ingredients' => [$i('豚バラ肉', '80g'), $i('大根', '3cm'), $i('にんじん', '1/3本'), $i('長ねぎ', '1/2本'), $i('みそ', '大さじ2'), $i('水', '400ml'), $i('あごだしパック', '1袋')],
                'steps' => [
                    '豚肉は3cm幅に切る',
                    '大根は短冊切りにする',
                    'にんじんは短冊切りにする',
                    '長ねぎは小口切りにする',
                    '鍋で豚肉を炒める',
                    '大根とにんじんを加えて炒める',
                    '水とあごだしパックを加えて煮る',
                    '野菜がやわらかくなったらだしパックを取り出す',
                    'みそを溶き入れ、長ねぎを加えてひと煮立ちさせる',
                ],
                'is_published' => true,
            ],
        ];
    }
}
