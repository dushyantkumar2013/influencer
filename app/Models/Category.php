<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{

    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'alt_tag',
        'status',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];


    public function addCategory(Request $request){
        $image_name = null;
        if($request->file('image')){
            $image = $request->file('image');
            // Get original name and extension
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME); // without extension
            $extension = $image->getClientOriginalExtension();
            // Clean original name (remove spaces or special characters)
            $safeName = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
            // Generate new filename with time and original name
            $image_name = $safeName . '_' . time() . '.' . $extension;
            $destinationPath = public_path('/product');
            $image->move($destinationPath, $image_name);
        }

        $slug = Str::slug($request->name); // basic slug

        $category = Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'image' => $image_name,
            'alt_tag' => $request->alt_tag,
        ]);
        if ($category) {
            return $category;
        }
        return null;
    }


    public function updateCategory(Request $request){
        $category_data = Category::findOrFail($request->id);

        $image_name = ($category_data->image != null) ? $category_data->image : null;
        if($request->file('image')){
            $image = $request->file('image');
            // Get original name and extension
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME); // without extension
            $extension = $image->getClientOriginalExtension();
            // Clean original name (remove spaces or special characters)
            $safeName = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
            // Generate new filename with time and original name
            $image_name = $safeName . '_' . time() . '.' . $extension;
            $destinationPath = public_path('/product');
            $image->move($destinationPath, $image_name);

            // Get path to old image (if exists)
            $oldImage = public_path('product/' . $category_data->image);

            // Delete old image file if it exists
            if (file_exists($oldImage) && is_file($oldImage)) {
                unlink($oldImage);
            }
        }
        

        $category = Category::where('id', $request->id)->update([
            'name' => $request->name,
            // 'slug' => $request->slug,
            'description' => $request->description,
            'image' => $image_name,
            'alt_tag' => $request->alt_tag,
        ]);
        if ($category) {
            return $category;
        }
        return null;
    }
}
