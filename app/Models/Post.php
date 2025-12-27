<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

// class Post extends Model
// {
//     // kalau tabel default 'posts' sudah benar, tidak perlu set $table
//     protected $fillable = ['title', 'slug', 'body'];

//     // optional: agar route model binding menggunakan slug jika kamu mau
//     // public function getRouteKeyName()
//     // {
//     //     return 'slug';
//     // }
// }



class Post extends Model
{
  use HasFactory;
  protected $fillable = ['title', 'author', 'slug', 'body'];
   protected $with = ['author', 'category']; // N + 1
  public function author(): BelongsTo
  
  {
    return $this->belongsTo(User::class);
  }
  public function category(): BelongsTo
  {
    return $this->belongsTo(Category::class);
  }
}

// namespace App\Models;
// use Illuminate\Support\Arr;
// use function Laravel\Prompts\alert;
// class Post {public static function all() {
//     return [
//       [
//             'id' => 1,
//             'titlew' => 'Judul Post Pertama',
//             'slug' => 'judul-post-pertama',
//             'author' => 'William Alwx Graham',
//             'body' => 'Ini adalah isi dari post pertama. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
//         ],
//         [   
//             'id' => 2,
//             'titlew' => 'Judul Post Kedua',
//             'slug' => 'judul-post-kedua',
//             'author' => 'Jane Doe',
//             'body' => 'Ini adalah isi dari post kedua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.'
//         ]
//     ];
//   }
// public static function find($slug): array {
//   $post = Arr::first(static::all(), fn($post) => $post["slug"] === $slug);
//   if (!$post) {
//     abort(404);
//   }
//   return $post;  
// }
//}

