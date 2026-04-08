<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMovieController extends Controller
{
    // Hiển thị danh sách phim cho Admin
    public function index()
    {
        // Chỉ lấy các bộ phim có status = 1 theo yêu cầu
        $movies = DB::select("SELECT * FROM movie WHERE status = 1");

        // Lấy thêm danh sách thể loại cho Sidebar của Layout
        $genre = DB::select("SELECT * FROM genre");

        return view("movie.admin", compact('movies', 'genre'));
    }

    // Chức năng Xóa mềm
    public function delete($id)
    {
        // Cập nhật status = 0 thay vì xóa hẳn bản ghi
        DB::update("UPDATE movie SET status = 0 WHERE id = ?", [$id]);

        return redirect()->back()->with('success', 'Đã xóa bộ phim thành công!');
    }



    public function create()
    {
        $genre = DB::select("select * from genre");
        return view('movie.create', compact('genre'));
    }

    public function store(Request $request)
{
    // 1. Validation (Giữ nguyên như cũ)
    $request->validate([
        'movie_name' => 'required',
        'movie_name_vn' => 'required',
        'release_date' => 'required|date_format:Y-m-d',
        'overview_vn' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ], [
        'required' => ':attribute không được để trống.',
        'image' => 'Tệp tải lên phải là định dạng ảnh.',
        'mimes' => 'Ảnh phải có định dạng: jpeg, png, jpg, gif.',
        'date_format' => 'Ngày phát hành phải nhập theo định dạng yyyy-mm-dd.',
    ]);

    // 2. Xử lý lưu file ảnh
    $imageName = null;
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageName = '/' . $file->getClientOriginalName();
        $file->storeAs('public', $imageName);
    }

    // 3. Thực hiện INSERT (Không cần truyền cột 'id' nữa vì nó tự tăng)
    DB::insert("INSERT INTO movie (movie_name, movie_name_vn, original_name, release_date, overview_vn, image, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)", [
        $request->movie_name,
        $request->movie_name_vn,
        $request->movie_name, // original_name
        $request->release_date,
        $request->overview_vn,
        $imageName,
        1 // status mặc định là 1
    ]);

    return redirect('/admin/movies')->with('success', 'Thêm phim mới thành công!');
    }
}