<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportAnswer extends Model
{
  use HasFactory;

  protected $guarded = [];


  public function getLinks(): array
  {
    $baseUri = '/api/reportAnswers/' . $this->id;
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
