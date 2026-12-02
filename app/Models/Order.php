<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $fillable=['user_id','guest_token','invoice_number','customer_name','customer_email','customer_phone','address','subtotal','discount','total','payment_method','payment_status','project_status','admin_note'];
    protected $casts=['subtotal'=>'decimal:2','discount'=>'decimal:2','total'=>'decimal:2'];
    public function user(){ return $this->belongsTo(User::class); }
    public function items(){ return $this->hasMany(OrderItem::class); }
    public function payment(){ return $this->hasOne(Payment::class); }
    public function notifications(){ return $this->hasMany(PaymentNotification::class); }
    public function brief(){ return $this->hasOne(ProjectBrief::class); }
    public function files(){ return $this->hasMany(ProjectFile::class); }
    public function progress(){ return $this->hasMany(ProjectProgress::class); }
    public function invoice(){ return $this->hasOne(Invoice::class); }
}
