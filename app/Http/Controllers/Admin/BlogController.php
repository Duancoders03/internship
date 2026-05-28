<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    public function index()
    {
        $noCategoryIds = Category::where('status', 'inactive')->pluck('id')->toArray();

        if (!empty($noCategoryIds)) {
            Blog::whereIn('category_id', $noCategoryIds)->update(['status' => 'inactive']);
        }

        $categories = Category::where('status', 'active')->get();

        if (auth()->user()->hasRole('Admin')) {
            $blogs = Blog::whereNotIn('category_id', $noCategoryIds)->latest()->get();
            $users = User::all();
            return view('pages.blogs.index', compact('categories', 'blogs', 'users'));
        }

        $blogs = Blog::where('user_id', Auth::id())->latest()->get();
        return view('pages.blogs.index', compact('categories', 'blogs'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('pages.blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4000',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4000',
            'keyword' => 'required|string|max:255',
        ]);

        try {
            $data = [
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'content' => $request->content,
                'status' => 'inactive',
                'keyword' => $request->keyword,
                'slug' => Str::slug($request->title) . '-' . strtolower(base64_encode(now()->format('YmdHis'))),
                'views' => 0,
                'user_id' => Auth::id(),
            ];

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $this->uploadToCloudinary($request->file('thumbnail'), 'thumbnails');
            }

            if ($request->hasFile('banner')) {
                $data['banner'] = $this->uploadToCloudinary($request->file('banner'), 'banners');
            }

            Blog::create($data);

            Alert::success('Thành công', 'Bài viết đã được thêm thành công!');
            return redirect()->route('blogs.index');
        } catch (\Exception $e) {
            \Log::error('Lỗi khi thêm bài viết: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Có lỗi xảy ra khi thêm bài viết: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('pages.blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255|min:3',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4000',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4000',
            'keyword' => 'nullable|string|max:255',
        ]);

        try {
            $data = [
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'content' => $request->content,
                'keyword' => $request->keyword,
                'slug' => Str::slug($request->title) . '-' . strtolower(base64_encode(now()->format('YmdHis'))),
                'user_id' => Auth::id(),
            ];

            if ($request->hasFile('thumbnail')) {
                if ($blog->thumbnail) {
                    $this->deleteFromCloudinary($blog->thumbnail, 'thumbnail');
                }
                $data['thumbnail'] = $this->uploadToCloudinary($request->file('thumbnail'), 'thumbnails');
            }

            if ($request->hasFile('banner')) {
                if ($blog->banner) {
                    $this->deleteFromCloudinary($blog->banner, 'banner');
                }
                $data['banner'] = $this->uploadToCloudinary($request->file('banner'), 'banners');
            }

            $blog->update($data);

            Alert::success('Thành công', 'Bài viết đã được cập nhật thành công!');
            return redirect()->route('blogs.index');
        } catch (\Exception $e) {
            \Log::error('Lỗi khi cập nhật bài viết: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Cập nhật thất bại: ' . $e->getMessage());
        }
    }

    public function status(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $blog->update(['status' => $blog->status === 'active' ? 'inactive' : 'active']);

        Alert::success('Thành công', 'Cập nhật trạng thái thành công!');
        return redirect()->back();
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);

            if ($blog->thumbnail) {
                $this->deleteFromCloudinary($blog->thumbnail, 'thumbnail');
            }

            if ($blog->banner) {
                $this->deleteFromCloudinary($blog->banner, 'banner');
            }

            $blog->delete();

            Alert::success('Thành công', 'Bài viết đã được xóa thành công!');
            return redirect()->route('blogs.index');
        } catch (\Exception $e) {
            \Log::error('Lỗi khi xóa bài viết: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Xóa bài viết thất bại: ' . $e->getMessage());
        }
    }

    private function uploadToCloudinary($file, $folder)
    {
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $currentDateTime = now()->format('Ymd_His');
        $publicId = "{$folder}/{$originalFilename}_{$currentDateTime}";

        $result = Cloudinary::upload($file->getRealPath(), [
            'folder' => $folder,
            'public_id' => $publicId,
            'overwrite' => true,
            'resource_type' => 'auto',

        ]);

        return $result->getSecurePath();
    }

    private function deleteFromCloudinary($url, $type)
    {
        if (!$url) {
            \Log::warning("URL {$type} không tồn tại.");
            return;
        }

        $publicId = $this->extractPublicIdFromUrl($url);
        \Log::info("{$type} URL: {$url}");
        \Log::info("Extracted {$type} public_id: " . ($publicId ?? 'null'));

        if ($publicId) {
            try {
                Cloudinary::destroy($publicId, ['resource_type' => 'image']);
                \Log::info("Deleted {$type}: {$publicId}");
            } catch (\Exception $e) {
                \Log::warning("Không thể xóa {$type} trên Cloudinary: " . $e->getMessage());
            }
        } else {
            \Log::warning("Không thể trích xuất public_id cho {$type}.");
        }
    }

    private function extractPublicIdFromUrl($url)
    {
        if (!$url) {
            return null;
        }
        $pattern = '/\/image\/upload\/v\d+\/(.+?)(?:\.\w+)?$/';
        preg_match($pattern, $url, $matches);
        return $matches[1] ?? null;
    }
}
