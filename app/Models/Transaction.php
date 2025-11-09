<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id','type','category','title','amount','date','notes','receipt'];
    protected $casts = ['date'=>'date','amount'=>'decimal:2'];

    public function scopeOwned($q,$uid){ return $q->where('user_id',$uid); }
    public function scopeSearch($q,$term){
        if(!$term) return $q;
        return $q->where(fn($w)=>$w
            ->where('title','like',"%$term%")
            ->orWhere('category','like',"%$term%")
            ->orWhere('notes','like',"%$term%"));
    }
    public function scopeFilter($q,$f){
        return $q
          ->when($f['type']??null, fn($qq,$v)=>$qq->where('type',$v))
          ->when($f['date_from']??null, fn($qq,$v)=>$qq->whereDate('date','>=',$v))
          ->when($f['date_to']??null,   fn($qq,$v)=>$qq->whereDate('date','<=',$v))
          ->when(($f['min']??null)!==null, fn($qq,$v)=>$qq->where('amount','>=',$v))
          ->when(($f['max']??null)!==null, fn($qq,$v)=>$qq->where('amount','<=',$v));
    }
}
