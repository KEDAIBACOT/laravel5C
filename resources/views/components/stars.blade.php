@props(['rating'])
<span class="stars" role="img" aria-label="{{ $rating }} dari 5 bintang">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= round($rating) ? '-fill' : '' }}" aria-hidden="true"></i>@endfor</span>
