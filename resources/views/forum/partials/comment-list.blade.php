@props(['comments', 'post'])

@foreach($comments as $comment)
    @include('forum.partials.comment-item', ['comment' => $comment, 'post' => $post])
@endforeach
