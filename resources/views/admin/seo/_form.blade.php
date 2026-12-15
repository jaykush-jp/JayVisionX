@php
    $siteBase = rtrim(url('/'), '/');
    $defTitle = \App\Models\Setting::get('meta_title', 'JayVisionX');
    $defDesc  = \App\Models\Setting::get('meta_description', '');
@endphp

@if ($errors->any())
    <div class="alert alert-danger"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
@endif

<div class="seo-form-grid" style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">

    {{-- LEFT: fields --}}
    <div>
        <div class="form-group">
            <label>Page URL path <span style="color:#e3342f">*</span></label>
            <input type="text" name="url_path" id="seo_url" class="form-control" required
                   value="{{ old('url_path', $entry->url_path) }}" placeholder="/services/website-development-noida">
            <small class="text-muted">Relative path only, e.g. <code>/</code>, <code>/about</code>, <code>/services/web-development</code>. Saved normalized.</small>
        </div>

        <div class="form-group">
            <label>Page label <small class="text-muted">(internal name)</small></label>
            <input type="text" name="label" class="form-control" value="{{ old('label', $entry->label) }}" placeholder="Website Development Service">
        </div>

        <div class="form-row" style="display:flex;gap:14px">
            <div class="form-group" style="flex:1">
                <label>Primary keyword</label>
                <input type="text" name="primary_keyword" class="form-control" value="{{ old('primary_keyword', $entry->primary_keyword) }}" placeholder="website development company in Noida">
            </div>
        </div>
        <div class="form-group">
            <label>Secondary keywords <small class="text-muted">(comma separated — internal planning only)</small></label>
            <textarea name="secondary_keywords" class="form-control" rows="2" placeholder="affordable web design Noida, Laravel development Delhi NCR">{{ old('secondary_keywords', $entry->secondary_keywords) }}</textarea>
        </div>

        <hr>

        <div class="form-group">
            <label>Meta Title <small id="titleCount" class="text-muted"></small></label>
            <input type="text" name="meta_title" id="seo_title" class="form-control" maxlength="255"
                   value="{{ old('meta_title', $entry->meta_title) }}" placeholder="{{ $defTitle }}">
            <small class="text-muted">Aim for ~50–60 characters.</small>
        </div>

        <div class="form-group">
            <label>Meta Description <small id="descCount" class="text-muted"></small></label>
            <textarea name="meta_description" id="seo_desc" class="form-control" rows="3" maxlength="500" placeholder="{{ $defDesc }}">{{ old('meta_description', $entry->meta_description) }}</textarea>
            <small class="text-muted">Aim for ~120–160 characters.</small>
        </div>

        <div class="form-group">
            <label>H1 heading <small class="text-muted">(for reference / audits)</small></label>
            <input type="text" name="h1" class="form-control" value="{{ old('h1', $entry->h1) }}">
        </div>

        <div class="form-group">
            <label>Canonical URL <small class="text-muted">(leave blank = page's own URL)</small></label>
            <input type="url" name="canonical_url" class="form-control" value="{{ old('canonical_url', $entry->canonical_url) }}" placeholder="{{ $siteBase }}/services/web-development">
        </div>

        <hr>
        <h4 style="margin:0 0 10px">Social sharing (Open Graph / Twitter)</h4>

        <div class="form-group">
            <label>OG Title <small class="text-muted">(blank = Meta Title)</small></label>
            <input type="text" name="og_title" id="seo_ogtitle" class="form-control" value="{{ old('og_title', $entry->og_title) }}">
        </div>
        <div class="form-group">
            <label>OG Description <small class="text-muted">(blank = Meta Description)</small></label>
            <textarea name="og_description" id="seo_ogdesc" class="form-control" rows="2">{{ old('og_description', $entry->og_description) }}</textarea>
        </div>
        <div class="form-group">
            <label>OG Image URL</label>
            <input type="url" name="og_image" id="seo_ogimage" class="form-control" value="{{ old('og_image', $entry->og_image) }}" placeholder="{{ $siteBase }}/images/og/web-development.jpg">
        </div>
        <div class="form-group">
            <label>Twitter card type</label>
            <select name="twitter_card" class="form-control">
                @foreach(['summary_large_image' => 'Large image', 'summary' => 'Summary'] as $val => $lbl)
                    <option value="{{ $val }}" {{ old('twitter_card', $entry->twitter_card) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>

        <hr>
        <h4 style="margin:0 0 10px">Indexing & structured data</h4>

        <div class="form-row" style="display:flex;gap:24px;margin-bottom:12px">
            <label style="display:flex;align-items:center;gap:8px;font-weight:500">
                <input type="checkbox" name="is_indexed" value="1" {{ old('is_indexed', $entry->is_indexed) ? 'checked' : '' }}> Allow indexing (index)
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-weight:500">
                <input type="checkbox" name="is_followed" value="1" {{ old('is_followed', $entry->is_followed) ? 'checked' : '' }}> Follow links (follow)
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-weight:500">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $entry->is_active) ? 'checked' : '' }}> Apply on site
            </label>
        </div>

        <div class="form-group">
            <label>Custom JSON-LD structured data <small class="text-muted">(optional, advanced)</small></label>
            <textarea name="structured_data" class="form-control" rows="4" style="font-family:monospace;font-size:12px" placeholder='{"@@context":"https://schema.org","@@type":"Service", ...}'>{{ old('structured_data', $entry->structured_data) }}</textarea>
            <small class="text-muted">Pasted as-is inside a &lt;script type="application/ld+json"&gt; tag on this page.</small>
        </div>
    </div>

    {{-- RIGHT: live previews --}}
    <div>
        <div class="card" style="position:sticky;top:16px;border:1px solid #e3e8ef;border-radius:10px;padding:16px;background:#fff">
            <p style="font-weight:600;margin:0 0 10px;font-size:13px;color:#5b6b7d">GOOGLE PREVIEW</p>
            <div style="border:1px solid #eef1f5;border-radius:8px;padding:12px">
                <div id="pv_url" style="color:#202124;font-size:12px">{{ $siteBase }}</div>
                <div id="pv_title" style="color:#1a0dab;font-size:18px;line-height:1.3;margin:2px 0">Title preview</div>
                <div id="pv_desc" style="color:#4d5156;font-size:13px;line-height:1.5">Description preview appears here.</div>
            </div>

            <p style="font-weight:600;margin:18px 0 10px;font-size:13px;color:#5b6b7d">SOCIAL PREVIEW</p>
            <div style="border:1px solid #eef1f5;border-radius:8px;overflow:hidden">
                <div id="pv_img" style="height:150px;background:#eef2f7 center/cover no-repeat;display:flex;align-items:center;justify-content:center;color:#9aa7b8;font-size:12px">No image</div>
                <div style="padding:10px">
                    <div id="pv_ogtitle" style="font-weight:600;font-size:14px;color:#1b2a3a">Title</div>
                    <div id="pv_ogdesc" style="font-size:12px;color:#5b6b7d;margin-top:2px">Description</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var base = @json($siteBase);
    var defTitle = @json($defTitle);
    var defDesc  = @json($defDesc);

    var el = function (id) { return document.getElementById(id); };
    var title = el('seo_title'), desc = el('seo_desc'), url = el('seo_url'),
        ogtitle = el('seo_ogtitle'), ogdesc = el('seo_ogdesc'), ogimage = el('seo_ogimage');

    function clamp(s, n) { return s.length > n ? s.slice(0, n - 1) + '…' : s; }

    function render() {
        var t = title.value || defTitle;
        var d = desc.value || defDesc || 'Description preview appears here.';
        var path = (url.value || '/').trim();
        if (path[0] !== '/') path = '/' + path;

        el('pv_title').textContent = clamp(t, 65);
        el('pv_desc').textContent  = clamp(d, 160);
        el('pv_url').textContent   = (base + (path === '/' ? '' : path));

        el('pv_ogtitle').textContent = clamp(ogtitle.value || t, 70);
        el('pv_ogdesc').textContent  = clamp(ogdesc.value || d, 120);
        var img = ogimage.value.trim();
        if (img) { el('pv_img').style.backgroundImage = 'url("' + img + '")'; el('pv_img').textContent = ''; }
        else { el('pv_img').style.backgroundImage = 'none'; el('pv_img').textContent = 'No image'; }

        counter('seo_title', 'titleCount', 60);
        counter('seo_desc', 'descCount', 160);
    }

    function counter(inputId, outId, rec) {
        var n = el(inputId).value.length;
        var o = el(outId);
        o.textContent = n + ' / ' + rec;
        o.style.color = (n === 0 || n > rec) ? '#e3342f' : '#38a169';
    }

    [title, desc, url, ogtitle, ogdesc, ogimage].forEach(function (i) {
        if (i) i.addEventListener('input', render);
    });
    render();
})();
</script>
