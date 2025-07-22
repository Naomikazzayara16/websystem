<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute; 

class Folder extends Model
{

    
    use HasFactory, HasUuids, SoftDeletes;
    /**
     * The table associated with the model
     * @var string 
     */
    protected $table = 'folders';


    /**
     * The primary key associated with the table
     * x
     * @var string
     */

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'parent_id',
        'icon',
        'is_pinned',
        'created_by',
        'created_at',
        'updated_by',
    ];  

    /**
     * Get the parent folder of this folder
     * @return BelongsTo<Folder, Folder>
     */
    public function folder_parent() : BelongsTo
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }


    /**
     * Get all of the subfolders for this folder
     * @return HasMany<Folder, Folder>
     */
    public function sub_folders() : HasMany
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    /**
     * Get all the files under this folder
     * @return BelongsToMany<File, Folder>
     */
    public function files() : BelongsToMany
    {
        return $this->belongsToMany(File::class, 'file_folder', 'folder_id', 'file_id');
    }


    /**
     * Get the breadcrumbs for the folder.
     * This creates a new 'breadcrumbs' attribute on the model.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    public function breadcrumbs(): Attribute
    {
        return Attribute::make(
            get: function () {
                $breadcrumbs = collect();
                $folder = $this;

                // Traverse up the tree until we reach the root (a folder with no parent)
                while ($folder) {
                    // Add the current folder to the beginning of the collection
                    $breadcrumbs->prepend($folder);
                    
                    // Move to the parent folder for the next iteration
                    $folder = $folder->folder_parent;
                }

                return $breadcrumbs;
            },
        );
    }

    public function creator()
    {
     
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    public function isDescendantOf(Folder $ancestor): bool
    {
        $parent = $this->parent;
        while ($parent) {
            if ($parent->id === $ancestor->id) {
                return true;
            }
            $parent = $parent->parent;
        }
        return false;
    }

    /**
     * Get all descendant folders recursively.
     * This new function will fetch all folders nested under the current one.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllDescendantFolders(): Collection
    {
        $descendants = new Collection();

        // Eager load sub_folders to prevent N+1 query issues during recursion
        $subFolders = $this->sub_folders()->with('sub_folders')->get();

        foreach ($subFolders as $subFolder) {
            $descendants->push($subFolder);
            $descendants = $descendants->merge($subFolder->getAllDescendantFolders());
        }

        return $descendants;
    }


    /**
     * Get all subfolders recursively.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sub_folders_recursive(): HasMany
    {
        // This tells Eloquent to also load the 'sub_folders_recursive' relationship
        // for all the children, creating the recursive effect.
        return $this->hasMany(Folder::class, 'parent_id', 'id')->with('sub_folders_recursive');
    }

    
}
