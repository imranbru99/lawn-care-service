@extends('layouts.site')
@section('title', 'Turf Journal')
@section('content')
<div class="page-hero"><div class="wrap"><h1>Turf journal</h1><p>Field notes from Crestline crews across Charlotte and the Carolinas.</p></div></div>
<section><div class="wrap post-list">
    @foreach ($posts as $post)
        <article>
            <a href="{{ route('blog.show', $post) }}">
                <strong style="font-size:1.25rem;">{{ $post->title }}</strong>
                <p style="margin:.4rem 0;color:#3d5a4a;">{{ $post->excerpt }}</p>
                <small>{{ optional($post->published_at)->format('M j, Y') }} · {{ $post->author_name }}</small>
            </a>
        </article>
    @endforeach
    <div style="margin-top:2rem;">{{ $posts->links() }}</div>
</div></section>
@endsection
