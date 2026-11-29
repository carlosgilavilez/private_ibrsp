@props(['url', 'title', 'image' => null])
@if($videoId = \App\Support\YouTubeLink::id($url))
<div class="video-preview" data-video-preview>
    <button class="video-cover" type="button" data-video-play="{{ $videoId }}" aria-label="Assistir a {{ $title }}"><img class="video-thumbnail" data-video-thumbnail src="{{ $image ?: 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg' }}" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"><span class="video-play"><x-icon name="play"/></span><span class="video-caption">Assistir aqui<span class="video-provider">YouTube</span></span></button>
</div>
@endif
