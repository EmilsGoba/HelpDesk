<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    /**
     * Get the images attached to the ticket.
     */
    public function images(): HasMany
    {
        return $this->hasMany(TicketImage::class);
    }
}
