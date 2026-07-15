<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model {
    use HasFactory;

    protected $fillable = ['ticket_number', 'name', 'phone', 'category', 'title', 'description', 'photo', 'status'];

    public function histories() {
        return $this->hasMany(ComplaintHistory::class)->orderBy('created_at', 'desc');
    }
}