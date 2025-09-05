<footer style="background:#eaf1fb;color:#4f8cff;padding:1rem 0 0.5rem 0;margin-top:2rem;box-shadow:0 -2px 8px #0001;">
    <div class="container" style="display:flex;flex-direction:column;align-items:center;max-width:100vw;">
        <div style="margin-bottom:0.5rem;">
            @php
                $footerSocial = isset($social) ? $social : \App\Models\SocialLink::where('is_active', true)->get();
            @endphp
            @foreach($footerSocial as $link)
                <a href="{{ $link->url }}" target="_blank" class="{{ $link->icon_class }} fa-lg" style="margin:0 0.5rem;"></a>
            @endforeach
        </div>
    <div style="font-size:1.08rem;text-align:center;line-height:2;display:flex;flex-wrap:wrap;justify-content:center;gap:0.5rem;">
            @php
                $footerPages = \App\Models\Page::where('is_published', 1)->get(['title','slug']);
            @endphp
            @if($footerPages->count())
                |
                @foreach($footerPages as $page)
                    <a href="{{ url($page->slug) }}" style="color:#4f8cff;margin:0 8px;">{{ $page->title }}</a>@if(!$loop->last)|@endif
                @endforeach
            @endif
            <br>
            جميع الحقوق محفوظة &copy; {{ date('Y') }} AboodProg
        </div>
    </div>
</footer>
