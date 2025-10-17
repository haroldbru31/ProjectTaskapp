<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Task extends Entity
{
    protected $dates   = ['created_at', 'updated_at']; 
    protected $casts   = [
        'id' => 'integer',
    ];

    public function setCreatedAt($value = null)
    {
        $this->attributes['created_at'] = $value ?? date('Y-m-d H:i:s');
        return $this;
    }

    public function setUpdatedAt($value = null)
    {
        $this->attributes['updated_at'] = $value ?? date('Y-m-d H:i:s');
        return $this;
    }
}
