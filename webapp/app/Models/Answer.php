<?php

namespace App\Models;

use samuelsihotang1\LaravelVote\Traits\Votable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model implements Viewable
{
  use InteractsWithViews, HasFactory, Votable, SoftDeletes;

  protected $removeViewsOnDelete = true;

  protected $guarded = [];

  public function question()
  {
    return $this->belongsTo(Question::class);
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function report_users()
  {
    return $this->belongsToMany(User::class, 'report_answers')->withPivot('type');
  }

  public function comments()
  {
    return $this->morphMany(Comment::class, 'commentable')->whereNull('parent_id');
  }

  // public function comments(){
  //     return $this->hasMany(Comment::class);
  // }

  
  public function getLinks(): array
  {
      $baseUri = '/api/answers/' . $this->id;
      return [
          'self' => [
              'href' => $baseUri,
              'method' => 'GET',
              'type' => 'application/json',
              'description' => 'Get product details',
          ],
          'update' => [
              'href' => $baseUri . '/update',
              'method' => 'PUT',
              'type' => 'application/json',
              'description' => 'Update product details',
          ],
          'delete' => [
              'href' => $baseUri . '/delete',
              'method' => 'DELETE',
              'type' => 'application/json',
              'description' => 'Delete product',
          ],
      ];
  }
}
