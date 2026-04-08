<x-movie-layout>
    <x-slot name="title">Thêm phim mới</x-slot>

    <div class="bg-white p-4 shadow-sm rounded">
        <h2 class="text-center text-primary mb-4">THÊM PHIM</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/admin/movies/store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-3">
                <label>Tên tiếng Anh</label>
                <input type="text" name="movie_name" class="form-control" value="{{ old('movie_name') }}">
            </div>

            <div class="form-group mb-3">
                <label>Tên tiếng Việt</label>
                <input type="text" name="movie_name_vn" class="form-control" value="{{ old('movie_name_vn') }}">
            </div>

            <div class="form-group mb-3">
                <label>Ngày phát hành (yyyy-mm-dd)</label>
                <input type="text" name="release_date" class="form-control" placeholder="Ví dụ: 2024-01-01" value="{{ old('release_date') }}">
            </div>

            <div class="form-group mb-3">
                <label>Mô tả</label>
                <textarea name="overview_vn" class="form-control" rows="4">{{ old('overview_vn') }}</textarea>
            </div>

            <div class="form-group mb-4">
                <label>Ảnh đại diện</label>
                <input type="file" name="image" class="form-control-file border w-100 p-1">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-5">Lưu</button>
            </div>
        </form>
    </div>
</x-movie-layout>