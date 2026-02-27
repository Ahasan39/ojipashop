<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Exception;
use Toastr;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Image;
use File;

class SeoPageController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:setting-list|setting-create|setting-edit|setting-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:setting-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:setting-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:setting-delete', ['only' => ['destroy']]);
    }
    

    private function processImage($image, $uploadPath)
    {
        $name = time() . '-' . $image->getClientOriginalName();
        $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
        $name = strtolower(preg_replace('/\s+/', '-', $name));
        $imageUrl = $uploadPath . $name;

        $img = Image::make($image->getRealPath());
        $img->encode('webp', 90);
        $width = '';
        $height = '';
        $img->height() > $img->width() ? $width = null : $height = null;
        $img->resize($width, $height);
        $img->save($imageUrl);

        return $imageUrl;
    }

    private function compressAndSaveImage($file, $folder = 'uploads')
    {
        try {
            $filename = time() . '-' . uniqid() . '.webp';
            $filename = strtolower(preg_replace('/\s+/', '-', $filename));

            $uploadPath = 'public/uploads/' . $folder . '/';
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Use Intervention Image for compression
            $manager = new ImageManager(new Driver());
            $img = $manager->read($file->getRealPath())
                ->resize(220, 80, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->toWebp(80);

            $fullPath = $uploadPath . $filename;
            file_put_contents($fullPath, $img);

            return $fullPath;
        } catch (\Exception $e) {
            \Log::error('Image Compression Error: ' . $e->getMessage());
            return $this->saveOriginalImage($file, $folder);
        }
    }

    public function index(Request $request)
    {
        try {
            $seo_data = SeoPage::orderBy('id', 'DESC')->get();
            return view('backEnd.seo.page.index', compact('seo_data'));
        } catch (Exception $e) {
            Toastr::error('Failed to fetch settings: ' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }


    public function create()
    {
        try {
            return view('backEnd.seo.page.create');
        } catch (Exception $e) {
            Toastr::error('Failed to open create page: ' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        try {

            $this->validate($request, [
                'website_name' => 'required|string|max:255',
                'website_domain' => 'required|string|max:255',
                'url' => 'required|string|max:255|unique:seo_pages,url',

                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',

                'meta_robots' => 'nullable|string|max:255',
                'meta_author' => 'nullable|string|max:255',
                'google_site_verification' => 'nullable|string|max:255',

                'social_title' => 'nullable|string|max:255',
                'social_description' => 'nullable|string',

                'social_image' => 'nullable|image',

                'status' => 'required|numeric',
            ]);

            // === Upload Social Image ===
            $social_image = $request->hasFile('social_image')
                ? $this->compressAndSaveImage($request->file('social_image'), 'seo')
                : null;

            // === Prepare Input ===
            $input = $request->except(['social_image']);
            $input['social_image'] = $social_image;

            // === Default Status If Not Sent ===
            $input['status'] = $request->status ?? 0;

            // === Save Data ===
            SeoPage::create($input);

            Toastr::success('SEO Page inserted successfully', 'Success');
            return redirect()->route('seo.page.index');
        } catch (Exception $e) {

            \Log::error('SEO Page Store Error: ' . $e->getMessage());

            Toastr::error('Failed to insert SEO Page: ' . $e->getMessage(), 'Error');
            return redirect()->back()->withInput();
        }
    }



    public function edit($id)
    {
        try {
            $edit_data = SeoPage::findOrFail($id);
            return view('backEnd.seo.page.edit', compact('edit_data'));
        } catch (Exception $e) {
            Toastr::error('Failed to fetch setting for edit: ' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }

    public function update(Request $request)
    {
        try {
            // Validation
            $this->validate($request, [
                'website_name' => 'required|string|max:255',
                'website_domain' => 'required|string|max:255',
                'url' => 'required|string|max:255',
            ]);

            // Find SEO page
            $seoPage = SeoPage::findOrFail($request->id);

            // Prepare input except file
            $input = $request->except(['social_image']);

            // Handle social image upload
            if ($request->hasFile('social_image')) {
                // Delete old image if exists
                if (!empty($seoPage->social_image) && file_exists(public_path($seoPage->social_image))) {
                    File::delete(public_path($seoPage->social_image));
                }

                // Save new image (compress if you have method)
                $input['social_image'] = $this->compressAndSaveImage(
                    $request->file('social_image'),
                    'seo',
                    800, // width
                    800  // height
                );
            } else {
                $input['social_image'] = $seoPage->social_image;
            }

            // Status checkbox
            $input['status'] = $request->status ? 1 : 0;

            // Update the record
            $seoPage->update($input);

            Toastr::success('SEO page updated successfully', 'Success');
            return redirect()->route('seo.page.index');
        } catch (Exception $e) {
            \Log::error('SEO Page Update Error: ' . $e->getMessage());
            Toastr::error('Failed to update SEO page: ' . $e->getMessage(), 'Error');
            return redirect()->back()->withInput();
        }
    }
}
