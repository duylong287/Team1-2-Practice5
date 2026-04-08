<x-movie-layout>
    <x-slot name="title">
        Chi tiết phim
    </x-slot>

    <div class="movie-detail">
        <h2 class="movie-title">{{ $movie->movie_name_vn }}</h2>
        <div class="movie-detail-content">
            
            <div class="movie-detail-left">
                <img src="{{ asset('storage/'.$movie->image) }}">
            </div>

            <div class="movie-detail-right">
                <p>Ngày phát hành: <b>{{ $movie->release_date }}</b></p>
                <p>Quốc gia: <b>{{ $movie->country_name }}</b></p>
                <p>Thời gian: <b>{{ $movie->runtime }} phút</b></p>
                <p>Doanh thu: <b>{{ $movie->revenue }}</b></p>
                <p><b>Mô tả:</b><br>{{ $movie->overview_vn }}</p>

                <button style="padding:5px 10px; font-size:14px; 
                        background-color:#28a745; color:white; 
                        border:none; border-radius:5px; cursor:pointer;">
                    Xem trailer
                </button>
            </div>

        </div>
    </div>
</x-movie-layout>