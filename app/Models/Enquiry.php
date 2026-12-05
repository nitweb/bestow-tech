<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A message sent from a storefront form, or a newsletter subscription. */
class Enquiry extends Model
{
    public const TYPES = ['contact' => 'Contact message', 'complaint' => 'Service request', 'newsletter' => 'Newsletter subscriber'];

    public const REQUEST_TYPES = ['Warranty claim help', 'Troubleshooting help', 'Repair enquiry', 'Product support', 'Business support', 'Complaint'];

    protected $fillable = ['type', 'name', 'phone', 'email', 'subject', 'order_ref', 'product', 'message', 'handled_at'];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    /** Messages still waiting for a reply. Subscriptions need none. */
    public function scopeOpen($query)
    {
        return $query->where('type', '!=', 'newsletter')->whereNull('handled_at');
    }
}
