<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

abstract class BaseEntity extends Model
{
    public function getId(): int { return $this->id; }
    public function getCreatedAt() { return $this->created_at; }
    public function getUpdatedAt() { return $this->updated_at; }
    abstract public function validate(): bool;
}