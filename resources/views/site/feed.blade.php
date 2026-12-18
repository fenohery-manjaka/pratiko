{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $settings->get('site_name') }}</title>
        <link>{{ route('blog.index') }}</link>
        <description>{{ $settings->get('site_description') }}</description>
        <language>fr-FR</language>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml" />
@if ($posts->isNotEmpty())
        <lastBuildDate>{{ $posts->first()->published_at->toRssString() }}</lastBuildDate>
@endif
@foreach ($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ $post->url() }}</link>
            <guid isPermaLink="true">{{ $post->url() }}</guid>
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
            <category>{{ $post->category->name }}</category>
            <description>{{ $post->excerpt }}</description>
        </item>
@endforeach
    </channel>
</rss>
