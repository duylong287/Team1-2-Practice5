<x-movie-layout>
    <x-slot name="title">Quản lý phim</x-slot>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">

    <div class="container-fluid bg-white p-3 shadow-sm rounded">
        <h2 class="text-center mb-4">DANH SÁCH PHIM</h2>
        
        <a href="{{ url('/admin/movies/create') }}" class="btn btn-success mb-3">Thêm</a>

        <table id="id-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Ảnh đại diện</th>
                    <th>Tiêu đề</th>
                    <th>Giới thiệu</th>
                    <th>Ngày phát hành</th>
                    <th>Điểm đánh giá</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movies as $movie)
                <tr>
                    <td style="width: 100px;">
                        <img src="{{ asset('storage' . $movie->image) }}" width="80">
                    </td>
                    <td><b>{{ $movie->movie_name_vn }}</b></td>
                    <td>{{ Str::limit($movie->tagline_vn, 50) }}</td>
                    <td>{{ $movie->release_date }}</td>
                    <td>{{ $movie->vote_average }}</td>
                    <td style="width: 120px;">
                        <a href="{{ url('/chitiet/'.$movie->id) }}" class="btn btn-primary btn-sm">Xem</a>
                        
                        <a href="{{ url('/admin/movies/delete/'.$movie->id) }}" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa phim này?')">Xóa</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#id-table').DataTable({
                responsive: true,
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, 100],
                bStateSave: true,
            });
        });
    </script>
</x-movie-layout>