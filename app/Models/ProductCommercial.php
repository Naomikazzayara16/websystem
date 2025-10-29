<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCommercial extends Model
{
    use HasFactory, Uuid, SoftDeletes;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'guid';

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     * This now perfectly matches your migration file.
     *
     * @var array<string, string>
     */
    protected $fillable = [
        'name',
        'category_product_id', 
        'code',
        'status_product_id',   
        'description',
        'url_deck_file',
        'top_price',
        'bottom_price',
        'version',
        'pic_guid',
        'product_owner_guid',
        'created_by',
        'updated_by',
        'publish_date',
        'view_count',
        'deal_count',
        'url_demo',            
        'username_demo',       
        'password_demo',       
        'url_image',           
        'url_video',           
    ];

    /**
     * The attributes that should be cast.
     * Added casts for numeric types for better handling.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'publish_date' => 'date',
        'top_price'    => 'decimal:2',
        'bottom_price' => 'decimal:2',
        'view_count'   => 'integer',
        'deal_count'   => 'integer',
    ];


    public function guidelines()
    {
        return $this->hasMany(ProductCommercialGuideline::class, 'product_commercial_guid', 'guid');
    }

    public function category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_product_id');
    }

    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_product_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_guid', 'guid');
    }

    public function product_owner()
    {
        return $this->belongsTo(User::class, 'product_owner_guid', 'guid');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'guid');
    }

    public function deck_file()
    {
        return $this->hasOne(File::class, 'references_guid', 'guid');
    }

    public function teamMembers()
    {    
        return $this->belongsToMany(User::class, 'product_commercial_members', 'product_commercial_guid', 'member_product_guid', 'guid', 'guid');
    }

    /**
     * Save the uploaded deck
     * @param \Illuminate\Http\UploadedFile $document
     * @return void
     */
    public function handleDeckFileUpload(UploadedFile $document): void
    {
        // Delete the old file if it exists
        if ($this->deck_file) {
            Storage::disk('public')->delete($this->deck_file->path . $this->deck_file->save_name);
            $this->deck_file->delete();
        }

        $path = 'files/product_commercials/decks/';
        $save_name = 'Deck-' . $this->name . '-' . time() . '.' . $document->extension();
        
        $document->storeAs($path, $save_name, 'public');
        $url = Storage::disk('public')->url($path . $save_name);

        File::create([
            'type' => 'commercial-product',
            'source_name' => $document->getClientOriginalName(),
            'save_name' => $save_name,
            'path' => $path,
            'size' => $document->getSize(),
            'extension' => $document->extension(),
            'references_guid' => $this->guid,
            'url' => $url,
            'created_by' => auth()->user()->guid,        
        ]);

        $this->url_deck_file = $url;
        $this->save();
    }

}