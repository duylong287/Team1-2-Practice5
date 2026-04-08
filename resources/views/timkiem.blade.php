<x-movie-layout>
    <x-slot name="title">
        Kết quả tìm kiếm: {{ $keyword }}
    </x-slot>

        <div class="list-movie">
    @foreach($movies as $row)
        <div class="movie">
            <a href="{{ url('chitiet/'.$row->id) }}">
                <img src="{{ asset('storage/'.$row->image) }}" style="width:100%; height:auto; object-fit:contain; background:#eee;">
            </a>
            <div class="movie-info">
                <b>{{ $row->movie_name_vn }}</b>
                {{ $row->release_date }}
            </div>
        </div>
    @endforeach
    </div>
</x-movie-layout>